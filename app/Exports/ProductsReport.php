<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsReport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['products']);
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
            number_format($row->total_quantity),
            number_format($row->total_revenue, 0, ',', '.')
        ];
    }
}
