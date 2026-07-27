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
        $accounts = Account::with('transactions')->get();
        $totalBalance = $accounts->sum('balance');

        return view('admin.finance.accounts.index', compact('accounts', 'totalBalance'));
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
            'currency' => 'required|string|max:3|default:USD',
            'is_active' => 'boolean',
        ]);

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
            'currency' => 'required|string|max:3',
            'is_active' => 'boolean',
        ]);

        $account->update($validated);

        return redirect()->route('admin.finance.accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(Account $account)
    {
        if ($account->transactions()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete account with transactions.');
        }

        $account->delete();

        return redirect()->route('admin.finance.accounts.index')
            ->with('success', 'Account deleted successfully.');
    }
}
