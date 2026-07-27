<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use App\Models\Crm\Task;
use App\Models\Finance\Transaction;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        // Current month stats
        $currentMonth = Carbon::now()->startOfMonth();

        // Booking Stats
        $bookingStats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'monthly_revenue' => Booking::where('status', 'confirmed')
                ->whereMonth('booking_date', now()->month)
                ->sum('total_amount'),
            'yearly_revenue' => Booking::where('status', 'confirmed')
                ->whereYear('booking_date', now()->year)
                ->sum('total_amount'),
        ];

        // Task Stats
        $taskStats = [
            'total' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'completed' => Task::where('status', 'completed')->count(),
            'overdue' => Task::overdue()->count(),
        ];

        // Finance Stats
        $financeStats = [
            'total_income' => Transaction::where('type', 'income')->sum('amount'),
            'total_expense' => Transaction::where('type', 'expense')->sum('amount'),
            'net_profit' => Transaction::where('type', 'income')->sum('amount') - Transaction::where('type', 'expense')->sum('amount'),
            'monthly_income' => Transaction::where('type', 'income')
                ->whereMonth('transaction_date', now()->month)
                ->sum('amount'),
            'monthly_expense' => Transaction::where('type', 'expense')
                ->whereMonth('transaction_date', now()->month)
                ->sum('amount'),
        ];

        // User Stats
        $userStats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'editors' => User::where('role', 'editor')->count(),
            'staff' => User::where('role', 'staff')->count(),
        ];

        // Recent Data
        $recentBookings = Booking::with('creator')
            ->latest()
            ->limit(5)
            ->get();

        $recentTasks = Task::with(['creator', 'assignments.user'])
            ->latest()
            ->limit(5)
            ->get();

        $recentUsers = User::latest()
            ->limit(5)
            ->get();

        // Chart Data - Last 6 months revenue
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenue = Booking::where('status', 'confirmed')
                ->whereYear('booking_date', $month->year)
                ->whereMonth('booking_date', $month->month)
                ->sum('total_amount');

            $monthlyRevenue[] = [
                'month' => $month->format('M'),
                'revenue' => $revenue,
            ];
        }

        // Chart Data - Task completion trend
        $taskTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $completed = Task::where('status', 'completed')
                ->whereYear('completed_at', $month->year)
                ->whereMonth('completed_at', $month->month)
                ->count();
            $created = Task::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $taskTrend[] = [
                'month' => $month->format('M'),
                'created' => $created,
                'completed' => $completed,
            ];
        }

        return view('admin.dashboard.index', compact(
            'bookingStats',
            'taskStats',
            'financeStats',
            'userStats',
            'recentBookings',
            'recentTasks',
            'recentUsers',
            'monthlyRevenue',
            'taskTrend'
        ));
    }
}
