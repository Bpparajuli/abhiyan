<?php

namespace Database\Seeders;

use App\Models\Accounting\ChartOfAccount;
use App\Models\Accounting\ExchangeRate;
use App\Models\Accounting\TaxRule;
use Illuminate\Database\Seeder;

class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Assets (1000-1999)
            ['code' => '1010', 'name' => 'Cash on Hand', 'type' => 'asset', 'sub_type' => 'cash', 'is_system' => true],
            ['code' => '1020', 'name' => 'Bank Operating Account', 'type' => 'asset', 'sub_type' => 'bank', 'is_system' => true],
            ['code' => '1050', 'name' => 'Payment Gateway Clearing', 'type' => 'asset', 'sub_type' => 'clearing', 'is_system' => true],
            ['code' => '1100', 'name' => 'Accounts Receivable', 'type' => 'asset', 'sub_type' => 'receivable', 'is_system' => true],
            ['code' => '1200', 'name' => 'Vendor Advances & Deposits', 'type' => 'asset', 'sub_type' => 'prepaid', 'is_system' => false],

            // Liabilities (2000-2999)
            ['code' => '2010', 'name' => 'Accounts Payable', 'type' => 'liability', 'sub_type' => 'payable', 'is_system' => true],
            ['code' => '2050', 'name' => 'Customer Advance Deposits', 'type' => 'liability', 'sub_type' => 'deferred_revenue', 'is_system' => true],
            ['code' => '2100', 'name' => 'VAT / Tax Payable', 'type' => 'liability', 'sub_type' => 'tax', 'is_system' => true],

            // Equity (3000-3999)
            ['code' => '3010', 'name' => 'Owner Capital', 'type' => 'equity', 'sub_type' => 'capital', 'is_system' => true],
            ['code' => '3020', 'name' => 'Retained Earnings', 'type' => 'equity', 'sub_type' => 'retained', 'is_system' => true],

            // Revenue (4000-4999)
            ['code' => '4010', 'name' => 'Tour & Package Revenue', 'type' => 'revenue', 'sub_type' => 'operating', 'is_system' => true],
            ['code' => '4020', 'name' => 'Hotel & Transport Commission', 'type' => 'revenue', 'sub_type' => 'operating', 'is_system' => false],
            ['code' => '4030', 'name' => 'Guide & Rental Revenue', 'type' => 'revenue', 'sub_type' => 'operating', 'is_system' => false],
            ['code' => '4900', 'name' => 'FX Gain / Other Income', 'type' => 'revenue', 'sub_type' => 'other', 'is_system' => false],

            // Expenses (5000-5999)
            ['code' => '5010', 'name' => 'Direct Tour & Supplier Costs', 'type' => 'expense', 'sub_type' => 'cogs', 'is_system' => true],
            ['code' => '5020', 'name' => 'Guide & Porter Wages', 'type' => 'expense', 'sub_type' => 'cogs', 'is_system' => false],
            ['code' => '5030', 'name' => 'Permits & Entry Fees', 'type' => 'expense', 'sub_type' => 'cogs', 'is_system' => false],
            ['code' => '5100', 'name' => 'Staff Salaries', 'type' => 'expense', 'sub_type' => 'operating', 'is_system' => false],
            ['code' => '5150', 'name' => 'Marketing & Advertising', 'type' => 'expense', 'sub_type' => 'operating', 'is_system' => false],
            ['code' => '5200', 'name' => 'General & Administrative Expense', 'type' => 'expense', 'sub_type' => 'operating', 'is_system' => true],
            ['code' => '5900', 'name' => 'FX Loss & Bank Charges', 'type' => 'expense', 'sub_type' => 'other', 'is_system' => false],
        ];

        foreach ($accounts as $acct) {
            ChartOfAccount::updateOrCreate(['code' => $acct['code']], $acct);
        }

        TaxRule::updateOrCreate(
            ['code' => 'VAT13'],
            ['name' => 'Nepal VAT (13%)', 'rate' => 0.13, 'is_inclusive' => false, 'applies_to' => 'all', 'is_default' => true, 'is_active' => true]
        );
        TaxRule::updateOrCreate(
            ['code' => 'EXEMPT'],
            ['name' => 'Tax Exempt (0%)', 'rate' => 0.00, 'is_inclusive' => false, 'applies_to' => 'international', 'is_default' => false, 'is_active' => true]
        );

        $today = now()->toDateString();
        $rates = [
            ['USD', 'NPR', 134.00],
            ['USD', 'EUR', 0.92],
            ['USD', 'GBP', 0.79],
            ['USD', 'INR', 83.50],
            ['USD', 'AUD', 1.52],
        ];

        foreach ($rates as [$base, $quote, $rate]) {
            $existing = ExchangeRate::where('base_currency', $base)
                ->where('quote_currency', $quote)
                ->whereDate('effective_date', $today)
                ->first();

            if ($existing) {
                $existing->update(['rate' => $rate]);
            } else {
                ExchangeRate::create([
                    'base_currency' => $base,
                    'quote_currency' => $quote,
                    'effective_date' => $today,
                    'rate' => $rate,
                ]);
            }
        }
    }
}
