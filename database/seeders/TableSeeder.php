<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data yang ada terlebih dahulu (optional)
        // DB::table('coffee_tables')->truncate();

        $tables = [
            [
                'number' => 'T06',
                'capacity' => 2,
                'status' => 'available',
                'notes' => 'Window seat'
            ],
            [
                'number' => 'T07',
                'capacity' => 4,
                'status' => 'available',
                'notes' => 'Near kitchen'
            ],
            [
                'number' => 'T08',
                'capacity' => 6,
                'status' => 'available',
                'notes' => 'Corner table'
            ],
            [
                'number' => 'T09',
                'capacity' => 4,
                'status' => 'available',
                'notes' => 'Center area'
            ],
            [
                'number' => 'T10',
                'capacity' => 8,
                'status' => 'available',
                'notes' => 'Large group table'
            ],
        ];

        foreach ($tables as $table) {
            // Cek apakah nomor meja sudah ada
            if (!Table::where('number', $table['number'])->exists()) {
                Table::create($table);
            }
        }
    }
}
