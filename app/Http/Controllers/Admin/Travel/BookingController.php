<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookingRequest;
use App\Models\Booking\Booking;
use App\Models\Crm\CrmActivity;
use App\Models\Finance\Account;
use App\Services\BookingService;
use App\Services\FinanceService;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected FinanceService $financeService,
        protected PaymentService $paymentService,
    ) {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Booking::with(['creator', 'customer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $row = Booking::query()
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed")
            ->selectRaw("SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled")
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->first();

        $statusCounts = [
            'pending' => (int) ($row->pending ?? 0),
            'confirmed' => (int) ($row->confirmed ?? 0),
            'cancelled' => (int) ($row->cancelled ?? 0),
            'completed' => (int) ($row->completed ?? 0),
        ];

        return view('admin.bookings.index', compact('bookings', 'statusCounts'));
    }

    public function show(Booking $booking)
    {
        $booking->load([
            'creator',
            'customer',
            'tasks.assignments.user',
            'invoices.payments',
            'payments.account',
            'quote',
            'activities.user',
        ]);
        $summary = $this->bookingService->getBookingSummary($booking);
        $accounts = Account::active()->orderBy('name')->get();

        return view('admin.bookings.show', compact('booking', 'summary', 'accounts'));
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(BookingRequest $request, Booking $booking)
    {
        $oldStatus = $booking->status;
        $paid = max(0, (float) ($request->paid_amount ?? $booking->paid_amount));
        $total = (float) $booking->total_amount;
        $due = max(0, round($total - $paid, 2));

        $updates = [
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'status' => $request->status,
            'paid_amount' => $paid,
            'due_amount' => $due,
            'payment_status' => $due <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid'),
            'updated_by' => auth()->id(),
        ];

        if ($oldStatus !== 'confirmed' && $request->status === 'confirmed') {
            $updates['confirmed_at'] = $booking->confirmed_at ?? now();
        }
        if ($oldStatus !== 'cancelled' && $request->status === 'cancelled') {
            $updates['cancelled_at'] = $booking->cancelled_at ?? now();
        }

        $booking->update($updates);

        if ($booking->customer) {
            $booking->customer->syncLifetimeValue();
        }

        if ($oldStatus !== $request->status) {
            CrmActivity::record($booking, 'status_change', "Status changed from {$oldStatus} to {$request->status}");
        }

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking moved to trash.');
    }

    public function restore($id)
    {
        $booking = Booking::withTrashed()->findOrFail($id);
        $booking->restore();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking restored successfully.');
    }

    public function forceDelete($id)
    {
        $booking = Booking::withTrashed()->findOrFail($id);
        $booking->forceDelete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking permanently deleted.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed,refunded',
        ]);

        $oldStatus = $booking->status;
        if ($request->status === 'confirmed') {
            $booking->confirm();
        } elseif ($request->status === 'cancelled') {
            $booking->cancel();
        } else {
            $booking->update(['status' => $request->status, 'updated_by' => auth()->id()]);
        }

        if ($oldStatus !== $request->status) {
            CrmActivity::record($booking, 'status_change', "Status changed from {$oldStatus} to {$request->status}");
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $booking->status]);
        }

        return redirect()->back()->with('success', 'Booking status updated to ' . ucfirst($request->status) . '.');
    }

    public function generateInvoice(Booking $booking)
    {
        $invoice = $this->financeService->generateInvoice($booking);

        CrmActivity::record($booking, 'note', "Invoice #{$invoice->invoice_number} generated");

        return redirect()->route('admin.finance.invoices.show', $invoice)
            ->with('success', "Invoice #{$invoice->invoice_number} created.");
    }

    public function recordPayment(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0',
            'account_id' => 'required|exists:accounts,id',
            'gateway' => 'required|in:manual,cash,bank_transfer,esewa,khalti,stripe',
            'gateway_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $result = $this->paymentService->initiatePayment([
            'booking_id' => $booking->id,
            'customer_id' => $booking->customer_id,
            'account_id' => (int) $validated['account_id'],
            'gateway' => $validated['gateway'],
            'currency' => $booking->currency ?: config('finance.base_currency', 'USD'),
            'amount' => (float) $validated['amount'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->paymentService->completePayment(
            $result['payment'],
            $validated['gateway_reference'] ?? null,
            [],
            (int) $validated['account_id']
        );

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Payment recorded and synced with account ledger.');
    }
}
