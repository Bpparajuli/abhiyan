<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Models\Booking\Booking;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->middleware('admin');
        $this->financeService = $financeService;
    }

    public function index(Request $request)
    {
        $query = Invoice::with(['booking', 'creator']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.finance.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        return view('admin.finance.invoices.show', compact('invoice'));
    }

    public function create()
    {
        $bookings = Booking::whereIn('status', ['confirmed', 'completed'])->get();

        return view('admin.finance.invoices.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::find($validated['booking_id']);
        $invoice = $this->financeService->generateInvoice($booking);

        return redirect()->route('admin.finance.invoices.show', $invoice)
            ->with('success', 'Invoice generated successfully.');
    }

    public function markAsPaid(Request $request, Invoice $invoice)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
        ]);

        $this->financeService->markInvoiceAsPaid($invoice, $request->account_id);

        return redirect()->route('admin.finance.invoices.index')
            ->with('success', 'Invoice marked as paid.');
    }

    public function generatePDF(Invoice $invoice)
    {
        $pdf = Pdf::loadView('admin.finance.invoices.pdf', compact('invoice'));
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
