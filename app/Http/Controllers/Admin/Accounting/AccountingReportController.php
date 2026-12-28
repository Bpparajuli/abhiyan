<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class AccountingReportController extends Controller
{
    public function __construct(protected AccountingService $accountingService)
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfYear()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $trialBalance = $this->accountingService->trialBalance($endDate);
        $pnl = $this->accountingService->profitAndLoss($startDate, $endDate);
        $balanceSheet = $this->accountingService->balanceSheet($endDate);
        $arAging = $this->accountingService->arAging($endDate);
        $apAging = $this->accountingService->apAging($endDate);
        $profitability = $this->accountingService->bookingProfitability();

        return view('admin.accounting.reports.index', compact(
            'startDate',
            'endDate',
            'trialBalance',
            'pnl',
            'balanceSheet',
            'arAging',
            'apAging',
            'profitability'
        ));
    }
}
