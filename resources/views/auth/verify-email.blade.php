<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Подтвердите почту</h1>
        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Мы отправили письмо со ссылкой для активации на указанный вами адрес. Если письмо не пришло, проверьте папку Спам или нажмите кнопку ниже для повторной отправки.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">
            Новая ссылка для подтверждения отправлена на вашу электронную почту.
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                Отправить письмо повторно
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center pt-2">
            @csrf
            <button type="submit" class="text-xs font-medium text-slate-500 hover:text-slate-900 underline">
                Выйти из учетной записи
            </button>
        </form>
    </div>
</x-guest-layout>
