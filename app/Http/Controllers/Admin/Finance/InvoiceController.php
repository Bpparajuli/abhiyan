<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use App\Models\Crm\Customer;
use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected FinanceService $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->middleware('admin');
        $this->financeService = $financeService;
    }

    public function index(Request $request)
    {
        $query = Invoice::with(['booking', 'customer', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        return view('admin.finance.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['booking', 'customer', 'payments.account', 'creator']);
        $accounts = Account::active()->orderBy('name')->get();

        return view('admin.finance.invoices.show', compact('invoice', 'accounts'));
    }

    public function create()
    {
        $bookings = Booking::whereIn('status', ['pending', 'confirmed', 'completed'])->latest()->get();
        $customers = Customer::orderBy('name')->get();

        return view('admin.finance.invoices.create', compact('bookings', 'customers'));
    }

    public function store(Request $request)
    {
        if ($request->filled('booking_id')) {
            $validated = $request->validate([
                'booking_id' => 'required|exists:bookings,id',
            ]);

            $booking = Booking::findOrFail($validated['booking_id']);
            $invoice = $this->financeService->generateInvoice($booking);
        } else {
            $validated = $request->validate([
                'customer_id' => 'nullable|exists:customers,id',
                'customer_name' => 'required|string|max:255',
                'customer_email' => 'required|email|max:255',
                'issue_date' => 'nullable|date',
                'due_date' => 'nullable|date|after_or_equal:issue_date',
                'currency' => 'nullable|string|size:3',
                'tax_rate' => 'nullable|numeric|min:0|max:1',
                'notes' => 'nullable|string|max:2000',
                'items' => 'required|array|min:1',
                'items.*.description' => 'required|string|max:255',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
            ]);

            $invoice = $this->financeService->createStandaloneInvoice($validated);
        }

        return redirect()->route('admin.finance.invoices.show', $invoice)
            ->with('success', 'Invoice generated successfully.');
    }

    public function markAsPaid(Request $request, Invoice $invoice)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'gateway' => 'nullable|string|max:30',
            'reference' => 'nullable|string|max:255',
        ]);

        $this->financeService->markInvoiceAsPaid(
            $invoice,
            (int) $request->account_id,
            $request->input('gateway', 'manual'),
            $request->input('reference')
        );

        return redirect()->route('admin.finance.invoices.show', $invoice)
            ->with('success', 'Invoice marked as paid and payment recorded.');
    }

    public function generatePDF(Invoice $invoice)
    {
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.finance.invoices.pdf', compact('invoice'));

            return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
        }

        // Graceful printable HTML fallback when barryvdh/laravel-dompdf is not installed.
        return response()
            ->view('admin.finance.invoices.pdf', compact('invoice'))
            ->header('X-Invoice-Format', 'html-print');
    }
}
