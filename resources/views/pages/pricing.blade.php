@extends('layouts.public')

@section('title', 'Тарифы и стоимость подписки — ЛентаИИ')
@section('description', 'Тарифные планы платформы ЛентаИИ: Старт (990 ₽), Редакция (2 490 ₽) и Медиахолдинг (5 990 ₽). Скидки до 20% при оплате на 3, 6 и 12 месяцев. Оплата картой и по счету для ООО и ИП.')

@section('content')
<div x-data="{
    months: 1,
    discounts: { 1: 0, 3: 10, 6: 15, 12: 20 },
    calcPrice(base) {
        return Math.round((base * this.months) * (1 - this.discounts[this.months] / 100)).toLocaleString('ru-RU');
    },
    calcMonthly(base) {
        return Math.round(base * (1 - this.discounts[this.months] / 100)).toLocaleString('ru-RU');
    },
    calcTokens(base) {
        return (base * this.months).toLocaleString('ru-RU');
    }
}" class="max-w-6xl mx-auto px-4 sm:px-6 py-16 space-y-16">

    <!-- Заголовок и переключатель срока -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-2xl">
            <span class="text-sm font-semibold text-blue-700">Тарифные планы</span>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 mt-1">
                Тарифы платформы «ЛентаИИ»
            </h1>
            <p class="mt-3 text-base text-slate-600 leading-relaxed">
                Бесплатный мониторинг источников на всех тарифах. Токены расходуются только при нажатии кнопки «Сделать рерайт» на отобранных вами новостях.
            </p>
        </div>

        <!-- Переключатель периода -->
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

    <!-- Карточки тарифов -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $code => $plan)
            <div class="bg-white rounded-2xl border {{ !empty($plan['popular']) ? 'border-blue-600 ring-1 ring-blue-600 shadow-md' : 'border-slate-200/80 shadow-sm' }} p-7 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-slate-900">{{ $plan['name'] }}</h2>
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
                            <span x-text="calcMonthly({{ $plan['price'] }}) + ' ₽/мес'"></span> • экономия <span x-text="discounts[months] + '%'"></span>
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

    <!-- Подробная таблица сравнения тарифов -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Сравнение возможностей тарифов</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5 text-left font-semibold">Функция</th>
                        <th class="px-6 py-3.5 text-center font-semibold">Старт</th>
                        <th class="px-6 py-3.5 text-center font-semibold text-blue-700">Редакция</th>
                        <th class="px-6 py-3.5 text-center font-semibold">Медиахолдинг</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700">
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Пакет токенов на 30 дней</td>
                        <td class="px-6 py-3.5 text-center">200 000</td>
                        <td class="px-6 py-3.5 text-center font-semibold">700 000</td>
                        <td class="px-6 py-3.5 text-center">2 000 000</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Количество отслеживаемых источников</td>
                        <td class="px-6 py-3.5 text-center">до 10</td>
                        <td class="px-6 py-3.5 text-center font-semibold">до 25</td>
                        <td class="px-6 py-3.5 text-center">до 100</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Типы источников (Веб-сайты, RSS, Telegram)</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Бесплатный сбор без списания токенов</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Свои промпты, редактор и сверка с оригиналом</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Прикрепление фото к посту</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                                        <tr>
                        <td class="px-6 py-3.5 font-medium">Публикация в Telegram-каналы в 1 клик</td>
                        <td class="px-6 py-3.5 text-center text-slate-400">—</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium">Автовыгрузка на сайты (WordPress, Drupal, Битрикс, API)</td>
                        <td class="px-6 py-3.5 text-center text-slate-400">—</td>
                        <td class="px-6 py-3.5 text-center text-slate-400">—</td>
                        <td class="px-6 py-3.5 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Плашка для юридических лиц и ИП -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-7 sm:p-8 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="max-w-2xl space-y-2">
            <h2 class="text-lg font-bold text-slate-900">Оплата по безналичному расчету для редакций, ООО и ИП</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                Оператор платформы — <strong>ООО «ИНГТЕХ»</strong>. Выставляем счет на оплату с предоставлением закрывающих документов (УПД/акта) в электронном виде. При оплате на 6 или 12 месяцев действуют максимальные скидки 15% и 20%.
            </p>
        </div>

        <a href="{{ route('contacts') }}" class="flex-shrink-0 inline-flex items-center px-5 py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors">
            Запросить счет для юрлица
        </a>
    </div>

</div>
@endsection

