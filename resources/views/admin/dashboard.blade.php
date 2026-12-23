<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Монитор показателей — {{ config('app.name', 'ЛентаАИ') }}</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Manrope', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="antialiased bg-[#0B1120] text-slate-100 min-h-screen flex flex-col justify-between p-6 lg:p-8 select-none">

    <div x-data="{
        stats: @js($stats),
        clock: '',
        dateStr: '',
        updateClock() {
            const now = new Date();
            this.clock = now.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            this.dateStr = now.toLocaleDateString('ru-RU', { weekday: 'long', day: 'numeric', month: 'long' });
        },
        async refreshStats() {
            try {
                const res = await fetch('{{ route('admin.stats') }}');
                if (res.ok) this.stats = await res.json();
            } catch (e) {}
        }
    }" x-init="
        updateClock();
        setInterval(() => updateClock(), 1000);
        setInterval(() => refreshStats(), 5000);
    " class="max-w-[1800px] w-full mx-auto flex-1 flex flex-col justify-between gap-6">

        <!-- Верхняя панель ТВ-монитора -->
        <header class="flex flex-wrap items-center justify-between gap-4 bg-slate-900/90 border border-slate-800 rounded-2xl px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center text-white font-extrabold text-base shadow-lg shadow-blue-600/20">
                    ИТ
                </div>
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-xl font-bold tracking-tight text-white">{{ config('app.name', 'ЛентаАИ') }} — Операционный монитор</h1>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            LIVE
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">ООО «ИНГТЕХ» • Автообновление каждые 5 секунд</p>
                </div>
            </div>

            <!-- Живые часы и кнопки навигации -->
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <div class="text-2xl lg:text-3xl font-extrabold tracking-tight text-white tabular-nums" x-text="clock"></div>
                    <div class="text-xs text-slate-400 capitalize" x-text="dateStr"></div>
                </div>

                <div class="flex items-center gap-2 border-l border-slate-800 pl-6">
                    <a href="{{ route('admin.users') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded-xl transition-colors">
                        Пользователи и тарифы
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-medium rounded-xl transition-colors">
                        В кабинет
                    </a>
                </div>
            </div>
        </header>

        <!-- 4 крупных KPI-блока (читаются с расстояния) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- Выручка за месяц -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-400">Выручка за месяц</span>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 text-xs font-bold">
                        Сегодня: +<span x-text="Number(stats.revenue_today).toLocaleString('ru-RU')"></span> ₽
                    </span>
                </div>
                <div class="my-4 text-4xl lg:text-5xl font-extrabold tracking-tight text-white tabular-nums"
                     x-text="Number(stats.revenue_month).toLocaleString('ru-RU') + ' ₽'"></div>
                <div class="text-xs text-slate-500">
                    Общий оборот за всё время: <span class="text-slate-300 font-semibold" x-text="Number(stats.revenue_total).toLocaleString('ru-RU') + ' ₽'"></span>
                </div>
            </div>

            <!-- Активные подписки -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-400">Активные подписки</span>
                    <span class="px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-bold">
                        Конверсия <span x-text="stats.conversion_rate + '%'"></span>
                    </span>
                </div>
                <div class="my-4 flex items-baseline gap-3">
                    <span class="text-4xl lg:text-5xl font-extrabold tracking-tight text-emerald-400 tabular-nums" x-text="stats.active_subs"></span>
                    <span class="text-lg text-slate-500 font-medium">/ <span x-text="stats.total_users"></span> польз.</span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                    <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" :style="'width: ' + stats.conversion_rate + '%'"></div>
                </div>
            </div>

            <!-- Баланс и расход токенов -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-400">Токенов на балансах</span>
                    <span class="text-xs text-slate-500">Обязательства</span>
                </div>
                <div class="my-4 text-4xl lg:text-5xl font-extrabold tracking-tight text-white tabular-nums"
                     x-text="Number(stats.tokens_remaining).toLocaleString('ru-RU')"></div>
                <div class="text-xs text-slate-500">
                    Всего израсходовано клиентами: <span class="text-slate-300 font-semibold" x-text="Number(stats.tokens_spent).toLocaleString('ru-RU')"></span>
                </div>
            </div>

            <!-- Обработано новостей -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-400">Готовых рерайтов</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 text-xs font-semibold">
                        Источников: <span x-text="stats.sources_total"></span>
                    </span>
                </div>
                <div class="my-4 text-4xl lg:text-5xl font-extrabold tracking-tight text-blue-400 tabular-nums"
                     x-text="Number(stats.articles_rewritten).toLocaleString('ru-RU')"></div>
                <div class="text-xs text-slate-500">
                    Всего собрано новостей в ленту: <span class="text-slate-300 font-semibold" x-text="Number(stats.articles_total).toLocaleString('ru-RU')"></span>
                </div>
            </div>
        </div>

        <!-- Нижняя часть: График выручки за 7 дней + Живая лента оплат и регистраций -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 flex-1">
            
            <!-- График поступлений за 7 дней (5 колонок) -->
            <div class="lg:col-span-5 bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-base font-bold text-white">Динамика оплат за 7 дней</h2>
                        <p class="text-xs text-slate-400">Ежедневные поступления по тарифам</p>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-3 items-end h-56 pt-6 px-2">
                    <template x-for="bar in stats.chart_7d" :key="bar.day">
                        <div class="flex flex-col items-center h-full justify-end group">
                            <div class="text-[11px] font-bold text-slate-300 mb-2 tabular-nums"
                                 x-text="bar.amount > 0 ? bar.amount + ' ₽' : '0'"></div>
                            <div class="w-full rounded-t-xl transition-all duration-500"
                                 :class="bar.amount > 0 ? 'bg-blue-500' : 'bg-slate-800'"
                                 :style="'height: ' + bar.percent + '%'"></div>
                            <div class="text-xs text-slate-400 mt-3 font-medium" x-text="bar.day"></div>
                        </div>
                    </template>
                </div>
            </div>

                        <!-- Последние оплаты (4 колонки) -->
            <div class="lg:col-span-4 bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-white">Последние оплаты</h2>
                    <span class="text-xs text-slate-400">В реальном времени</span>
                </div>

                <div class="space-y-3 flex-1">
                    <template x-for="p in stats.recent_payments" :key="p.id">
                        <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-800/60 border border-slate-800">
                            <div>
                                <div class="text-sm font-semibold text-white" x-text="p.user_name"></div>
                                <div class="text-xs text-slate-400 mt-0.5" x-text="p.plan_code + ' • ' + p.months + ' мес. (' + p.time + ')'"></div>
                            </div>
                            <div class="text-base font-extrabold text-emerald-400 tabular-nums" x-text="'+' + p.amount + ' ₽'"></div>
                        </div>
                    </template>

                    <div x-show="stats.recent_payments.length === 0" class="h-full flex items-center justify-center text-sm text-slate-500 py-8">
                        Ожидаем первые оплаты...
                    </div>
                </div>
            </div>

            <!-- Новые регистрации (3 колонки) -->
            <div class="lg:col-span-3 bg-slate-900/90 border border-slate-800 rounded-2xl p-6 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-white">Новые клиенты</h2>
                </div>

                <div class="space-y-3 flex-1">
                    <template x-for="u in stats.recent_users" :key="u.id">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/60 border border-slate-800">
                            <div class="min-w-0 pr-2">
                                <div class="text-sm font-semibold text-white truncate" x-text="u.name"></div>
                                <div class="text-[11px] text-slate-400 truncate" x-text="u.time"></div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold flex-shrink-0"
                                  :class="u.is_active_sub ? 'bg-emerald-500/10 text-emerald-400' : 'bg-slate-700 text-slate-400'"
                                  x-text="u.plan"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Нижняя строка состояния -->
        <footer class="flex items-center justify-between text-xs text-slate-500 px-1">
            <span>Синхронизация: <strong class="text-slate-300" x-text="stats.updated_at"></strong></span>
            <span>Нажмите F11 на клавиатуре для полноэкранного режима ТВ</span>
        </footer>
    </div>
</body>
</html>

