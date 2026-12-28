<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\Vendor;
use App\Models\Accounting\VendorBill;
use App\Models\Booking\Booking;
use App\Models\Finance\Account;
use App\Services\AccountingService;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorBillController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected FinanceService $financeService,
    ) {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = VendorBill::with(['vendor', 'booking']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bills = $query->orderByDesc('bill_date')->orderByDesc('id')->paginate(20)->withQueryString();
        $vendors = Vendor::active()->orderBy('name')->get();
        $bookings = Booking::latest()->limit(50)->get();
        $accounts = Account::active()->orderBy('name')->get();

        return view('admin.accounting.bills.index', compact('bills', 'vendors', 'bookings', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'bill_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:bill_date',
            'currency' => 'nullable|string|size:3',
            'description' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
        ]);

        $subtotal = round(((int) $validated['quantity']) * ((float) $validated['unit_price']), 2);
        $tax = round((float) ($validated['tax'] ?? 0), 2);
        $total = round($subtotal + $tax, 2);

        $bill = VendorBill::create([
            'vendor_id' => $validated['vendor_id'],
            'booking_id' => $validated['booking_id'] ?? null,
            'bill_date' => $validated['bill_date'],
            'due_date' => $validated['due_date'],
            'currency' => strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD')),
            'items' => [[
                'description' => $validated['description'],
                'quantity' => (int) $validated['quantity'],
                'unit_price' => (float) $validated['unit_price'],
                'total' => $subtotal,
            ]],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total_amount' => $total,
            'paid_amount' => 0,
            'due_amount' => $total,
            'status' => 'draft',
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.accounting.bills.index')
            ->with('success', "Vendor bill {$bill->bill_number} recorded.");
    }

    public function approve(VendorBill $bill)
    {
        if ($bill->status !== 'draft') {
            return back()->with('error', 'Only draft bills can be approved.');
        }

        DB::transaction(function () use ($bill) {
            $bill->update(['status' => 'approved']);
            $this->accountingService->postVendorBillJournal($bill);
        });

        return back()->with('success', "Bill {$bill->bill_number} approved and posted to AP.");
    }

    public function pay(Request $request, VendorBill $bill)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|gt:0',
        ]);

        if (!in_array($bill->status, ['approved', 'partial'], true)) {
            return back()->with('error', 'Approve the bill before recording a payment.');
        }

        $payAmount = min((float) $validated['amount'], (float) $bill->due_amount);

        DB::transaction(function () use ($bill, $validated, $payAmount) {
            $newPaid = round((float) $bill->paid_amount + $payAmount, 2);
            $newDue = max(0, round((float) $bill->total_amount - $newPaid, 2));

            $bill->update([
                'paid_amount' => $newPaid,
                'due_amount' => $newDue,
                'status' => $newDue <= 0 ? 'paid' : 'partial',
            ]);

            $this->financeService->recordTransaction([
                'type' => 'expense',
                'category' => 'supplier_payment',
                'amount' => $payAmount,
                'description' => "Payment for vendor bill {$bill->bill_number}",
                'transaction_date' => now()->toDateString(),
                'account_id' => (int) $validated['account_id'],
                'reference_type' => 'vendor_bill',
                'reference_id' => $bill->id,
                'created_by' => auth()->id(),
            ]);

            $this->accountingService->postVendorBillPaymentJournal($bill, $payAmount);
        });

        return back()->with('success', "Recorded payment of {$bill->currency} " . number_format($payAmount, 2) . " for {$bill->bill_number}.");
    }
}
