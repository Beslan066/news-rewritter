@extends('layouts.public')

@section('title', 'О платформе ЛентаИИ — разработчик ООО «ИНГТЕХ»')
@section('description', 'Узнайте больше о платформе ЛентаИИ и команде ООО «ИНГТЕХ». Как мы создали российский инструмент для автоматизации редакций СМИ и Telegram-каналов.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 space-y-10">
    <div>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 mt-1">
            О платформе «ЛентаИИ»
        </h1>
        <p class="mt-4 text-lg text-slate-600 leading-relaxed">
            «ЛентаИИ» — это российский программный комплекс для редакций средств массовой информации, пресс-служб и владельцев новостных Telegram-каналов, разработанный ИТ-компанией <strong>ООО «ИНГТЕХ»</strong>.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="text-2xl font-bold text-blue-700">100% РФ</div>
            <div class="text-sm font-semibold text-slate-900 mt-1">Локализация данных</div>
            <p class="text-sm text-slate-500 mt-1.5">Серверы и базы данных расположены в Москве (сегмент 152-ФЗ).</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="text-2xl font-bold text-blue-700">Окно 1 клика</div>
            <div class="text-sm font-semibold text-slate-900 mt-1">Единый цикл работы</div>
            <p class="text-sm text-slate-500 mt-1.5">От мониторинга источников до публикации в Telegram и CMS без сторонних костылей.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="text-2xl font-bold text-blue-700">B2B и B2C</div>
            <div class="text-sm font-semibold text-slate-900 mt-1">Официальный договор</div>
            <p class="text-sm text-slate-500 mt-1.5">Оплата картой с чеками 54-ФЗ или по безналу с УПД для юрлиц.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 space-y-5 text-base text-slate-700 leading-relaxed shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Почему мы создали «ЛентаИИ»</h2>
        <p>
            Ежедневно региональные редакции и авторы каналов сталкиваются с одной и той же проблемой: чтобы выпустить 15–20 актуальных заметок в день, нужно постоянно обновлять десятки вкладок ведомств, агентств и каналов, вручную переписывать сухие пресс-релизы и копировать их в админку сайта.
        </p>
        <p>
            Существующие решения на рынке либо требуют сложных зарубежных связок и оплаты иностранными картами, либо работают как слепые автопостеры, которые сжигают бюджет на дубликаты и допускают фактические ошибки.
        </p>
        <p>
            В «ЛентаИИ» мы объединили надежный отечественный парсинг, умную маршрутизацию языковых моделей и прямой экспорт в Telegram, WordPress, Drupal и 1С-Битрикс — сохранив полный контроль редактора над каждым публикуемым словом.
        </p>
    </div>
</div>
@endsection
