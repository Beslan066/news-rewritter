<?php

namespace App\Console\Commands;

use App\Jobs\RewriteArticleJob;
use App\Models\Article;
use App\Models\Source;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use Exception;

class ParseSourcesCommand extends Command
{
    protected $signature = 'sources:parse';
    protected $description = 'Универсальный парсер RSS, Telegram-каналов и веб-сайтов';

    public function handle(): void
    {
        $sources = Source::with('user')
            ->where('is_active', true)
            ->whereHas('user', function ($q) {
                $q->where('is_active', true)
                ->where('token_balance', '>=', 500)
                ->whereNotNull('subscription_ends_at')
                ->where('subscription_ends_at', '>', now());
            })
            ->get();


        foreach ($sources as $source) {
            $this->info("Проверяем источник [{$source->type}]: {$source->name}");

            try {
                match ($source->type) {
                    'rss' => $this->parseRss($source, $source->url),
                    'telegram' => $this->parseTelegram($source),
                    'web' => $this->parseWeb($source),
                    default => $this->warn("Неизвестный тип источника: {$source->type}"),
                };
            } catch (Exception $e) {
                $this->error("Ошибка при парсинге {$source->name}: " . $e->getMessage());
            }

            $source->update(['last_parsed_at' => now()]);
        }

        $this->info('Парсинг всех источников завершен.');
    }

    /**
     * 1. Парсинг RSS-лент
     */
    protected function parseRss(Source $source, string $rssUrl): void
    {
        $response = Http::withUserAgent('Mozilla/5.0 (compatible; NewsFlowBot/1.0)')
            ->timeout(15)
            ->get($rssUrl);

        if ($response->failed()) return;

        $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml) return;

        $items = $xml->xpath('//item') ?: $xml->xpath('//entry');
        if (empty($items)) return;

        // Берем 3 последние новости за проход
        foreach (array_slice($items, 0, 3) as $item) {
            $title = trim((string) ($item->title ?? ''));
            $link = trim((string) ($item->link['href'] ?? $item->link ?? ''));
            $rawText = (string) ($item->children('content', true)->encoded ?? $item->description ?? $item->summary ?? '');
            $description = trim(html_entity_decode(strip_tags($rawText)));

            if ($title && $link) {
                $this->saveAndDispatch($source, $link, $title, $description ?: $title);
            }
        }
    }

    /**
     * 2. Парсинг публичных Telegram-каналов через веб-превью t.me/s/
     */
    protected function parseTelegram(Source $source): void
    {
        // Извлекаем username из ссылки (https://t.me или @serdalo)
        $clean = preg_replace('#^https?://(t\.me|telegram\.me)/(s/)?#i', '', trim($source->url));
        $username = trim($clean, '@/ ');

        if (empty($username)) return;

        $url = "https://t.me{$username}";
        $response = Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
            ->timeout(15)
            ->get($url);

        if ($response->failed()) return;

        $crawler = new Crawler($response->body());
        $messages = $crawler->filter('.tgme_widget_message_wrap');

        if ($messages->count() === 0) return;

        // Берем последние 3 поста из ленты канала
        $nodes = array_slice($messages->each(fn(Crawler $node) => $node), -3);

        foreach ($nodes as $node) {
            $textNode = $node->filter('.tgme_widget_message_text');
            $linkNode = $node->filter('a.tgme_widget_message_date');

            if ($textNode->count() === 0 || $linkNode->count() === 0) continue;

            // Превращаем <br> в переносы строк и очищаем HTML
            $html = preg_replace('/<br\s*\/?>/i', "\n", $textNode->html());
            $text = trim(html_entity_decode(strip_tags($html)));
            $link = $linkNode->attr('href');

            // Пропускаем слишком короткие посты (например, просто фото без текста)
            if (mb_strlen($text) < 40) continue;

            $title = mb_substr(explode("\n", $text)[0], 0, 100);
            $this->saveAndDispatch($source, $link, $title, $text);
        }
    }

    /**
     * 3. Умный парсинг обычных веб-сайтов
     */
    protected function parseWeb(Source $source): void
    {
        $pageUrl = $this->normalizeUrl($source->url);
        $parsedBase = parse_url($pageUrl);
        $baseHost = $parsedBase['host'] ?? '';
        $baseOrigin = ($parsedBase['scheme'] ?? 'https') . '://' . $baseHost;

        $response = Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
            ->timeout(15)
            ->get($pageUrl);

        if ($response->failed()) return;

        $crawler = new Crawler($response->body());

        // Шаг А: Ищем скрытую RSS-ленту в <head>
        $rssLink = $crawler->filter('link[type="application/rss+xml"], link[type="application/atom+xml"]');
        if ($rssLink->count() > 0) {
            $href = $rssLink->first()->attr('href');
            if ($href) {
                $feedUrl = $this->resolveUrl($href, $baseOrigin);
                $this->line(" -> Найдена встроенная RSS-лента: {$feedUrl}");
                $this->parseRss($source, $feedUrl);
                return;
            }
        }

        // Шаг Б: Собираем внутренние ссылки на статьи со страницы
        $articleUrls = [];

        $crawler->filter('a')->each(function (Crawler $node) use ($baseHost, $baseOrigin, &$articleUrls) {
            $href = trim((string) $node->attr('href'));
            $text = trim($node->text());

            // Пропускаем якоря, пустые ссылки, телефоны, почту и короткие пункты меню
            if (empty($href) || str_starts_with($href, '#') || str_starts_with($href, 'javascript:') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
                return;
            }

            if (mb_strlen($text) < 35) return;

            $fullUrl = $this->resolveUrl($href, $baseOrigin);
            $linkHost = parse_url($fullUrl, PHP_URL_HOST);

            if ($linkHost === $baseHost && !in_array($fullUrl, $articleUrls)) {
                $articleUrls[] = $fullUrl;
            }
        });

        $this->line(" -> Найдено потенциальных статей: " . count($articleUrls));

        // Заходим в 3 свежие статьи и забираем их текст
        foreach (array_slice($articleUrls, 0, 3) as $articleUrl) {
            $this->scrapeSingleArticle($source, $articleUrl);
        }
    }

    /**
     * Безопасная склейка относительного пути и домена
     */
    protected function resolveUrl(string $href, string $baseOrigin): string
    {
        if (preg_match('#^https?://#i', $href)) {
            return $href;
        }
        if (str_starts_with($href, '//')) {
            return 'https:' . $href;
        }
        return rtrim($baseOrigin, '/') . '/' . ltrim($href, '/');
    }

    /**
     * Извлекает заголовок и основной текст с конкретной страницы новости
     */
    protected function scrapeSingleArticle(Source $source, string $url): void
    {
        $hash = md5($source->user_id . '_' . $url);
        if (Article::where('user_id', $source->user_id)->where('content_hash', $hash)->exists()) {
            return;
        }

        $response = Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
            ->timeout(15)
            ->get($url);

        if ($response->failed()) return;

        $crawler = new Crawler($response->body(), $url);

        $title = $crawler->filter('h1')->count() > 0
            ? trim($crawler->filter('h1')->first()->text())
            : ($crawler->filter('title')->count() > 0 ? trim($crawler->filter('title')->first()->text()) : '');

        // Собираем абзацы текста внутри article или основного контента
        $paragraphs = $crawler->filter('article p, .article p, .news-text p, .content p, main p');
        if ($paragraphs->count() === 0) {
            $paragraphs = $crawler->filter('p');
        }

        $textBlocks = [];
        $paragraphs->each(function (Crawler $p) use (&$textBlocks) {
            $t = trim($p->text());
            if (mb_strlen($t) > 40) {
                $textBlocks[] = $t;
            }
        });

        $fullText = implode("\n\n", $textBlocks);

        if ($title && mb_strlen($fullText) > 100) {
            $this->saveAndDispatch($source, $url, $title, $fullText);
        }
    }

    /**
     * Сохраняет статью и ставит задачу в очередь на рерайт
     */
    protected function saveAndDispatch(Source $source, string $url, string $title, string $text): void
    {
        $hash = md5($source->user_id . '_' . $url);

        $exists = Article::where('user_id', $source->user_id)
            ->where('content_hash', $hash)
            ->exists();

        if ($exists) return;

        $article = Article::create([
            'user_id' => $source->user_id,
            'source_id' => $source->id,
            'original_url' => $url,
            'content_hash' => $hash,
            'original_title' => mb_substr($title, 0, 250),
            'original_text' => $text,
            'status' => 'pending',
        ]);

        RewriteArticleJob::dispatch($article);
        $this->line(" -> Отправлено в Claude: {$title}");
    }
     /**
     * Вспомогательный метод: гарантирует наличие https:// в ссылке
     */
    protected function normalizeUrl(string $url): string
    {
        $url = trim($url);
        if (!preg_match('#^https?://#i', $url)) {
            return 'https://' . ltrim($url, '/');
        }
        return $url;
    }
}
