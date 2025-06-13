<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class SalesReport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['sales']);
    }

    public function headings(): array
    {
        return [
            'Date',
            'Payment Method',
            'Orders',
            'Sales (Rp)',
            'Tax (Rp)'
        ];
    }

    public function map($row): array
    {
        return [
            Carbon::parse($row->date)->format('d M Y'),
            ucfirst($row->payment_method ?? 'N/A'),
            number_format($row->order_count),
            number_format($row->total_sales, 0, ',', '.'),
            number_format($row->total_tax, 0, ',', '.')
        ];
    }
}
