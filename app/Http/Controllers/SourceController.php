<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index()
    {
        $sources = auth()->user()->sources()->with('prompt')->latest()->get();
        $prompts = auth()->user()->prompts()->get();
        return view('sources.index', compact('sources', 'prompts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:rss,web,telegram',
            'url' => 'required|string|max:500',
            'prompt_id' => 'nullable|exists:prompts,id',
        ]);

        $url = trim($validated['url']);

        // Для сайтов и RSS автоматически подставляем https://, если пользователь ввел просто домен
        if (in_array($validated['type'], ['web', 'rss']) && !preg_match('#^https?://#i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        $validated['url'] = $url;

        auth()->user()->sources()->create($validated);

        return redirect()->route('sources.index')->with('success', 'Источник добавлен!');
    }


    public function destroy(Source $source)
    {
        abort_if($source->user_id !== auth()->id(), 403);
        $source->delete();

        return redirect()->route('sources.index')->with('success', 'Источник удален.');
    }

    public function parseNow()
    {
        if (!auth()->user()->hasActiveSubscription()) {
            return redirect()->route('billing.index')
                ->with('error', 'Парсинг недоступен: оплатите тариф или пополните баланс токенов.');
        }

        \Illuminate\Support\Facades\Artisan::call('sources:parse');

        return redirect()->route('dashboard')
            ->with('success', 'Ручной парсинг запущен! Новые статьи появятся в ленте через 10–15 секунд.');
    }
}
