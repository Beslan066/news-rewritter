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
        public function rewrite(string $originalText, string $userPrompt, string $model = 'claude-haiku-5-5'): array
    {
        if (empty($this->apiKey)) {
            throw new Exception('Не задан ANTHROPIC_API_KEY в файле .env');
        }

        $systemInstruction = implode("\n", [
            'Ты редактор официального информационного агентства. Перед тобой публичная новостная сводка из СМИ.',
            'Сделай глубокий нейтральный журналистский рерайт: полностью перестрой предложения и придумай новый заголовок, сохранив все факты, имена, даты и цифры.',
            'Не добавляй вводных фраз и не комментируй тему — выдавай сразу готовый заголовок и текст.',
            'Уникальность текста не ниже 40%',
	    'Не удаляй более 10% информации',
	    'Подстраивайся под стиль или жанр новости, например, если политика то серьезный деловой стиль, если культура то художественный и т.п',
	    'Заголовок не более 75 символов',
            'Стиль пользователя: ' . $userPrompt,
        ]);

        // 1. Сначала пробуем основную модель Claude
        $result = $this->callAnthropic($originalText, $systemInstruction, $model);

        if ($result !== null) {
            return $result;
        }

        // 2. Если Claude отклонил новость (фильтр безопасности) — автоматически переписываем через резервную модель в ProxyAPI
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
        $rewrittenText = trim($rewrittenText);

        if (empty($rewrittenText)) {
            return null; // Сигнал для перехода на резервную модель
        }

        $tokens = (int) (($data['usage']['input_tokens'] ?? 0) + ($data['usage']['output_tokens'] ?? 0));
	
	// Убираем двойные звездочки и решетки заголовков, чтобы текст сразу был готов к вставке
	$rewrittenText = preg_replace('/\*\*(.*?)\*\*/u', '$1', $rewrittenText);
	$rewrittenText = preg_replace('/^#+\s*/mu', '', $rewrittenText);
	$rewrittenText = trim($rewrittenText);

        return [
            'text' => $rewrittenText,
            'tokens_used' => $tokens,
        ];
    }

    protected function callFallbackOpenAiFormat(string $originalText, string $systemInstruction, string $fallbackModel): array
    {
        $fallbackUrl = 'https://proxyapi.ru';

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
	
	// Убираем двойные звездочки и решетки заголовков, чтобы текст сразу был готов к вставке
	$rewrittenText = preg_replace('/\*\*(.*?)\*\*/u', '$1', $rewrittenText);
	$rewrittenText = preg_replace('/^#+\s*/mu', '', $rewrittenText);
	$rewrittenText = trim($rewrittenText);

        return [
            'text' => $text,
            'tokens_used' => $tokens,
        ];
    }

}
