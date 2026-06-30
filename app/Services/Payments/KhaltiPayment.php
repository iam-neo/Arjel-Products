<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KhaltiPayment implements PaymentGatewayInterface
{
    private string $secretKey;
    private string $baseUrl;

    public function __construct()
    {
        $env = config('khalti.environment', 'sandbox');
        $this->secretKey = config('khalti.secret_key');
        $this->baseUrl = config("khalti.urls.{$env}");
    }

    public function initiate(array $data): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/api/v2/epayment/initiate/', [
                'return_url' => route('payment.khalti.callback'),
                'website_url' => config('app.url'),
                'amount' => (int) ($data['total_amount'] * 100), // Convert to paisa
                'purchase_order_id' => $data['order_number'],
                'purchase_order_name' => 'Arjel Order #' . $data['order_number'],
                'customer_info' => [
                    'name' => $data['customer_name'] ?? '',
                    'phone' => $data['customer_phone'] ?? '',
                    'email' => $data['customer_email'] ?? '',
                ],
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'payment_url' => $responseData['payment_url'],
                    'pidx' => $responseData['pidx'],
                ];
            }

            Log::error('Khalti initiation failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to initiate Khalti payment',
            ];
        } catch (\Exception $e) {
            Log::error('Khalti initiation error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Payment service temporarily unavailable',
            ];
        }
    }

    public function verify(array $data): bool
    {
        try {
            $pidx = $data['pidx'] ?? '';

            if (empty($pidx)) {
                Log::error('Khalti: Missing pidx for verification');
                return false;
            }

            // Server-side lookup verification (never trust client-side)
            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->secretKey,
            ])->post($this->baseUrl . '/api/v2/epayment/lookup/', [
                'pidx' => $pidx,
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $status = $responseData['status'] ?? '';

                Log::info('Khalti verification response', $responseData);

                return $status === 'Completed';
            }

            Log::error('Khalti verification failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Khalti verification error: ' . $e->getMessage());
            return false;
        }
    }

    public function getMethod(): string
    {
        return 'khalti';
    }
}
