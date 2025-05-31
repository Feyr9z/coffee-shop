<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'capacity',
        'status'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function hasReservationForDateTime(Carbon $dateTime, $excludeReservationId = null)
    {
        // Check if there are any active reservations for this table
        // within 2 hours before or after the requested time
        return $this->reservations()
            ->where('status', '!=', 'cancelled')
            ->when($excludeReservationId, function($query) use ($excludeReservationId) {
                return $query->where('id', '!=', $excludeReservationId);
            })
            ->where(function ($query) use ($dateTime) {
                $query->whereBetween('reservation_time', [
                    $dateTime->copy()->subHours(2),
                    $dateTime->copy()->addHours(2)
                ]);
            })
            ->exists();
    }
}
