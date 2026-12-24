<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\PublishChannel;
use App\Services\PublisherService;
use Illuminate\Http\Request;
use Exception;

class PublishChannelController extends Controller
{
    public function index()
    {
        $channels = auth()->user()->publishChannels()->latest()->get();
        return view('channels.index', compact('channels'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $type = $request->input('type');

        if ($type === 'telegram' && !$user->canPublishTelegram()) {
            return redirect()->route('billing.index')
                ->with('error', 'Подключение Telegram доступно начиная с тарифа «Редакция».');
        }

        if ($type === 'webhook' && !$user->canPublishWebsite()) {
            return redirect()->route('billing.index')
                ->with('error', 'Интеграция с сайтами доступна на тарифе «Медиахолдинг».');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:telegram,webhook',
            'tg_bot_token' => 'required_if:type,telegram|nullable|string|max:255',
            'tg_chat_id' => 'required_if:type,telegram|nullable|string|max:100',
            'webhook_url' => 'required_if:type,webhook|nullable|url|max:500',
            'auth_type' => 'nullable|in:none,bearer,basic,header',
            'auth_login' => 'nullable|string|max:255',
            'auth_secret' => 'nullable|string|max:500',
            'fields' => 'nullable|array',
        ]);

        // Формируем чистый массив кастомных полей для сайта
        $mapping = [];
        if ($type === 'webhook' && !empty($validated['fields'])) {
            foreach ($validated['fields'] as $row) {
                if (!empty(trim($row['name'] ?? ''))) {
                    $mapping[] = [
                        'name' => trim($row['name']),
                        'source' => $row['source'] ?? 'title',
                        'static' => $row['static'] ?? '',
                    ];
                }
            }
        }

        $user->publishChannels()->create([
            'name' => $validated['name'],
            'type' => $type,
            'tg_bot_token' => $validated['tg_bot_token'] ?? null,
            'tg_chat_id' => $validated['tg_chat_id'] ?? null,
            'webhook_url' => $validated['webhook_url'] ?? null,
            'auth_type' => $validated['auth_type'] ?? 'none',
            'auth_login' => $validated['auth_login'] ?? null,
            'auth_secret' => $validated['auth_secret'] ?? null,
            'field_mapping' => $mapping,
        ]);

        return redirect()->route('channels.index')->with('success', 'Площадка для публикации добавлена!');
    }

        public function update(Request $request, PublishChannel $channel)
    {
        abort_if($channel->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tg_bot_token' => 'nullable|string|max:500',
            'tg_chat_id' => 'required_if:type,telegram|nullable|string|max:100',
            'webhook_url' => 'required_if:type,webhook|nullable|url|max:500',
            'auth_type' => 'nullable|in:none,bearer,basic,header',
            'auth_login' => 'nullable|string|max:255',
            'auth_secret' => 'nullable|string|max:500',
            'fields' => 'nullable|array',
        ]);

        $data = [
            'name' => $validated['name'],
        ];

        if ($channel->type === 'telegram') {
            $data['tg_chat_id'] = $validated['tg_chat_id'];
            // Обновляем токен только если ввели новый
            if (!empty(trim((string) ($validated['tg_bot_token'] ?? '')))) {
                $data['tg_bot_token'] = trim($validated['tg_bot_token']);
            }
        } else {
            $data['webhook_url'] = $validated['webhook_url'];
            $data['auth_type'] = $validated['auth_type'] ?? 'none';
            $data['auth_login'] = $validated['auth_login'] ?? null;

            if (!empty(trim((string) ($validated['auth_secret'] ?? '')))) {
                $data['auth_secret'] = trim($validated['auth_secret']);
            }

            $mapping = [];
            if (!empty($validated['fields'])) {
                foreach ($validated['fields'] as $row) {
                    if (!empty(trim($row['name'] ?? ''))) {
                        $mapping[] = [
                            'name' => trim($row['name']),
                            'source' => $row['source'] ?? 'title',
                            'static' => $row['static'] ?? '',
                        ];
                    }
                }
            }
            $data['field_mapping'] = $mapping;
        }

        $channel->update($data);

        return redirect()->route('channels.index')->with('success', 'Настройки площадки обновлены!');
    }


    public function destroy(PublishChannel $channel)
    {
        abort_if($channel->user_id !== auth()->id(), 403);
        $channel->delete();

        return redirect()->route('channels.index')->with('success', 'Площадка удалена.');
    }

    /**
     * Отправка конкретной статьи на выбранную площадку по клику из ленты
     */
    public function publishArticle(Request $request, Article $article, PublisherService $publisher)
    {
        abort_if($article->user_id !== auth()->id(), 403);

        $channel = PublishChannel::where('id', $request->input('channel_id'))
            ->where('user_id', auth()->id())
            ->firstOrFail();

        try {
            $publisher->publish($article, $channel);

            $logs = $article->published_logs ?? [];
            $logs[] = [
                'channel' => $channel->name,
                'type' => $channel->type,
                'at' => now()->format('d.m.Y H:i'),
            ];
            $article->update(['published_logs' => $logs]);

            return back()->with('success', "Новость успешно опубликована на площадке «{$channel->name}»!");
        } catch (Exception $e) {
            return back()->with('error', 'Ошибка публикации: ' . mb_substr($e->getMessage(), 0, 250));
        }
    }
}
