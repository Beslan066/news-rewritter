@extends('layouts.app')

@section('title', 'Источники новостей')

@section('content')
<div class="space-y-6">

    <!-- Форма добавления нового источника -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
       @php
            $usedSources = $sources->count();
            $maxSources = auth()->user()->maxSourcesLimit();
        @endphp
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-bold text-slate-800">Добавить новый источник</h2>
            @if($maxSources > 0)
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $usedSources >= $maxSources ? 'bg-red-50 text-red-800 border ' : 'bg-slate-100 text-slate-700' }}">
                    Использовано: {{ $usedSources }} из {{ $maxSources }}
                </span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-800 border ">
                    Добавлено: {{ $usedSources }} (требуется тариф)
                </span>
            @endif
        </div>



        <form action="{{ route('sources.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Название</label>
                <input type="text" name="name" required placeholder="Например: РБК или Сердало"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Тип</label>
                <select name="type" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="web">Веб-сайт</option>
                    <option value="rss">RSS-лента</option>
                    <option value="telegram">Telegram-канал</option>
                </select>
            </div>

            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Ссылка или @username</label>
                <input type="text" name="url" required placeholder="https://example.ru или @channel"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Стиль рерайта</label>
                <select name="prompt_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">По умолчанию</option>
                    @foreach($prompts as $prompt)
                        <option value="{{ $prompt->id }}">{{ $prompt->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-12 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                    Добавить источник
                </button>
            </div>
        </form>
    </div>

    <!-- Список подключенных источников -->
    <div class="space-y-3">
        @forelse($sources as $source)
            <div x-data="{ editing: false }" class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 {{ !$source->is_active ? 'opacity-70' : '' }}">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="font-bold text-slate-900">{{ $source->name }}</span>
                            <span class="px-2 py-0.5 text-[11px] font-medium rounded bg-slate-100 text-slate-600 uppercase">
                                {{ $source->type }}
                            </span>
                            @if($source->is_active)
                                <span class="px-2 py-0.5 text-[11px] font-medium rounded bg-emerald-50 text-emerald-700">Активен</span>
                            @else
                                <span class="px-2 py-0.5 text-[11px] font-medium rounded bg-red-50 text-red-700">На паузе</span>
                            @endif
                        </div>

                        <div class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-2">
                            <a href="{{ $source->url }}" target="_blank" class="hover:text-blue-600 truncate max-w-md">{{ $source->url }}</a>
                            <span>•</span>
                            <span>Стиль: <strong class="text-slate-700">{{ $source->prompt->name ?? 'По умолчанию' }}</strong></span>
                            @if($source->last_parsed_at)
                                <span>•</span>
                                <span>Проверен: {{ $source->last_parsed_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-xs">
                        <form action="{{ route('sources.toggle', $source) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-colors">
                                {{ $source->is_active ? 'Пауза' : 'Включить' }}
                            </button>
                        </form>

                        <button type="button" x-on:click="editing = !editing"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium transition-colors">
                            <span x-text="editing ? 'Закрыть' : 'Редактировать'"></span>
                        </button>

                        <form action="{{ route('sources.destroy', $source) }}" method="POST" onsubmit="return confirm('Удалить источник и все его новости?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 font-medium px-2 py-1.5 transition-colors">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Выдвижная форма редактирования источника -->
                <form x-show="editing" x-cloak action="{{ route('sources.update', $source) }}" method="POST"
                      class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    @csrf
                    @method('PATCH')
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Название</label>
                        <input type="text" name="name" value="{{ $source->name }}" required
                               class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Тип</label>
                        <select name="type" class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            <option value="web" {{ $source->type === 'web' ? 'selected' : '' }}>Веб-сайт</option>
                            <option value="rss" {{ $source->type === 'rss' ? 'selected' : '' }}>RSS-лента</option>
                            <option value="telegram" {{ $source->type === 'telegram' ? 'selected' : '' }}>Telegram-канал</option>
                        </select>
                    </div>

                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Ссылка или @username</label>
                        <input type="text" name="url" value="{{ $source->url }}" required
                               class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Стиль рерайта</label>
                        <select name="prompt_id" class="w-full rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                            <option value="">По умолчанию</option>
                            @foreach($prompts as $prompt)
                                <option value="{{ $prompt->id }}" {{ $source->prompt_id == $prompt->id ? 'selected' : '' }}>
                                    {{ $prompt->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-12 flex justify-end gap-2">
                        <button type="button" x-on:click="editing = false" class="px-3 py-1.5 text-xs text-slate-500 hover:text-slate-800">Отмена</button>
                        <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 border-dashed p-10 text-center text-sm text-slate-500">
                Вы еще не добавили ни одного источника.
            </div>
        @endforelse
    </div>
</div>
@endsection
