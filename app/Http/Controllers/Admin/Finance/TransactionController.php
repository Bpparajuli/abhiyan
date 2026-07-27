<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->middleware('admin');
        $this->financeService = $financeService;
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['account', 'creator']);

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(20);

        $accounts = Account::active()->get();
        $categories = ['booking_payment', 'salary', 'operational', 'marketing', 'other'];

        return view('admin.finance.transactions.index', compact('transactions', 'accounts', 'categories'));
    }

    public function create()
    {
        $accounts = Account::active()->get();
        $categories = ['booking_payment', 'salary', 'operational', 'marketing', 'other'];

        return view('admin.finance.transactions.create', compact('accounts', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
        ]);

        $validated['created_by'] = auth()->id();

        $this->financeService->recordTransaction($validated);

        return redirect()->route('admin.finance.transactions.index')
            ->with('success', 'Transaction recorded successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('admin.finance.transactions.index')
            ->with('success', 'Transaction deleted.');
    }
}
