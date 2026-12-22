<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">Создание аккаунта</h1>
        <p class="text-sm text-slate-500 mt-1">Настройте автоматический мониторинг и редактуру новостей</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <!-- Антибот-ловушки -->
        <input type="hidden" name="_form_loaded_at" value="{{ time() }}">
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Ваше имя или название редакции</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Пароль</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Повторите пароль</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </div>

        <!-- Обязательное юридическое согласие по 152-ФЗ -->
        <div class="pt-1">
            <label for="terms" class="inline-flex items-start">
                <input id="terms" type="checkbox" name="terms" required
                       class="rounded border-slate-300 text-blue-600 focus:ring-blue-600 mt-0.5">
                <span class="ms-2 text-xs text-slate-600 leading-relaxed">
                    Я принимаю условия <a href="{{ route('legal.terms') }}" target="_blank" class="text-blue-600 hover:underline font-medium">Публичной оферты</a> и даю согласие ООО «ИНГТЕХ» на обработку персональных данных согласно <a href="{{ route('legal.privacy') }}" target="_blank" class="text-blue-600 hover:underline font-medium">Политике ПДн</a>.
                </span>
            </label>
            @error('terms')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
            Создать аккаунт
        </button>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
            Уже зарегистрированы?
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Войти в кабинет</a>
        </div>
    </form>
</x-guest-layout>
