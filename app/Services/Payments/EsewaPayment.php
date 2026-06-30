<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EsewaPayment implements PaymentGatewayInterface
{
    private string $merchantCode;
    private string $secretKey;
    private string $baseUrl;
    private string $statusCheckUrl;

    public function __construct()
    {
        $env = config('esewa.environment', 'sandbox');
        $this->merchantCode = config('esewa.merchant_code');
        $this->secretKey = config('esewa.secret_key');
        $this->baseUrl = config("esewa.urls.{$env}");
        $this->statusCheckUrl = config("esewa.status_check.{$env}");
    }

    public function initiate(array $data): array
    {
        $transactionUuid = $data['transaction_uuid'];
        $totalAmount = $data['total_amount'];
        $taxAmount = $data['tax_amount'] ?? 0;
        $productServiceCharge = $data['product_service_charge'] ?? 0;
        $productDeliveryCharge = $data['product_delivery_charge'] ?? 0;

        // Build signature message string
        $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$this->merchantCode}";
        $signature = base64_encode(hash_hmac('sha256', $message, $this->secretKey, true));

        return [
            'url' => $this->baseUrl . '/api/epay/main/v2/form',
            'method' => 'POST',
            'fields' => [
                'amount' => $totalAmount - $taxAmount - $productServiceCharge - $productDeliveryCharge,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'transaction_uuid' => $transactionUuid,
                'product_code' => $this->merchantCode,
                'product_service_charge' => $productServiceCharge,
                'product_delivery_charge' => $productDeliveryCharge,
                'success_url' => route('payment.esewa.success'),
                'failure_url' => route('payment.esewa.failure'),
                'signed_field_names' => 'total_amount,transaction_uuid,product_code',
                'signature' => $signature,
            ],
        ];
    }

    public function verify(array $data): bool
    {
        try {
            // Decode the base64 response data from eSewa
            $responseData = json_decode(base64_decode($data['data'] ?? ''), true);

            if (!$responseData) {
                Log::error('eSewa: Failed to decode response data');
                return false;
            }

            $transactionUuid = $responseData['transaction_uuid'] ?? '';
            $totalAmount = $responseData['total_amount'] ?? '';
            $status = $responseData['status'] ?? '';

            // Verify signature
            $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$this->merchantCode}";
            $expectedSignature = base64_encode(hash_hmac('sha256', $message, $this->secretKey, true));

            if (($responseData['signature'] ?? '') !== $expectedSignature) {
                Log::error('eSewa: Signature verification failed', [
                    'expected' => $expectedSignature,
                    'received' => $responseData['signature'] ?? 'none',
                ]);
                return false;
            }

            // Server-side status check (never trust client-side alone)
            $statusResponse = Http::withHeaders([
                'Accept' => 'application/json',
            ])->get($this->statusCheckUrl, [
                'product_code' => $this->merchantCode,
                'total_amount' => $totalAmount,
                'transaction_uuid' => $transactionUuid,
            ]);

            if ($statusResponse->successful()) {
                $statusData = $statusResponse->json();
                return ($statusData['status'] ?? '') === 'COMPLETE';
            }

            Log::error('eSewa: Status check failed', [
                'status' => $statusResponse->status(),
                'body' => $statusResponse->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('eSewa verification error: ' . $e->getMessage());
            return false;
        }
    }

    public function getMethod(): string
    {
        return 'esewa';
    }
}
