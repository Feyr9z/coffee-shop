<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            [
                'number' => 'T01',
                'capacity' => 2,
                'status' => 'available',
                'notes' => 'Window seat'
            ],
            [
                'number' => 'T02',
                'capacity' => 4,
                'status' => 'available',
                'notes' => 'Center area'
            ],
            [
                'number' => 'T03',
                'capacity' => 6,
                'status' => 'available',
                'notes' => 'Family table'
            ],
            [
                'number' => 'T04',
                'capacity' => 2,
                'status' => 'available',
                'notes' => 'Counter seat'
            ],
            [
                'number' => 'T05',
                'capacity' => 4,
                'status' => 'available',
                'notes' => 'Near kitchen'
            ],
        ];

        foreach ($tables as $table) {
            Table::create($table);
        }
    }
}
