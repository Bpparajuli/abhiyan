<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Models\Finance\Transaction;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FinancialReportController extends Controller
{
    protected FinanceService $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->middleware('admin');
        $this->financeService = $financeService;
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $summary = $this->financeService->getFinancialSummary($startDate, $endDate);

        // Database-agnostic monthly aggregation (works on SQLite, MySQL, MariaDB, PostgreSQL).
        $monthlyIncome = array_fill(1, 12, 0.0);
        $monthlyExpense = array_fill(1, 12, 0.0);

        $yearTransactions = Transaction::query()
            ->whereYear('transaction_date', now()->year)
            ->get(['type', 'amount', 'transaction_date']);

        foreach ($yearTransactions as $tx) {
            $month = (int) Carbon::parse($tx->transaction_date)->month;
            if ($tx->type === 'income') {
                $monthlyIncome[$month] += (float) $tx->amount;
            } else {
                $monthlyExpense[$month] += (float) $tx->amount;
            }
        }

        $recentTransactions = Transaction::with('account')
            ->orderByDesc('transaction_date')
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
