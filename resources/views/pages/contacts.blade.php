@extends('layouts.public')

@section('title', 'Контакты и реквизиты — ЛентаИИ (ООО «ИНГТЕХ»)')
@section('description', 'Контактная информация, юридический адрес и реквизиты ООО «ИНГТЕХ» — разработчика платформы ЛентаИИ.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 space-y-8">
    <div>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 mt-1">
            Контакты и поддержка
        </h1>
        <p class="mt-3 text-base text-slate-600">
            По вопросам подключения редакций, выставления счетов для юридических лиц и технической поддержки платформы «ЛентаИИ».
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Служба поддержки и отдел продаж</h2>
            <div class="space-y-3 text-sm text-slate-600">
                <div>
                    <div class="text-xs text-slate-400">Электронная почта</div>
                    <a href="mailto:support@lentaai.ru" class="text-base font-semibold text-blue-700 hover:underline">support@lentaai.ru</a>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Режим работы поддержки</div>
                    <div class="font-medium text-slate-800">Ежедневно с 09:00 до 21:00 (МСК)</div>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Для редакций и СМИ (B2B)</div>
                    <div>Подготовка договора, счета на оплату и закрывающих документов (УПД) в течение 1 рабочего дня.</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-sm space-y-3 text-sm text-slate-600">
            <h2 class="text-lg font-bold text-slate-900">Юридическое лицо</h2>
            <p><strong class="text-slate-800">ООО «ИНГТЕХ»</strong></p>
            <p><strong>Адрес:</strong> 386150, Республика Ингушетия, Назрановский район, с.п. Экажево, ул. Ахриева, д. 7</p>
            <p><strong>ИНН / КПП:</strong> 0600025663 / 060001001</p>
            <p><strong>ОГРН:</strong> 1260600002860</p>
            <div class="pt-2">
                <a href="{{ route('legal.requisites') }}" class="text-blue-700 font-semibold hover:underline">Полные банковские реквизиты →</a>
            </div>
        </div>
    </div>
</div>
@endsection
