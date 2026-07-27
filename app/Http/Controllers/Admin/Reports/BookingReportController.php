<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use Illuminate\Http\Request;

class BookingReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Booking::with(['creator']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        $bookings = $query->orderBy('booking_date', 'desc')->paginate(30);

        // Summary statistics
        $summary = [
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('status', 'confirmed')->sum('total_amount'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'cancelled_bookings' => Booking::where('status', 'cancelled')->count(),
        ];

        // Monthly booking trend
        $monthlyTrend = Booking::selectRaw('MONTH(booking_date) as month, COUNT(*) as count, SUM(total_amount) as revenue')
            ->whereYear('booking_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $popularPackages = Booking::selectRaw('items, COUNT(*) as count')
            ->whereNotNull('items')
            ->get()
            ->flatMap(function ($booking) {
                return collect($booking->items)->pluck('name');
            })
            ->groupBy(function ($item) {
                return $item;
            })
            ->map(function ($group) {
                return $group->count();
            })
            ->sortDesc()
            ->take(5);

        return view('admin.reports.bookings', compact('bookings', 'summary', 'monthlyTrend', 'popularPackages'));
    }

    public function export(Request $request)
    {
        // CSV export logic
        $query = Booking::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();

        $filename = 'bookings_report_' . date('Y-m-d') . '.csv';

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['Booking #', 'Customer', 'Email', 'Total', 'Status', 'Date']);

        foreach ($bookings as $booking) {
            fputcsv($handle, [
                $booking->booking_number,
                $booking->customer_name,
                $booking->customer_email,
                $booking->total_amount,
                $booking->status,
                $booking->booking_date->format('Y-m-d'),
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
