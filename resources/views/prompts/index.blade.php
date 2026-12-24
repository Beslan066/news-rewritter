@extends('layouts.app')

@section('title', 'Стили и промпты')

@section('content')
<div class="space-y-6">

    <!-- Форма создания нового стиля -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-bold text-slate-800 mb-4">Создать новый стиль обработки</h2>

        <form action="{{ route('prompts.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Название стиля</label>
                    <input type="text" name="name" required placeholder="Например: Короткий пост для Telegram"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Модель нейросети</label>
                    <select name="model" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="claude-haiku-5-5">Claude Haiku 5.5 (Быстрая и экономичная)</option>
                        <option value="claude-sonnet-5-6">Claude Sonnet 5.6 (Глубокая художественная редактура)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Инструкция (Промпт)</label>
                <textarea name="system_prompt" rows="4" required placeholder="Опишите тон, структуру, длину текста и правила подачи..."
                          class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600"></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                    Сохранить стиль
                </button>
            </div>
        </form>
    </div>

    <!-- Список созданных стилей -->
    <div class="space-y-4">
        @forelse($prompts as $prompt)
            <div x-data="{ editing: false }" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h3 class="font-bold text-slate-900">{{ $prompt->name }}</h3>
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded bg-blue-50 text-blue-700">
                                {{ $prompt->model }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 mt-2 whitespace-pre-line leading-relaxed">{{ $prompt->system_prompt }}</p>
                    </div>

                    <div class="flex items-center gap-3 text-xs flex-shrink-0">
                        <button type="button" x-on:click="editing = !editing"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium transition-colors">
                            <span x-text="editing ? 'Закрыть' : 'Редактировать'"></span>
                        </button>

                        <form action="{{ route('prompts.destroy', $prompt) }}" method="POST" onsubmit="return confirm('Удалить этот стиль?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 font-medium px-2 py-1.5 transition-colors">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Выдвижная форма редактирования промпта -->
                <form x-show="editing" x-cloak action="{{ route('prompts.update', $prompt) }}" method="POST"
                      class="mt-4 pt-4 border-t border-slate-100 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-medium text-slate-500 mb-1">Название стиля</label>
                            <input type="text" name="name" value="{{ $prompt->name }}" required
                                   class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-slate-500 mb-1">Модель нейросети</label>
                            <select name="model" class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                                <option value="claude-haiku-5-5" {{ $prompt->model === 'claude-haiku-5-5' ? 'selected' : '' }}>Claude Haiku 5.5 (Быстрая и экономичная)</option>
                                <option value="claude-sonnet-5-6" {{ $prompt->model === 'claude-sonnet-5-6' ? 'selected' : '' }}>Claude Sonnet 5.6 (Глубокая художественная редактура)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Инструкция (Промпт)</label>
                        <textarea name="system_prompt" rows="4" required
                                  class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">{{ $prompt->system_prompt }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" x-on:click="editing = false" class="px-3 py-1.5 text-xs text-slate-500 hover:text-slate-800">Отмена</button>
                        <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 border-dashed p-10 text-center text-sm text-slate-500">
                У вас пока нет созданных стилей.
            </div>
        @endforelse
    </div>
</div>
@endsection
