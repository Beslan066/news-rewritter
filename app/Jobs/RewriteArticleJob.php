<?php

namespace App\Jobs;

use App\Models\Article;
use App\Services\ClaudeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;

class RewriteArticleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public Article $article)
    {
    }

    public function handle(ClaudeService $claude): void
    {
        $user = $this->article->user;
        $source = $this->article->source;

        // 1. Проверяем, хватит ли токенов у заказчика (минимум 500 для старта)
        if (!$user || $user->token_balance < 500) {
            $this->article->update(['status' => 'failed']);
            return;
        }

        // 2. Берем стиль пользователя или ставим стандартный
        $promptText = $source->prompt->system_prompt ?? 'Перепиши новость кратко, четко и без воды для новостного канала.';
        $model = $source->prompt->model ?? 'claude-haiku-4-5-20251001';

        try {
            $fullText = $this->article->original_title . "\n\n" . $this->article->original_text;
            
            // 3. Отправляем в Claude API
            $result = $claude->rewrite($fullText, $promptText, $model);

            // 4. Сохраняем результат и списываем токены с баланса пользователя
            $this->article->update([
                'rewritten_text' => $result['text'],
                'tokens_used' => $result['tokens_used'],
                'status' => 'completed',
            ]);

            $user->decrement('token_balance', $result['tokens_used']);

        } catch (Exception $e) {
            Log::error('Ошибка рерайта статьи #' . $this->article->id . ': ' . $e->getMessage());
            $this->article->update(['status' => 'failed']);
        }
    }
}
