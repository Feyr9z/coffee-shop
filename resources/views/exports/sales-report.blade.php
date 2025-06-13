<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Sales Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #f8f9fa; }
        .summary { margin-bottom: 30px; }
        .header { margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sales Report</h1>
        <p>Period: {{ $start_date->format('d M Y') }} - {{ $end_date->format('d M Y') }}</p>
    </div>

    <div class="summary">
        <p><strong>Total Orders:</strong> {{ number_format($totals['total_orders']) }}</p>
        <p><strong>Total Sales:</strong> Rp {{ number_format($totals['total_sales'], 0, ',', '.') }}</p>
        <p><strong>Total Tax:</strong> Rp {{ number_format($totals['total_tax'], 0, ',', '.') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Payment Method</th>
                <th class="text-right">Orders</th>
                <th class="text-right">Sales</th>
                <th class="text-right">Tax</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</td>
                    <td>{{ ucfirst($sale->payment_method ?? 'N/A') }}</td>
                    <td class="text-right">{{ number_format($sale->order_count) }}</td>
                    <td class="text-right">Rp {{ number_format($sale->total_sales, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sale->total_tax, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2"><strong>Total</strong></td>
                <td class="text-right"><strong>{{ number_format($totals['total_orders']) }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totals['total_sales'], 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totals['total_tax'], 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
