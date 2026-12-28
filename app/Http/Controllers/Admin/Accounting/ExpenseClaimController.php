<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\ExpenseClaim;
use App\Models\Booking\Booking;
use App\Models\Finance\Account;
use App\Services\AccountingService;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseClaimController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected FinanceService $financeService,
    ) {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = ExpenseClaim::with(['user', 'booking', 'reviewer']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $claims = $query->orderByDesc('expense_date')->paginate(20)->withQueryString();
        $bookings = Booking::latest()->limit(50)->get();
        $accounts = Account::active()->orderBy('name')->get();

        return view('admin.accounting.expenses.index', compact('claims', 'bookings', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
            'category' => 'required|string|max:60',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'currency' => 'nullable|string|size:3',
            'amount' => 'required|numeric|gt:0',
            'expense_date' => 'required|date',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);

        $receiptPath = $request->hasFile('receipt')
            ? $request->file('receipt')->store('receipts', 'public')
            : null;

        ExpenseClaim::create([
            'user_id' => auth()->id(),
            'booking_id' => $validated['booking_id'] ?? null,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'currency' => strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD')),
            'amount' => (float) $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'receipt_path' => $receiptPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Expense claim submitted.');
    }

    public function approve(ExpenseClaim $expense)
    {
        $expense->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Claim {$expense->claim_number} approved.");
    }

    public function reject(Request $request, ExpenseClaim $expense)
    {
        $expense->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_notes' => $request->input('review_notes'),
        ]);

        return back()->with('success', "Claim {$expense->claim_number} rejected.");
    }

    public function pay(Request $request, ExpenseClaim $expense)
    {
        $request->validate(['account_id' => 'required|exists:accounts,id']);

        if ($expense->status !== 'approved') {
            return back()->with('error', 'Approve the claim before paying.');
        }

        DB::transaction(function () use ($request, $expense) {
            $expense->update(['status' => 'paid']);

            $this->financeService->recordTransaction([
                'type' => 'expense',
                'category' => $expense->category,
                'amount' => $expense->amount,
                'description' => "Expense claim {$expense->claim_number}: {$expense->title}",
                'transaction_date' => now()->toDateString(),
                'account_id' => (int) $request->account_id,
                'reference_type' => 'expense_claim',
                'reference_id' => $expense->id,
                'created_by' => auth()->id(),
            ]);

            $this->accountingService->postExpenseClaimPaidJournal($expense);
        });

        return back()->with('success', "Claim {$expense->claim_number} reimbursed.");
    }
}
