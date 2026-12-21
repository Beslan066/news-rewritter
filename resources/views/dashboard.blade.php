@extends('layouts.app')

@section('title', 'Лента готовых новостей')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
    <div>
        <h2 class="text-sm font-semibold text-slate-800">Мониторинг источников</h2>
        <p class="text-xs text-slate-500">Автоматическая проверка каждые 2 минуты или запуск вручную по кнопке.</p>
    </div>
    <form action="{{ route('sources.parse-now') }}" method="POST">
        @csrf
        <button type="submit" 
                @if(!auth()->user()->hasActiveSubscription()) disabled @endif
                class="inline-flex items-center px-4 py-2.5 text-xs font-semibold rounded-lg transition-colors shadow-sm {{ auth()->user()->hasActiveSubscription() ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Запустить парсинг сейчас
        </button>
    </form>
</div>

<div class="space-y-4">
    @forelse($articles as $article)
        <div x-data="{ showOriginal: false, copied: false }" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 transition-all hover:border-slate-300">
            <!-- Шапка карточки -->
            <div class="flex items-center justify-between text-xs text-slate-500 mb-3">
                <div class="flex items-center space-x-2">
                    <span class="font-semibold text-indigo-600">{{ $article->source->name ?? 'Источник' }}</span>
                    <span>•</span>
                    <span>{{ $article->created_at->diffForHumans() }}</span>
                    <span>•</span>
                    <span class="text-slate-400">Токенов: {{ $article->tokens_used }}</span>
                </div>
                
                <div class="flex items-center space-x-3">
                    <a href="{{ $article->original_url }}" target="_blank" class="hover:text-indigo-600 transition-colors">Оригинал ↗</a>
                    <button @click="showOriginal = !showOriginal" class="text-slate-600 hover:text-slate-900 font-medium">
                        <span x-text="showOriginal ? 'Скрыть исходник' : 'Сравнить с исходником'"></span>
                    </button>
                </div>
            </div>

            <!-- Готовый текст рерайта -->
            @if($article->status === 'completed')
                <div class="text-slate-800 text-sm leading-relaxed whitespace-pre-line mb-4" id="article-text-{{ $article->id }}">{{ $article->rewritten_text }}</div>
            @elseif($article->status === 'pending')
                <div class="text-sm text-amber-600 bg-amber-50 px-3 py-2 rounded-lg inline-block mb-4">Нейросеть переписывает текст...</div>
            @else
                <div class="text-sm text-red-600 bg-red-50 px-3 py-2 rounded-lg inline-block mb-4">Ошибка генерации</div>
            @endif

            <!-- Блок сравнения с оригиналом (скрыт по умолчанию) -->
            <div x-show="showOriginal" x-cloak class="mb-4 p-4 bg-slate-50 rounded-lg border border-slate-200/80 text-xs text-slate-600">
                <div class="font-semibold text-slate-700 mb-1">{{ $article->original_title }}</div>
                <div class="whitespace-pre-line">{{ $article->original_text }}</div>
            </div>

            <!-- Кнопки действий -->
            @if($article->status === 'completed')
                <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                    <button @click="navigator.clipboard.writeText(document.getElementById('article-text-{{ $article->id }}').innerText); copied = true; setTimeout(() => copied = false, 2000)"
                            class="inline-flex items-center px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors"
                            :class="copied ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-900 text-white hover:bg-slate-800'">
                        <span x-text="copied ? '✓ Скопировано' : 'Копировать пост'"></span>
                    </button>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 border-dashed p-12 text-center">
            <h3 class="text-sm font-semibold text-slate-800 mb-1">Лента пока пуста</h3>
            <p class="text-sm text-slate-500 mb-4">Добавьте источники новостей и запустите парсер, чтобы здесь появились готовые рерайты.</p>
            <a href="{{ route('sources.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                Перейти к источникам
            </a>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection
