<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Booking::with(['creator', 'customer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        $bookings = $query->orderByDesc('booking_date')->paginate(30)->withQueryString();

        $summaryRow = Booking::query()
            ->selectRaw('COUNT(*) as total_bookings')
            ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('confirmed', 'completed') THEN total_amount ELSE 0 END), 0) as total_revenue")
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_bookings")
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_bookings")
            ->selectRaw("SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_bookings")
            ->first();

        $summary = [
            'total_bookings' => (int) ($summaryRow->total_bookings ?? 0),
            'total_revenue' => (float) ($summaryRow->total_revenue ?? 0),
            'pending_bookings' => (int) ($summaryRow->pending_bookings ?? 0),
            'completed_bookings' => (int) ($summaryRow->completed_bookings ?? 0),
            'cancelled_bookings' => (int) ($summaryRow->cancelled_bookings ?? 0),
        ];

        // Portable monthly aggregation across SQLite / MySQL / PostgreSQL.
        $yearBookings = Booking::query()
            ->whereYear('booking_date', now()->year)
            ->get(['booking_date', 'total_amount', 'items']);

        $monthlyMap = [];
        foreach ($yearBookings as $booking) {
            $month = (int) Carbon::parse($booking->booking_date)->month;
            if (!isset($monthlyMap[$month])) {
                $monthlyMap[$month] = (object) ['month' => $month, 'count' => 0, 'revenue' => 0.0];
            }
            $monthlyMap[$month]->count++;
            $monthlyMap[$month]->revenue += (float) $booking->total_amount;
        }
        ksort($monthlyMap);
        $monthlyTrend = collect(array_values($monthlyMap));

        $popularPackages = $yearBookings
            ->whereNotNull('items')
            ->flatMap(fn ($booking) => collect($booking->items)->pluck('name')->filter())
            ->countBy()
            ->sortDesc()
            ->take(5);

        return view('admin.reports.bookings', compact('bookings', 'summary', 'monthlyTrend', 'popularPackages'));
    }

    public function export(Request $request)
    {
        $query = Booking::query()->orderBy('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        $filename = 'bookings_report_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Booking #', 'Customer', 'Email', 'Currency', 'Total', 'Paid', 'Due', 'Status', 'Payment Status', 'Date']);

            $query->chunk(200, function ($bookings) use ($handle) {
                foreach ($bookings as $booking) {
                    fputcsv($handle, [
                        $this->csvSafe($booking->booking_number),
                        $this->csvSafe($booking->customer_name),
                        $this->csvSafe($booking->customer_email),
                        $this->csvSafe($booking->currency ?: 'USD'),
                        $booking->total_amount,
                        $booking->paid_amount,
                        $booking->due_amount,
                        $this->csvSafe($booking->status),
                        $this->csvSafe($booking->payment_status),
                        optional($booking->booking_date)->format('Y-m-d'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function csvSafe(?string $value): string
    {
        $value = (string) $value;
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
