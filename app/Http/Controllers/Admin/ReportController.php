<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class ReportController extends Controller
{
    // Date range constants
    const RANGE_TODAY = 'today';
    const RANGE_YESTERDAY = 'yesterday';
    const RANGE_THIS_WEEK = 'this_week';
    const RANGE_LAST_WEEK = 'last_week';
    const RANGE_THIS_MONTH = 'this_month';
    const RANGE_LAST_MONTH = 'last_month';
    const RANGE_CUSTOM = 'custom';

    protected function getDateRange($range, $customStart = null, $customEnd = null)
    {
        switch ($range) {
            case self::RANGE_TODAY:
                return [Carbon::today(), Carbon::today()->endOfDay()];
            case self::RANGE_YESTERDAY:
                return [Carbon::yesterday(), Carbon::yesterday()->endOfDay()];
            case self::RANGE_THIS_WEEK:
                return [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()];
            case self::RANGE_LAST_WEEK:
                return [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()];
            case self::RANGE_THIS_MONTH:
                return [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];
            case self::RANGE_LAST_MONTH:
                return [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()];
            case self::RANGE_CUSTOM:
                return [$customStart, $customEnd];
            default:
                return [Carbon::today(), Carbon::today()->endOfDay()];
        }
    }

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
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('orders.created_at', '>=', $startOfMonth)
            ->select(
                'menu_items.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menu_items.id', 'menu_items.name')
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
        $rules = [
            'report_type' => 'required|in:sales,products,payments,categories,trends',
            'date_range' => 'required|in:today,yesterday,this_week,last_week,this_month,last_month,custom',
            'start_date' => 'required_if:date_range,custom|date',
            'end_date' => 'required_if:date_range,custom|date|after_or_equal:start_date',
            'include_comparison' => 'boolean',
            'cache_duration' => 'integer|min:0|max:1440' // Cache duration in minutes
        ];

        // Only require export_format when actually exporting
        if ($request->has('export_format')) {
            $rules['export_format'] = 'required|in:pdf,excel,csv';
        }

        $request->validate($rules);

        // Get date range
        [$startDate, $endDate] = $this->getDateRange(
            $request->date_range,
            $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : null,
            $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : null
        );

        // Generate cache key
        $cacheKey = "report_{$request->report_type}_{$startDate->timestamp}_{$endDate->timestamp}";
        $cacheDuration = $request->input('cache_duration', 60); // Default 60 minutes

        // Prepare view data
        $viewData = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'comparison_enabled' => $request->boolean('include_comparison', false)
        ];

        // Get report data based on type
        switch ($request->report_type) {
            case 'sales':
                $data = $this->getSalesReport($startDate, $endDate);
                if ($request->boolean('include_comparison')) {
                    $data['hourly_breakdown'] = $this->getHourlySalesBreakdown($startDate, $endDate);
                }
                $view = 'admin.reports.sales';
                break;

            case 'products':
                $data = $this->getProductsReport($startDate, $endDate);
                $view = 'admin.reports.products';
                break;

            case 'payments':
                $data = $this->getPaymentsReport($startDate, $endDate);
                $view = 'admin.reports.payments';
                break;

            case 'categories':
                $data = [
                    'categories' => $this->getCategoryReport($startDate, $endDate)
                ];
                $view = 'admin.reports.categories';
                break;

            case 'trends':
                $data = [
                    'trending_items' => $this->getTrendingItems($startDate, $endDate)
                ];
                $view = 'admin.reports.trends';
                break;

            default:
                return redirect()->back()->with('error', 'Invalid report type selected');
        }

        // Merge all data
        $viewData = array_merge($viewData, $data);

        // Store in cache if duration is greater than 0
        if ($cacheDuration > 0) {
            Cache::put($cacheKey, $viewData, Carbon::now()->addMinutes($cacheDuration));
        }

        // Merge the view data with the report data
        $viewData = array_merge($viewData, $data);

        // Handle export request first
        if ($request->filled('export_format')) {
            return $this->exportReport($viewData, $request->report_type, $request->export_format);
        }

        // Cache the view data
        if ($cacheDuration > 0) {
            Cache::put($cacheKey, $viewData, Carbon::now()->addMinutes($cacheDuration));
        }

        // Return the view with data
        return view($view, $viewData);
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
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'menu_items.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menu_items.id', 'menu_items.name')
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

    private function getCategoryReport($startDate, $endDate)
    {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('categories', 'menu_items.category_id', '=', 'categories.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'categories.name as category',
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('SUM(order_items.quantity) as total_items'),
                DB::raw('SUM(order_items.subtotal) as total_revenue'),
                DB::raw('AVG(order_items.subtotal) as average_order_value')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    private function getTrendingItems($startDate, $endDate, $limit = 10)
    {
        // Get items with growing sales trend
        $previousPeriodStart = (clone $startDate)->subDays($endDate->diffInDays($startDate));
        $previousPeriodEnd = (clone $startDate)->subDay();

        $currentPeriod = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'menu_items.id',
                'menu_items.name',
                DB::raw('SUM(order_items.quantity) as current_period_sales')
            )
            ->groupBy('menu_items.id', 'menu_items.name');

        $previousPeriod = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->whereBetween('orders.created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->select(
                'menu_items.id',
                DB::raw('SUM(order_items.quantity) as previous_period_sales')
            )
            ->groupBy('menu_items.id');

        return DB::table(DB::raw("({$currentPeriod->toSql()}) as current"))
            ->mergeBindings($currentPeriod)
            ->leftJoin(DB::raw("({$previousPeriod->toSql()}) as previous"), 'current.id', '=', 'previous.id')
            ->mergeBindings($previousPeriod)
            ->select(
                'current.name',
                'current.current_period_sales',
                'previous.previous_period_sales',
                DB::raw('COALESCE(((current_period_sales - previous_period_sales) / previous_period_sales * 100), 0) as growth_rate')
            )
            ->orderBy('growth_rate', 'desc')
            ->limit($limit)
            ->get();
    }

    private function getHourlySalesBreakdown($startDate, $endDate)
    {
        return DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('AVG(total_amount) as average_order_value')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
    }

    protected function exportReport($data, $type, $format)
    {
        try {
            $filename = $type . '-report-' . now()->format('Y-m-d');

            // Check if export view exists
            $viewPath = 'exports.' . $type . '-report';
            if (!view()->exists($viewPath)) {
                throw new \RuntimeException("Export template not found for {$type} report");
            }

            $response = match ($format) {
                'pdf' => PDF::loadView($viewPath, $data)
                    ->setPaper('a4', 'landscape')
                    ->download($filename . '.pdf'),

                'excel' => $this->downloadExcelReport($data, $type, $filename . '.xlsx'),

                'csv' => $this->downloadExcelReport($data, $type, $filename . '.csv'),

                default => throw new \InvalidArgumentException("Unsupported export format: {$format}")
            };

            // Set additional headers for proper file download
            $response->headers->set('Content-Type', $this->getContentType($format));
            $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '.' . $format . '"');
            $response->headers->set('Access-Control-Expose-Headers', 'Content-Disposition');
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');

            return $response;
        } catch (\Exception $e) {
            $message = 'Failed to generate export: ' . $e->getMessage();
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => $message], 500);
            }
            return redirect()->back()->with('error', $message);
        }
    }

    private function downloadExcelReport($data, $type, $filename)
    {
        $className = "App\\Exports\\" . str_replace(' ', '', ucwords(str_replace('-', ' ', $type))) . "Report";
        if (!class_exists($className)) {
            throw new \RuntimeException("Export class {$className} not found");
        }
        return Excel::download(new $className($data), $filename);
    }

    private function getContentType($format)
    {
        return match ($format) {
            'pdf' => 'application/pdf',
            'excel' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'csv' => 'text/csv; charset=utf-8',
            default => 'application/octet-stream'
        };
    }
}
