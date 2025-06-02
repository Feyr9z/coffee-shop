<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'table_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'date',
        'time',
        'guest_count',
        'notes',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
        'guest_count' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->format('l, F j, Y');
    }

    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->time)->format('g:i A');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'confirmed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'completed' => 'bg-blue-100 text-blue-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            if (auth()->check()) {
                $reservation->created_by = auth()->id();
                $reservation->updated_by = auth()->id();
            }
        });

        static::updating(function ($reservation) {
            if (auth()->check()) {
                $reservation->updated_by = auth()->id();
            }
        });
    }

    // Scope untuk reservasi aktif
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('date', '>=', now()->startOfDay());
    }

    // Scope untuk reservasi hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }

    // Scope untuk reservasi yang akan datang
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>', now()->toDateString())
                    ->orWhere(function($q) {
                        $q->whereDate('date', now()->toDateString())
                          ->where('time', '>', now()->toTimeString());
                    });
    }

    // Method untuk cek apakah reservasi bisa dibatalkan
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed']) &&
               $this->date->isAfter(now());
    }

    // Method untuk cek apakah reservasi sudah lewat
    public function isPast()
    {
        return $this->date->isPast() ||
               ($this->date->isToday() && Carbon::parse($this->time)->isPast());
    }
}
