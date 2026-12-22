<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Восстановление пароля</h1>
        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Укажите электронную почту, привязанную к вашему аккаунту. Мы отправим на неё ссылку для создания нового пароля.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_form_loaded_at" value="{{ time() }}">
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
            Отправить ссылку для сброса
        </button>

        <div class="pt-3 text-center">
            <a href="{{ route('login') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">← Вернуться ко входу</a>
        </div>
    </form>
</x-guest-layout>
