<?php

namespace App\Services\Payments;

class CodPayment implements PaymentGatewayInterface
{
    public function initiate(array $data): array
    {
        // COD doesn't need external gateway — order is placed with pending payment
        return [
            'success' => true,
            'payment_status' => 'pending',
            'message' => 'Cash on Delivery — payment will be collected upon delivery.',
        ];
    }

    public function verify(array $data): bool
    {
        // COD verification happens manually when delivery is confirmed
        return true;
    }

    public function getMethod(): string
    {
        return 'cod';
    }
}
