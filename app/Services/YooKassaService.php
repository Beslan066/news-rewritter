<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Exception;

class YooKassaService
{
    protected string $shopId;
    protected string $secretKey;
    protected string $apiUrl = 'https://api.yookassa.ru/v3/payments';

    public function __construct()
    {
        $this->shopId = (string) config('services.yookassa.shop_id');
        $this->secretKey = (string) config('services.yookassa.secret_key');
    }

    public function isConfigured(): bool
    {
        return !empty($this->shopId) && !empty($this->secretKey);
    }

    /**
     * Создает платеж в ЮKassa и возвращает ссылку для перехода на оплату
     */
    public function createPayment(Payment $payment, string $planName): string
    {
        $user = $payment->user;
        $amountFormatted = number_format($payment->amount, 2, '.', '');
        $description = "Оплата тарифа «{$planName}» ({$payment->tokens_amount} токенов) в сервисе " . config('app.name');

        $response = Http::withBasicAuth($this->shopId, $this->secretKey)
            ->withHeaders([
                'Idempotence-Key' => (string) Str::uuid(),
                'Content-Type' => 'application/json',
            ])
            ->post($this->apiUrl, [
                'amount' => [
                    'value' => $amountFormatted,
                    'currency' => 'RUB',
                ],
                'capture' => true,
                'confirmation' => [
                    'type' => 'redirect',
                    'return_url' => route('billing.index', ['check_payment' => $payment->id]),
                ],
                'description' => $description,
                'metadata' => [
                    'payment_id' => $payment->id,
                    'user_id' => $user->id,
                ],
                // Данные чека для соблюдения 54-ФЗ (если подключена онлайн-касса в ЮKassa)
                'receipt' => [
                    'customer' => [
                        'email' => $user->email,
                    ],
                    'items' => [
                        [
                            'description' => mb_substr($description, 0, 128),
                            'quantity' => '1.00',
                            'amount' => [
                                'value' => $amountFormatted,
                                'currency' => 'RUB',
                            ],
                            'vat_code' => 1, // 1 — без НДС (для ООО на УСН)
                            'payment_mode' => 'full_prepayment',
                            'payment_subject' => 'service',
                        ],
                    ],
                ],
            ]);

        if ($response->failed()) {
            throw new Exception('Ошибка создания платежа ЮKassa: ' . $response->body());
        }

        $data = $response->json();

        // Сохраняем ID платежа из ЮKassa в нашу базу
        $payment->update([
            'external_id' => $data['id'] ?? null,
        ]);

        return $data['confirmation']['confirmation_url']
            ?? throw new Exception('ЮKassa не вернула ссылку на оплату.');
    }

    /**
     * Проверяет актуальный статус платежа в ЮKassa по его external_id
     */
    public function getPaymentStatus(string $externalId): string
    {
        $response = Http::withBasicAuth($this->shopId, $this->secretKey)
            ->get("{$this->apiUrl}/{$externalId}");

        if ($response->failed()) {
            return 'pending';
        }

        return (string) $response->json('status', 'pending');
    }
}
