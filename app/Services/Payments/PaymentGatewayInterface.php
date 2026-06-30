<?php

namespace App\Services\Payments;

interface PaymentGatewayInterface
{
    /**
     * Initiate a payment and return redirect URL or form data.
     */
    public function initiate(array $data): array;

    /**
     * Verify a payment callback/response from the gateway.
     * Returns true if payment is verified as successful.
     */
    public function verify(array $data): bool;

    /**
     * Get the payment method identifier.
     */
    public function getMethod(): string;
}
