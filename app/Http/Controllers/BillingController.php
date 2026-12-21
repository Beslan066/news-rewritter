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
                'approx_news' => '~200 новостей',
                'desc' => 'Для личных блогов и небольших Telegram-каналов.',
            ],
            'editorial' => [
                'name' => 'Редакция',
                'price' => 2490,
                'tokens' => 700000,
                'approx_news' => '~700 новостей',
                'desc' => 'Оптимально для региональных СМИ и сетки каналов.',
                'popular' => true,
            ],
            'media' => [
                'name' => 'Медиахолдинг',
                'price' => 5990,
                'tokens' => 2000000,
                'approx_news' => '~2 000 новостей',
                'desc' => 'Максимальный объем и работа со сложными моделями Claude.',
            ],
        ];
    }

    public function index(Request $request, YooKassaService $yooKassa)
    {
        // Если пользователь вернулся с оплаты ЮKassa — дополнительно проверяем статус платежа
        if ($request->filled('check_payment') && $yooKassa->isConfigured()) {
            $payment = Payment::where('id', $request->input('check_payment'))
                ->where('user_id', auth()->id())
                ->where('status', 'pending')
                ->first();

            if ($payment && $payment->external_id) {
                $remoteStatus = $yooKassa->getPaymentStatus($payment->external_id);
                if ($remoteStatus === 'succeeded') {
                    $this->activateSubscription($payment);
                    return redirect()->route('dashboard')
                        ->with('success', 'Оплата прошла успешно! Тариф активирован, токены зачислены на баланс.');
                }
            }
        }

        $plans = self::getPlans();
        $payments = Payment::where('user_id', auth()->id())->latest()->take(10)->get();

        return view('billing.index', compact('plans', 'payments'));
    }

    public function checkout(Request $request, YooKassaService $yooKassa)
    {
        $plans = self::getPlans();
        $planCode = $request->input('plan');

        abort_unless(isset($plans[$planCode]), 404);
        $plan = $plans[$planCode];

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'plan_code' => $planCode,
            'amount' => $plan['price'],
            'tokens_amount' => $plan['tokens'],
            'status' => 'pending',
        ]);

        // Если ключи ЮKassa еще не вписаны в .env — работаем в тестовом режиме
        if (!$yooKassa->isConfigured()) {
            $this->activateSubscription($payment);
            return redirect()->route('dashboard')
                ->with('success', "Демо-режим: тариф «{$plan['name']}» активирован. Для приема реальных платежей укажите YOOKASSA_SHOP_ID и YOOKASSA_SECRET_KEY в .env.");
        }

        try {
            $confirmationUrl = $yooKassa->createPayment($payment, $plan['name']);
            return redirect()->away($confirmationUrl);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            $payment->update(['status' => 'canceled']);
            return redirect()->route('billing.index')
                ->with('error', 'Не удалось создать платеж в ЮKassa. Проверьте настройки магазина или попробуйте позже.');
        }
    }

    /**
     * Webhook от ЮKassa (укажите в личном кабинете ЮKassa: https://ваш-домен/webhooks/yookassa)
     */
    public function webhook(Request $request, YooKassaService $yooKassa)
    {
        $event = $request->input('event');
        $object = $request->input('object');

        if ($event !== 'payment.succeeded' || empty($object['id'])) {
            return response()->json(['status' => 'ignored']);
        }

        // Перепроверяем статус напрямую через API ЮKassa для защиты от поддельных запросов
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

        $payment->update(['status' => 'paid']);

        // Если подписка еще активна — продлеваем от текущей даты окончания, иначе от сегодня
        $baseDate = ($user->subscription_ends_at && $user->subscription_ends_at->isFuture())
            ? $user->subscription_ends_at
            : now();

        $user->update([
            'plan_name' => $plan['name'],
            'token_balance' => $user->token_balance + $plan['tokens'],
            'subscription_ends_at' => $baseDate->addDays(30),
            'is_active' => true,
        ]);
    }
}
