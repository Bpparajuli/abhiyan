<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Crm\Quote;
use App\Models\Crm\Task;
use App\Models\Finance\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $stats = Cache::remember('admin_dashboard_kpis', 60, function () {
            $monthStart = now()->startOfMonth()->toDateString();
            $yearStart = now()->startOfYear()->toDateString();
            $today = now()->toDateString();

            $bookingRow = Booking::query()
                ->selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
                ->selectRaw("SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed")
                ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
                ->selectRaw("SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled")
                ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('confirmed','completed') AND booking_date >= ? THEN total_amount ELSE 0 END), 0) as monthly_revenue", [$monthStart])
                ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('confirmed','completed') AND booking_date >= ? THEN total_amount ELSE 0 END), 0) as yearly_revenue", [$yearStart])
                ->first();

            $taskRow = Task::query()
                ->selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
                ->selectRaw("SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress")
                ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
                ->selectRaw("SUM(CASE WHEN due_date < ? AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as overdue", [$today])
                ->first();

            $txRow = Transaction::query()
                ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as total_income")
                ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as total_expense")
                ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' AND transaction_date >= ? THEN amount ELSE 0 END), 0) as monthly_income", [$monthStart])
                ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' AND transaction_date >= ? THEN amount ELSE 0 END), 0) as monthly_expense", [$monthStart])
                ->first();

            $userRow = User::query()
                ->selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN role IN ('admin','super_admin') THEN 1 ELSE 0 END) as admins")
                ->selectRaw("SUM(CASE WHEN role = 'editor' THEN 1 ELSE 0 END) as editors")
                ->selectRaw("SUM(CASE WHEN role = 'staff' THEN 1 ELSE 0 END) as staff")
                ->first();

            $crmStats = [
                'customers' => Customer::count(),
                'open_leads' => Lead::open()->count(),
                'pipeline_value' => (float) Lead::open()->sum('estimated_value'),
                'open_quotes' => Quote::whereIn('status', ['draft', 'sent', 'viewed', 'accepted'])->count(),
            ];

            // Last 6 months revenue & task trend in two queries total.
            $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
            $bookings6m = Booking::whereIn('status', ['confirmed', 'completed'])
                ->whereDate('booking_date', '>=', $sixMonthsAgo->toDateString())
                ->get(['booking_date', 'total_amount']);

            $tasks6m = Task::where(function ($q) use ($sixMonthsAgo) {
                $q->where('created_at', '>=', $sixMonthsAgo)
                    ->orWhere('completed_at', '>=', $sixMonthsAgo);
            })->get(['created_at', 'completed_at']);

            $monthlyRevenue = [];
            $taskTrend = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $ym = $month->format('Y-m');

                $monthlyRevenue[] = [
                    'month' => $month->format('M'),
                    'revenue' => round((float) $bookings6m
                        ->filter(fn ($b) => Carbon::parse($b->booking_date)->format('Y-m') === $ym)
                        ->sum('total_amount'), 2),
                ];

                $taskTrend[] = [
                    'month' => $month->format('M'),
                    'created' => $tasks6m
                        ->filter(fn ($t) => $t->created_at && Carbon::parse($t->created_at)->format('Y-m') === $ym)
                        ->count(),
                    'completed' => $tasks6m
                        ->filter(fn ($t) => $t->completed_at && Carbon::parse($t->completed_at)->format('Y-m') === $ym)
                        ->count(),
                ];
            }

            $totalIncome = (float) ($txRow->total_income ?? 0);
            $totalExpense = (float) ($txRow->total_expense ?? 0);

            return [
                'bookingStats' => [
                    'total' => (int) ($bookingRow->total ?? 0),
                    'pending' => (int) ($bookingRow->pending ?? 0),
                    'confirmed' => (int) ($bookingRow->confirmed ?? 0),
                    'completed' => (int) ($bookingRow->completed ?? 0),
                    'cancelled' => (int) ($bookingRow->cancelled ?? 0),
                    'monthly_revenue' => (float) ($bookingRow->monthly_revenue ?? 0),
                    'yearly_revenue' => (float) ($bookingRow->yearly_revenue ?? 0),
                ],
                'taskStats' => [
                    'total' => (int) ($taskRow->total ?? 0),
                    'pending' => (int) ($taskRow->pending ?? 0),
                    'in_progress' => (int) ($taskRow->in_progress ?? 0),
                    'completed' => (int) ($taskRow->completed ?? 0),
                    'overdue' => (int) ($taskRow->overdue ?? 0),
                ],
                'financeStats' => [
                    'total_income' => $totalIncome,
                    'total_expense' => $totalExpense,
                    'net_profit' => $totalIncome - $totalExpense,
                    'monthly_income' => (float) ($txRow->monthly_income ?? 0),
                    'monthly_expense' => (float) ($txRow->monthly_expense ?? 0),
                ],
                'userStats' => [
                    'total' => (int) ($userRow->total ?? 0),
                    'admins' => (int) ($userRow->admins ?? 0),
                    'editors' => (int) ($userRow->editors ?? 0),
                    'staff' => (int) ($userRow->staff ?? 0),
                ],
                'crmStats' => $crmStats,
                'monthlyRevenue' => $monthlyRevenue,
                'taskTrend' => $taskTrend,
            ];
        });

        $recentBookings = Booking::with(['creator', 'customer'])->latest()->limit(5)->get();
        $recentTasks = Task::with(['creator', 'assignments.user'])->latest()->limit(5)->get();
        $recentUsers = User::latest()->limit(5)->get();
        $recentLeads = Lead::with('assignedAgent')->latest()->limit(5)->get();

        return view('admin.dashboard.index', array_merge($stats, compact(
            'recentBookings',
            'recentTasks',
            'recentUsers',
            'recentLeads'
        )));
    }
}
