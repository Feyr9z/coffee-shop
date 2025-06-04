<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\MenuItem;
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

        // Calculate week's revenue
        $weekRevenue = Order::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->where('status', 'completed')
            ->sum('total_amount');

        // Table status
        $tables = Table::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Popular menu items (last 30 days)
        $popularItems = MenuItem::select('menu_items.*',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_ordered'))
            ->join('categories', 'menu_items.category_id', '=', 'categories.id')
            ->join('order_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', Carbon::now()->subDays(30))
            ->where('orders.status', 'completed')
            ->groupBy(['menu_items.id', 'categories.name'])
            ->orderByDesc('total_ordered')
            ->limit(5)
            ->get();

        // Recent orders
        $recentOrders = Order::with(['table', 'items.menuItem.category'])
            ->latest()
            ->limit(5)
            ->get();

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Revenue by category (last 30 days)
        $revenueByCategory = MenuItem::select('categories.name as category_name',
                DB::raw('SUM(order_items.quantity * order_items.unit_price * (1 - COALESCE(order_items.discount_percentage, 0)/100)) as total_revenue'))
            ->join('categories', 'menu_items.category_id', '=', 'categories.id')
            ->join('order_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', Carbon::now()->subDays(30))
            ->where('orders.status', 'completed')
            ->groupBy('categories.name')
            ->get();

        return view('admin.dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'weekRevenue',
            'tables',
            'popularItems',
            'recentOrders',
            'ordersByStatus',
            'revenueByCategory'
        ));
    }
}
