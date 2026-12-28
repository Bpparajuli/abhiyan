<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\BankStatementLine;
use App\Models\Accounting\ExchangeRate;
use App\Models\Accounting\TaxRule;
use App\Models\Finance\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class AccountingSettingsController extends Controller
{
    public function __construct(protected AccountingService $accountingService)
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $taxRules = TaxRule::orderByDesc('is_default')->orderBy('code')->get();
        $exchangeRates = ExchangeRate::orderByDesc('effective_date')->limit(30)->get();
        $accounts = Account::active()->orderBy('name')->get();
        $bankLines = BankStatementLine::with(['account', 'matchedTransaction'])->orderByDesc('statement_date')->limit(50)->get();

        return view('admin.accounting.settings.index', compact('taxRules', 'exchangeRates', 'accounts', 'bankLines'));
    }

    public function storeTaxRule(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:30|unique:tax_rules,code',
            'rate' => 'required|numeric|min:0|max:1',
            'applies_to' => 'required|in:all,domestic,international,service',
            'is_inclusive' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default')) {
            TaxRule::query()->update(['is_default' => false]);
        }

        TaxRule::create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'rate' => (float) $validated['rate'],
            'applies_to' => $validated['applies_to'],
            'is_inclusive' => $request->boolean('is_inclusive'),
            'is_default' => $request->boolean('is_default'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Tax rule saved.');
    }

    public function storeExchangeRate(Request $request)
    {
        $validated = $request->validate([
            'base_currency' => 'required|string|size:3',
            'quote_currency' => 'required|string|size:3|different:base_currency',
            'rate' => 'required|numeric|gt:0',
            'effective_date' => 'required|date',
        ]);

        ExchangeRate::updateOrCreate(
            [
                'base_currency' => strtoupper($validated['base_currency']),
                'quote_currency' => strtoupper($validated['quote_currency']),
                'effective_date' => $validated['effective_date'],
            ],
            ['rate' => (float) $validated['rate']]
        );

        return back()->with('success', 'Exchange rate saved.');
    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => 'required|exists:accounts,id',
            'to_account_id' => 'required|exists:accounts,id|different:from_account_id',
            'amount' => 'required|numeric|gt:0',
            'exchange_rate' => 'nullable|numeric|gt:0',
            'transfer_date' => 'nullable|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $from = Account::findOrFail((int) $validated['from_account_id']);
        $to = Account::findOrFail((int) $validated['to_account_id']);

        $this->accountingService->recordTransfer(
            $from,
            $to,
            (float) $validated['amount'],
            (float) ($validated['exchange_rate'] ?? 1.0),
            $validated['transfer_date'] ?? now()->toDateString(),
            $validated['notes'] ?? null
        );

        return back()->with('success', 'Internal transfer recorded.');
    }

    public function importBankCsv(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'csv' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $account = Account::findOrFail((int) $validated['account_id']);
        $handle = fopen($request->file('csv')->getRealPath(), 'r');
        $imported = 0;
        $header = fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 3) {
                continue;
            }
            $date = trim((string) $row[0]);
            $desc = trim((string) $row[1]);
            $amount = (float) str_replace(',', '', trim((string) $row[2]));
            $ref = isset($row[3]) ? trim((string) $row[3]) : null;

            if ($date === '' || $desc === '' || !strtotime($date)) {
                continue;
            }

            BankStatementLine::create([
                'account_id' => $account->id,
                'statement_date' => date('Y-m-d', strtotime($date)),
                'description' => $desc,
                'reference' => $ref ?: null,
                'amount' => $amount,
                'status' => 'unmatched',
            ]);
            $imported++;
        }
        fclose($handle);

        $matched = $this->accountingService->autoMatchBankLines($account);

        return back()->with('success', "Imported {$imported} bank statement line(s); auto-matched {$matched}.");
    }
}
