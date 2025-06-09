<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Table extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tables';

    protected $fillable = [
        'number',
        'capacity',
        'status',
        'description'
    ];

    protected $casts = [
        'capacity' => 'integer'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'table_id');
    }

    public function isAvailable($date, $time)
    {
        return !$this->reservations()
            ->where('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'available' => 'bg-green-100 text-green-800',
            'occupied' => 'bg-red-100 text-red-800',
            'reserved' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Find suitable table combinations for a given party size
     */
    public static function findTableCombinations(int $partySize, string $date, string $time)
    {
        // Get all available tables for the time slot
        $availableTables = self::where('status', 'available')
            ->whereDoesntHave('reservations', function($query) use ($date, $time) {
                $query->where('date', $date)
                    ->where('time', $time)
                    ->whereIn('status', ['pending', 'confirmed']);
            })
            ->orderBy('capacity')
            ->get();

        // Try to find a single table first
        $singleTable = $availableTables->first(function($table) use ($partySize) {
            return $table->capacity >= $partySize;
        });

        if ($singleTable) {
            return [[$singleTable]];
        }

        // If no single table works, find combinations of adjacent tables
        $combinations = [];
        $tableCount = $availableTables->count();

        // Try combinations of 2-3 tables
        for ($i = 0; $i < $tableCount - 1; $i++) {
            for ($j = $i + 1; $j < min($tableCount, $i + 3); $j++) {
                $tableCombination = $availableTables->slice($i, $j - $i + 1);
                $totalCapacity = $tableCombination->sum('capacity');

                if ($totalCapacity >= $partySize) {
                    $combinations[] = $tableCombination->all();
                }
            }
        }

        return $combinations;
    }

    /**
     * Check if tables are adjacent
     */
    public function isAdjacentTo(Table $otherTable): bool
    {
        // This is a placeholder - implement based on your floor plan logic
        // For example, tables could have x,y coordinates or zone assignments
        return true;
    }
}
