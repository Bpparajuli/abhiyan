<?php

namespace App\Services\Payments;

use App\Models\Finance\Payment;

class EsewaGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'esewa';
    }

    public function initiate(Payment $payment, array $options = []): array
    {
        $cfg = config('payments.gateways.esewa', []);
        $amount = number_format((float) $payment->amount, 2, '.', '');
        $productCode = (string) ($cfg['merchant_code'] ?? 'EPAYTEST');
        $transactionUuid = $payment->payment_number;
        $signedFields = 'total_amount,transaction_uuid,product_code';
        $message = "total_amount={$amount},transaction_uuid={$transactionUuid},product_code={$productCode}";
        $secret = (string) ($cfg['secret_key'] ?? '');

        return [
            'gateway' => $this->name(),
            'endpoint' => $cfg['endpoint'] ?? '',
            'method' => 'POST',
            'fields' => [
                'amount' => $amount,
                'tax_amount' => '0',
                'total_amount' => $amount,
                'transaction_uuid' => $transactionUuid,
                'product_code' => $productCode,
                'product_service_charge' => '0',
                'product_delivery_charge' => '0',
                'success_url' => $options['success_url'] ?? route('payments.callback', ['gateway' => 'esewa']),
                'failure_url' => $options['failure_url'] ?? route('payments.callback', ['gateway' => 'esewa', 'failed' => 1]),
                'signed_field_names' => $signedFields,
                'signature' => $secret !== '' ? base64_encode(hash_hmac('sha256', $message, $secret, true)) : '',
            ],
        ];
    }

    public function verify(array $payload): array
    {
        $cfg = config('payments.gateways.esewa', []);
        $secret = (string) ($cfg['secret_key'] ?? '');

        if ($secret === '' || empty($payload['signature']) || empty($payload['signed_field_names'])) {
            return ['verified' => false, 'reference' => null, 'amount' => 0.0, 'raw' => $payload];
        }

        $signedFields = array_map('trim', explode(',', (string) $payload['signed_field_names']));
        $parts = [];
        foreach ($signedFields as $field) {
            $parts[] = $field . '=' . ($payload[$field] ?? '');
        }
        $expected = base64_encode(hash_hmac('sha256', implode(',', $parts), $secret, true));
        $statusOk = strtoupper((string) ($payload['status'] ?? '')) === 'COMPLETE';
        $sigOk = hash_equals($expected, (string) $payload['signature']);

        return [
            'verified' => $statusOk && $sigOk,
            'reference' => $payload['transaction_code'] ?? $payload['transaction_uuid'] ?? null,
            'amount' => (float) str_replace(',', '', (string) ($payload['total_amount'] ?? 0)),
            'raw' => $payload,
        ];
    }
}
