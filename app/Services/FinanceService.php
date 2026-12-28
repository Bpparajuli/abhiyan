<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Models\Booking\Booking;
use App\Models\Crm\CrmActivity;
use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Models\Finance\Payment;
use App\Models\Finance\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceService
{
    public function recordTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create($data);
            $this->applyAccountDelta((int) $data['account_id'], $data['type'], (float) $data['amount']);

            return $transaction;
        });
    }

    public function updateTransaction(Transaction $transaction, array $data): Transaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            // Reverse original balance impact first.
            $this->applyAccountDelta(
                (int) $transaction->account_id,
                $transaction->type === 'income' ? 'expense' : 'income',
                (float) $transaction->amount
            );

            $transaction->update($data);

            // Apply updated balance impact.
            $this->applyAccountDelta(
                (int) $transaction->account_id,
                $transaction->type,
                (float) $transaction->amount
            );

            return $transaction->fresh();
        });
    }

    public function deleteTransaction(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $this->applyAccountDelta(
                (int) $transaction->account_id,
                $transaction->type === 'income' ? 'expense' : 'income',
                (float) $transaction->amount
            );

            $transaction->delete();
        });
    }

    protected function applyAccountDelta(int $accountId, string $type, float $amount): void
    {
        $account = Account::lockForUpdate()->findOrFail($accountId);

        if ($type === 'income') {
            $account->increment('balance', $amount);
        } else {
            $account->decrement('balance', $amount);
        }
    }

    public function generateInvoice(Booking $booking): Invoice
    {
        $items = [];

        foreach (($booking->items ?? []) as $item) {
            $quantity = (int) ($item['quantity'] ?? 1);
            $price = (float) ($item['price'] ?? 0);

            $items[] = [
                'description' => ($item['name'] ?? 'Item') . ' (' . ucfirst($item['type'] ?? 'service') . ')',
                'quantity' => $quantity,
                'unit_price' => $price,
                'total' => round($quantity * $price, 2),
            ];
        }

        $dueDays = (int) config('finance.invoice_due_days', 7);

        return Invoice::create([
            'booking_id' => $booking->id,
            'customer_id' => $booking->customer_id,
            'customer_name' => $booking->customer_name,
            'customer_email' => $booking->customer_email,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays($dueDays)->toDateString(),
            'currency' => $booking->currency ?: config('finance.base_currency', 'USD'),
            'items' => $items,
            'subtotal' => $booking->subtotal,
            'tax' => $booking->tax,
            'total_amount' => $booking->total_amount,
            'status' => InvoiceStatus::Draft->value,
            'created_by' => auth()->id(),
        ]);
    }

    public function createStandaloneInvoice(array $data): Invoice
    {
        $items = [];
        $subtotal = 0.0;

        foreach (($data['items'] ?? []) as $item) {
            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
            $lineTotal = round($quantity * $unitPrice, 2);

            $items[] = [
                'description' => $item['description'] ?? 'Service',
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total' => $lineTotal,
            ];

            $subtotal += $lineTotal;
        }

        $taxRate = (float) ($data['tax_rate'] ?? config('finance.tax_rate', 0.13));
        $tax = round($subtotal * $taxRate, 2);
        $total = round($subtotal + $tax, 2);

        return Invoice::create([
            'booking_id' => null,
            'customer_id' => $data['customer_id'] ?? null,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'issue_date' => $data['issue_date'] ?? now()->toDateString(),
            'due_date' => $data['due_date'] ?? now()->addDays((int) config('finance.invoice_due_days', 7))->toDateString(),
            'currency' => $data['currency'] ?? config('finance.base_currency', 'USD'),
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'tax' => $tax,
            'total_amount' => $total,
            'status' => InvoiceStatus::Draft->value,
            'notes' => $data['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);
    }

    public function markInvoiceAsPaid(Invoice $invoice, ?int $accountId = null, string $gateway = 'manual', ?string $reference = null): Payment
    {
        return DB::transaction(function () use ($invoice, $accountId, $gateway, $reference) {
            $lockedInvoice = Invoice::lockForUpdate()->findOrFail($invoice->id);

            if ($lockedInvoice->status === InvoiceStatus::Paid->value) {
                throw ValidationException::withMessages([
                    'invoice' => 'This invoice has already been marked as paid.',
                ]);
            }

            $lockedInvoice->update(['status' => InvoiceStatus::Paid->value]);

            $payment = Payment::create([
                'booking_id' => $lockedInvoice->booking_id,
                'invoice_id' => $lockedInvoice->id,
                'customer_id' => $lockedInvoice->customer_id,
                'account_id' => $accountId,
                'gateway' => $gateway,
                'gateway_reference' => $reference,
                'currency' => $lockedInvoice->currency ?: config('finance.base_currency', 'USD'),
                'amount' => $lockedInvoice->total_amount,
                'status' => 'completed',
                'paid_at' => now(),
                'notes' => 'Payment for Invoice #' . $lockedInvoice->invoice_number,
                'created_by' => auth()->id(),
            ]);

            if ($lockedInvoice->booking) {
                $lockedInvoice->booking->addPayment((float) $lockedInvoice->total_amount);

                CrmActivity::record(
                    $lockedInvoice->booking,
                    'payment_received',
                    "Payment received for Invoice #{$lockedInvoice->invoice_number}",
                    "{$payment->currency} " . number_format((float) $lockedInvoice->total_amount, 2) . " via {$gateway}"
                );
            }

            if ($accountId) {
                $this->recordTransaction([
                    'type' => 'income',
                    'category' => 'booking_payment',
                    'amount' => $lockedInvoice->total_amount,
                    'description' => 'Payment for Invoice #' . $lockedInvoice->invoice_number,
                    'transaction_date' => now()->toDateString(),
                    'account_id' => $accountId,
                    'reference_type' => 'invoice',
                    'reference_id' => $lockedInvoice->id,
                    'created_by' => auth()->id() ?? ($lockedInvoice->created_by ?: 1),
                ]);
            }

            // Mirror into the double-entry General Ledger when Chart of Accounts is configured.
            app(AccountingService::class)->postInvoicePaymentJournal($lockedInvoice);

            return $payment;
        });
    }

    public function getFinancialSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Transaction::query();

        if ($startDate && $endDate) {
            $query->byDateRange($startDate, $endDate);
        }

        $totals = (clone $query)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as total_income")
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as total_expense")
            ->first();

        $totalIncome = (float) ($totals->total_income ?? 0);
        $totalExpense = (float) ($totals->total_expense ?? 0);

        $invoiceTotals = Invoice::query()
            ->selectRaw('COUNT(*) as total_invoices')
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_invoices")
            ->selectRaw("SUM(CASE WHEN status IN ('draft', 'sent', 'overdue') THEN 1 ELSE 0 END) as unpaid_invoices")
            ->first();

        return [
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_profit' => $totalIncome - $totalExpense,
            'total_invoices' => (int) ($invoiceTotals->total_invoices ?? 0),
            'paid_invoices' => (int) ($invoiceTotals->paid_invoices ?? 0),
            'unpaid_invoices' => (int) ($invoiceTotals->unpaid_invoices ?? 0),
        ];
    }
}
