<?php

namespace App\Services\Payments;

use App\Enums\InvoiceStatus;
use App\Models\Booking\Booking;
use App\Models\Crm\CrmActivity;
use App\Models\Finance\Invoice;
use App\Models\Finance\Payment;
use App\Services\FinanceService;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentService
{
    public function __construct(protected FinanceService $financeService)
    {
    }

    public function gateway(string $name): PaymentGatewayInterface
    {
        return match ($name) {
            'manual', 'cash', 'bank_transfer' => new ManualGateway(),
            'esewa' => new EsewaGateway(),
            'khalti' => new KhaltiGateway(),
            'stripe' => new StripeGateway(),
            default => throw new InvalidArgumentException("Unsupported payment gateway: {$name}"),
        };
    }

    /**
     * Initiate a payment record (idempotent when an idempotency key is provided).
     *
     * @return array{payment: Payment, checkout: array<string, mixed>}
     */
    public function initiatePayment(array $data, array $options = []): array
    {
        $idempotencyKey = $data['idempotency_key'] ?? null;
        if ($idempotencyKey) {
            $existing = Payment::where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return [
                    'payment' => $existing,
                    'checkout' => $this->gateway($existing->gateway)->initiate($existing, $options),
                ];
            }
        }

        $payment = Payment::create([
            'booking_id' => $data['booking_id'] ?? null,
            'invoice_id' => $data['invoice_id'] ?? null,
            'customer_id' => $data['customer_id'] ?? null,
            'account_id' => $data['account_id'] ?? null,
            'gateway' => $data['gateway'] ?? config('payments.default_gateway', 'manual'),
            'currency' => $data['currency'] ?? config('finance.base_currency', 'USD'),
            'amount' => round((float) $data['amount'], 2),
            'status' => 'pending',
            'idempotency_key' => $idempotencyKey,
            'notes' => $data['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return [
            'payment' => $payment,
            'checkout' => $this->gateway($payment->gateway)->initiate($payment, $options),
        ];
    }

    /**
     * Idempotently complete a payment and sync Booking, Invoice, and Account ledger.
     */
    public function completePayment(Payment $payment, ?string $reference = null, array $payload = [], ?int $accountId = null): Payment
    {
        return DB::transaction(function () use ($payment, $reference, $payload, $accountId) {
            $locked = Payment::lockForUpdate()->findOrFail($payment->id);

            if ($locked->status === 'completed') {
                return $locked;
            }

            $resolvedAccountId = $accountId ?? $locked->account_id;

            $locked->update([
                'status' => 'completed',
                'gateway_reference' => $reference ?: $locked->gateway_reference,
                'account_id' => $resolvedAccountId,
                'payload' => $payload ?: $locked->payload,
                'paid_at' => now(),
            ]);

            if ($locked->booking_id) {
                $booking = Booking::find($locked->booking_id);
                if ($booking) {
                    $booking->addPayment((float) $locked->amount);
                    CrmActivity::record(
                        $booking,
                        'payment_received',
                        "Payment #{$locked->payment_number} completed",
                        "{$locked->currency} " . number_format((float) $locked->amount, 2) . " via {$locked->gateway}"
                    );
                }
            }

            if ($locked->invoice_id) {
                $invoice = Invoice::find($locked->invoice_id);
                if ($invoice && $invoice->status !== InvoiceStatus::Paid->value) {
                    $totalPaid = (float) Payment::where('invoice_id', $invoice->id)
                        ->where('status', 'completed')
                        ->sum('amount');
                    if ($totalPaid >= (float) $invoice->total_amount) {
                        $invoice->update(['status' => InvoiceStatus::Paid->value]);
                    }
                }
            }

            if ($resolvedAccountId) {
                $this->financeService->recordTransaction([
                    'type' => 'income',
                    'category' => 'booking_payment',
                    'amount' => $locked->amount,
                    'description' => "Payment #{$locked->payment_number} ({$locked->gateway})",
                    'transaction_date' => now()->toDateString(),
                    'account_id' => $resolvedAccountId,
                    'reference_type' => 'payment',
                    'reference_id' => $locked->id,
                    'created_by' => auth()->id() ?? ($locked->created_by ?: 1),
                ]);
            }

            return $locked->fresh();
        });
    }
}
