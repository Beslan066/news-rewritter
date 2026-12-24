<?php

namespace App\Services;

use App\Models\Article;
use App\Models\PublishChannel;
use Illuminate\Support\Facades\Http;
use Exception;

class PublisherService
{
    public function publish(Article $article, PublishChannel $channel): void
    {
        if ($article->status !== 'completed' || empty($article->rewritten_text)) {
            throw new Exception('Сначала выполните рерайт новости.');
        }

        // Разделяем заголовок (1-я строка) и основной текст
        $lines = explode("\n", trim($article->rewritten_text), 2);
        $title = trim($lines[0] ?? '');
        $body = trim($lines[1] ?? $title);

        if ($channel->type === 'telegram') {
            $this->sendToTelegram($channel, $title, $body, $article);
            return;
        }


        if ($channel->type === 'webhook') {
            $this->sendToWebsite($channel, $title, $body, $article);
            return;
        }

        throw new Exception('Неизвестный тип площадки.');
    }

        protected function sendToTelegram(PublishChannel $channel, string $title, string $body, Article $article): void
    {
        if (empty($channel->tg_bot_token) || empty($channel->tg_chat_id)) {
            throw new Exception('Не указан токен бота или ID канала.');
        }

        $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeBody = htmlspecialchars($body, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $fullMessage = "<b>{$safeTitle}</b>\n\n{$safeBody}";

        $defaultTgApi = 'https://' . 'api.telegram.org';
        $baseUrl = rtrim((string) config('services.telegram.url', $defaultTgApi), '/');

        // Если к посту прикреплено фото
        if ($article->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->image_path)) {
            // 1. Короткий текст (до 1020 символов) — отправляем нативным фото с подписью
            if (mb_strlen($fullMessage) <= 1020) {
                $filePath = \Illuminate\Support\Facades\Storage::disk('public')->path($article->image_path);
                $response = Http::timeout(25)
                    ->attach('photo', file_get_contents($filePath), basename($filePath))
                    ->post("{$baseUrl}/bot{$channel->tg_bot_token}/sendPhoto", [
                        'chat_id' => $channel->tg_chat_id,
                        'caption' => $fullMessage,
                        'parse_mode' => 'HTML',
                    ]);

                if ($response->failed() || !($response->json('ok') ?? false)) {
                    throw new Exception('Ошибка Telegram sendPhoto: ' . ($response->json('description') ?? $response->body()));
                }
                return;
            }

            // 2. Длинный текст (от 1021 до 4096 символов) — ОДНА запись с большой картинкой сверху через Cloudflare
            $photoUrl = "{$baseUrl}/storage/" . ltrim($article->image_path, '/');
            $invisibleLink = '<a href="' . $photoUrl . '">&#8205;</a>';

            $response = Http::timeout(15)->post("{$baseUrl}/bot{$channel->tg_bot_token}/sendMessage", [
                'chat_id' => $channel->tg_chat_id,
                'text' => $invisibleLink . mb_substr($fullMessage, 0, 4050),
                'parse_mode' => 'HTML',
                'link_preview_options' => [
                    'is_disabled' => false,
                    'url' => $photoUrl,
                    'prefer_large_media' => true,
                    'show_above_text' => true,
                ],
            ]);

            if ($response->failed() || !($response->json('ok') ?? false)) {
                throw new Exception('Ошибка Telegram API: ' . ($response->json('description') ?? $response->body()));
            }
            return;
        }

        // Обычный пост без фото
        $response = Http::timeout(15)->post("{$baseUrl}/bot{$channel->tg_bot_token}/sendMessage", [
            'chat_id' => $channel->tg_chat_id,
            'text' => mb_substr($fullMessage, 0, 4090),
            'parse_mode' => 'HTML',
        ]);

        if ($response->failed() || !($response->json('ok') ?? false)) {
            throw new Exception('Ошибка Telegram API: ' . ($response->json('description') ?? $response->body()));
        }
    }




    protected function sendToWebsite(PublishChannel $channel, string $title, string $body, Article $article): void
    {
        if (empty($channel->webhook_url)) {
            throw new Exception('Не указан URL приема новостей для сайта.');
        }

        // Собираем полезную нагрузку (payload) строго по полям name, которые настроил клиент
                $payload = [];
        foreach (($channel->field_mapping ?? []) as $field) {
            $fieldName = trim((string) ($field['name'] ?? ''));
            if ($fieldName === '') continue;

            $value = match ($field['source'] ?? 'static') {
                'title' => $title,
                'body' => $body,
                'full_text' => $article->rewritten_text,
                'image_url' => $article->image_url ?? '',
                'source_url' => $article->original_url,
                'source_name' => $article->source->name ?? '',
                default => (string) ($field['static'] ?? ''),
            };


            // Поддержка как обычных полей (title), так и вложенных для Drupal (title.0.value)
            \Illuminate\Support\Arr::set($payload, $fieldName, $value);
        }


        $request = Http::timeout(20)->acceptJson();

        // Применяем выбранный способ авторизации на сайте клиента
        if ($channel->auth_type === 'bearer' && $channel->auth_secret) {
            $request = $request->withToken($channel->auth_secret);
        } elseif ($channel->auth_type === 'basic' && $channel->auth_login) {
            $request = $request->withBasicAuth($channel->auth_login, (string) $channel->auth_secret);
        } elseif ($channel->auth_type === 'header' && $channel->auth_login) {
            $request = $request->withHeaders([$channel->auth_login => (string) $channel->auth_secret]);
        }

        $response = $request->post($channel->webhook_url, $payload);

        if ($response->failed()) {
            throw new Exception("Сайт вернул ошибку ({$response->status()}): " . mb_substr($response->body(), 0, 200));
        }
    }
}
