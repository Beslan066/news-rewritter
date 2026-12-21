@extends('layouts.app')

@section('title', 'Стили и промпты')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Форма создания стиля (Левая колонка) -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-semibold text-slate-800 mb-4">Новый стиль рерайта</h2>
            
            <form action="{{ route('prompts.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Название стиля</label>
                    <input type="text" name="name" required placeholder="Например: Художественный или Telegram-пост"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Модель нейросети</label>
                    <select name="model" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="claude-haiku-4-5-20251001">Claude Haiku (Быстрая и экономичная)</option>
                        <option value="claude-sonnet-4-5-20250929">Claude Sonnet (Сложный художественный стиль)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Инструкция (Промпт)</label>
                    <textarea name="system_prompt" rows="5" required 
                              placeholder="Опишите подачу: Напиши в художественном стиле, добавь интригу в первый абзац, используй живой язык..."
                              class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm py-2.5 px-4 rounded-lg transition-colors shadow-sm">
                    Сохранить стиль
                </button>
            </form>
        </div>
    </div>

    <!-- Список созданных стилей (Правая колонка) -->
    <div class="lg:col-span-2 space-y-4">
        @forelse($prompts as $prompt)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-3">
                            <h3 class="text-base font-semibold text-slate-800">{{ $prompt->name }}</h3>
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full {{ str_contains($prompt->model, 'haiku') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                {{ str_contains($prompt->model, 'haiku') ? 'Haiku' : 'Sonnet' }}
                            </span>
                        </div>
                        <form action="{{ route('prompts.destroy', $prompt) }}" method="POST" onsubmit="return confirm('Удалить этот стиль?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-slate-400 hover:text-red-600 transition-colors">Удалить</button>
                        </form>
                    </div>
                    <p class="text-sm text-slate-600 bg-slate-50 p-3.5 rounded-lg border border-slate-100 whitespace-pre-line">{{ $prompt->system_prompt }}</p>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 border-dashed p-12 text-center">
                <p class="text-sm text-slate-500">У вас пока нет ни одного стиля. Создайте первый стиль слева, чтобы привязать его к источникам новостей.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
