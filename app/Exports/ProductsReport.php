<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Carbon\Carbon;

class ProductsReport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping, WithTitle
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
        return collect($this->data['products']);
    }

    public function title(): string
    {
        return 'Products Report ' . $this->start_date->format('Y-m-d') . ' to ' . $this->end_date->format('Y-m-d');
    }

    public function headings(): array
    {
        return [
            'Product Name',
            'Quantity Sold',
            'Revenue (Rp)'
        ];
    }

    public function map($row): array
    {
        return [
            $row->name,
            (int) $row->total_quantity,
            (int) $row->total_revenue
        ];
    }
}
