<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="0417be147f4f28cf" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'NewsFlow AI') }}</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-900" >
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        
        <!-- Боковое меню (Sidebar) -->
        <aside class="w-64 bg-white border-r border-slate-200 flex-shrink-0 hidden md:flex flex-col justify-between">
            <div>
                <div class="h-16 flex items-center px-6 border-b border-slate-100">
                    <span class="font-bold text-base tracking-tight text-slate-800 text-xl">Лента<span class="text-blue-700">ИИ</span></span>
                </div>

                <nav class="p-4 space-y-1">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        Лента новостей
                    </a>

                    <a href="{{ route('sources.index') }}" 
                       class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('sources.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('sources.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        Источники
                    </a>

                    <a href="{{ route('prompts.index') }}" 
                       class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('prompts.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('prompts.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Стили (Промпты)
                    </a>

                    <a href="{{ route('billing.index') }}" 
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('billing.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('billing.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            Тарифы и оплата
                    </a>
                    <a href="{{ route('channels.index') }}" 
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('channels.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('channels.*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            Публикации
                    </a>
                    <a href="{{ route('dashboard.contacts') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard.contacts*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.contacts*') ? 'text-blue-600' : 'text-slate-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>Контакты
                    </a>


                   

                </nav>
            </div>

            @php
                $user = auth()->user();
                $isSubActive = $user->hasActiveSubscription();
                // Считаем процент заполнения полоски относительно лимита тарифа (по умолчанию 200 000)
                $maxTokens = match($user->plan_name) {
                    'Медиахолдинг' => 2000000,
                    'Редакция' => 700000,
                    default => 200000,
                };
                $percent = $isSubActive ? min(100, max(5, round(($user->token_balance / $maxTokens) * 100))) : 0;
            @endphp

            <a href="{{ route('billing.index') }}" class="block p-4 m-4 bg-slate-50 hover:bg-slate-100/80 rounded-xl border border-slate-200/80 transition-colors">
                <div class="flex items-center justify-between text-xs font-medium mb-1">
                    <span class="text-slate-500">Баланс токенов</span>
                    @if($isSubActive)
                        <span class="text-emerald-600 font-semibold">Активен</span>
                    @else
                        <span class="text-red-600 font-semibold">Не оплачен</span>
                    @endif
                </div>

                <div class="text-lg font-bold text-slate-800">
                    {{ number_format($user->token_balance ?? 0, 0, '.', ' ') }}
                </div>

                <div class="w-full bg-slate-200 rounded-full h-1.5 mt-2 overflow-hidden">
                    <div class="{{ $isSubActive ? 'bg-blue-700' : 'bg-slate-300' }} h-1.5 rounded-full transition-all duration-300" style="width: {{ $percent }}%"></div>
                </div>

                <div class="mt-2.5 flex items-center justify-between text-[11px] text-slate-500">
                    @if($isSubActive)
                        <span>Тариф: <strong class="text-slate-700">{{ $user->plan_name }}</strong></span>
                        <span>до {{ $user->subscription_ends_at->format('d.m') }}</span>
                    @else
                        <span class="text-blue-700 font-medium">Пополнить баланс →</span>
                    @endif
                </div>
            </a>
        </aside>

        <!-- Основная рабочая область -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 sticky top-0 z-10">
                <h1 class="text-lg font-semibold text-slate-800">
                    @yield('title', 'Рабочий стол')
                </h1>

                <div class="flex items-center space-x-4">
                    <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-slate-500 hover:text-red-600 transition-colors">
                            Выйти
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6 max-w-6xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif


                @if(!auth()->user()->hasActiveSubscription())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border-none  flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <div>
                                <h3 class="text-sm font-semibold text-red-700">Сервис приостановлен — требуется оплата</h3>
                                <p class="text-xs text-red-700 mt-0.5">Автоматический парсинг и генерация новостей отключены. Выберите тарифный план, чтобы запустить работу.</p>
                            </div>
                        </div>
                        <a href="{{ route('billing.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition-colors whitespace-nowrap shadow-sm">
                            Выбрать тариф →
                        </a>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

                <!-- Блок Поддержки -->
                <div class="bg-emerald-50/70 rounded-xl border border-emerald-200/80 shadow-sm p-5 mt-4">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-start sm:items-center gap-3.5">
                            <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900">Поддержка</span>
                                    <span class="px-2 py-0.5 text-[11px] font-medium rounded bg-emerald-100 text-emerald-800">
                                        На связи
                                    </span>
                                </div>

                                <p class="text-xs text-slate-600 mt-1">
                                    Если у вас возникли вопросы, напишите нам на почту
                                    <a href="mailto:support@lentaai.ru" class="font-semibold text-emerald-700 hover:text-emerald-800 underline underline-offset-2">
                                        support@lentaai.ru
                                    </a>
                                    — мы ответим как можно скорее.
                                </p>
                            </div>
                        </div>

                        <a href="mailto:support@lentaai.ru"
                        class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition-colors shadow-xs">
                            Написать на email
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=115272011', 'ym');

        ym(115272011, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/115272011" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
</body>
</html>
