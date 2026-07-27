<?php

namespace App\Services;

use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Models\Finance\Transaction;
use App\Models\Booking\Booking;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    public function recordTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create($data);

            // Update account balance
            $account = Account::find($data['account_id']);
            if ($data['type'] === 'income') {
                $account->increment('balance', $data['amount']);
            } else {
                $account->decrement('balance', $data['amount']);
            }

            return $transaction;
        });
    }

    public function generateInvoice(Booking $booking): Invoice
    {
        $items = [];

        foreach ($booking->items as $item) {

            $quantity = $item['quantity'] ?? 1;
            $price = $item['price'] ?? 0;

            $items[] = [
                'description' => ($item['name'] ?? 'Item') . ' (' . ucfirst($item['type'] ?? 'service') . ')',
                'quantity' => $quantity,
                'unit_price' => $price,
                'total' => $quantity * $price,
            ];
        }

        return Invoice::create([
            'booking_id' => $booking->id,
            'customer_name' => $booking->customer_name,
            'customer_email' => $booking->customer_email,
            'issue_date' => now(),
            'due_date' => now()->addDays(7),
            'items' => $items,
            'subtotal' => $booking->subtotal,
            'tax' => $booking->tax,
            'total_amount' => $booking->total_amount,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);
    }

    public function markInvoiceAsPaid(Invoice $invoice, $accountId = null): void
    {
        DB::transaction(function () use ($invoice, $accountId) {
            $invoice->update(['status' => 'paid']);

            // Update booking payment
            $booking = $invoice->booking;
            $booking->addPayment($invoice->total_amount);

            // Record transaction if account specified
            if ($accountId) {
                $this->recordTransaction([
                    'type' => 'income',
                    'category' => 'booking_payment',
                    'amount' => $invoice->total_amount,
                    'description' => 'Payment for Invoice #' . $invoice->invoice_number,
                    'transaction_date' => now(),
                    'account_id' => $accountId,
                    'reference_type' => 'invoice',
                    'reference_id' => $invoice->id,
                    'created_by' => auth()->id(),
                ]);
            }
        });
    }

    public function getFinancialSummary($startDate = null, $endDate = null): array
    {
        $query = Transaction::query();

        if ($startDate && $endDate) {
            $query->byDateRange($startDate, $endDate);
        }

        return [
            'total_income' => (clone $query)->income()->sum('amount'),
            'total_expense' => (clone $query)->expense()->sum('amount'),
            'net_profit' => (clone $query)->income()->sum('amount') - (clone $query)->expense()->sum('amount'),
            'total_invoices' => Invoice::count(),
            'paid_invoices' => Invoice::where('status', 'paid')->count(),
            'unpaid_invoices' => Invoice::unpaid()->count(),
        ];
    }
}
