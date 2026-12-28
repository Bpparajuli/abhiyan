<?php

namespace App\Services\Payments;

use App\Models\Finance\Payment;

interface PaymentGatewayInterface
{
    public function name(): string;

    /**
     * Prepare checkout / redirect payload for the gateway.
     *
     * @return array<string, mixed>
     */
    public function initiate(Payment $payment, array $options = []): array;

    /**
     * Verify callback/webhook payload and return normalized result.
     *
     * @return array{verified: bool, reference: ?string, amount: float, raw: array<string, mixed>}
     */
    public function verify(array $payload): array;
}
