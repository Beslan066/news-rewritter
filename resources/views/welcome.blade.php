<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="0417be147f4f28cf" />
    <title>{{ config('app.name', 'ЛентаАИ') }} — автоматический мониторинг и ИИ-редактура новостей для СМИ</title>
    
    <!-- SEO мета-теги -->
    <meta name="description" content="ЛентаАИ — сервис автоматического сбора новостей из сайтов, RSS-лент и Telegram-каналов с ИИ-редактурой под стиль вашего СМИ. Экономьте до 4 часов работы редакции ежедневно.">
    <meta name="keywords" content="ЛентаАИ, мониторинг новостей для СМИ, ИИ редактура новостей, парсер новостей, автоматизация редакции, рерайт новостей ИИ, контент для телеграм каналов">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- OpenGraph для соцсетей и мессенджеров (Telegram, VK, WhatsApp) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name', 'ЛентаАИ') }}">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="{{ config('app.name', 'ЛентаАИ') }} — ИИ-мониторинг и редактура новостей для СМИ">
    <meta property="og:description" content="Автоматический сбор публикаций из открытых источников и подготовка заметок по вашим редакционным правилам с помощью ИИ.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/og-cover.png') }}">

    <!-- Микроразметка Schema.org для поисковых систем -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "SoftwareApplication",
        "name": "{{ config('app.name', 'ЛентаАИ') }}",
        "alternateName": "LentaAI",
        "url": "{{ url('/') }}",
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web",
        "description": "Сервис для мониторинга новостных источников и автоматизированной ИИ-подготовки текстов для СМИ и медиа.",
        "offers": {
            "@@type": "AggregateOffer",
            "lowPrice": "990",
            "highPrice": "5990",
            "priceCurrency": "RUB"
        },
        "provider": {
            "@@type": "Organization",
            "name": "ООО «ИНГТЕХ»",
            "address": "Республика Ингушетия, Назрановский район, с.п. Экажево"
        }
    }
    </script>

    <!-- Шрифт Manrope (исправленные ссылки Google Fonts) -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Manrope', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>

<body class="antialiased bg-[#F8F9FA] text-slate-800 selection:bg-blue-100 selection:text-blue-900">

    <!-- Шапка -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                
                <span class="font-bold text-base tracking-tight text-slate-900">Лента<span class="text-blue-700">АИ</span></span>
            </a>

            <nav aria-label="Основная навигация" class="hidden md:flex items-center space-x-7 text-base font-medium text-slate-600">
                <a href="#audience" class="hover:text-blue-700 transition-colors">Для кого</a>
                <a href="#benefits" class="hover:text-blue-700 transition-colors">Преимущества</a>
                <a href="#pricing" class="hover:text-blue-700 transition-colors">Тарифы</a>
                <a href="#faq" class="hover:text-blue-700 transition-colors">Вопросы</a>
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
    </header>

    <main>
        <!-- Первый экран (Оффер + Демонстрация результата) -->
        <section class="bg-white border-b border-slate-200/80">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold mb-5 border border-blue-200">
                        Автоматизация новостного потока для медиа и каналов
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-[1.15]">
                        Выпускайте новости первыми — без ручного мониторинга десятков сайтов
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        Добавляйте неограниченное количество сайтов, RSS-лент и публичных Telegram-каналов. Задавайте собственные промпты и редакционные стили под каждую площадку — система сама соберет свежие публикации и перепишет их по вашим правилам.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-base font-semibold rounded-xl transition-colors shadow-sm">
                            Подключить источники
                        </a>
                        <a href="#pricing" class="inline-flex justify-center items-center px-6 py-3.5 bg-slate-50 hover:bg-slate-100 text-slate-700 text-base font-semibold rounded-xl border border-slate-200 transition-colors">
                            Посмотреть тарифы
                        </a>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-3 gap-4 max-w-lg text-sm">
                        <div>
                            <div class="text-xl font-bold text-slate-900">Без лимита</div>
                            <div class="text-slate-500">источников и стилей</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-slate-900">Свои промпты</div>
                            <div class="text-slate-500">под каждый канал</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-slate-900">2 минуты</div>
                            <div class="text-slate-500">интервал сбора</div>
                        </div>
                    </div>
</div>

                <!-- Карточка-пример -->
                <div class="lg:col-span-5">
                    <div class="bg-[#F8F9FA] rounded-2xl border border-slate-200/90 p-6 space-y-4 shadow-sm">
                        <div class="flex items-center justify-between pb-2">
                            <span class="text-base font-semibold text-slate-700">Как работает редактура</span>
                            <span class="text-base font-medium text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full">Стиль: Короткий пост</span>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-slate-200/80">
                            <div class="text-base font-medium text-slate-400 mb-1.5">Первоисточник (Официальный пресс-релиз)</div>
                            <p class="text-base text-slate-600 leading-relaxed">
                                В рамках реализации региональной программы модернизации коммунальной инфраструктуры специалисты завершили замену участка водопроводной сети протяженностью 4,2 км в Назрановском районе.
                            </p>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-blue-600/30 shadow-sm">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-base font-semibold text-blue-800">Готовый текст в кабинете</span>
                                <span class="text-base text-slate-400">Факты и цифры сохранены</span>
                            </div>
                            <p class="text-base text-slate-800 leading-relaxed">
                                В Назрановском районе обновили 4,2 километра водопроводных сетей. Работы завершили по региональной программе модернизации ЖКХ.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

               <!-- Сегментация аудитории (Для кого) -->
        <section id="audience" class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20">
            <div class="max-w-2xl mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Кому подходит платформа</h2>
                <p class="mt-2.5 text-base sm:text-base text-slate-600">Сервис заменяет рутинную работу по сбору фактуры, оставляя за человеком финальный контроль и публикацию.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <article class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-base mb-4">01</div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Региональным СМИ и порталам</h3>
                    <p class="text-base text-slate-600 leading-relaxed">
                        Позволяет небольшой редакции оперативно закрывать городскую и республиканскую повестку по официальным сайтам ведомств без раздувания штата ночных дежурных.
                    </p>
                </article>

                <article class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-base mb-4">02</div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Владельцам сетки Telegram-каналов</h3>
                    <p class="text-base text-slate-600 leading-relaxed">
                        Для каждого канала настраивается собственный промпт: один и тот же инфоповод можно автоматически упаковать в деловой стиль для одного паблика и в разговорный — для другого.
                    </p>
                </article>

                <article class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-base mb-4">03</div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">Пресс-службам и аналитикам</h3>
                    <p class="text-base text-slate-600 leading-relaxed">
                        Автоматический сбор упоминаний и отраслевых новостей из десятков открытых источников в единую структурированную ленту с сохранением ссылок на оригиналы.
                    </p>
                </article>
            </div>
        </section>
        <!-- Преимущества (До / После) -->
        <section id="benefits" class="bg-white border-y border-slate-200/80">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20">
                <div class="max-w-2xl mb-10">
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Почему редакции переходят на автоматизацию</h2>
                    <p class="mt-2.5 text-base sm:text-base text-slate-600">Продуманный рабочий процесс без лишних настроек и сложных интеграций.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-7 rounded-2xl bg-[#F8F9FA] border border-slate-200/80">
                        <div class="text-base font-semibold uppercase tracking-wider text-slate-400 mb-3">Обычный процесс</div>
                        <ul class="space-y-3 text-base text-slate-600">
                            <li>— Ручной обход 15–20 закладок в браузере каждые полчаса</li>
                            <li>— Потеря времени на одинаковые новости из разных пабликов</li>
                            <li>— Долгое переписывание сухих канцелярских пресс-релизов</li>
                            <li>— Высокие расходы на содержание штата новостников</li>
                        </ul>
                    </div>

                    <div class="p-7 rounded-2xl bg-blue-50/40 border border-blue-200/80">
                        <div class="text-sm font-semibold uppercase tracking-wider text-blue-700 mb-4">Работа в {{ config('app.name', 'Ингтех Редакция') }}</div>
                        <ul class="space-y-3.5 text-base text-slate-800">
                            <li>— Подключение неограниченного числа сайтов, RSS и Telegram-каналов</li>
                            <li>— Гибкие пользовательские промпты: задавайте любой тон, длину и подачу</li>
                            <li>— Привязка разных стилей к разным источникам внутри одного кабинета</li>
                            <li>— Автоматическая защита от дублей и сверка с оригиналом в один клик</li>
                        </ul>
                    </div>

                </div>
            </div>
        </section>

        <!-- Тарифы -->
        <section id="pricing" class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20">
            <div class="max-w-2xl mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Прозрачные тарифы</h2>
                <p class="mt-2.5 text-base sm:text-base text-slate-600">Вы платите только за объем обрабатываемых текстов на 30 дней. Для юридических лиц и ИП предоставляем закрывающие документы.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($plans as $code => $plan)
                    <div class="bg-white rounded-2xl border {{ !empty($plan['popular']) ? 'border-blue-600 ring-1 ring-blue-600 shadow-md' : 'border-slate-200/80 shadow-sm' }} p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-slate-900">{{ $plan['name'] }}</h3>
                                @if(!empty($plan['popular']))
                                    <span class="px-2.5 py-0.5 text-base font-semibold bg-blue-50 text-blue-800 rounded-full border border-blue-200">
                                        Оптимальный выбор
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-base text-slate-500 leading-relaxed">{{ $plan['desc'] }}</p>

                            <div class="mt-6 pb-6 border-b border-slate-100 flex items-baseline">
                                <span class="text-3xl font-bold tracking-tight text-slate-900">{{ number_format($plan['price'], 0, '.', ' ') }} ₽</span>
                                <span class="text-base text-slate-500 ml-1.5">/ 30 дней</span>
                            </div>

                            <ul class="mt-6 space-y-3 text-base sm:text-base text-slate-600">
                                <li>Пакет: <strong class="text-slate-900">{{ number_format($plan['tokens'], 0, '.', ' ') }}</strong> токенов ({{ $plan['approx_news'] }})</li>
                                <li>Источники: веб-сайты, RSS-ленты, Telegram</li>
                                <li>Неограниченное число промптов и стилей</li>
                                <li>Кнопка ручного внеочередного парсинга</li>
                            </ul>
                        </div>

                        <a href="{{ route('register') }}" class="mt-8 w-full inline-flex justify-center items-center py-3 px-4 rounded-xl text-base font-semibold transition-colors {{ !empty($plan['popular']) ? 'bg-blue-700 hover:bg-blue-800 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-900' }}">
                            Выбрать тариф
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- FAQ (Частые вопросы) -->
        <section id="faq" class="bg-white border-t border-slate-200/80">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 py-16 md:py-20">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 mb-8">Частые вопросы</h2>
                
                <div class="space-y-4">
                    <div class="p-6 rounded-2xl bg-[#F8F9FA] border border-slate-200/80">
                        <h3 class="text-base sm:text-base font-bold text-slate-900 mb-2">Не искажает ли система цифры, фамилии и факты?</h3>
                        <p class="text-base text-slate-600 leading-relaxed">
                            В системные инструкции заложен строгий запрет на додумывание фактов. Кроме того, в каждой карточке готовой новости сохраняется полный текст оригинала и прямая ссылка на источник — редактор может сверить данные за секунду перед публикацией.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F8F9FA] border border-slate-200/80">
                        <h3 class="text-base sm:text-base font-bold text-slate-900 mb-2">Какие источники можно подключать?</h3>
                        <p class="text-base text-slate-600 leading-relaxed">
                            Поддерживаются три типа источников: открытые новостные веб-сайты (система сама находит свежие статьи), стандартные RSS-ленты и публичные Telegram-каналы. Для каждого источника можно назначить свой уникальный стиль обработки.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F8F9FA] border border-slate-200/80">
                        <h3 class="text-base sm:text-base font-bold text-slate-900 mb-2">Можно ли оплатить подписку от организации?</h3>
                        <p class="text-base text-slate-600 leading-relaxed">
                            Да, сервис принадлежит ООО «ИНГТЕХ». Мы работаем с юридическими лицами, редакциями СМИ и индивидуальными предпринимателями с предоставлением закрывающих документов.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Подвал с реквизитами ООО «ИНГТЕХ» -->
    <footer id="legal" class="bg-[#F8F9FA] border-t border-slate-200 text-base text-slate-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="font-bold text-base text-slate-900 mb-2">{{ config('app.name', 'Ингтех Редакция') }}</div>
                <p class="leading-relaxed">
                    Программный комплекс для автоматизированного мониторинга открытых источников и редакционной обработки текстовых материалов.
                </p>
            </div>

            <div>
                <div class="font-semibold text-slate-900 mb-2">Правовые документы</div>
                <ul class="space-y-2">
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-blue-700 underline underline-offset-2">Пользовательское соглашение (Публичная оферта)</a></li>
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-blue-700 underline underline-offset-2">Политика обработки персональных данных</a></li>
                </ul>
            </div>

            <div>
                <div class="font-semibold text-slate-900 mb-2">Владелец сервиса</div>
                <p class="leading-relaxed">
                    ООО «ИНГТЕХ»<br>
                    Адрес: Республика Ингушетия, Назрановский район, с.п. Экажево<br>
                    ИНН / КПП: 0600025663 / 060001001<br>
                    ОГРН: 1260600002860
                </p>
            </div>
        </div>
        <div class="border-t border-slate-200/80 py-5 text-center text-base text-slate-400">
            © {{ date('Y') }} ООО «ИНГТЕХ». Все права защищены. Серверная инфраструктура и базы данных размещены на территории РФ.
        </div>
    </footer>

    <!-- Уведомление Cookie -->
    <div x-data="{ showCookie: !localStorage.getItem('it_cookie_accepted') }"
         x-show="showCookie"
         x-cloak
         class="fixed bottom-4 left-4 right-4 md:left-auto md:right-6 md:max-w-md bg-white border border-slate-200 shadow-xl rounded-2xl p-4 z-50">
        <div class="text-base text-slate-600 leading-relaxed">
            Сайт использует технические файлы cookie для работы авторизации и защиты сессии. Продолжая использование сайта, вы соглашаетесь с
            <a href="{{ route('legal.privacy') }}" class="text-blue-700 font-medium underline underline-offset-2">Политикой обработки персональных данных</a>.
        </div>
        <div class="mt-3 flex justify-end">
            <button x-on:click="localStorage.setItem('it_cookie_accepted', '1'); showCookie = false"
                    class="px-4 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-base font-semibold rounded-xl transition-colors">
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


