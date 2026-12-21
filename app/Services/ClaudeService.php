<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ClaudeService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = (string) config('services.anthropic.key');
        // По умолчанию используем официальный шлюз ProxyAPI для протокола Anthropic
        $this->baseUrl = rtrim((string) config('services.anthropic.url', 'https://proxyapi.ru'), '/');
    }

    /**
     * Переписывает текст новости с учетом стиля пользователя и возвращает текст + расход токенов
     *
     * @param string $originalText Исходный заголовок и текст новости
     * @param string $userPrompt Инструкция стиля от пользователя
     * @param string $model Идентификатор модели Claude
     * @return array{text: string, tokens_used: int}
     * @throws Exception
     */
    public function rewrite(string $originalText, string $userPrompt, string $model = 'claude-haiku-4-5-20251001'): array
    {
        if (empty($this->apiKey)) {
            throw new Exception('Не задан ANTHROPIC_API_KEY в файле .env');
        }

        $systemInstruction = implode("\n", [
            'Ты профессиональный редактор новостей и копирайтер.',
            'Твоя задача — переписать исходный текст новости, строго соблюдая заданный пользователем стиль.',
            'Правила:',
            '1. Не выдумывай факты, сохраняй все имена, даты, цифры и суть события.',
            '2. Не добавляй вступительных фраз вроде «Вот переписанный текст:» — выдавай сразу готовый пост.',
            '3. Стиль и требования пользователя: ' . $userPrompt,
        ]);

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
        ->timeout(60)
        ->retry(2, 1000) // Автоматический повтор при кратковременном сбое сети
        ->post($this->baseUrl, [
            'model' => $model,
            'max_tokens' => 2000,
            'temperature' => 0.7,
            'system' => $systemInstruction,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => "Исходный материал:\n\n" . $originalText,
                ],
            ],
        ]);

        if ($response->failed()) {
            Log::error('Claude API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new Exception('Ошибка API (' . $response->status() . '): ' . ($response->json('error.message') ?? $response->body()));
        }

        $data = $response->json();

        $rewrittenText = trim((string) ($data['content'][0]['text'] ?? ''));
        $inputTokens = (int) ($data['usage']['input_tokens'] ?? 0);
        $outputTokens = (int) ($data['usage']['output_tokens'] ?? 0);

        if (empty($rewrittenText)) {
            throw new Exception('Нейросеть вернула пустой ответ.');
        }

        return [
            'text' => $rewrittenText,
            'tokens_used' => $inputTokens + $outputTokens,
        ];
    }
}
