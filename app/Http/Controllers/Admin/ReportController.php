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

        // Top Products
        $topProducts = DB::table('order_items')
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
        // Debug ALL request information
        \Log::info('Report generation request details:', [
            'all' => $request->all(),
            'input' => $request->input(),
            'post' => $_POST,
            'method' => $request->method(),
            'has_type' => $request->has('type'),
            'has_format' => $request->has('format'),
            'type' => $request->input('type'),
            'format' => $request->input('format'),
            'content_type' => $request->header('Content-Type')
        ]);

        try {
            $validated = $request->validate([
                'type' => 'required|in:sales,products',
                'format' => 'required|in:pdf,excel,csv',
                'date_range' => 'required|string',
                'start_date' => 'required_if:date_range,custom|date',
                'end_date' => 'required_if:date_range,custom|date|after_or_equal:start_date',
                'action' => 'required|in:download,preview' // New validation rule for action
            ]);

            \Log::info('Validated data:', $validated);

            [$startDate, $endDate] = $this->getDateRange(
                $request->date_range,
                $request->start_date ? Carbon::parse($request->start_date) : null,
                $request->end_date ? Carbon::parse($request->end_date) : null
            );

            $data = $request->type === 'sales'
                ? $this->getSalesReport($startDate, $endDate)
                : $this->getProductsReport($startDate, $endDate);

            // Add date range to data
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;

            $fileName = sprintf(
                '%s-report-%s-%s.%s',
                $request->type,
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
                $request->format === 'excel' ? 'xlsx' : $request->format
            );

            try {
                // For preview action, return the view
                if ($request->action === 'preview') {
                    if ($request->format === 'pdf') {
                        $pdf = PDF::loadView("exports.{$request->type}-report", $data);
                        return $pdf->stream($fileName);
                    } elseif (in_array($request->format, ['excel', 'csv'])) {
                        // For Excel/CSV preview, show a table view
                        return view('admin.reports.preview', [
                            'type' => $request->type,
                            'format' => $request->format,
                            'data' => $data,
                            'start_date' => $startDate,
                            'end_date' => $endDate
                        ]);
                    }
                }

                // For download action, proceed with file download
                switch ($request->format) {
                    case 'pdf':
                        $pdf = PDF::loadView("exports.{$request->type}-report", $data);
                        return $pdf->download($fileName);

                    case 'excel':
                        $exportClass = "App\\Exports\\" . ucfirst($request->type) . "Report";
                        return Excel::download(new $exportClass($data), $fileName);

                    case 'csv':
                        $exportClass = "App\\Exports\\" . ucfirst($request->type) . "Report";
                        return Excel::download(new $exportClass($data), $fileName, \Maatwebsite\Excel\Excel::CSV);

                    default:
                        return back()->with('error', 'Invalid export format selected.');
                }
            } catch (\Exception $e) {
                \Log::error('Export generation failed:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                return back()->with('error', 'Failed to generate report. Please try again.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed:', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        }
    }

    protected function handleExport($data, $type, $format)
    {
        try {
            $filename = $type . '-report-' . now()->format('Y-m-d');

            switch ($format) {
                case 'pdf':
                    $pdf = Pdf::loadView("exports.{$type}-report", $data);
                    return $pdf->download($filename . '.pdf');

                case 'excel':
                    $exportClass = "App\\Exports\\" . ucfirst($type) . "Report";
                    if (!class_exists($exportClass)) {
                        throw new \RuntimeException("Export class {$exportClass} not found");
                    }
                    return Excel::download(new $exportClass($data), $filename . '.xlsx');

                case 'csv':
                    $exportClass = "App\\Exports\\" . ucfirst($type) . "Report";
                    if (!class_exists($exportClass)) {
                        throw new \RuntimeException("Export class {$exportClass} not found");
                    }
                    return Excel::download(new $exportClass($data), $filename . '.csv');

                default:
                    throw new \InvalidArgumentException("Unsupported export format: {$format}");
            }
        } catch (\Exception $e) {
            \Log::error("Export failed for {$type} report: " . $e->getMessage());
            throw $e;
        }
    }

    private function getSalesReport($startDate, $endDate)
    {
        $sales = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                'payment_method',
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('SUM(total_amount * 0.10) as total_tax')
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
            'totals' => $totals,
            'start_date' => $startDate,
            'end_date' => $endDate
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
            'total_revenue' => $products->sum('total_revenue'),
            'start_date' => $startDate,
            'end_date' => $endDate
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

            switch ($format) {
                case 'pdf':
                    $pdf = PDF::loadView($viewPath, $data)->setPaper('a4', 'landscape');
                    return response()->make($pdf->output(), 200, [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => 'attachment; filename="' . $filename . '.pdf"',
                    ]);

                case 'excel':
                    $export = "App\\Exports\\" . str_replace(' ', '', ucwords(str_replace('-', ' ', $type))) . "Report";
                    if (!class_exists($export)) {
                        throw new \RuntimeException("Export class {$export} not found");
                    }
                    return Excel::download(new $export($data), $filename . '.xlsx', \Maatwebsite\Excel\Excel::XLSX);

                case 'csv':
                    $export = "App\\Exports\\" . str_replace(' ', '', ucwords(str_replace('-', ' ', $type))) . "Report";
                    if (!class_exists($export)) {
                        throw new \RuntimeException("Export class {$export} not found");
                    }
                    return Excel::download(new $export($data), $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);

                default:
                    throw new \InvalidArgumentException("Unsupported export format: {$format}");
            }
        } catch (\Exception $e) {
            \Log::error('Export failed: ' . $e->getMessage());
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => 'Failed to generate export: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to generate export: ' . $e->getMessage());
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
