@extends('layouts.app')

@section('title', 'Панель управления (Live)')

@section('content')
<div x-data="{
    stats: @js($stats),
    loading: false,
    async refresh() {
        this.loading = true;
        try {
            const res = await fetch('{{ route('admin.stats') }}');
            if (res.ok) this.stats = await res.json();
        } finally {
            this.loading = false;
        }
    }
}" x-init="setInterval(() => refresh(), 10000)" class="space-y-6">

    <!-- Индикатор обновления в реальном времени -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="relative flex h-2.5 w-2.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-600"></span>
            </span>
            <span class="text-sm font-semibold text-slate-800">Мониторинг платформы в реальном времени</span>
            <span class="text-xs text-slate-400">Обновлено в <span x-text="stats.updated_at"></span></span>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" x-on:click="refresh()" class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-lg transition-colors">
                <span x-text="loading ? 'Обновление...' : 'Обновить сейчас'"></span>
            </button>
            <a href="{{ route('admin.users') }}" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
                Управление пользователями →
            </a>
        </div>
    </div>

    <!-- Главные метрики (4 карточки) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Выручка за месяц</div>
            <div class="text-2xl font-bold text-slate-900 mt-1" x-text="Number(stats.revenue_month).toLocaleString('ru-RU') + ' ₽'"></div>
            <div class="mt-2 text-xs text-slate-500">
                Сегодня: <strong class="text-emerald-700" x-text="Number(stats.revenue_today).toLocaleString('ru-RU') + ' ₽'"></strong>
                • Всего: <span x-text="Number(stats.revenue_total).toLocaleString('ru-RU') + ' ₽'"></span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Активные подписки</div>
            <div class="text-2xl font-bold text-emerald-700 mt-1" x-text="stats.active_subs"></div>
            <div class="mt-2 text-xs text-slate-500">
                Всего пользователей: <strong class="text-slate-800" x-text="stats.total_users"></strong>
                (без оплаты: <span x-text="stats.unpaid_users"></span>)
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Остаток токенов у клиентов</div>
            <div class="text-2xl font-bold text-slate-900 mt-1" x-text="Number(stats.tokens_remaining).toLocaleString('ru-RU')"></div>
            <div class="mt-2 text-xs text-slate-500">
                Израсходовано на рерайт: <strong class="text-slate-800" x-text="Number(stats.tokens_spent).toLocaleString('ru-RU')"></strong>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Обработано новостей</div>
            <div class="text-2xl font-bold text-blue-600 mt-1" x-text="stats.articles_rewritten"></div>
            <div class="mt-2 text-xs text-slate-500">
                Собрано всего: <span x-text="stats.articles_total"></span> • Источников: <span x-text="stats.sources_total"></span>
            </div>
        </div>
    </div>

    <!-- Две колонки: Последние оплаты и Новые регистрации -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">Последние оплаты и выдачи</h3>
                <span class="text-xs text-slate-400">Live</span>
            </div>
            <div class="divide-y divide-slate-100">
                <template x-for="p in stats.recent_payments" :key="p.id">
                    <div class="px-5 py-3.5 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-medium text-slate-800" x-text="p.user_name"></div>
                            <div class="text-xs text-slate-400" x-text="p.user_email + ' • ' + p.time"></div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-slate-900" x-text="p.amount + ' ₽'"></div>
                            <div class="text-xs text-blue-600" x-text="p.plan_code + ' (' + p.months + ' мес.)'"></div>
                        </div>
                    </div>
                </template>
                <div x-show="stats.recent_payments.length === 0" class="p-6 text-center text-xs text-slate-400">
                    Оплат пока нет
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">Новые пользователи</h3>
                <a href="{{ route('admin.users') }}" class="text-xs text-blue-600 hover:underline">Все →</a>
            </div>
            <div class="divide-y divide-slate-100">
                <template x-for="u in stats.recent_users" :key="u.id">
                    <div class="px-5 py-3.5 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-medium text-slate-800" x-text="u.name"></div>
                            <div class="text-xs text-slate-400" x-text="u.email + ' • ' + u.time"></div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                              :class="u.is_active_sub ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'"
                              x-text="u.plan"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
