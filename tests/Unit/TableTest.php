<?php

namespace Tests\Unit;

use App\Models\Table;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TableTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_table()
    {
        $table = Table::create([
            'number' => 'T9',
            'capacity' => 4,
            'status' => 'available'
        ]);

        $this->assertDatabaseHas('tables', [
            'number' => 'T9',
            'capacity' => 4
        ]);
    }

    public function test_table_status_badge()
    {
        $table = Table::create([
            'number' => 'T10',
            'capacity' => 2,
            'status' => 'available'
        ]);

        $this->assertEquals('bg-green-100 text-green-800', $table->status_badge);
    }
}
