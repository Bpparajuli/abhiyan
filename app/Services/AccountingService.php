<?php

namespace App\Services;

use App\Models\Accounting\BankStatementLine;
use App\Models\Accounting\ChartOfAccount;
use App\Models\Accounting\ExchangeRate;
use App\Models\Accounting\ExpenseClaim;
use App\Models\Accounting\JournalEntry;
use App\Models\Accounting\JournalLine;
use App\Models\Accounting\VendorBill;
use App\Models\Booking\Booking;
use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Models\Finance\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountingService
{
    /**
     * Post a balanced double-entry journal entry.
     *
     * @param  array<string, mixed>  $entryData
     * @param  array<int, array<string, mixed>>  $lines
     */
    public function postJournalEntry(array $entryData, array $lines): JournalEntry
    {
        if (count($lines) < 2) {
            throw ValidationException::withMessages([
                'lines' => 'A journal entry must contain at least two lines.',
            ]);
        }

        $totalDebitCents = 0;
        $totalCreditCents = 0;
        $normalized = [];
        $exchangeRate = (float) ($entryData['exchange_rate'] ?? 1.0);
        if ($exchangeRate <= 0) {
            $exchangeRate = 1.0;
        }

        foreach ($lines as $line) {
            $debit = round(max(0, (float) ($line['debit'] ?? 0)), 2);
            $credit = round(max(0, (float) ($line['credit'] ?? 0)), 2);

            if ($debit > 0 && $credit > 0) {
                throw ValidationException::withMessages([
                    'lines' => 'A journal line cannot have both a debit and a credit amount.',
                ]);
            }

            if ($debit == 0.0 && $credit == 0.0) {
                continue;
            }

            $totalDebitCents += (int) round($debit * 100);
            $totalCreditCents += (int) round($credit * 100);

            $normalized[] = [
                'chart_of_account_id' => (int) $line['chart_of_account_id'],
                'debit' => $debit,
                'credit' => $credit,
                'base_debit' => round($debit * $exchangeRate, 2),
                'base_credit' => round($credit * $exchangeRate, 2),
                'description' => $line['description'] ?? null,
                'booking_id' => $line['booking_id'] ?? null,
                'customer_id' => $line['customer_id'] ?? null,
                'vendor_id' => $line['vendor_id'] ?? null,
            ];
        }

        if ($totalDebitCents <= 0 || $totalDebitCents !== $totalCreditCents) {
            throw ValidationException::withMessages([
                'lines' => sprintf(
                    'Journal entry must balance (Debits: %.2f, Credits: %.2f).',
                    $totalDebitCents / 100,
                    $totalCreditCents / 100
                ),
            ]);
        }

        return DB::transaction(function () use ($entryData, $normalized, $exchangeRate) {
            $status = $entryData['status'] ?? 'posted';

            $entry = JournalEntry::create([
                'entry_date' => $entryData['entry_date'] ?? now()->toDateString(),
                'reference_type' => $entryData['reference_type'] ?? null,
                'reference_id' => $entryData['reference_id'] ?? null,
                'description' => $entryData['description'],
                'currency' => strtoupper($entryData['currency'] ?? config('finance.base_currency', 'USD')),
                'exchange_rate' => $exchangeRate,
                'status' => $status,
                'posted_at' => $status === 'posted' ? now() : null,
                'reverses_entry_id' => $entryData['reverses_entry_id'] ?? null,
                'created_by' => auth()->id() ?? ($entryData['created_by'] ?? null),
                'approved_by' => $status === 'posted' ? (auth()->id() ?? ($entryData['approved_by'] ?? null)) : null,
            ]);

            foreach ($normalized as $line) {
                $entry->lines()->create($line);
            }

            return $entry->load('lines.account');
        });
    }

    /**
     * Void a posted journal entry by creating an immutable reversing entry.
     */
    public function voidJournalEntry(JournalEntry $entry, ?string $reason = null): JournalEntry
    {
        if ($entry->status === 'void') {
            throw ValidationException::withMessages([
                'entry' => 'This journal entry is already voided.',
            ]);
        }

        return DB::transaction(function () use ($entry, $reason) {
            $entry->loadMissing('lines');

            $reversingLines = $entry->lines->map(fn (JournalLine $line) => [
                'chart_of_account_id' => $line->chart_of_account_id,
                'debit' => (float) $line->credit,
                'credit' => (float) $line->debit,
                'description' => 'Reversal: ' . ($line->description ?? $entry->description),
                'booking_id' => $line->booking_id,
                'customer_id' => $line->customer_id,
                'vendor_id' => $line->vendor_id,
            ])->all();

            $entry->update(['status' => 'void']);

            return $this->postJournalEntry([
                'entry_date' => now()->toDateString(),
                'reference_type' => 'reversal',
                'reference_id' => $entry->id,
                'description' => 'Void/Reversal of ' . $entry->entry_number . ($reason ? " ({$reason})" : ''),
                'currency' => $entry->currency,
                'exchange_rate' => (float) $entry->exchange_rate,
                'reverses_entry_id' => $entry->id,
                'status' => 'posted',
            ], $reversingLines);
        });
    }

    /**
     * Record an internal transfer between two cash/bank accounts.
     */
    public function recordTransfer(
        Account $fromAccount,
        Account $toAccount,
        float $amount,
        float $exchangeRate = 1.0,
        ?string $date = null,
        ?string $notes = null
    ): array {
        if ($fromAccount->id === $toAccount->id) {
            throw ValidationException::withMessages([
                'to_account_id' => 'Source and destination accounts must be different.',
            ]);
        }

        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Transfer amount must be greater than zero.',
            ]);
        }

        $date = $date ?? now()->toDateString();
        $receivedAmount = round($amount * max(0.000001, $exchangeRate), 2);
        $desc = $notes ?: "Transfer from {$fromAccount->name} to {$toAccount->name}";

        return DB::transaction(function () use ($fromAccount, $toAccount, $amount, $receivedAmount, $date, $desc) {
            $outTx = Transaction::create([
                'type' => 'expense',
                'category' => 'transfer',
                'amount' => $amount,
                'description' => $desc . ' (Out)',
                'transaction_date' => $date,
                'account_id' => $fromAccount->id,
                'reference_type' => 'transfer',
                'created_by' => auth()->id() ?? 1,
            ]);
            Account::lockForUpdate()->findOrFail($fromAccount->id)->decrement('balance', $amount);

            $inTx = Transaction::create([
                'type' => 'income',
                'category' => 'transfer',
                'amount' => $receivedAmount,
                'description' => $desc . ' (In)',
                'transaction_date' => $date,
                'account_id' => $toAccount->id,
                'reference_type' => 'transfer',
                'reference_id' => $outTx->id,
                'created_by' => auth()->id() ?? 1,
            ]);
            Account::lockForUpdate()->findOrFail($toAccount->id)->increment('balance', $receivedAmount);

            $outTx->update(['reference_id' => $inTx->id]);

            $cashCoa = ChartOfAccount::where('code', '1010')->first();
            $bankCoa = ChartOfAccount::where('code', '1020')->first();
            $journal = null;

            if ($cashCoa && $bankCoa && $fromAccount->currency === $toAccount->currency) {
                $journal = $this->postJournalEntry([
                    'entry_date' => $date,
                    'reference_type' => 'transfer',
                    'reference_id' => $outTx->id,
                    'description' => $desc,
                    'currency' => $fromAccount->currency ?: 'USD',
                ], [
                    ['chart_of_account_id' => $bankCoa->id, 'debit' => $amount, 'credit' => 0, 'description' => "In: {$toAccount->name}"],
                    ['chart_of_account_id' => $cashCoa->id, 'debit' => 0, 'credit' => $amount, 'description' => "Out: {$fromAccount->name}"],
                ]);
            }

            return ['out' => $outTx, 'in' => $inTx, 'journal' => $journal];
        });
    }

    /**
     * Auto-post journal entry when a customer invoice is paid (Dr Bank, Cr Tour Revenue + Cr VAT Payable).
     */
    public function postInvoicePaymentJournal(Invoice $invoice): ?JournalEntry
    {
        $bank = ChartOfAccount::where('code', '1020')->first();
        $revenue = ChartOfAccount::where('code', '4010')->first();
        $taxPayable = ChartOfAccount::where('code', '2100')->first();

        if (!$bank || !$revenue) {
            return null;
        }

        $total = round((float) $invoice->total_amount, 2);
        $tax = round((float) $invoice->tax, 2);
        $subtotal = round($total - $tax, 2);

        $lines = [
            [
                'chart_of_account_id' => $bank->id,
                'debit' => $total,
                'credit' => 0,
                'description' => "Invoice #{$invoice->invoice_number} payment",
                'booking_id' => $invoice->booking_id,
                'customer_id' => $invoice->customer_id,
            ],
            [
                'chart_of_account_id' => $revenue->id,
                'debit' => 0,
                'credit' => $taxPayable && $tax > 0 ? $subtotal : $total,
                'description' => "Revenue for Invoice #{$invoice->invoice_number}",
                'booking_id' => $invoice->booking_id,
                'customer_id' => $invoice->customer_id,
            ],
        ];

        if ($taxPayable && $tax > 0) {
            $lines[] = [
                'chart_of_account_id' => $taxPayable->id,
                'debit' => 0,
                'credit' => $tax,
                'description' => "VAT/Tax on Invoice #{$invoice->invoice_number}",
                'booking_id' => $invoice->booking_id,
                'customer_id' => $invoice->customer_id,
            ];
        }

        return $this->postJournalEntry([
            'entry_date' => now()->toDateString(),
            'reference_type' => 'invoice',
            'reference_id' => $invoice->id,
            'description' => "Customer payment received — Invoice #{$invoice->invoice_number}",
            'currency' => $invoice->currency ?: config('finance.base_currency', 'USD'),
        ], $lines);
    }

    /**
     * Auto-post journal entry when a vendor bill is approved (Dr Direct Tour Cost, Cr Accounts Payable).
     */
    public function postVendorBillJournal(VendorBill $bill): ?JournalEntry
    {
        $cogs = ChartOfAccount::where('code', '5010')->first();
        $ap = ChartOfAccount::where('code', '2010')->first();

        if (!$cogs || !$ap) {
            return null;
        }

        return $this->postJournalEntry([
            'entry_date' => optional($bill->bill_date)->toDateString() ?? now()->toDateString(),
            'reference_type' => 'vendor_bill',
            'reference_id' => $bill->id,
            'description' => "Vendor bill approved — {$bill->bill_number}",
            'currency' => $bill->currency ?: config('finance.base_currency', 'USD'),
            'exchange_rate' => (float) ($bill->exchange_rate ?: 1),
        ], [
            [
                'chart_of_account_id' => $cogs->id,
                'debit' => (float) $bill->total_amount,
                'credit' => 0,
                'booking_id' => $bill->booking_id,
                'vendor_id' => $bill->vendor_id,
                'description' => "Cost: {$bill->bill_number}",
            ],
            [
                'chart_of_account_id' => $ap->id,
                'debit' => 0,
                'credit' => (float) $bill->total_amount,
                'booking_id' => $bill->booking_id,
                'vendor_id' => $bill->vendor_id,
                'description' => "Payable: {$bill->bill_number}",
            ],
        ]);
    }

    /**
     * Auto-post journal entry when a vendor bill is paid (Dr Accounts Payable, Cr Bank).
     */
    public function postVendorBillPaymentJournal(VendorBill $bill, float $amount): ?JournalEntry
    {
        $ap = ChartOfAccount::where('code', '2010')->first();
        $bank = ChartOfAccount::where('code', '1020')->first();

        if (!$ap || !$bank) {
            return null;
        }

        return $this->postJournalEntry([
            'entry_date' => now()->toDateString(),
            'reference_type' => 'vendor_bill_payment',
            'reference_id' => $bill->id,
            'description' => "Payment for vendor bill {$bill->bill_number}",
            'currency' => $bill->currency ?: config('finance.base_currency', 'USD'),
            'exchange_rate' => (float) ($bill->exchange_rate ?: 1),
        ], [
            [
                'chart_of_account_id' => $ap->id,
                'debit' => $amount,
                'credit' => 0,
                'booking_id' => $bill->booking_id,
                'vendor_id' => $bill->vendor_id,
            ],
            [
                'chart_of_account_id' => $bank->id,
                'debit' => 0,
                'credit' => $amount,
                'booking_id' => $bill->booking_id,
                'vendor_id' => $bill->vendor_id,
            ],
        ]);
    }

    /**
     * Auto-post journal entry when a staff expense claim is paid.
     */
    public function postExpenseClaimPaidJournal(ExpenseClaim $claim): ?JournalEntry
    {
        $expense = ChartOfAccount::where('code', '5200')->first() ?? ChartOfAccount::where('type', 'expense')->first();
        $bank = ChartOfAccount::where('code', '1020')->first();

        if (!$expense || !$bank) {
            return null;
        }

        return $this->postJournalEntry([
            'entry_date' => now()->toDateString(),
            'reference_type' => 'expense_claim',
            'reference_id' => $claim->id,
            'description' => "Expense reimbursement — {$claim->claim_number}: {$claim->title}",
            'currency' => $claim->currency ?: config('finance.base_currency', 'USD'),
        ], [
            ['chart_of_account_id' => $expense->id, 'debit' => (float) $claim->amount, 'credit' => 0, 'booking_id' => $claim->booking_id],
            ['chart_of_account_id' => $bank->id, 'debit' => 0, 'credit' => (float) $claim->amount, 'booking_id' => $claim->booking_id],
        ]);
    }

    public function convertCurrency(float $amount, string $from, string $to, ?string $date = null): float
    {
        $from = strtoupper($from);
        $to = strtoupper($to);
        if ($from === $to) {
            return round($amount, 2);
        }

        $asOf = $date ?? now()->toDateString();

        $direct = ExchangeRate::where('base_currency', $from)
            ->where('quote_currency', $to)
            ->whereDate('effective_date', '<=', $asOf)
            ->orderByDesc('effective_date')
            ->value('rate');

        if ($direct) {
            return round($amount * (float) $direct, 2);
        }

        $inverse = ExchangeRate::where('base_currency', $to)
            ->where('quote_currency', $from)
            ->whereDate('effective_date', '<=', $asOf)
            ->orderByDesc('effective_date')
            ->value('rate');

        if ($inverse && (float) $inverse > 0) {
            return round($amount / (float) $inverse, 2);
        }

        return round($amount, 2);
    }

    /**
     * @return array{rows: array<int, array<string, mixed>>, total_debit: float, total_credit: float, is_balanced: bool}
     */
    public function trialBalance(?string $asOfDate = null): array
    {
        $lines = JournalLine::query()
            ->whereHas('entry', function ($q) use ($asOfDate) {
                $q->where('status', 'posted');
                if ($asOfDate) {
                    $q->whereDate('entry_date', '<=', $asOfDate);
                }
            })
            ->with('account')
            ->get();

        $accounts = ChartOfAccount::orderBy('code')->get();
        $rows = [];
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($accounts as $account) {
            $acctLines = $lines->where('chart_of_account_id', $account->id);
            $dr = round((float) $acctLines->sum('base_debit'), 2);
            $cr = round((float) $acctLines->sum('base_credit'), 2);

            if ($dr == 0.0 && $cr == 0.0) {
                continue;
            }

            $net = round($dr - $cr, 2);
            $debitCol = $net > 0 ? $net : 0.0;
            $creditCol = $net < 0 ? abs($net) : 0.0;

            $rows[] = [
                'code' => $account->code,
                'name' => $account->name,
                'type' => $account->type,
                'debit' => $debitCol,
                'credit' => $creditCol,
            ];

            $totalDebit += $debitCol;
            $totalCredit += $creditCol;
        }

        return [
            'rows' => $rows,
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),
            'is_balanced' => abs(round($totalDebit - $totalCredit, 2)) < 0.01,
        ];
    }

    /**
     * @return array{revenues: array<int, array<string, mixed>>, expenses: array<int, array<string, mixed>>, total_revenue: float, total_expense: float, net_income: float}
     */
    public function profitAndLoss(string $startDate, string $endDate): array
    {
        $lines = JournalLine::query()
            ->whereHas('entry', fn ($q) => $q->where('status', 'posted')->whereBetween('entry_date', [$startDate, $endDate]))
            ->with('account')
            ->get();

        $revenues = [];
        $expenses = [];
        $totalRev = 0.0;
        $totalExp = 0.0;

        foreach (ChartOfAccount::whereIn('type', ['revenue', 'expense'])->orderBy('code')->get() as $acct) {
            $subset = $lines->where('chart_of_account_id', $acct->id);
            if ($subset->isEmpty()) {
                continue;
            }

            if ($acct->type === 'revenue') {
                $amount = round((float) $subset->sum('base_credit') - (float) $subset->sum('base_debit'), 2);
                $revenues[] = ['code' => $acct->code, 'name' => $acct->name, 'amount' => $amount];
                $totalRev += $amount;
            } else {
                $amount = round((float) $subset->sum('base_debit') - (float) $subset->sum('base_credit'), 2);
                $expenses[] = ['code' => $acct->code, 'name' => $acct->name, 'amount' => $amount];
                $totalExp += $amount;
            }
        }

        return [
            'revenues' => $revenues,
            'expenses' => $expenses,
            'total_revenue' => round($totalRev, 2),
            'total_expense' => round($totalExp, 2),
            'net_income' => round($totalRev - $totalExp, 2),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function balanceSheet(?string $asOfDate = null): array
    {
        $tb = $this->trialBalance($asOfDate);
        $assets = [];
        $liabilities = [];
        $equity = [];
        $totalAssets = 0.0;
        $totalLiab = 0.0;
        $totalEquity = 0.0;
        $netRev = 0.0;

        foreach ($tb['rows'] as $row) {
            $balance = $row['debit'] - $row['credit'];
            switch ($row['type']) {
                case 'asset':
                    $assets[] = ['code' => $row['code'], 'name' => $row['name'], 'amount' => round($balance, 2)];
                    $totalAssets += $balance;
                    break;
                case 'liability':
                    $liabilities[] = ['code' => $row['code'], 'name' => $row['name'], 'amount' => round(-$balance, 2)];
                    $totalLiab += -$balance;
                    break;
                case 'equity':
                    $equity[] = ['code' => $row['code'], 'name' => $row['name'], 'amount' => round(-$balance, 2)];
                    $totalEquity += -$balance;
                    break;
                case 'revenue':
                case 'expense':
                    $netRev += -$balance;
                    break;
            }
        }

        if (abs($netRev) >= 0.01) {
            $equity[] = ['code' => '3999', 'name' => 'Current Period Retained Earnings', 'amount' => round($netRev, 2)];
            $totalEquity += $netRev;
        }

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'total_assets' => round($totalAssets, 2),
            'total_liabilities' => round($totalLiab, 2),
            'total_equity' => round($totalEquity, 2),
            'is_balanced' => abs(round($totalAssets - ($totalLiab + $totalEquity), 2)) < 0.01,
        ];
    }

    /**
     * @return array<string, float>
     */
    public function arAging(?string $asOfDate = null): array
    {
        $asOf = $asOfDate ? Carbon::parse($asOfDate) : now();
        $buckets = ['current' => 0.0, '1_30' => 0.0, '31_60' => 0.0, '61_90' => 0.0, '90_plus' => 0.0];

        Invoice::whereIn('status', ['draft', 'sent', 'overdue'])->get()->each(function (Invoice $inv) use ($asOf, &$buckets) {
            $daysPast = (int) $inv->due_date->diffInDays($asOf, false);
            $amount = (float) $inv->total_amount;
            if ($daysPast <= 0) {
                $buckets['current'] += $amount;
            } elseif ($daysPast <= 30) {
                $buckets['1_30'] += $amount;
            } elseif ($daysPast <= 60) {
                $buckets['31_60'] += $amount;
            } elseif ($daysPast <= 90) {
                $buckets['61_90'] += $amount;
            } else {
                $buckets['90_plus'] += $amount;
            }
        });

        return array_map(fn ($v) => round($v, 2), $buckets);
    }

    /**
     * @return array<string, float>
     */
    public function apAging(?string $asOfDate = null): array
    {
        $asOf = $asOfDate ? Carbon::parse($asOfDate) : now();
        $buckets = ['current' => 0.0, '1_30' => 0.0, '31_60' => 0.0, '61_90' => 0.0, '90_plus' => 0.0];

        VendorBill::whereIn('status', ['approved', 'partial'])->where('due_amount', '>', 0)->get()->each(function (VendorBill $bill) use ($asOf, &$buckets) {
            $daysPast = (int) $bill->due_date->diffInDays($asOf, false);
            $amount = (float) $bill->due_amount;
            if ($daysPast <= 0) {
                $buckets['current'] += $amount;
            } elseif ($daysPast <= 30) {
                $buckets['1_30'] += $amount;
            } elseif ($daysPast <= 60) {
                $buckets['31_60'] += $amount;
            } elseif ($daysPast <= 90) {
                $buckets['61_90'] += $amount;
            } else {
                $buckets['90_plus'] += $amount;
            }
        });

        return array_map(fn ($v) => round($v, 2), $buckets);
    }

    /**
     * Per-booking Trip Profitability (Revenue − Vendor Bills − Paid Expense Claims).
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function bookingProfitability(?int $bookingId = null): Collection
    {
        $bookings = Booking::query()
            ->when($bookingId, fn ($q) => $q->where('id', $bookingId))
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->orderByDesc('booking_date')
            ->limit(50)
            ->get();

        $billTotals = VendorBill::query()
            ->whereNotNull('booking_id')
            ->where('status', '!=', 'void')
            ->selectRaw('booking_id, SUM(total_amount) as total_cost')
            ->groupBy('booking_id')
            ->pluck('total_cost', 'booking_id');

        $claimTotals = ExpenseClaim::query()
            ->whereNotNull('booking_id')
            ->whereIn('status', ['approved', 'paid'])
            ->selectRaw('booking_id, SUM(amount) as total_claim')
            ->groupBy('booking_id')
            ->pluck('total_claim', 'booking_id');

        return $bookings->map(function (Booking $b) use ($billTotals, $claimTotals) {
            $revenue = round((float) $b->total_amount, 2);
            $supplierCost = round((float) ($billTotals[$b->id] ?? 0), 2);
            $expenseCost = round((float) ($claimTotals[$b->id] ?? 0), 2);
            $totalCost = round($supplierCost + $expenseCost, 2);
            $profit = round($revenue - $totalCost, 2);

            return [
                'booking' => $b,
                'revenue' => $revenue,
                'supplier_cost' => $supplierCost,
                'expense_cost' => $expenseCost,
                'total_cost' => $totalCost,
                'net_profit' => $profit,
                'margin_pct' => $revenue > 0 ? round(($profit / $revenue) * 100, 1) : 0.0,
            ];
        });
    }

    /**
     * Auto-match unmatched bank statement lines by exact amount and +/- 3 day date window.
     */
    public function autoMatchBankLines(Account $account): int
    {
        $matched = 0;
        $lines = BankStatementLine::where('account_id', $account->id)->where('status', 'unmatched')->get();
        $usedTxIds = BankStatementLine::where('account_id', $account->id)->whereNotNull('matched_transaction_id')->pluck('matched_transaction_id')->all();

        $transactions = Transaction::where('account_id', $account->id)
            ->whereNotIn('id', $usedTxIds)
            ->get();

        foreach ($lines as $line) {
            $expectedType = (float) $line->amount >= 0 ? 'income' : 'expense';
            $absAmount = round(abs((float) $line->amount), 2);

            $candidate = $transactions->first(function (Transaction $tx) use ($expectedType, $absAmount, $line, &$usedTxIds) {
                if (in_array($tx->id, $usedTxIds, true)) {
                    return false;
                }
                if ($tx->type !== $expectedType) {
                    return false;
                }
                if (abs(round((float) $tx->amount, 2) - $absAmount) >= 0.01) {
                    return false;
                }

                return abs($tx->transaction_date->diffInDays($line->statement_date, false)) <= 3;
            });

            if ($candidate) {
                $line->update([
                    'matched_transaction_id' => $candidate->id,
                    'status' => 'matched',
                ]);
                $usedTxIds[] = $candidate->id;
                $matched++;
            }
        }

        return $matched;
    }
}
