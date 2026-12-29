<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="0417be147f4f28cf" />
    <title>@yield('title', 'ЛентаИИ — автоматический мониторинг и ИИ-редактура новостей для СМИ')</title>

    <!-- SEO мета-теги -->
    <meta name="description" content="@yield('description', 'ЛентаИИ — российский сервис автоматического сбора новостей из сайтов, RSS-лент и Telegram-каналов с выборочной ИИ-редактурой и публикацией в Telegram, WordPress, Drupal и 1С-Битрикс.')">
    <meta name="keywords" content="@yield('keywords', 'ЛентаИИ, LentaAI, мониторинг новостей для СМИ, ИИ редактура новостей, парсер новостей, автопостинг в телеграм, публикация на WordPress Drupal Битрикс')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- OpenGraph -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="ЛентаИИ">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="@yield('title', 'ЛентаИИ — автоматический мониторинг и ИИ-редактура новостей')">
    <meta property="og:description" content="@yield('description', 'Бесплатный сбор новостей из открытых источников, выборочный рерайт по клику и публикация в Telegram или на ваш сайт.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ asset('images/og-cover.png') }}">

    @stack('schema')

    <!-- Шрифт Manrope -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Manrope', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>

<body class="antialiased bg-[#F8F9FA] text-slate-800 selection:bg-blue-100 selection:text-blue-900 flex flex-col min-h-screen">

    <!-- Шапка -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                <span class="font-bold text-xl tracking-tight text-slate-900">Лента<span class="text-blue-700">ИИ</span></span>
            </a>

            <nav aria-label="Основная навигация" class="hidden md:flex items-center space-x-7 text-base font-medium text-slate-600">
                <a href="{{ route('home') }}#features" class="hover:text-blue-700 transition-colors">Возможности</a>
                <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'text-blue-700 font-semibold' : 'hover:text-blue-700' }} transition-colors">Тарифы</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-blue-700 font-semibold' : 'hover:text-blue-700' }} transition-colors">О нас</a>
                <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'text-blue-700 font-semibold' : 'hover:text-blue-700' }} transition-colors">Новости</a>
                <a href="{{ route('contacts') }}" class="{{ request()->routeIs('contacts') ? 'text-blue-700 font-semibold' : 'hover:text-blue-700' }} transition-colors">Контакты</a>
            </nav>

            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-base font-medium rounded-xl transition-colors shadow-sm">
                        Рабочий кабинет
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-base font-medium text-slate-600 hover:text-slate-900 px-3 py-2 transition-colors">
                        Войти
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-base font-medium rounded-xl transition-colors shadow-sm">
                        Начать работу
                    </a>
                @endauth
            </div>
        </div>
                <!-- Стильные мобильные вкладки (pills) внизу хедера -->
        <nav aria-label="Мобильная навигация" class="md:hidden border-t border-slate-200/60 bg-[#F8F9FA]/95 py-2.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            <div class="max-w-6xl mx-auto px-4 flex items-center gap-2 whitespace-nowrap">
                <a href="{{ route('home') }}#features"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('home') ? 'bg-white text-slate-900 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}">
                    Возможности
                </a>

                <a href="{{ route('pricing') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('pricing') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}">
                    Тарифы
                </a>

                <a href="{{ route('about') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('about') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}">
                    О нас
                </a>

                <a href="{{ route('news.index') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('news.*') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}">
                    Новости
                </a>

                <a href="{{ route('contacts') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('contacts') ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}">
                    Контакты
                </a>
            </div>
        </nav>

    </header>

    <!-- Основной контент -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Двухуровневый подвал -->
    <footer id="legal" class="bg-[#F8F9FA] border-t border-slate-200 text-sm text-slate-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-6 space-y-2.5">
                <div class="font-bold text-xl text-slate-900">Лента<span class="text-blue-700">ИИ</span></div>
                <p class="leading-relaxed max-w-md">
                    Программный комплекс ООО «ИНГТЕХ» для мониторинга открытых источников, редакционной обработки и публикации новостей.
                </p>
                <p class="text-xs text-slate-400 pt-1">
                    ИНН 0600025663 • КПП 060001001 • ОГРН 1260600002860<br>
                    Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7
                </p>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <div class="font-semibold text-slate-900">Разделы</div>
                <ul class="space-y-2">
                    <li><a href="{{ route('about') }}" class="hover:text-blue-700 transition-colors">О платформе</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-blue-700 transition-colors">Новости и обновления</a></li>
                    <li><a href="{{ route('contacts') }}" class="hover:text-blue-700 transition-colors">Контакты и поддержка</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-blue-700 transition-colors">Тарифные планы</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <div class="font-semibold text-slate-900">Документы</div>
                <ul class="space-y-2">
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-blue-700 transition-colors">Публичная оферта</a></li>
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-blue-700 transition-colors">Политика ПДн (152-ФЗ)</a></li>
                    <li><a href="{{ route('legal.requisites') }}" class="hover:text-blue-700 transition-colors">Реквизиты ООО «ИНГТЕХ»</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-200/80 py-5">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-slate-400">
                <span>© {{ date('Y') }} ООО «ИНГТЕХ». Все права защищены.</span>
                <span>Серверы и базы данных размещены на территории РФ</span>
            </div>
        </div>
    </footer>

    <!-- Уведомление Cookie -->
    <div x-data="{ showCookie: !localStorage.getItem('it_cookie_accepted') }"
         x-show="showCookie"
         x-cloak
         class="fixed bottom-4 left-4 right-4 md:left-auto md:right-6 md:max-w-md bg-white border border-slate-200 shadow-xl rounded-2xl p-4 z-50">
        <div class="text-sm text-slate-600 leading-relaxed">
            Сайт использует технические файлы cookie для работы авторизации и защиты сессии. Продолжая работу, вы соглашаетесь с
            <a href="{{ route('legal.privacy') }}" class="text-blue-700 font-medium underline underline-offset-2">Политикой обработки ПДн</a>.
        </div>
        <div class="mt-3 flex justify-end">
            <button x-on:click="localStorage.setItem('it_cookie_accepted', '1'); showCookie = false"
                    class="px-4 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold rounded-xl transition-colors">
                Принять
            </button>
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
