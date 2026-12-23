<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class ClaudeService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = (string) config('services.anthropic.key');
        $defaultUrl = 'https://' . 'api.proxyapi.ru' . '/anthropic/v1/messages';
        $this->baseUrl = rtrim((string) config('services.anthropic.url', $defaultUrl), '/');
    }

    public function rewrite(string $originalText, string $userPrompt, string $model = 'claude-haiku-5-5'): array
    {
        if (empty($this->apiKey)) {
            throw new Exception('Не задан ANTHROPIC_API_KEY в файле .env');
        }

        // Очищаем кодировку и ограничиваем длину до 4000 символов для экономии токенов
        $originalText = mb_substr(mb_convert_encoding($originalText, 'UTF-8', 'UTF-8'), 0, 4000);

        $systemInstruction = implode("\n", [
            'Ты редактор официального информационного агентства. Перед тобой публичная новостная сводка из СМИ.',
            'Сделай глубокий нейтральный журналистский рерайт: полностью перестрой предложения и придумай новый заголовок, сохранив все факты, имена, даты и цифры.',
            'Не добавляй вводных фраз и не комментируй тему — выдавай сразу готовый заголовок и текст.',
            'Уникальность текста не ниже 40%',
            'Не удаляй более 10% информации',
            'Подстраивайся под стиль или жанр новости, например, если политика то серьезный деловой стиль, если культура то художественный и т.п',
            'Заголовок не более 75 символов',
            'Пиши строго на грамотном русском языке, без иероглифов и символов разметки Markdown (** или #).',
            'Стиль пользователя: ' . $userPrompt,
        ]);

        // 1. Пробуем основную модель Claude
        $result = $this->callAnthropic($originalText, $systemInstruction, $model);

        if ($result !== null) {
            return $result;
        }

        // 2. Резервная модель DeepSeek в ProxyAPI (если Claude отклонил тему)
        return $this->callFallbackOpenAiFormat($originalText, $systemInstruction, 'deepseek-chat');
    }

    protected function callAnthropic(string $originalText, string $systemInstruction, string $model): ?array
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
        ->timeout(60)
        ->post($this->baseUrl, [
            'model' => $model,
            'max_tokens' => 2000,
            'temperature' => 0.7,
            'system' => $systemInstruction,
            'messages' => [
                ['role' => 'user', 'content' => "Исходный материал:\n\n" . $originalText],
            ],
        ]);

        if ($response->failed()) {
            return null;
        }

        $data = $response->json();
        $rewrittenText = '';
        foreach (($data['content'] ?? []) as $block) {
            if (($block['type'] ?? '') === 'text' && !empty($block['text'])) {
                $rewrittenText .= $block['text'];
            }
        }

        if (empty(trim($rewrittenText))) {
            return null;
        }

        $tokens = (int) (($data['usage']['input_tokens'] ?? 0) + ($data['usage']['output_tokens'] ?? 0));

        return [
            'text' => $this->cleanMarkdown($rewrittenText),
            'tokens_used' => $tokens,
        ];
    }

    protected function callFallbackOpenAiFormat(string $originalText, string $systemInstruction, string $fallbackModel): array
    {
        $fallbackUrl = 'https://' . 'api.proxyapi.ru' . '/openai/v1/chat/completions';

        $response = Http::withToken($this->apiKey)
            ->timeout(60)
            ->post($fallbackUrl, [
                'model' => $fallbackModel,
                'messages' => [
                    ['role' => 'system', 'content' => $systemInstruction],
                    ['role' => 'user', 'content' => "Исходный материал:\n\n" . $originalText],
                ],
                'temperature' => 0.7,
            ]);

        if ($response->failed()) {
            throw new Exception('Ошибка резервной модели: ' . $response->body());
        }

        $data = $response->json();
        $text = trim((string) ($data['choices'][0]['message']['content'] ?? ''));

        if (empty($text)) {
            throw new Exception('Резервная модель также вернула пустой ответ.');
        }

        $tokens = (int) ($data['usage']['total_tokens'] ?? 0);

        return [
            'text' => $this->cleanMarkdown($text),
            'tokens_used' => $tokens,
        ];
    }

    protected function cleanMarkdown(string $text): string
    {
        $text = preg_replace('/\*\*(.*?)\*\*/u', '$1', $text);
        $text = preg_replace('/^#+\s*/mu', '', $text);
        $text = preg_replace('/^Заголовок:\s*/iu', '', $text);
        return trim($text);
    }

}
