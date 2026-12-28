<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $accounts = Account::withCount('transactions')->orderBy('currency')->orderBy('name')->get();
        $balancesByCurrency = $accounts
            ->groupBy(fn (Account $account) => $account->currency ?: 'USD')
            ->map(fn ($group) => round((float) $group->sum('balance'), 2));

        $totalBalance = (float) ($balancesByCurrency->get(config('finance.base_currency', 'USD'))
            ?? $balancesByCurrency->first()
            ?? 0);

        return view('admin.finance.accounts.index', compact('accounts', 'totalBalance', 'balancesByCurrency'));
    }

    public function create()
    {
        return view('admin.finance.accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'bank_name' => 'nullable|string|max:255',
            'balance' => 'nullable|numeric',
            'currency' => 'nullable|string|size:3',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['currency'] = strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD'));
        $validated['balance'] = (float) ($validated['balance'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', true);

        Account::create($validated);

        return redirect()->route('admin.finance.accounts.index')
            ->with('success', 'Account created successfully.');
    }

    public function edit(Account $account)
    {
        return view('admin.finance.accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'bank_name' => 'nullable|string|max:255',
            'currency' => 'required|string|size:3',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['currency'] = strtoupper($validated['currency']);
        $validated['is_active'] = $request->boolean('is_active');

        $account->update($validated);

        return redirect()->route('admin.finance.accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(Account $account)
    {
        if ($account->transactions()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete account with transactions.');
        }

        $account->delete();

        return redirect()->route('admin.finance.accounts.index')
            ->with('success', 'Account deleted successfully.');
    }
}
