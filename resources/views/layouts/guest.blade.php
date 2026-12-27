<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Ингтех Редакция') }} — Авторизация</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Manrope', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="antialiased bg-[#F8F9FA] text-slate-800 selection:bg-blue-100 selection:text-blue-900">
    <div class="min-h-screen flex flex-col justify-between py-8 px-4 sm:px-6">
        
        <!-- Верхняя навигация -->
        <div class="max-w-md w-full mx-auto flex items-center justify-between">
            <a class="flex items-center space-x-2.5">
                <span class="font-bold text-xl tracking-tight text-slate-900">Лента<span class="text-blue-700">ИИ</span></span>
            </a>
            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">
                На главную
            </a>
        </div>

        <!-- Карточка формы -->
        <div class="max-w-md w-full mx-auto my-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            {{ $slot }}
        </div>

        <!-- Юридический подвал -->
        <div class="max-w-md w-full mx-auto text-center text-xs text-slate-400 space-y-1.5">
            <div>© {{ date('Y') }} ООО «ИНГТЕХ» (Республика Ингушетия, с.п. Экажево)</div>
            <div class="space-x-3">
                <a href="{{ route('legal.terms') }}" class="hover:text-slate-600 underline">Оферта</a>
                <span>•</span>
                <a href="{{ route('legal.privacy') }}" class="hover:text-slate-600 underline">Политика ПДн (152-ФЗ)</a>
            </div>
        </div>
    </div>
</body>
</html>
