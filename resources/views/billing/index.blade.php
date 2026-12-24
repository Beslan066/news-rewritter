@extends('layouts.app')

@section('title', 'Тарифы и оплата')

@section('content')
<div x-data="{
    months: 1,
    discounts: { 1: 0, 3: 10, 6: 15, 12: 20 },
    calcPrice(base) {
        return Math.round((base * this.months) * (1 - this.discounts[this.months] / 100)).toLocaleString('ru-RU');
    },
    calcTokens(base) {
        return (base * this.months).toLocaleString('ru-RU');
    }
}" class="space-y-8">

    <!-- Переключатель срока подписки -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-sm font-semibold text-slate-800">Период оплаты</h2>
            <p class="text-xs text-slate-500">При оплате на несколько месяцев действует скидка до 20%.</p>
        </div>

        <div class="inline-flex flex-wrap gap-1.5 bg-slate-100 p-1 rounded-xl">
            @foreach($periods as $m => $p)
                <button type="button"
                        x-on:click="months = {{ $m }}"
                        :class="months === {{ $m }} ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1.5">
                    <span>{{ $p['label'] }}</span>
                    @if($p['badge'])
                        <span class="px-1.5 py-0.5 text-[10px] rounded bg-emerald-100 text-emerald-800 font-bold">
                            {{ $p['badge'] }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    <!-- Карточки тарифов -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $code => $plan)
            <div class="bg-white rounded-xl border {{ !empty($plan['popular']) ? 'border-blue-600 ring-1 ring-blue-600' : 'border-slate-200' }} shadow-sm p-6 flex flex-col justify-between relative">
                @if(!empty($plan['popular']))
                    <span class="absolute -top-3 right-6 bg-blue-600 text-white text-[11px] font-semibold px-3 py-0.5 rounded-full">
                        Популярный
                    </span>
                @endif

                <div>
                    <h3 class="text-lg font-bold text-slate-800">{{ $plan['name'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $plan['desc'] }}</p>

                    <div class="mt-5 flex items-baseline">
                        <span class="text-3xl font-bold text-slate-900" x-text="calcPrice({{ $plan['price'] }}) + ' ₽'"></span>
                        <span class="text-xs text-slate-500 ml-1.5" x-text="'/ ' + (months * 30) + ' дн.'"></span>
                    </div>

                    <div x-show="months > 1" x-cloak class="mt-1 text-xs text-emerald-700 font-medium">
                        Экономия <span x-text="discounts[months] + '%'"></span> от базовой цены
                    </div>

                    <ul class="mt-6 space-y-2.5 text-sm text-slate-600 border-t border-slate-100 pt-5">
                        <li>
                            Пакет: <strong class="text-slate-900" x-text="calcTokens({{ $plan['tokens'] }})"></strong> токенов
                        </li>
                        <li>До <strong class="text-slate-900">{{ $plan['max_sources'] ?? 10 }}</strong> источников (сайты, RSS, Telegram)</li>
                        <li>Свои промпты и стили без лимита</li>
                        <li>Парсинг сайтов, RSS и Telegram</li>
                    </ul>
                </div>

                <form action="{{ route('billing.checkout') }}" method="POST" class="mt-6">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $code }}">
                    <input type="hidden" name="months" :value="months">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-lg text-sm font-semibold transition-colors {{ !empty($plan['popular']) ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-slate-900 hover:bg-slate-800 text-white' }}">
                        Оплатить тариф
                    </button>
                </form>
            </div>
        @endforeach
    </div>

    <!-- История платежей -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-800">История платежей</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Дата</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Тариф и срок</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Токены</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Сумма</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Статус</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($payments as $payment)
                        <tr>
                            <td class="px-6 py-4 text-slate-600">{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $plans[$payment->plan_code]['name'] ?? $payment->plan_code }}
                                <span class="text-xs text-slate-500">({{ $payment->months ?? 1 }} мес.)</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($payment->tokens_amount, 0, '.', ' ') }}</td>
                            <td class="px-6 py-4 text-slate-800 font-medium">{{ number_format($payment->amount, 0, '.', ' ') }} ₽</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $payment->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-amber-700' }}">
                                    {{ $payment->status === 'paid' ? 'Оплачен' : 'Ожидает' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-xs text-slate-500">Платежей пока не было.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
