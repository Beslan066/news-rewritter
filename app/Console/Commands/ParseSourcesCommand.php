<?php

namespace App\Console\Commands;

use App\Jobs\RewriteArticleJob;
use App\Models\Article;
use App\Models\Source;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Exception;

class ParseSourcesCommand extends Command
{
    protected $signature = 'sources:parse';
    protected $description = 'Парсинг активных источников и отправка новостей на рерайт';

    public function handle(): void
    {
        // Берем только активные источники пользователей с положительным балансом
        $sources = Source::with('user')
            ->where('is_active', true)
            ->whereHas('user', fn($q) => $q->where('token_balance', '>=', 500)->where('is_active', true))
            ->get();

        foreach ($sources as $source) {
            $this->info("Проверяем источник: {$source->name}");

            if ($source->type === 'rss') {
                $this->parseRss($source);
            }

            $source->update(['last_parsed_at' => now()]);
        }

        $this->info('Парсинг завершен.');
    }

    protected function parseRss(Source $source): void
    {
        try {
            $response = Http::timeout(15)->get($source->url);
            if ($response->failed()) return;

            $xml = simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
            if (!$xml || !isset($xml->channel->item)) return;

            // Берем только 3 самые свежие новости за один проход, чтобы не сжечь токены за секунду
            $items = array_slice($xml->xpath('//item'), 0, 3);

            foreach ($items as $item) {
                $title = trim((string) $item->title);
                $link = trim((string) $item->link);
                $description = strip_tags(trim((string) $item->description));

                if (empty($title) || empty($link)) continue;

                // Защита от дублей: считаем хэш ссылки в рамках этого пользователя
                $hash = md5($source->user_id . '_' . $link);

                $exists = Article::where('user_id', $source->user_id)
                    ->where('content_hash', $hash)
                    ->exists();

                if ($exists) continue;

                // Сохраняем черновик новости
                $article = Article::create([
                    'user_id' => $source->user_id,
                    'source_id' => $source->id,
                    'original_url' => $link,
                    'content_hash' => $hash,
                    'original_title' => $title,
                    'original_text' => $description ?: $title,
                    'status' => 'pending',
                ]);

                // Отправляем в фоновую очередь на рерайт в Claude
                RewriteArticleJob::dispatch($article);
                $this->line(" -> Новая статья отправлена в Claude: {$title}");
            }
        } catch (Exception $e) {
            $this->error("Ошибка парсинга {$source->url}: " . $e->getMessage());
        }
    }
}
