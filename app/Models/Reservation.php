<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'table_id',
        'customer_name',
        'customer_email',
        'date',
        'time',
        'guest_count',
        'notes',
        'status',
        'created_by',
        'updated_by',
        'deposit_amount',
        'deposit_status',
        'payment_id',
        'deposit_paid_at'
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i:s',
        'deposit_paid_at' => 'datetime',
        'deposit_amount' => 'decimal:2'
    ];

    protected $appends = [
        'formatted_date',
        'formatted_time',
        'status_badge',
        'deposit_status_badge'
    ];

    // Relationships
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

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    // Accessors
    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->date)->format('l, F j, Y');
    }

    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->time)->format('g:i A');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'confirmed' => 'bg-green-100 text-green-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'completed' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getDepositStatusBadgeAttribute()
    {
        return match($this->deposit_status) {
            'paid' => 'bg-green-100 text-green-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'refunded' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    // Methods
    public function canBeCancelled(): bool
    {
        // Check status
        if (!in_array($this->status, ['pending', 'confirmed'])) {
            \Log::info('Cannot cancel: wrong status');
            return false;
        }

        // Parse reservation date time properly
        $reservationDateTime = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->time->format('H:i:s'));
        $now = Carbon::now();

        // Calculate hours properly using floatDiffInHours
        $hoursUntil = $now->floatDiffInHours($reservationDateTime, false);

        // Debug log
        \Log::info('Reservation DateTime Check', [
            'now' => $now->format('Y-m-d H:i:s'),
            'reservation_date' => $this->date->format('Y-m-d'),
            'reservation_time' => $this->time->format('H:i:s'),
            'parsed_datetime' => $reservationDateTime->format('Y-m-d H:i:s'),
            'hours_until' => $hoursUntil
        ]);

        // Check if reservation is in the future and more than 2 hours away
        return $hoursUntil > 2;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed'])
            ->where('date', '>=', now()->toDateString());
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function isConfirmedAndActive(): bool
    {
        return $this->status === 'confirmed'
            && Carbon::parse($this->date . ' ' . $this->time)->isFuture();
    }

    public static function getActiveConfirmedReservation($userId)
    {
        return self::where('user_id', $userId)
            ->where('status', 'confirmed')
            ->where(function ($query) {
                $query->whereDate('date', '>', now()->format('Y-m-d'))
                    ->orWhere(function ($q) {
                        $q->whereDate('date', '=', now()->format('Y-m-d'))
                            ->whereTime('time', '>', now()->format('H:i:s'));
                    });
            })
            ->orderBy('date')
            ->orderBy('time')
            ->first();
    }

    public function getCancelledByCustomerAttribute(): bool
    {
        // Cek jika status cancelled dan yang terakhir mengupdate adalah customer
        if ($this->status === 'cancelled') {
            $updater = $this->updater;
            return $updater && $updater->role === 'customer';
        }
        return false;
    }

    public function isDepositPaid(): bool
    {
        return $this->deposit_status === 'paid';
    }

    public function isDepositRefundable(): bool
    {
        if (!$this->isDepositPaid()) {
            return false;
        }

        // Parse reservation date time properly
        $reservationDateTime = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->time->format('H:i:s'));
        $now = Carbon::now();

        // Check if cancellation is at least 24 hours before reservation
        return $now->diffInHours($reservationDateTime, false) >= 24;
    }

    public function getDepositAmountFormatted(): string
    {
        return 'IDR ' . number_format($this->deposit_amount ?? 0, 0, ',', '.');
    }
}
