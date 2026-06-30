<?php

namespace App\Services;

use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Payments\EsewaPayment;
use App\Services\Payments\KhaltiPayment;
use App\Services\Payments\CodPayment;
use InvalidArgumentException;

class PaymentService
{
    /**
     * Resolve the payment gateway by method name.
     */
    public static function resolve(string $method): PaymentGatewayInterface
    {
        return match ($method) {
            'esewa' => new EsewaPayment(),
            'khalti' => new KhaltiPayment(),
            'cod' => new CodPayment(),
            default => throw new InvalidArgumentException("Unsupported payment method: {$method}"),
        };
    }

    /**
     * Get all available payment methods.
     */
    public static function availableMethods(): array
    {
        return [
            'esewa' => [
                'name' => 'eSewa',
                'icon' => 'esewa',
                'description' => 'Pay with eSewa digital wallet',
            ],
            'khalti' => [
                'name' => 'Khalti',
                'icon' => 'khalti',
                'description' => 'Pay with Khalti digital wallet',
            ],
            'cod' => [
                'name' => 'Cash on Delivery',
                'icon' => 'cash',
                'description' => 'Pay when you receive your order',
            ],
        ];
    }
}
