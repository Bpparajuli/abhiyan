<?php

namespace App\Services\Payments;

use App\Models\Finance\Payment;

class ManualGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'manual';
    }

    public function initiate(Payment $payment, array $options = []): array
    {
        return [
            'gateway' => $this->name(),
            'status' => 'pending',
            'instructions' => $options['instructions'] ?? 'Complete cash or bank transfer and confirm reference in admin panel.',
            'payment_number' => $payment->payment_number,
        ];
    }

    public function verify(array $payload): array
    {
        return [
            'verified' => !empty($payload['confirmed']),
            'reference' => $payload['reference'] ?? null,
            'amount' => (float) ($payload['amount'] ?? 0),
            'raw' => $payload,
        ];
    }
}
