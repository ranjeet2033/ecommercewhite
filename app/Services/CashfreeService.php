<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CashfreeService
{
    protected ?string $appId;
    protected ?string $secretKey;
    protected string $env;
    protected bool $isMock = true;

    public function __construct()
    {
        $this->appId = Setting::getVal('cashfree_app_id') ?: env('CASHFREE_APP_ID');
        $this->secretKey = Setting::getVal('cashfree_secret_key') ?: env('CASHFREE_SECRET_KEY');
        $this->env = strtolower((string) (Setting::getVal('cashfree_env') ?: env('CASHFREE_ENV', 'sandbox')));

        if (!in_array($this->env, ['sandbox', 'production'], true)) {
            $this->env = 'sandbox';
        }

        if (!empty($this->appId) && !empty($this->secretKey)) {
            $this->isMock = false;
        }
    }

    protected function baseUrl(): string
    {
        return $this->env === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }

    public function createOrder($amount, string $receiptId, string $customerName, string $customerEmail, string $customerPhone, string $returnUrl): array
    {
        $cfOrderId = preg_replace('/[^A-Za-z0-9_-]/', '', $receiptId) . '_' . strtoupper(Str::random(4));
        $cleanPhone = preg_replace('/[^0-9]/', '', $customerPhone);
        if (strlen($cleanPhone) < 10) {
            $cleanPhone = '9999999999';
        } elseif (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, -10);
        }

        if ($this->isMock) {
            Log::info("Cashfree mock order created for {$receiptId} (Amount: {$amount})");
            return [
                'cf_order_id' => $cfOrderId,
                'order_id' => $cfOrderId,
                'payment_session_id' => 'session_mock_' . strtolower(Str::random(20)),
                'environment' => $this->env,
                'is_mock' => true,
            ];
        }

        try {
            $response = Http::withHeaders([
                'x-client-id' => $this->appId,
                'x-client-secret' => $this->secretKey,
                'x-api-version' => '2023-08-01',
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl() . '/orders', [
                'order_id' => $cfOrderId,
                'order_amount' => round((float) $amount, 2),
                'order_currency' => 'INR',
                'customer_details' => [
                    'customer_id' => 'cust_' . substr(md5($customerEmail), 0, 12),
                    'customer_name' => $customerName ?: 'Customer',
                    'customer_email' => $customerEmail,
                    'customer_phone' => $cleanPhone,
                ],
                'order_meta' => [
                    'return_url' => $returnUrl . '?cf_order_id={order_id}',
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'cf_order_id' => $data['order_id'] ?? $cfOrderId,
                    'order_id' => $data['order_id'] ?? $cfOrderId,
                    'payment_session_id' => $data['payment_session_id'] ?? '',
                    'environment' => $this->env,
                    'is_mock' => empty($data['payment_session_id']),
                ];
            }

            Log::error('Cashfree Order API Failed: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('Cashfree Order API Exception: ' . $e->getMessage());
        }

        return [
            'cf_order_id' => $cfOrderId,
            'order_id' => $cfOrderId,
            'payment_session_id' => 'session_mock_' . strtolower(Str::random(20)),
            'environment' => $this->env,
            'is_mock' => true,
        ];
    }

    public function verifyOrderStatus(string $cfOrderId): array
    {
        if ($this->isMock || str_starts_with($cfOrderId, 'MOCK_')) {
            return [
                'verified' => true,
                'payment_id' => 'cf_mock_' . strtolower(Str::random(12)),
                'status' => 'PAID',
            ];
        }

        try {
            $response = Http::withHeaders([
                'x-client-id' => $this->appId,
                'x-client-secret' => $this->secretKey,
                'x-api-version' => '2023-08-01',
            ])->get($this->baseUrl() . '/orders/' . urlencode($cfOrderId));

            if ($response->successful()) {
                $data = $response->json();
                $status = strtoupper((string) ($data['order_status'] ?? ''));
                if ($status === 'PAID') {
                    return [
                        'verified' => true,
                        'payment_id' => $data['cf_order_id'] ?? $cfOrderId,
                        'status' => $status,
                    ];
                }
                return [
                    'verified' => false,
                    'status' => $status ?: 'PENDING',
                ];
            }

            Log::error('Cashfree Verify API Failed: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('Cashfree Verify Exception: ' . $e->getMessage());
        }

        return [
            'verified' => false,
            'status' => 'FAILED',
        ];
    }

    public function isMockMode(): bool
    {
        return $this->isMock;
    }

    public function getEnvironment(): string
    {
        return $this->env;
    }
}
