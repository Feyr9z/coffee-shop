<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TablesSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['number' => 'T1', 'capacity' => 2],
            ['number' => 'T2', 'capacity' => 2],
            ['number' => 'T3', 'capacity' => 4],
            ['number' => 'T4', 'capacity' => 4],
            ['number' => 'T5', 'capacity' => 6],
            ['number' => 'T6', 'capacity' => 6],
            ['number' => 'T7', 'capacity' => 8],
            ['number' => 'T8', 'capacity' => 8],
        ];

        foreach ($tables as $table) {
            Table::create([
                'number' => $table['number'],
                'capacity' => $table['capacity'],
                'status' => 'available'
            ]);
        }
    }
}
