<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders'; // Tambahkan ini untuk eksplisit nama tabel

    protected $fillable = [
        'order_number',
        'table_id',
        'status',
        'total_amount',
        'notes',
        'customer_name'
    ];

    // Tambahkan properti untuk casting
    protected $casts = [
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Tambahkan properti untuk appends
    protected $appends = [
        'total_paid',
        'remaining_amount',
        'payment_status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->order_number = 'ORD-' . date('Ymd') . '-' . str_pad((Order::count() + 1), 4, '0', STR_PAD_LEFT);
        });
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function calculateTotal(): void
    {
        $this->total_amount = $this->items->sum('subtotal');
        $this->save();
    }

    // Get total paid amount
    public function getTotalPaidAttribute()
    {
        return $this->payments()
            ->where('status', 'completed')
            ->sum('total_amount');
    }

    // Get remaining amount to be paid
    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->total_paid;
    }

    // Get payment status
    public function getPaymentStatusAttribute()
    {
        if ($this->remaining_amount <= 0) {
            return 'paid';
        } elseif ($this->total_paid > 0) {
            return 'partially_paid';
        }
        return 'unpaid';
    }

    // Tambahkan scope untuk reports
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Tambahkan method untuk mendapatkan tax amount
    public function getTaxAmountAttribute()
    {
        return $this->total_amount * 0.10; // 10% tax
    }
}
