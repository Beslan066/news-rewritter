<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="0417be147f4f28cf" />
    <title>{{ config('app.name', 'ЛентаАИ') }} — автоматический мониторинг и ИИ-редактура новостей для СМИ</title>
    
    <!-- SEO мета-теги -->
    <meta name="description" content="ЛентаАИ — сервис автоматического сбора новостей из сайтов, RSS-лент и Telegram-каналов с выборочной ИИ-редактурой и публикацией в Telegram, WordPress, Drupal и 1С-Битрикс.">
    <meta name="keywords" content="ЛентаАИ, мониторинг новостей для СМИ, ИИ редактура новостей, парсер новостей, автопостинг в телеграм, публикация на WordPress Drupal Битрикс">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- OpenGraph для соцсетей и мессенджеров -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name', 'ЛентаАИ') }}">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="{{ config('app.name', 'ЛентаАИ') }} — мониторинг и ИИ-редактура новостей">
    <meta property="og:description" content="Бесплатный сбор новостей из открытых источников, выборочный рерайт по клику и публикация в Telegram или на ваш сайт.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/og-cover.png') }}">

    <!-- Микроразметка Schema.org -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "SoftwareApplication",
        "name": "{{ config('app.name', 'ЛентаАИ') }}",
        "alternateName": "LentaAI",
        "url": "{{ url('/') }}",
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web",
        "description": "Сервис для мониторинга новостных источников, выборочной ИИ-редактуры и публикации материалов в Telegram и CMS.",
        "offers": {
            "@@type": "AggregateOffer",
            "lowPrice": "990",
            "highPrice": "5990",
            "priceCurrency": "RUB"
        },
        "provider": {
            "@@type": "Organization",
            "name": "ООО «ИНГТЕХ»",
            "address": "Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7"
        }
    }
    </script>

    <!-- Шрифт Manrope -->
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
                <span class="font-bold text-lg tracking-tight text-slate-900">Лента<span class="text-blue-700">ИИ</span></span>
            </a>

            <nav aria-label="Основная навигация" class="hidden md:flex items-center space-x-7 text-base font-medium text-slate-600">
                <a href="#features" class="hover:text-blue-700 transition-colors">Возможности</a>
                <a href="#benefits" class="hover:text-blue-700 transition-colors">Преимущества</a>
                <a href="#pricing" class="hover:text-blue-700 transition-colors">Тарифы</a>
                <a href="#faq" class="hover:text-blue-700 transition-colors">Вопросы</a>
                <a href="{{ route('legal.requisites') }}" class="hover:text-blue-700 transition-colors">Реквизиты</a>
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
        <!-- Первый экран (Оффер + Интерактивные слайды работы) -->
        <section class="bg-white border-b border-slate-200/80">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold mb-5 border border-blue-200">
                        Умный мониторинг и редактура для СМИ и каналов
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-[1.15]">
                        Выпускайте новости первыми — без ручного обхода десятков сайтов
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed">
                        Система бесплатно собирает свежие публикации с сайтов, RSS и Telegram каждые 2 минуты. Вы выбираете нужные инфоповоды, делаете рерайт в один клик и сразу публикуете в Telegram или на ваш сайт.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-base font-semibold rounded-xl transition-colors shadow-sm">
                            Подключить источники
                        </a>
                        <a href="#pricing" class="inline-flex justify-center items-center px-6 py-3.5 bg-slate-50 hover:bg-slate-100 text-slate-700 text-base font-semibold rounded-xl border border-slate-200 transition-colors">
                            Тарифы и лимиты
                        </a>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <div class="text-xl font-bold text-slate-900">0 ₽ за сбор</div>
                            <div class="text-slate-500">токены только за рерайт</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-slate-900">до 100</div>
                            <div class="text-slate-500">источников в кабинете</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-slate-900">1 клик</div>
                            <div class="text-slate-500">постинг в ТГ и CMS</div>
                        </div>
                    </div>
                </div>

                <!-- Интерактивный слайдер демонстрации этапов -->
                <div class="lg:col-span-6"
                     x-data="{
                        slide: 0,
                        paused: false,
                        slides: [
                            { tag: 'Этап 1 из 3', title: 'Бесплатный сбор' },
                            { tag: 'Этап 2 из 3', title: 'Рерайт по клику' },
                            { tag: 'Этап 3 из 3', title: 'Публикация в 1 клик' }
                        ]
                     }"
                     x-init="setInterval(() => { if (!paused) slide = (slide + 1) % 3 }, 5500)"
                     @mouseenter="paused = true"
                     @mouseleave="paused = false">

                    <div class="bg-[#F8F9FA] rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-sm">
                        <!-- Переключатели вкладок слайдера -->
                        <div class="grid grid-cols-3 gap-1.5 bg-slate-200/70 p-1 rounded-xl mb-5">
                            <template x-for="(item, idx) in slides" :key="idx">
                                <button type="button"
                                        x-on:click="slide = idx"
                                        :class="slide === idx ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                                        class="py-2 px-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-all text-center">
                                    <span x-text="item.title"></span>
                                </button>
                            </template>
                        </div>

                                                <!-- Слайд 1: Бесплатный сбор новостей -->
                        <div x-show="slide === 0" class="space-y-3.5">
                            <div class="flex items-center justify-between text-xs text-slate-500 px-1">
                                <span>Лента исходников (обновление каждые 2 мин)</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Токены не списаны</span>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-slate-200/80 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-400">
                                    <span class="font-semibold text-blue-700">Сердало • Веб-сайт</span>
                                    <span>Сегодня, 13:35</span>
                                </div>
                                <div class="text-sm font-bold text-slate-900">
                                    В Назрановском районе завершили обновление 4,2 км водопроводных сетей
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Специалисты провели замену изношенного участка коммуникаций по региональной программе...
                                </p>
                                <div class="pt-2 flex justify-end">
                                    <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold">
                                        Сделать рерайт
                                    </span>
                                </div>
                            </div>

                            <div class="bg-white p-3.5 rounded-xl border border-slate-200/60 opacity-75">
                                <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                                    <span class="font-semibold text-slate-600">Официальный канал • Telegram</span>
                                    <span>Сегодня, 13:28</span>
                                </div>
                                <div class="text-xs font-bold text-slate-800">
                                    Утвержден график проведения плановых дорожных работ на весну
                                </div>
                            </div>
                        </div>

                        <!-- Слайд 2: Глубокий рерайт по клику -->
                        <div x-show="slide === 1" x-cloak class="space-y-3.5">
                            <div class="flex items-center justify-between text-xs text-slate-500 px-1">
                                <span>Стиль: Короткий пост для Telegram</span>
                                <span class="text-slate-400">Готово за 4 сек</span>
                            </div>

                            <div class="bg-white p-3.5 rounded-xl border border-slate-200/80">
                                <div class="text-[11px] font-medium text-slate-400 mb-1">Было в первоисточнике</div>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    В рамках реализации региональной программы модернизации коммунальной инфраструктуры специалисты завершили замену участка водопроводной сети протяженностью 4,2 км в Назрановском районе.
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-blue-600/30 shadow-sm">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-xs font-bold text-blue-800">Результат в кабинете (142 симв.)</span>
                                    <span class="text-[11px] text-emerald-700 font-medium">Факты сохранены</span>
                                </div>
                                <div class="text-sm font-bold text-slate-900 mb-1">
                                    В Назрановском районе обновили 4,2 км водопровода
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed">
                                    Работы завершили по региональной программе модернизации ЖКХ. Замена сетей повысит надежность водоснабжения жителей.
                                </p>
                            </div>
                        </div>

                        <!-- Слайд 3: Публикация в Telegram и CMS -->
                        <div x-show="slide === 2" x-cloak class="space-y-3.5">
                            <div class="flex items-center justify-between text-xs text-slate-500 px-1">
                                <span>Отправка без копирования вручную</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">Опубликовано</span>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-slate-200/80 space-y-3">
                                <div class="text-xs font-semibold text-slate-700">Подключенные площадки редакции:</div>

                                <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200/80">
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Главный Telegram-канал</div>
                                        <div class="text-[11px] text-slate-500">Тариф «Редакция» и выше</div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs font-semibold">✓ Отправлено</span>
                                </div>

                                <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200/80">
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Портал СМИ (WordPress / Drupal / Битрикс)</div>
                                        <div class="text-[11px] text-slate-500">Тариф «Медиахолдинг» (API / Webhook)</div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded bg-blue-600 text-white text-xs font-semibold">Опубликовать</span>
                                </div>
                            </div>
                        </div>

                        <!-- Нижние стрелки и индикаторы слайдов -->
                        <div class="mt-4 pt-3 border-t border-slate-200/70 flex items-center justify-between text-xs text-slate-500">
                            <button type="button" x-on:click="slide = (slide + 2) % 3" class="hover:text-slate-900 font-medium">← Назад</button>
                            <div class="flex items-center gap-1.5">
                                <span :class="slide === 0 ? 'w-5 bg-blue-600' : 'w-1.5 bg-slate-300'" class="h-1.5 rounded-full transition-all"></span>
                                <span :class="slide === 1 ? 'w-5 bg-blue-600' : 'w-1.5 bg-slate-300'" class="h-1.5 rounded-full transition-all"></span>
                                <span :class="slide === 2 ? 'w-5 bg-blue-600' : 'w-1.5 bg-slate-300'" class="h-1.5 rounded-full transition-all"></span>
                            </div>
                            <button type="button" x-on:click="slide = (slide + 1) % 3" class="hover:text-slate-900 font-medium">Далее →</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Принцип работы (3 шага) -->
        <section id="features" class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="text-sm font-semibold text-blue-700">Принцип работы</span>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 mt-1">
                        От инфоповода до публикации за три шага
                    </h2>
                </div>
                <p class="text-base text-slate-500 max-w-md">
                    Вы платите только за генерацию выбранных текстов. Сбор и фильтрация новинок не расходуют токены.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 font-bold text-sm flex items-center justify-center border border-blue-100">01</span>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">0 ₽ за сбор</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Подключите источники</h3>
                        <p class="text-base text-slate-600 leading-relaxed">
                            Добавьте от 10 до 100 открытых источников: новостные сайты, RSS-ленты и публичные Telegram-каналы. Система каждые 2 минуты собирает новинки и отсекает дубли.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap gap-2 text-xs font-medium text-slate-600">
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">Веб-сайты</span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">RSS-ленты</span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">Telegram</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 font-bold text-sm flex items-center justify-center border border-blue-100">02</span>
                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full">Свои промпты</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Перепишите нужное по клику</h3>
                        <p class="text-base text-slate-600 leading-relaxed">
                            Выберите в ленте важные инфоповоды и нажмите «Сделать рерайт». ИИ переработает текст по вашему стилю, сохранив все цифры, имена и ссылки на первоисточник.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap gap-2 text-xs font-medium text-slate-600">
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">Любое число стилей</span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">Встроенный редактор</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 font-bold text-sm flex items-center justify-center border border-blue-100">03</span>
                            <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-full">В 1 клик</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Опубликуйте на площадки</h3>
                        <p class="text-base text-slate-600 leading-relaxed">
                            Отправьте готовый пост напрямую в ваш Telegram-канал или выгрузите в админку сайта через настраиваемый конструктор полей.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap gap-2 text-xs font-medium text-slate-600">
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">Telegram</span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">WordPress</span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">Drupal</span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100">1С-Битрикс</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Преимущества -->
        <section id="benefits" class="bg-white border-y border-slate-200/80">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div>
                        <div class="text-base font-bold text-slate-900 mb-1.5">Для редакций СМИ</div>
                        <p class="text-sm text-slate-600 leading-relaxed">Закрытие городской и региональной повестки по официальным источникам без ночных дежурных.</p>
                    </div>
                    <div>
                        <div class="text-base font-bold text-slate-900 mb-1.5">Для сетки каналов</div>
                        <p class="text-sm text-slate-600 leading-relaxed">Индивидуальная подача под каждый Telegram-канал и мгновенный постинг без ручного копирования.</p>
                    </div>
                    <div>
                        <div class="text-base font-bold text-slate-900 mb-1.5">Контроль достоверности</div>
                        <p class="text-sm text-slate-600 leading-relaxed">Сверка с текстом оригинала под спойлером и прямая ссылка на источник в каждой карточке.</p>
                    </div>
                    <div>
                        <div class="text-base font-bold text-slate-900 mb-1.5">Работа по договору с ООО</div>
                        <p class="text-sm text-slate-600 leading-relaxed">Оплата картой (чеки 54-ФЗ) или по безналичному расчету от юрлица с закрывающими документами.</p>
                    </div>
                </div>
            </div>
        </section>

                <!-- Тарифы -->
        <section id="pricing"
                 x-data="{
                    months: 1,
                    discounts: { 1: 0, 3: 10, 6: 15, 12: 20 },
                    calcPrice(base) {
                        return Math.round((base * this.months) * (1 - this.discounts[this.months] / 100)).toLocaleString('ru-RU');
                    },
                    calcTokens(base) {
                        return (base * this.months).toLocaleString('ru-RU');
                    }
                 }"
                 class="max-w-6xl mx-auto px-4 sm:px-6 py-20">

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div>
                    <span class="text-sm font-semibold text-blue-700">Тарифные планы</span>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 mt-1">Выберите объем под задачи редакции</h2>
                </div>

                <!-- Переключатель срока -->
                <div class="inline-flex flex-wrap gap-1.5 bg-slate-200/70 p-1.5 rounded-xl self-start">
                    <button type="button" x-on:click="months = 1" :class="months === 1 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all">
                        1 мес.
                    </button>
                    <button type="button" x-on:click="months = 3" :class="months === 3 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all inline-flex items-center gap-1.5">
                        <span>3 мес.</span>
                        <span class="px-1.5 py-0.5 text-xs rounded bg-emerald-100 text-emerald-800 font-bold">-10%</span>
                    </button>
                    <button type="button" x-on:click="months = 6" :class="months === 6 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all inline-flex items-center gap-1.5">
                        <span>6 мес.</span>
                        <span class="px-1.5 py-0.5 text-xs rounded bg-emerald-100 text-emerald-800 font-bold">-15%</span>
                    </button>
                    <button type="button" x-on:click="months = 12" :class="months === 12 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all inline-flex items-center gap-1.5">
                        <span>12 мес.</span>
                        <span class="px-1.5 py-0.5 text-xs rounded bg-emerald-100 text-emerald-800 font-bold">-20%</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($plans as $code => $plan)
                    <div class="bg-white rounded-2xl border {{ !empty($plan['popular']) ? 'border-blue-600 ring-1 ring-blue-600 shadow-md' : 'border-slate-200/80 shadow-sm' }} p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-slate-900">{{ $plan['name'] }}</h3>
                                @if(!empty($plan['popular']))
                                    <span class="px-2.5 py-0.5 text-xs font-semibold bg-blue-50 text-blue-800 rounded-full border border-blue-200">
                                        Популярный
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-sm text-slate-500 leading-relaxed">{{ $plan['desc'] }}</p>

                            <div class="mt-6 pb-6 border-b border-slate-100">
                                <div class="flex items-baseline">
                                    <span class="text-3xl font-bold tracking-tight text-slate-900" x-text="calcPrice({{ $plan['price'] }}) + ' ₽'"></span>
                                    <span class="text-sm text-slate-500 ml-1.5" x-text="'/ ' + (months * 30) + ' дн.'"></span>
                                </div>
                                <div x-show="months > 1" x-cloak class="mt-1 text-xs text-emerald-700 font-semibold">
                                    Экономия <span x-text="discounts[months] + '%'"></span>
                                </div>
                            </div>

                            <ul class="mt-6 space-y-3 text-sm text-slate-700">
                                <li>
                                    <strong class="text-slate-900" x-text="calcTokens({{ $plan['tokens'] }})"></strong> токенов
                                    <span class="text-slate-500">({{ $plan['approx_news'] }})</span>
                                </li>
                                <li>До <strong class="text-slate-900">{{ $plan['max_sources'] ?? 10 }}</strong> открытых источников</li>
                                <li>Неограниченное число промптов</li>
                                @if($code === 'start')
                                    <li class="text-slate-400">Публикация в Telegram и CMS недоступна</li>
                                @elseif($code === 'editorial')
                                    <li class="text-blue-700 font-semibold">Публикация в Telegram-каналы в 1 клик</li>
                                @else
                                    <li class="text-blue-700 font-semibold">Публикация в Telegram + на сайты (WordPress, Drupal, Битрикс)</li>
                                @endif
                            </ul>
                        </div>

                        <a href="{{ auth()->check() ? route('billing.index') : route('register') }}"
                           class="mt-8 w-full inline-flex justify-center items-center py-3 px-4 rounded-xl text-sm font-semibold transition-colors {{ !empty($plan['popular']) ? 'bg-blue-700 hover:bg-blue-800 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-900' }}">
                            Подключить тариф
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Компактный аккордеон FAQ (вместо громоздких открытых блоков) -->
        <section id="faq" class="bg-white border-t border-slate-200/80">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 py-20" x-data="{ open: 1 }">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 mb-8 text-center">Ответы на частые вопросы</h2>

                <div class="divide-y divide-slate-200 border-y border-slate-200">
                    <div class="py-4">
                        <button type="button" x-on:click="open = open === 1 ? 0 : 1" class="w-full flex items-center justify-between text-left py-2">
                            <span class="text-base font-semibold text-slate-900">Расходуются ли токены на сбор всех новостей подряд?</span>
                            <span class="text-slate-400 text-xl ml-4" x-text="open === 1 ? '−' : '+'"></span>
                        </button>
                        <div x-show="open === 1" class="pt-2 pb-1 text-base text-slate-600 leading-relaxed">
                            Нет. Сбор публикаций из всех ваших источников происходит бесплатно — материалы попадают в ленту как исходники. Токены списываются только тогда, когда вы сами нажимаете кнопку «Сделать рерайт» на выбранной новости.
                        </div>
                    </div>

                    <div class="py-4">
                        <button type="button" x-on:click="open = open === 2 ? 0 : 2" class="w-full flex items-center justify-between text-left py-2">
                            <span class="text-base font-semibold text-slate-900">Как подключается автопубликация на мой сайт?</span>
                            <span class="text-slate-400 text-xl ml-4" x-text="open === 2 ? '−' : '+'"></span>
                        </button>
                        <div x-show="open === 2" x-cloak class="pt-2 pb-1 text-base text-slate-600 leading-relaxed">
                            На тарифе «Медиахолдинг» доступен раздел «Площадки (Публикация)». В нем есть готовые шаблоны для WordPress, Drupal, 1С-Битрикс и самописных сайтов (API / Webhook), где вы сами указываете имена полей вашей CMS.
                        </div>
                    </div>

                    <div class="py-4">
                        <button type="button" x-on:click="open = open === 3 ? 0 : 3" class="w-full flex items-center justify-between text-left py-2">
                            <span class="text-base font-semibold text-slate-900">Не искажает ли ИИ цифры, фамилии и факты?</span>
                            <span class="text-slate-400 text-xl ml-4" x-text="open === 3 ? '−' : '+'"></span>
                        </button>
                        <div x-show="open === 3" x-cloak class="pt-2 pb-1 text-base text-slate-600 leading-relaxed">
                            В системные правила заложен запрет на додумывание фактов. Кроме того, в каждой карточке готовой новости сохраняется текст оригинала и прямая ссылка на источник — редактор может сверить данные в один клик перед выпуском.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Двухуровневый подвал -->
    <footer id="legal" class="bg-[#F8F9FA] border-t border-slate-200 text-sm text-slate-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-6 space-y-2.5">
                <div class="font-bold text-lg text-slate-900 text-xl">Лента<span class="text-blue-700">ИИ</span></div>
                <p class="leading-relaxed max-w-md">
                    Программный комплекс ООО «ИНГТЕХ» для мониторинга открытых источников, редакционной обработки и публикации новостей.
                </p>
                <p class="text-xs text-slate-400 pt-1">
                    ИНН 0600025663 • КПП 060001001 • ОГРН 1260600002860<br>
                    Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7
                </p>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <div class="font-semibold text-slate-900">Навигация</div>
                <ul class="space-y-2">
                    <li><a href="#features" class="hover:text-blue-700 transition-colors">Принцип работы</a></li>
                    <li><a href="#pricing" class="hover:text-blue-700 transition-colors">Тарифы</a></li>
                    <li><a href="#faq" class="hover:text-blue-700 transition-colors">Частые вопросы</a></li>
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
        })(window, document,'script','https://yandex.ru', 'ym');

        ym(115272011, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://yandex.ru" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
</body>
</html>
