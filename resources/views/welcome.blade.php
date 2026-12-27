@extends('layouts.public')

@section('title', 'ЛентаИИ — автоматический мониторинг и ИИ-редактура новостей для СМИ')
@section('description', 'ЛентаИИ — российский сервис мониторинга открытых источников, выборочной ИИ-редактуры новостей по клику и прямой публикации в Telegram, WordPress, Drupal и 1С-Битрикс.')

@push('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "SoftwareApplication",
    "name": "ЛентаИИ",
    "alternateName": ["LentaAI", "Лента ИИ"],
    "url": "{{ url('/') }}",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "Web",
    "description": "Российская облачная платформа для мониторинга новостных источников, выборочной ИИ-редактуры и публикации материалов в Telegram и CMS.",
    "offers": {
        "@@type": "AggregateOffer",
        "lowPrice": "990",
        "highPrice": "5990",
        "priceCurrency": "RUB"
    },
    "provider": {
        "@@type": "Organization",
        "name": "ООО «ИНГТЕХ»",
        "url": "{{ url('/') }}",
        "address": "Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7"
    }
}
</script>
@endpush

@section('content')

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
                        Система бесплатно собирает свежие публикации с сайтов, RSS и Telegram. Вы выбираете нужные инфоповоды, делаете рерайт в один клик и сразу публикуете на сайт или в Telegram.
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
                            <div class="text-slate-500">постинг в ТГ и на сайт</div>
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
                                    <span class="font-semibold text-blue-700">Источник 1 • Веб-сайт</span>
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
        <section id="features" class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 md:mb-12">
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

            <div class="flex lg:grid lg:grid-cols-3 gap-4 lg:gap-6 overflow-x-auto pb-4 lg:pb-0 snap-x snap-mandatory -mx-4 px-4 lg:mx-0 lg:px-0">
                <!-- Шаг 1 -->
                <div class="min-w-[85%] sm:min-w-[60%] lg:min-w-0 snap-start bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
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

                <!-- Шаг 2 -->
                <div class="min-w-[85%] sm:min-w-[60%] lg:min-w-0 snap-start bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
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

                <!-- Шаг 3 -->
                <div class="min-w-[85%] sm:min-w-[60%] lg:min-w-0 snap-start bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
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

                <!-- Тарифы (вкладки на мобильном + 3 колонки на десктопе) -->
        <section id="pricing"
                 x-data="{
                    months: 1,
                    activePlan: 'editorial',
                    discounts: { 1: 0, 3: 10, 6: 15, 12: 20 },
                    calcPrice(base) {
                        return Math.round((base * this.months) * (1 - this.discounts[this.months] / 100)).toLocaleString('ru-RU');
                    },
                    calcTokens(base) {
                        return (base * this.months).toLocaleString('ru-RU');
                    }
                 }"
                 class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20">

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-8 md:mb-12">
                <div>
                    <span class="text-sm font-semibold text-blue-700">Тарифные планы</span>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 mt-1">Выберите объем под задачи редакции</h2>
                </div>

                <!-- Переключатель срока -->
                <div class="inline-flex flex-wrap gap-1.5 bg-slate-200/70 p-1.5 rounded-xl self-start">
                    <button type="button" x-on:click="months = 1" :class="months === 1 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all">
                        1 мес.
                    </button>
                    <button type="button" x-on:click="months = 3" :class="months === 3 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all inline-flex items-center gap-1">
                        <span>3 мес.</span>
                        <span class="px-1.5 py-0.5 text-[11px] rounded bg-emerald-100 text-emerald-800 font-bold">-10%</span>
                    </button>
                    <button type="button" x-on:click="months = 6" :class="months === 6 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all inline-flex items-center gap-1">
                        <span>6 мес.</span>
                        <span class="px-1.5 py-0.5 text-[11px] rounded bg-emerald-100 text-emerald-800 font-bold">-15%</span>
                    </button>
                    <button type="button" x-on:click="months = 12" :class="months === 12 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all inline-flex items-center gap-1">
                        <span>12 мес.</span>
                        <span class="px-1.5 py-0.5 text-[11px] rounded bg-emerald-100 text-emerald-800 font-bold">-20%</span>
                    </button>
                </div>
            </div>

            <!-- Вкладки выбора тарифа (видны только на мобильном) -->
            <div class="grid grid-cols-3 gap-1.5 bg-slate-200/70 p-1 rounded-xl mb-5 md:hidden">
                @foreach($plans as $code => $plan)
                    <button type="button"
                            x-on:click="activePlan = '{{ $code }}'"
                            :class="activePlan === '{{ $code }}' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'"
                            class="py-2 px-2 rounded-lg text-xs font-bold transition-all text-center truncate">
                        {{ $plan['name'] }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($plans as $code => $plan)
                    <div :class="activePlan === '{{ $code }}' ? 'flex' : 'hidden md:flex'"
                         class="bg-white rounded-2xl border {{ !empty($plan['popular']) ? 'border-blue-600 ring-1 ring-blue-600 shadow-md' : 'border-slate-200/80 shadow-sm' }} p-6 sm:p-7 flex-col justify-between">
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

                            <div class="mt-5 pb-5 border-b border-slate-100">
                                <div class="flex items-baseline">
                                    <span class="text-3xl font-bold tracking-tight text-slate-900" x-text="calcPrice({{ $plan['price'] }}) + ' ₽'"></span>
                                    <span class="text-sm text-slate-500 ml-1.5" x-text="'/ ' + (months * 30) + ' дн.'"></span>
                                </div>
                                <div x-show="months > 1" x-cloak class="mt-1 text-xs text-emerald-700 font-semibold">
                                    Экономия <span x-text="discounts[months] + '%'"></span>
                                </div>
                            </div>

                            <ul class="mt-5 space-y-2.5 text-sm text-slate-700">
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
                           class="mt-7 w-full inline-flex justify-center items-center py-3 px-4 rounded-xl text-sm font-semibold transition-colors {{ !empty($plan['popular']) ? 'bg-blue-700 hover:bg-blue-800 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-900' }}">
                            Подключить тариф
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Блок контактов на главной -->
        <section id="contacts" class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-sm font-semibold text-blue-700">Контакты и поддержка</span>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                        Остались вопросы или нужен счет для организации?
                    </h2>
                    <p class="text-base text-slate-600 leading-relaxed">
                        Поможем подключить источники, настроить промпты под стиль вашей редакции или оформить договор и закрывающие документы (УПД) для ООО и ИП.
                    </p>
                </div>

                <div class="lg:col-span-5 bg-[#F8F9FA] rounded-xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
                    <div>
                        <div class="text-xs text-slate-400">Почта поддержки и отдела продаж</div>
                        <a href="mailto:support@lentaai.ru" class="text-base font-bold text-blue-700 hover:underline">support@lentaai.ru</a>
                    </div>
                    <div>
                        <div class="text-xs text-slate-400">Оператор платформы</div>
                        <div class="text-sm font-semibold text-slate-800">ООО «ИНГТЕХ» (Республика Ингушетия, с.п. Экажево)</div>
                    </div>
                    <div class="pt-1 flex flex-wrap gap-3">
                        <a href="{{ route('contacts') }}" class="px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                            Все контакты
                        </a>
                        <a href="{{ route('legal.requisites') }}" class="px-4 py-2.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                            Реквизиты ООО
                        </a>
                    </div>
                </div>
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
@endsection