<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirect kasir to their own dashboard
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        // Admin dashboard

        $totalCategories = Category::count();
        $totalMenus = Menu::count();
        $totalTables = Table::count();
        $availableTables = Table::where('status', 'available')->count();

        $totalOrders = Order::count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $todayRevenue = Payment::where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('amount');
        $monthRevenue = Payment::where('status', 'completed')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('amount');

        $recentOrders = Order::with(['table', 'orderItems'])
            ->latest()
            ->take(5)
            ->get();

        $popularMenus = Menu::withCount('orderItems')
            ->with('category')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        $categories = Category::withCount('menus')->get();

        $dailyRevenue = Payment::where('status', 'completed')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact(
            'totalCategories',
            'totalMenus',
            'totalTables',
            'availableTables',
            'totalOrders',
            'todayOrders',
            'pendingOrders',
            'completedOrders',
            'totalRevenue',
            'todayRevenue',
            'monthRevenue',
            'recentOrders',
            'popularMenus',
            'categories',
            'dailyRevenue'
        ));
    }
}
