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
            $this->sendToTelegram($channel, $title, $body, $article->original_url);
            return;
        }

        if ($channel->type === 'webhook') {
            $this->sendToWebsite($channel, $title, $body, $article);
            return;
        }

        throw new Exception('Неизвестный тип площадки.');
    }

        protected function sendToTelegram(PublishChannel $channel, string $title, string $body, string $sourceUrl): void
    {
        if (empty($channel->tg_bot_token) || empty($channel->tg_chat_id)) {
            throw new Exception('Не указан токен бота или ID канала.');
        }

        $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeBody = htmlspecialchars($body, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $message = "<b>{$safeTitle}</b>\n\n{$safeBody}";

        // Обрезаем до лимита Telegram (4096 символов)
        $message = mb_substr($message, 0, 4090);

        $defaultTgApi = 'https://' . 'api.telegram.org';
        $baseUrl = rtrim((string) config('services.telegram.url', $defaultTgApi), '/');
        $url = "{$baseUrl}/bot{$channel->tg_bot_token}/sendMessage";

        $response = Http::timeout(15)->post($url, [
            'chat_id' => $channel->tg_chat_id,
            'text' => $message,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => false,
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
