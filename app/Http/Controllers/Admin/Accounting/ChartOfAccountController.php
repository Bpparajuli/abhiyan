<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\ChartOfAccount;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $accounts = ChartOfAccount::withCount('journalLines')->orderBy('code')->get();
        $grouped = $accounts->groupBy('type');

        return view('admin.accounting.accounts.index', compact('accounts', 'grouped'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:chart_of_accounts,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'sub_type' => 'nullable|string|max:50',
            'currency' => 'nullable|string|size:3',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['currency'] = strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD'));
        $validated['is_active'] = true;

        ChartOfAccount::create($validated);

        return redirect()->route('admin.accounting.accounts.index')
            ->with('success', 'Ledger account added.');
    }

    public function destroy(ChartOfAccount $account)
    {
        if ($account->is_system || $account->journalLines()->exists()) {
            return back()->with('error', 'System accounts or accounts with posted lines cannot be deleted.');
        }

        $account->delete();

        return redirect()->route('admin.accounting.accounts.index')
            ->with('success', 'Ledger account removed.');
    }
}
