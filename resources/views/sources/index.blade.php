@extends('layouts.app')

@section('title', 'Источники новостей')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Форма добавления источника -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-semibold text-slate-800 mb-4">Добавить источник</h2>
            
            <form action="{{ route('sources.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Название</label>
                    <input type="text" name="name" required placeholder="Например: Лента.ру Наука"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Тип источника</label>
                    <select name="type" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="rss">RSS-лента (Рекомендуется)</option>
                        <option value="telegram">Telegram-канал</option>
                        <option value="web">Веб-страница</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Ссылка (URL или @username)</label>
                    <input type="text" name="url" required placeholder="https://lenta.ru"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Стиль рерайта</label>
                    <select name="prompt_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Стандартный новостной стиль</option>
                        @foreach($prompts as $prompt)
                            <option value="{{ $prompt->id }}">{{ $prompt->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm py-2.5 px-4 rounded-lg transition-colors shadow-sm">
                    Подключить источник
                </button>
            </form>
        </div>
    </div>

    <!-- Таблица подключенных источников -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Источник</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Стиль</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Статус</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Действия</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200 text-sm">
                    @forelse($sources as $source)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $source->name }}</div>
                                <div class="text-xs text-slate-400 truncate max-w-xs">{{ $source->url }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 text-slate-700">
                                    {{ $source->prompt->name ?? 'Базовый' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 mr-1.5 bg-emerald-500 rounded-full"></span>
                                    Активен
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('sources.destroy', $source) }}" method="POST" onsubmit="return confirm('Удалить источник?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-slate-400 hover:text-red-600 transition-colors">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                                Источники пока не добавлены. Добавьте первую RSS-ленту слева.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
