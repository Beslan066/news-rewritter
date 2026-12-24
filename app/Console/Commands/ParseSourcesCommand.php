<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Source;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use Exception;

class ParseSourcesCommand extends Command
{
    protected $signature = 'sources:parse';
    protected $description = 'Универсальный парсер RSS, Telegram-каналов и веб-сайтов (без автотраты токенов)';

    public function handle(): void
    {
        $sources = Source::with('user')
            ->where('is_active', true)
            ->whereHas('user', function ($q) {
                $q->where('is_active', true)
                  ->whereNotNull('subscription_ends_at')
                  ->where('subscription_ends_at', '>', now());
            })
            ->get();

        foreach ($sources as $source) {
            $this->info("Проверяем источник [{$source->type}]: {$source->name}");

            try {
                match ($source->type) {
                    'rss' => $this->parseRss($source, $this->normalizeUrl($source->url)),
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

    protected function parseRss(Source $source, string $rssUrl): void
    {
        $response = Http::withUserAgent('Mozilla/5.0 (compatible; NewsBot/1.0)')
            ->timeout(15)
            ->get($rssUrl);

        if ($response->failed()) return;

        $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml) return;

        $items = $xml->xpath('//item') ?: $xml->xpath('//entry');
        if (empty($items)) return;

        foreach (array_slice($items, 0, 5) as $item) {
            $title = trim((string) ($item->title ?? ''));
            $link = trim((string) ($item->link['href'] ?? $item->link ?? ''));
            $rawText = (string) ($item->children('content', true)->encoded ?? $item->description ?? $item->summary ?? '');
            $description = trim(html_entity_decode(strip_tags($rawText)));

            if ($title && $link) {
                $this->saveDraft($source, $link, $title, $description ?: $title);
            }
        }
    }

        protected function parseTelegram(Source $source): void
    {
        $clean = preg_replace('#^https?://(t\.me|telegram\.me)/(s/)?#i', '', trim($source->url));
        $username = trim($clean, '@/ ');

        if (empty($username)) return;

        $defaultTgWeb = 'https://' . 't.me';
        $baseWebUrl = rtrim((string) config('services.telegram.web_url', $defaultTgWeb), '/');
        $fetchUrl = "{$baseWebUrl}/s/{$username}";

        $response = Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
            ->timeout(15)
            ->get($fetchUrl);

        if ($response->failed()) return;

        $crawler = new Crawler($response->body());
        $messages = $crawler->filter('.tgme_widget_message_wrap');

        if ($messages->count() === 0) return;

        // Берем последние 5 сообщений (переворачиваем, чтобы самое свежее сохранилось последним и встало 1-м в ленте)
        $nodes = array_slice($messages->each(fn(Crawler $node) => $node), -5);

        foreach ($nodes as $node) {
            $textNode = $node->filter('.tgme_widget_message_text');
            $linkNode = $node->filter('a.tgme_widget_message_date');

            if ($textNode->count() === 0 || $linkNode->count() === 0) continue;

            $html = preg_replace('/<br\s*\/?>/i', "\n", $textNode->html());
            $text = trim(html_entity_decode(strip_tags($html)));

            // Нормализуем ссылку на оригинал поста, чтобы в базе всегда хранилась чистая ссылка t.me
            $rawLink = (string) $linkNode->attr('href');
            $link = preg_replace('#^https?://[^/]+/#', 'https://' . 't.me/', $rawLink);

            if (mb_strlen($text) < 40) continue;

            $title = mb_substr(explode("\n", $text)[0], 0, 120);
            $this->saveDraft($source, $link, $title, $text);
        }
    }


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

        // 1. Сразу вырезаем шапку, меню и подвал сайта, чтобы не парсить "Правила использования", "Контакты" и т.п.
        $crawler->filter('header, footer, nav, form, [class*="footer"], [id*="footer"], [class*="header"], [class*="modal"], [class*="popup"], [class*="cookie"]')->each(function (Crawler $node) {
            foreach ($node as $n) {
                $n->parentNode?->removeChild($n);
            }
        });


        // 2. Проверяем скрытую RSS-ленту
        $rssLink = $crawler->filter('link[type="application/rss+xml"], link[type="application/atom+xml"]');
        if ($rssLink->count() > 0) {
            $href = $rssLink->first()->attr('href');
            if ($href) {
                $feedUrl = $this->resolveUrl($href, $baseOrigin);
                $this->parseRss($source, $feedUrl);
                return;
            }
        }

        // 3. Собираем ссылки на статьи только из основной части страницы
        $articleUrls = [];
        $stopWords = ['правила использования', 'политика конфиденциальности', 'о редакции', 'контакты', 'реклама на сайте', 'подписка'];

        $crawler->filter('a')->each(function (Crawler $node) use ($baseHost, $baseOrigin, $stopWords, &$articleUrls) {
            $href = trim((string) $node->attr('href'));
            $text = trim(preg_replace('/\s+/u', ' ', $node->text()));

            if (empty($href) || str_starts_with($href, '#') || str_starts_with($href, 'javascript:') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
                return;
            }

            if (mb_strlen($text) < 25) return;

            // Отсекаем служебные разделы по стоп-словам
            $lowerText = mb_strtolower($text);
            foreach ($stopWords as $word) {
                if (str_contains($lowerText, $word)) return;
            }

            $fullUrl = $this->resolveUrl($href, $baseOrigin);
            $linkHost = parse_url($fullUrl, PHP_URL_HOST);

            if ($linkHost === $baseHost && !in_array($fullUrl, $articleUrls)) {
                $articleUrls[] = $fullUrl;
            }
        });

        // 4. Отбираем новые ссылки
        $newUrls = [];
        foreach ($articleUrls as $url) {
            $hash = md5($source->user_id . '_' . $url);
            if (!Article::where('user_id', $source->user_id)->where('content_hash', $hash)->exists()) {
                $newUrls[] = $url;
            }
        }

        $this->line(" -> Новых ссылок на странице: " . count($newUrls));

        // 5. Берем первые 6 новых ссылок с сайта и сохраняем в обратном порядке (от 6-й к 1-й),
        // чтобы самая верхняя новость на сайте (1-я) получила максимальный ID и встала на 1-е место!
        $batch = array_reverse(array_slice($newUrls, 0, 6));

        foreach ($batch as $articleUrl) {
            $this->scrapeSingleArticle($source, $articleUrl);
        }
    }

    protected function scrapeSingleArticle(Source $source, string $url): bool
    {
        $response = Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
            ->timeout(15)
            ->get($url);

        if ($response->failed()) return false;

        $crawler = new Crawler($response->body());

        $pubDateStr = null;
        $metaDate = $crawler->filter('meta[property="article:published_time"], meta[name="pubdate"], meta[itemprop="datePublished"]');
        if ($metaDate->count() > 0) {
            $pubDateStr = $metaDate->first()->attr('content');
        } elseif ($crawler->filter('time[datetime]')->count() > 0) {
            $pubDateStr = $crawler->filter('time[datetime]')->first()->attr('datetime');
        }

        if ($pubDateStr) {
            try {
                $pubDate = \Carbon\Carbon::parse($pubDateStr);
                if ($pubDate->lt(now()->subHours(36))) {
                    return false;
                }
            } catch (Exception $e) {
            }
        }

        // Очищаем страницу от меню, футеров и боковых колонок перед сбором текста
        $crawler->filter('header, footer, nav, aside, .sidebar, .related-news, script, style')->each(function (Crawler $node) {
            foreach ($node as $n) {
                $n->parentNode?->removeChild($n);
            }
        });

        $title = $crawler->filter('h1')->count() > 0
            ? trim($crawler->filter('h1')->first()->text())
            : ($crawler->filter('title')->count() > 0 ? trim($crawler->filter('title')->first()->text()) : '');

        $paragraphs = $crawler->filter('article p, .article p, .news-text p, .content p, .detail-text p, main p');
        if ($paragraphs->count() === 0) {
            $paragraphs = $crawler->filter('p');
        }

        $textBlocks = [];
        $paragraphs->each(function (Crawler $p) use (&$textBlocks) {
            $t = trim($p->text());
            if (mb_strlen($t) > 35) {
                $textBlocks[] = $t;
            }
        });

        $fullText = implode("\n\n", $textBlocks);

        if (mb_strlen($fullText) < 120) {
            $container = $crawler->filter('article, .news-text, .article-body, .detail-text, main');
            if ($container->count() > 0) {
                $fullText = trim(preg_replace('/\s+/u', ' ', $container->first()->text()));
            }
        }

        if ($title && mb_strlen($fullText) > 100) {
            $this->saveDraft($source, $url, $title, $fullText);
            return true;
        }

        return false;
    }

    /**
     * Сохраняет исходник в ленту со статусом 'new' без автоматической траты токенов
     */
    protected function saveDraft(Source $source, string $url, string $title, string $text): void
    {
        $hash = md5($source->user_id . '_' . $url);

        $exists = Article::where('user_id', $source->user_id)
            ->where('content_hash', $hash)
            ->exists();

        if ($exists) return;

        Article::create([
            'user_id' => $source->user_id,
            'source_id' => $source->id,
            'original_url' => $url,
            'content_hash' => $hash,
            'original_title' => mb_substr($title, 0, 250),
            'original_text' => $text,
            'status' => 'new',
        ]);

        $this->line(" -> Добавлено в ленту (ожидает клика): {$title}");
    }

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

    protected function normalizeUrl(string $url): string
    {
        $url = trim($url);
        if (!preg_match('#^https?://#i', $url)) {
            return 'https://' . ltrim($url, '/');
        }
        return $url;
    }
}

