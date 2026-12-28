<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected FinanceService $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->middleware('admin');
        $this->financeService = $financeService;
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['account', 'creator']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(20)->withQueryString();
        $accounts = Account::active()->get();
        $categories = array_keys(config('finance.transaction_categories', []));

        return view('admin.finance.transactions.index', compact('transactions', 'accounts', 'categories'));
    }

    public function create()
    {
        $accounts = Account::active()->get();
        $categories = array_keys(config('finance.transaction_categories', []));

        return view('admin.finance.transactions.create', compact('accounts', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|gt:0',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
        ]);

        $validated['created_by'] = auth()->id();

        $this->financeService->recordTransaction($validated);

        return redirect()->route('admin.finance.transactions.index')
            ->with('success', 'Transaction recorded successfully.');
    }

    public function edit(Transaction $transaction)
    {
        $accounts = Account::active()->get();
        $categories = array_keys(config('finance.transaction_categories', []));

        return view('admin.finance.transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|gt:0',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
        ]);

        $this->financeService->updateTransaction($transaction, $validated);

        return redirect()->route('admin.finance.transactions.index')
            ->with('success', 'Transaction updated and account balance adjusted.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->financeService->deleteTransaction($transaction);

        return redirect()->route('admin.finance.transactions.index')
            ->with('success', 'Transaction deleted and account balance reversed.');
    }
}
