<?php

namespace App\Services\Payments;

use App\Models\Finance\Payment;

class KhaltiGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'khalti';
    }

    public function initiate(Payment $payment, array $options = []): array
    {
        $cfg = config('payments.gateways.khalti', []);

        return [
            'gateway' => $this->name(),
            'endpoint' => $cfg['endpoint'] ?? '',
            'method' => 'POST',
            'configured' => !empty($cfg['secret_key']),
            'payload' => [
                'return_url' => $options['success_url'] ?? route('payments.callback', ['gateway' => 'khalti']),
                'website_url' => config('app.url'),
                'amount' => (int) round(((float) $payment->amount) * 100), // paisa
                'purchase_order_id' => $payment->payment_number,
                'purchase_order_name' => $options['description'] ?? 'Travel Booking Payment',
            ],
        ];
    }

    public function verify(array $payload): array
    {
        $status = strtolower((string) ($payload['status'] ?? ''));

        return [
            'verified' => $status === 'completed' && !empty($payload['pidx']) && !empty($payload['verified_by_lookup']),
            'reference' => $payload['transaction_id'] ?? $payload['pidx'] ?? null,
            'amount' => isset($payload['total_amount']) ? ((float) $payload['total_amount']) / 100 : 0.0,
            'raw' => $payload,
        ];
    }
}
