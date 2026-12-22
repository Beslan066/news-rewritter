<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">Вход в рабочий кабинет</h1>
        <p class="text-sm text-slate-500 mt-1">Введите данные вашей учетной записи</p>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <!-- Антибот-ловушки -->
        <input type="hidden" name="_form_loaded_at" value="{{ time() }}">
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-sm font-medium text-slate-700">Пароль</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">
                        Забыли пароль?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
            <label for="remember_me" class="ms-2 text-sm text-slate-600">Запомнить меня на этом устройстве</label>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
            Войти
        </button>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
            Еще нет аккаунта?
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Зарегистрироваться</a>
        </div>
    </form>
</x-guest-layout>
