<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Models\Finance\Transaction;
use App\Models\Finance\Invoice;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class FinancialReportController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->middleware('admin');
        $this->financeService = $financeService;
    }

    public function index(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->endOfMonth()->toDateString();

        $summary = $this->financeService->getFinancialSummary($startDate, $endDate);

        // Monthly income chart data
        $monthlyIncome = Transaction::income()
            ->whereYear('transaction_date', now()->year)
            ->selectRaw('MONTH(transaction_date) as month, SUM(amount) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $monthlyExpense = Transaction::expense()
            ->whereYear('transaction_date', now()->year)
            ->selectRaw('MONTH(transaction_date) as month, SUM(amount) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $recentTransactions = Transaction::with('account')
            ->orderBy('transaction_date', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports.financial', compact(
            'summary',
            'monthlyIncome',
            'monthlyExpense',
            'recentTransactions',
            'startDate',
            'endDate'
        ));
    }
}
