<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Реквизиты организации — {{ config('app.name', 'ЛентаАИ') }}</title>
    <meta name="description" content="Официальные юридические и банковские реквизиты ООО «ИНГТЕХ» — владельца сервиса ЛентаАИ.">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Manrope', -apple-system, BlinkMacSystemFont, sans-serif; }</style>
</head>
<body class="antialiased bg-[#F8F9FA] text-slate-800 selection:bg-blue-100 selection:text-blue-900">

    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold text-base tracking-tight text-slate-900">
                Лента<span class="text-blue-700">АИ</span>
            </a>
            <nav class="hidden md:flex items-center space-x-7 text-base font-medium text-slate-600">
                <a href="{{ route('home') }}#audience" class="hover:text-blue-700 transition-colors">Для кого</a>
                <a href="{{ route('home') }}#benefits" class="hover:text-blue-700 transition-colors">Преимущества</a>
                <a href="{{ route('home') }}#pricing" class="hover:text-blue-700 transition-colors">Тарифы</a>
                <a href="{{ route('home') }}#faq" class="hover:text-blue-700 transition-colors">Вопросы</a>
            </nav>
            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-base font-medium rounded-xl transition-colors">Рабочий кабинет</a>
                @else
                    <a href="{{ route('login') }}" class="text-base font-medium text-slate-600 hover:text-slate-900 px-3 py-2">Войти</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-base font-medium rounded-xl transition-colors">Начать работу</a>
                @endauth
            </div>
        </div>
    </header>

    @php
        $companyDetails = [
            ['label' => 'Полное наименование', 'value' => 'Общество с ограниченной ответственностью «ИНГТЕХ»', 'copy' => false],
            ['label' => 'Сокращенное наименование', 'value' => 'ООО «ИНГТЕХ»', 'copy' => false],
            ['label' => 'ИНН / КПП', 'value' => '0600025663 / 060001001', 'copy' => '0600025663'],
            ['label' => 'ОГРН', 'value' => '1260600002860', 'copy' => '1260600002860'],
            ['label' => 'Юридический адрес', 'value' => '386150, Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7', 'copy' => true],
            ['label' => 'Основной ОКВЭД', 'value' => '62.01 — Разработка компьютерного программного обеспечения', 'copy' => false],
        ];

        $bankDetails = [
            ['label' => 'Банк получателя', 'value' => 'ПАО «Сбербанк»', 'copy' => false],
            ['label' => 'Расчетный счет (Р/с)', 'value' => '40702810860510000992', 'copy' => true],
            ['label' => 'Корреспондентский счет (К/с)', 'value' => '30101810907020000615', 'copy' => true],
            ['label' => 'БИК банка', 'value' => '040702615', 'copy' => true],
        ];
    @endphp

    <main>

        <section class="max-w-4xl mx-auto px-4 sm:px-6 py-12 md:py-16 space-y-8">
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">Реквизиты организации</h1>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Регистрационные данные</h2>
                    <button type="button" data-copy="ООО «ИНГТЕХ», ИНН 0600025663, КПП 060001001, ОГРН 1260600002860, 386150, Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7" class="copy-btn px-3.5 py-1.5 rounded-xl text-sm font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                        Скопировать всё
                    </button>
                </div>
                <dl class="divide-y divide-slate-100 text-base">
                    @foreach($companyDetails as $item)
                        <div class="px-6 sm:px-8 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                            <dt class="text-slate-500">{{ $item['label'] }}</dt>
                            <dd class="sm:col-span-2 font-medium text-slate-900 flex items-center justify-between gap-4">
                                <span>{{ $item['value'] }}</span>
                                @if($item['copy'])
                                    <button type="button" data-copy="{{ is_string($item['copy']) ? $item['copy'] : $item['value'] }}" class="copy-btn shrink-0 text-sm text-blue-700 hover:text-blue-800 font-medium">Копировать</button>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Банковские реквизиты</h2>
                    <span class="px-2.5 py-0.5 text-sm font-semibold bg-blue-50 text-blue-800 rounded-full border border-blue-200">Безналичный расчет</span>
                </div>
                <dl class="divide-y divide-slate-100 text-base">
                    @foreach($bankDetails as $item)
                        <div class="px-6 sm:px-8 py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                            <dt class="text-slate-500">{{ $item['label'] }}</dt>
                            <dd class="sm:col-span-2 font-medium text-slate-900 flex items-center justify-between gap-4">
                                <span>{{ $item['value'] }}</span>
                                @if($item['copy'])
                                    <button type="button" data-copy="{{ $item['value'] }}" class="copy-btn shrink-0 text-sm text-blue-700 hover:text-blue-800 font-medium">Копировать</button>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="bg-blue-50/50 rounded-2xl border border-blue-200/80 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Закрывающие документы для бухгалтерии</h3>
                    <p class="mt-1 text-base text-slate-600">Работаем по ЭДО (Контур.Диадок, СБИС) или отправляем оригиналы актов Почтой России.</p>
                </div>
                <a href="{{ route('legal.terms') }}" class="shrink-0 inline-flex justify-center items-center px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-base font-semibold rounded-xl transition-colors">
                    Открыть оферту
                </a>
            </div>
        </section>
    </main>

    <footer class="bg-[#F8F9FA] border-t border-slate-200 text-base text-slate-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="font-bold text-base text-slate-900 mb-2">{{ config('app.name', 'ЛентаАИ') }}</div>
                <p class="leading-relaxed">Программный комплекс для автоматизированного мониторинга открытых источников и редакционной обработки текстовых материалов.</p>
            </div>
            <div>
                <div class="font-semibold text-slate-900 mb-2">Правовые документы</div>
                <ul class="space-y-2">
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-blue-700 underline underline-offset-2">Пользовательское соглашение (Публичная оферта)</a></li>
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-blue-700 underline underline-offset-2">Политика обработки персональных данных</a></li>
                    <li><a href="{{ url()->current() }}" class="text-blue-700 font-medium">Реквизиты организации</a></li>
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

    <script>
        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const orig = btn.textContent;
                navigator.clipboard.writeText(btn.dataset.copy);
                btn.textContent = 'Скопировано';
                setTimeout(() => btn.textContent = orig, 2000);
            });
        });
    </script>
</body>
</html>
