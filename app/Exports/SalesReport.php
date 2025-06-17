<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Carbon\Carbon;

class SalesReport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping, WithTitle
{
    protected $data;
    protected $start_date;
    protected $end_date;

    public function __construct($data)
    {
        $this->data = $data;
        $this->start_date = $data['start_date'];
        $this->end_date = $data['end_date'];
    }

    public function collection()
    {
        return collect($this->data['sales']);
    }

    public function title(): string
    {
        return 'Sales Report ' . $this->start_date->format('Y-m-d') . ' to ' . $this->end_date->format('Y-m-d');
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
            (int) $row->order_count,
            (int) $row->total_sales,
            (int) $row->total_tax
        ];
    }
}
