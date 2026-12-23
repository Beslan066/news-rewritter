@extends('layouts.app')

@section('title', 'Управление пользователями')

@section('content')
<div class="space-y-6">

    <!-- Поиск и фильтр -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <select name="filter" onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm text-slate-700 py-2 pl-3 pr-8 focus:border-blue-600 focus:ring-blue-600">
                <option value="">Все пользователи</option>
                <option value="paid" {{ request('filter') === 'paid' ? 'selected' : '' }}>С активной подпиской</option>
                <option value="unpaid" {{ request('filter') === 'unpaid' ? 'selected' : '' }}>Без подписки / истекла</option>
            </select>

            <div class="flex items-center gap-2 flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Имя или email пользователя..."
                       class="w-full rounded-lg border-slate-300 text-sm py-2 px-3 focus:border-blue-600 focus:ring-blue-600">
                <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
                    Найти
                </button>
            </div>
        </form>
    </div>

    <!-- Таблица пользователей -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Пользователь</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Тариф и баланс</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Перс. скидка</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-slate-500 uppercase">Действия</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($users as $u)
                        <tr x-data="{ grantOpen: false }" class="{{ !$u->is_active ? 'bg-red-50/40' : '' }}">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900 flex items-center gap-2">
                                    <span>{{ $u->name }}</span>
                                    @if($u->is_admin)
                                        <span class="px-2 py-0.5 text-[10px] rounded bg-slate-900 text-white">Админ</span>
                                    @endif
                                    @if(!$u->is_active)
                                        <span class="px-2 py-0.5 text-[10px] rounded bg-red-100 text-red-700">Заблокирован</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">{{ $u->email }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    Источников: {{ $u->sources_count }} • Новостей: {{ $u->articles_count }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                @if($u->hasActiveSubscription())
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        {{ $u->plan_name ?? 'Активен' }} до {{ $u->subscription_ends_at->format('d.m.Y') }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                        Не оплачен
                                    </span>
                                @endif
                                <div class="text-xs text-slate-700 font-medium mt-1.5">
                                    Токенов: {{ number_format($u->token_balance, 0, '.', ' ') }}
                                </div>
                            </td>

                            <!-- Форма установки персональной скидки -->
                            <td class="px-5 py-4">
                                <form action="{{ route('admin.users.discount', $u) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="personal_discount" value="{{ $u->personal_discount }}" min="0" max="90"
                                           class="w-16 rounded-lg border-slate-300 text-xs py-1.5 px-2 focus:border-blue-600 focus:ring-blue-600">
                                    <span class="text-xs text-slate-500">%</span>
                                    <button type="submit" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-lg">
                                        Ок
                                    </button>
                                </form>
                            </td>

                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button" x-on:click="grantOpen = !grantOpen"
                                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                    Выдать тариф
                                </button>

                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle', $u) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:text-red-600">
                                            {{ $u->is_active ? 'Блок' : 'Разблок' }}
                                        </button>
                                    </form>
                                @endif

                                <!-- Выдвижная форма ручной выдачи тарифа -->
                                <div x-show="grantOpen" x-cloak class="mt-3 p-4 bg-slate-50 rounded-xl border border-slate-200 text-left">
                                    <form action="{{ route('admin.users.grant', $u) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                                        @csrf
                                        <div>
                                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Тариф</label>
                                            <select name="plan_code" class="w-full rounded-lg border-slate-300 text-xs py-1.5">
                                                @foreach($plans as $code => $p)
                                                    <option value="{{ $code }}">{{ $p['name'] }} ({{ number_format($p['tokens'], 0, '.', ' ') }} ток.)</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Срок (мес.)</label>
                                            <select name="months" class="w-full rounded-lg border-slate-300 text-xs py-1.5">
                                                <option value="1">1 месяц</option>
                                                <option value="3">3 месяца</option>
                                                <option value="6">6 месяцев</option>
                                                <option value="12">12 месяцев</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Бонус токенов</label>
                                            <input type="number" name="bonus_tokens" value="0" min="0" step="1000"
                                                   class="w-full rounded-lg border-slate-300 text-xs py-1.5">
                                        </div>

                                        <button type="submit" class="w-full py-1.5 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                            Активировать
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $users->links() }}
    </div>
</div>
@endsection
