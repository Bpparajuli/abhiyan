<?php

namespace App\Services\Payments;

use App\Models\Finance\Payment;

class StripeGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'stripe';
    }

    public function initiate(Payment $payment, array $options = []): array
    {
        $cfg = config('payments.gateways.stripe', []);

        return [
            'gateway' => $this->name(),
            'configured' => !empty($cfg['secret_key']) && !empty($cfg['public_key']),
            'public_key' => $cfg['public_key'] ?? '',
            'currency' => strtolower($payment->currency ?: ($cfg['currency'] ?? 'usd')),
            'amount_minor' => (int) round(((float) $payment->amount) * 100),
            'metadata' => [
                'payment_number' => $payment->payment_number,
                'booking_id' => $payment->booking_id,
                'invoice_id' => $payment->invoice_id,
            ],
        ];
    }

    public function verify(array $payload): array
    {
        $secret = (string) config('payments.gateways.stripe.webhook_secret', '');
        $sigHeader = (string) ($payload['_signature'] ?? '');
        $rawBody = (string) ($payload['_raw_body'] ?? '');

        if ($secret === '' || $sigHeader === '' || $rawBody === '') {
            return ['verified' => false, 'reference' => null, 'amount' => 0.0, 'raw' => $payload];
        }

        // Parse Stripe-Signature header: t=timestamp,v1=signature
        $parts = [];
        foreach (explode(',', $sigHeader) as $item) {
            [$k, $v] = array_pad(explode('=', trim($item), 2), 2, '');
            $parts[$k] = $v;
        }

        if (empty($parts['t']) || empty($parts['v1'])) {
            return ['verified' => false, 'reference' => null, 'amount' => 0.0, 'raw' => $payload];
        }

        $expected = hash_hmac('sha256', $parts['t'] . '.' . $rawBody, $secret);
        $sigOk = hash_equals($expected, $parts['v1']);
        $object = $payload['data']['object'] ?? [];

        return [
            'verified' => $sigOk && ($payload['type'] ?? '') === 'payment_intent.succeeded',
            'reference' => $object['id'] ?? null,
            'amount' => isset($object['amount_received']) ? ((float) $object['amount_received']) / 100 : 0.0,
            'raw' => $payload,
        ];
    }
}
