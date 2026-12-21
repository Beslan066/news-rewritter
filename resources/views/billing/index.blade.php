@extends('layouts.app')

@section('title', 'Тарифы и оплата')

@section('content')
<div class="space-y-8">
    <!-- Карточки тарифов -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $code => $plan)
            <div class="bg-white rounded-xl border {{ !empty($plan['popular']) ? 'border-indigo-600 ring-1 ring-indigo-600' : 'border-slate-200' }} shadow-sm p-6 flex flex-col justify-between relative">
                @if(!empty($plan['popular']))
                    <span class="absolute -top-3 right-6 bg-indigo-600 text-white text-[11px] font-semibold px-3 py-0.5 rounded-full">
                        Популярный
                    </span>
                @endif

                <div>
                    <h3 class="text-lg font-bold text-slate-800">{{ $plan['name'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $plan['desc'] }}</p>

                    <div class="mt-5 flex items-baseline">
                        <span class="text-3xl font-bold text-slate-900">{{ number_format($plan['price'], 0, '.', ' ') }} ₽</span>
                        <span class="text-xs text-slate-500 ml-1.5">/ 30 дней</span>
                    </div>

                    <ul class="mt-6 space-y-2.5 text-sm text-slate-600 border-t border-slate-100 pt-5">
                        <li class="flex items-center">
                            <span class="text-emerald-500 mr-2">✓</span>
                            <strong>{{ number_format($plan['tokens'], 0, '.', ' ') }}</strong>&nbsp;токенов ({{ $plan['approx_news'] }})
                        </li>
                        <li class="flex items-center">
                            <span class="text-emerald-500 mr-2">✓</span>
                            Парсинг сайтов, RSS и Telegram
                        </li>
                        <li class="flex items-center">
                            <span class="text-emerald-500 mr-2">✓</span>
                            Неограниченное число промптов
                        </li>
                    </ul>
                </div>

                <form action="{{ route('billing.checkout') }}" method="POST" class="mt-6">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $code }}">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-lg text-sm font-semibold transition-colors {{ !empty($plan['popular']) ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-slate-900 hover:bg-slate-800 text-white' }}">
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
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Дата</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Тариф</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Сумма</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($payments as $payment)
                    <tr>
                        <td class="px-6 py-4 text-slate-600">{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $plans[$payment->plan_code]['name'] ?? $payment->plan_code }}</td>
                        <td class="px-6 py-4 text-slate-800">{{ number_format($payment->amount, 0, '.', ' ') }} ₽</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $payment->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $payment->status === 'paid' ? 'Оплачен' : 'Ожидает' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-xs text-slate-500">Платежей пока не было.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
