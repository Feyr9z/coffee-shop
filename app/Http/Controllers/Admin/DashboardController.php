<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's statistics
        $today = Carbon::today();
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Table status
        $tables = Table::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Popular products (last 30 days)
        $popularProducts = Product::select('products.*', DB::raw('SUM(order_items.quantity) as total_ordered'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', Carbon::now()->subDays(30))
            ->where('orders.status', 'completed')
            ->groupBy('products.id')
            ->orderByDesc('total_ordered')
            ->limit(5)
            ->get();

        // Recent orders
        $recentOrders = Order::with(['table', 'items.product'])
            ->latest()
            ->limit(5)
            ->get();

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'tables',
            'popularProducts',
            'recentOrders',
            'ordersByStatus'
        ));
    }
}
