<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\YooKassaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class BillingController extends Controller
{
    public static function getPlans(): array
    {
        return [
            'start' => [
                'name' => 'Старт',
                'price' => 990,
                'tokens' => 200000,
                'max_sources' => 10,
                'approx_news' => 'до 150 новостей / мес',
                'desc' => 'До 10 источников, свои промпты и рерайт в кабинете.',
            ],
            'editorial' => [
                'name' => 'Редакция',
                'price' => 2490,
                'tokens' => 700000,
                'max_sources' => 25,
                'approx_news' => 'до 700 новостей / мес',
                'desc' => 'До 25 источников + прямая публикация в Telegram-каналы в 1 клик.',
                'popular' => true,
            ],
            'media' => [
                'name' => 'Медиахолдинг',
                'price' => 5990,
                'tokens' => 2000000,
                'max_sources' => 100,
                'approx_news' => 'до 1 000 новостей / мес',
                'desc' => 'До 100 источников + публикация в Telegram и автовыгрузка на сайты.',
            ],
        ];
    }

    public static function getPeriods(): array
    {
        return [
            1  => ['label' => '1 месяц',    'discount' => 0,  'badge' => null],
            3  => ['label' => '3 месяца',   'discount' => 10, 'badge' => '-10%'],
            6  => ['label' => '6 месяцев',  'discount' => 15, 'badge' => '-15%'],
            12 => ['label' => '12 месяцев', 'discount' => 20, 'badge' => '-20%'],
        ];
    }

    public function index(Request $request, YooKassaService $yooKassa)
    {
        if ($request->filled('check_payment') && $yooKassa->isConfigured()) {
            $payment = Payment::where('id', $request->input('check_payment'))
                ->where('user_id', auth()->id())
                ->where('status', 'pending')
                ->first();

            if ($payment && $payment->external_id) {
                if ($yooKassa->getPaymentStatus($payment->external_id) === 'succeeded') {
                    $this->activateSubscription($payment);
                    return redirect()->route('dashboard')
                        ->with('success', 'Оплата прошла успешно! Тариф активирован, токены зачислены на баланс.');
                }
            }
        }

        $plans = self::getPlans();
        $periods = self::getPeriods();
        $payments = Payment::where('user_id', auth()->id())->latest()->take(10)->get();

        return view('billing.index', compact('plans', 'periods', 'payments'));
    }

    public function checkout(Request $request, YooKassaService $yooKassa)
    {
        $plans = self::getPlans();
        $periods = self::getPeriods();

        $planCode = $request->input('plan');
        $months = (int) $request->input('months', 1);

        abort_unless(isset($plans[$planCode]) && isset($periods[$months]), 404);

        $plan = $plans[$planCode];
        $discount = $periods[$months]['discount'];

        // Внутри checkout() в app/Http/Controllers/BillingController.php:
        $periodDiscount = $periods[$months]['discount'];
        $personalDiscount = (int) (auth()->user()->personal_discount ?? 0);
        // Берем максимальную из двух скидок (либо суммируем с потолком 90% — здесь берем максимальную):
        $finalDiscount = max($periodDiscount, $personalDiscount);

        // Считаем итоговую сумму со скидкой и суммарный пакет токенов за весь период
        $totalAmount = (int) round(($plan['price'] * $months) * (1 - $finalDiscount / 100));
        $totalTokens = (int) ($plan['tokens'] * $months);

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'plan_code' => $planCode,
            'months' => $months,
            'amount' => $totalAmount,
            'tokens_amount' => $totalTokens,
            'status' => 'pending',
        ]);

        if (!$yooKassa->isConfigured()) {
            $this->activateSubscription($payment);
            return redirect()->route('dashboard')
                ->with('success', "Демо-режим: тариф «{$plan['name']}» на {$months} мес. активирован.");
        }

        try {
            $confirmationUrl = $yooKassa->createPayment($payment, "{$plan['name']} ({$months} мес.)");
            return redirect()->away($confirmationUrl);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            $payment->update(['status' => 'canceled']);
            return redirect()->route('billing.index')
                ->with('error', 'Не удалось создать платеж в ЮKassa. Попробуйте позже.');
        }
    }

    public function webhook(Request $request, YooKassaService $yooKassa)
    {
        $event = $request->input('event');
        $object = $request->input('object');

        if ($event !== 'payment.succeeded' || empty($object['id'])) {
            return response()->json(['status' => 'ignored']);
        }

        if ($yooKassa->getPaymentStatus($object['id']) !== 'succeeded') {
            return response()->json(['status' => 'unverified'], 400);
        }

        $payment = Payment::where('external_id', $object['id'])->first();
        if ($payment && $payment->status !== 'paid') {
            $this->activateSubscription($payment);
        }

        return response()->json(['status' => 'ok']);
    }

    public function activateSubscription(Payment $payment): void
    {
        if ($payment->status === 'paid') {
            return;
        }

        $plans = self::getPlans();
        $plan = $plans[$payment->plan_code];
        $user = $payment->user;
        $months = max(1, (int) ($payment->months ?? 1));

        $payment->update(['status' => 'paid']);

        $baseDate = ($user->subscription_ends_at && $user->subscription_ends_at->isFuture())
            ? $user->subscription_ends_at
            : now();

        $user->update([
            'plan_name' => $plan['name'],
            'token_balance' => $user->token_balance + $payment->tokens_amount,
            'subscription_ends_at' => $baseDate->addDays(30 * $months),
            'is_active' => true,
        ]);
    }
}
