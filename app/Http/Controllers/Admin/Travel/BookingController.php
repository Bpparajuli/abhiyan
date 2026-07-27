<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookingRequest;
use App\Models\Booking\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Booking::with('creator');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->date_from) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('booking_number', 'like', "%{$request->search}%")
                    ->orWhere('customer_name', 'like', "%{$request->search}%")
                    ->orWhere('customer_email', 'like', "%{$request->search}%");
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(20);

        $statusCounts = [
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'statusCounts'));
    }

    public function show(Booking $booking)
    {
        $booking->load('creator');
        $summary = (new \App\Services\BookingService())->getBookingSummary($booking);
        return view('admin.bookings.show', compact('booking', 'summary'));
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(BookingRequest $request, Booking $booking)
    {
        $oldStatus = $booking->status;

        $booking->fill([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,

            'status' => $request->status,

            'paid_amount' => $request->paid_amount ?? $booking->paid_amount,

            'updated_by' => auth()->id(),
        ]);

        // 🔥 IMPORTANT: force correct values from current state
        $paid = $booking->paid_amount;
        $total = $booking->total_amount;

        $booking->due_amount = $total - $paid;

        // 🔥 FIX PAYMENT STATUS CONSISTENCY
        $booking->payment_status =
            $booking->due_amount <= 0
            ? 'paid'
            : ($paid > 0 ? 'partial' : 'unpaid');

        $booking->save();

        // status triggers
        if ($oldStatus != 'confirmed' && $request->status == 'confirmed') {
            $booking->confirm();
        }

        if ($oldStatus != 'cancelled' && $request->status == 'cancelled') {
            $booking->cancel();
        }

        return redirect()
            ->route('admin.bookings.index')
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

        if ($request->status == 'confirmed') {
            $booking->confirm();
        } elseif ($request->status == 'cancelled') {
            $booking->cancel();
        } else {
            $booking->update(['status' => $request->status]);
        }

        return response()->json(['success' => true]);
    }
}
