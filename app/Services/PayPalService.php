<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PayPalService
{
    private string $mode;
    private string $clientId;
    private string $clientSecret;
    private string $baseUrl;
    private string $returnUrl;
    private string $cancelUrl;

    public function __construct()
    {
        $this->mode         = config('services.paypal.mode', 'sandbox');
        $this->clientId     = config('services.paypal.client_id');
        $this->clientSecret = config('services.paypal.client_secret');
        $this->returnUrl    = config('services.paypal.return_url');
        $this->cancelUrl    = config('services.paypal.cancel_url');
        $this->baseUrl      = $this->mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function getAccessToken(): ?string
    {
        return Cache::remember('paypal_access_token_' . $this->mode, 30000, function () {
            try {
                $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
                    ->asForm()
                    ->post("{$this->baseUrl}/v1/oauth2/token", [
                        'grant_type' => 'client_credentials',
                    ]);

                if ($response->successful()) {
                    return $response->json('access_token');
                }

                Log::error('PayPal token failed', ['response' => $response->body()]);
                return null;
            } catch (\Exception $e) {
                Log::error('PayPal token exception', ['error' => $e->getMessage()]);
                return null;
            }
        });
    }

    public function createOrder(float $amount, string $currency, string $description, string $paymentId): array
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return ['success' => false, 'message' => 'Could not connect to PayPal. Please try again.'];
        }

        try {
            $response = Http::withToken($token)
                ->post("{$this->baseUrl}/v2/checkout/orders", [
                    'intent'              => 'CAPTURE',
                    'purchase_units'      => [[
                        'reference_id'   => (string) $paymentId,
                        'description'    => $description,
                        'amount'         => [
                            'currency_code' => strtoupper($currency),
                            'value'         => number_format($amount, 2, '.', ''),
                        ],
                    ]],
                    'application_context' => [
                        'return_url'          => $this->returnUrl,
                        'cancel_url'          => $this->cancelUrl,
                        'brand_name'          => 'Smart Trader',
                        'landing_page'        => 'LOGIN',
                        'user_action'         => 'PAY_NOW',
                        'shipping_preference' => 'NO_SHIPPING',
                    ],
                ]);

            $data = $response->json();

            Log::info('PayPal create order', ['amount' => $amount, 'order_id' => $data['id'] ?? null]);

            if (isset($data['id'])) {
                $approveLink = collect($data['links'])
                    ->firstWhere('rel', 'approve');

                return [
                    'success'      => true,
                    'order_id'     => $data['id'],
                    'approve_url'  => $approveLink['href'] ?? null,
                ];
            }

            return ['success' => false, 'message' => $data['message'] ?? 'PayPal order creation failed.'];

        } catch (\Exception $e) {
            Log::error('PayPal create order exception', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'PayPal service unavailable.'];
        }
    }

    public function captureOrder(string $orderId): array
    {
        $token = $this->getAccessToken();

        try {
            $response = Http::withToken($token)
                ->post("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");

            $data = $response->json();

            Log::info('PayPal capture', ['order_id' => $orderId, 'status' => $data['status'] ?? null]);

            if (($data['status'] ?? '') === 'COMPLETED') {
                $capture = $data['purchase_units'][0]['payments']['captures'][0] ?? [];
                return [
                    'success'    => true,
                    'capture_id' => $capture['id'] ?? null,
                    'payer_id'   => $data['payer']['payer_id'] ?? null,
                    'payer_email'=> $data['payer']['email_address'] ?? null,
                    'amount'     => $capture['amount']['value'] ?? null,
                    'currency'   => $capture['amount']['currency_code'] ?? null,
                ];
            }

            return ['success' => false, 'message' => 'Payment not completed.', 'data' => $data];

        } catch (\Exception $e) {
            Log::error('PayPal capture exception', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'PayPal capture failed.'];
        }
    }
}
