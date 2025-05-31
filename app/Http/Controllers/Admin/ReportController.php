<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Daily Sales
        $dailySales = DB::table('orders')
            ->whereDate('created_at', $today)
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('SUM(total_amount * 0.10) as total_tax')
            )
            ->groupBy('payment_method')
            ->get();

        // Daily Totals
        $dailyTotals = (object)[
            'transaction_count' => $dailySales->sum('transaction_count'),
            'total_amount' => $dailySales->sum('total_amount'),
            'total_tax' => $dailySales->sum('total_tax')
        ];

        // Weekly Sales
        $weeklySales = DB::table('orders')
            ->where('created_at', '>=', $startOfWeek)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total_amount) as daily_total'),
                DB::raw('SUM(total_amount * 0.10) as total_tax')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Monthly Sales by Payment Method
        $monthlySales = DB::table('orders')
            ->where('created_at', '>=', $startOfMonth)
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('SUM(total_amount * 0.10) as total_tax')
            )
            ->groupBy('payment_method')
            ->get();

        // Best Selling Items (Monthly)
        $bestSellingItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.created_at', '>=', $startOfMonth)
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();

        // Monthly Totals
        $monthlyTotals = (object)[
            'transaction_count' => $monthlySales->sum('transaction_count'),
            'total_amount' => $monthlySales->sum('total_amount'),
            'total_tax' => $monthlySales->sum('total_tax')
        ];

        return view('admin.reports.index', compact(
            'dailySales',
            'dailyTotals',
            'weeklySales',
            'monthlySales',
            'monthlyTotals',
            'bestSellingItems'
        ));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:sales,products,payments',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        switch ($request->report_type) {
            case 'sales':
                $data = $this->getSalesReport($startDate, $endDate);
                return view('admin.reports.sales', [
                    'sales' => $data['sales'],
                    'totals' => $data['totals'],
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);

            case 'products':
                $data = $this->getProductsReport($startDate, $endDate);
                return view('admin.reports.products', [
                    'products' => $data['products'],
                    'total_items_sold' => $data['total_items_sold'],
                    'total_revenue' => $data['total_revenue'],
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);

            case 'payments':
                $data = $this->getPaymentsReport($startDate, $endDate);
                return view('admin.reports.payments', [
                    'payments' => $data['payments'],
                    'totals' => $data['totals'],
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);

            default:
                return redirect()->back()->with('error', 'Invalid report type selected');
        }
    }

    private function getSalesReport($startDate, $endDate)
    {
        $sales = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('SUM(total_amount * 0.10) as total_tax'),
                DB::raw('payment_method')
            )
            ->groupBy('date', 'payment_method')
            ->orderBy('date', 'asc')
            ->get();

        $totals = [
            'total_orders' => $sales->sum('order_count'),
            'total_sales' => $sales->sum('total_sales'),
            'total_tax' => $sales->sum('total_tax')
        ];

        return [
            'sales' => $sales,
            'totals' => $totals
        ];
    }

    private function getProductsReport($startDate, $endDate)
    {
        $products = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->get();

        return [
            'products' => $products,
            'total_items_sold' => $products->sum('total_quantity'),
            'total_revenue' => $products->sum('total_revenue')
        ];
    }

    private function getPaymentsReport($startDate, $endDate)
    {
        $payments = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('SUM(total_amount * 0.10) as total_tax')
            )
            ->groupBy('payment_method')
            ->orderBy('total_amount', 'desc')
            ->get();

        $totals = [
            'total_transactions' => $payments->sum('transaction_count'),
            'total_amount' => $payments->sum('total_amount'),
            'total_tax' => $payments->sum('total_tax')
        ];

        return [
            'payments' => $payments,
            'totals' => $totals
        ];
    }
}
