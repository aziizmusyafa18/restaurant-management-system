<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;

class KasirDashboardController extends Controller
{
    public function index()
    {
        // Today's stats
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Payment::where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('amount');

        // Pending orders that need payment
        $pendingPaymentOrders = Order::whereDoesntHave('payment')
            ->where('status', '!=', 'cancelled')
            ->count();

        // Completed orders today
        $completedOrdersToday = Order::where('status', 'completed')
            ->whereDate('created_at', today())
            ->count();

        // Recent orders (pending payment)
        $recentOrders = Order::with(['table', 'orderItems.menu', 'payment'])
            ->whereDoesntHave('payment')
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->take(10)
            ->get();

        // Recent payments
        $recentPayments = Payment::with(['order.table'])
            ->where('status', 'completed')
            ->latest()
            ->take(10)
            ->get();

        // Revenue for last 7 days
        $dailyRevenue = Payment::where('status', 'completed')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('kasir.dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'pendingPaymentOrders',
            'completedOrdersToday',
            'recentOrders',
            'recentPayments',
            'dailyRevenue'
        ));
    }
}
