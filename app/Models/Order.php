<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'order_number',
        'order_type',
        'table_id',
        'customer_name',
        'email',
        'phone',
        'address',
        'notes',
        'payment_method',
        'status',
        'subtotal',
        'tax_amount',
        'total_amount',
        'cancellation_reason',
        'cancelled_at'
    ];

    protected $dates = [
        'cancelled_at',
        'created_at',
        'updated_at',
    ];

    const TYPE_DINE_IN = 'dine-in';
    const TYPE_TAKEAWAY = 'takeaway';
    const TYPE_DELIVERY = 'delivery';

    const PAYMENT_CASH = 'cash';
    const PAYMENT_TRANSFER = 'transfer';
    const PAYMENT_GOPAY = 'gopay';
    const PAYMENT_DANA = 'dana';
    const PAYMENT_OVO = 'ovo';
    const PAYMENT_SHOPEEPAY = 'shopeepay';
    const PAYMENT_BANK_TRANSFER = 'bank_transfer';

    public static function getValidPaymentMethods(): array
    {
        return [
            self::PAYMENT_CASH,
            self::PAYMENT_TRANSFER,
            self::PAYMENT_GOPAY,
            self::PAYMENT_DANA,
            self::PAYMENT_OVO,
            self::PAYMENT_SHOPEEPAY,
            self::PAYMENT_BANK_TRANSFER,
        ];
    }

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'cancelled_at' => 'datetime', // Pastikan ini ada
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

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

    // Tambahkan relasi dengan user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the last payment for this order
     */
    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latest();
    }

    /**
     * Get all payments for this order
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function calculateTotal(): void
    {
        $this->total_amount = $this->items->sum('subtotal');
        $this->save();
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()
            ->where('status', 'completed')
            ->sum('total_amount');
    }

    /**
     * Calculate the remaining amount to be paid
     */
    public function getRemainingAmountAttribute()
    {
        $paidAmount = $this->payments()
            ->where('status', 'completed')
            ->sum('total_amount');

        return max(0, $this->total_amount - $paidAmount);
    }

    /**
     * Check if order can accept new payments
     */
    public function canAcceptPayment()
    {
        return $this->payment_status !== 'paid' &&
               !in_array($this->status, ['cancelled', 'refunded']) &&
               $this->remaining_amount > 0;
    }

    public function getPaymentStatusAttribute()
    {
        if ($this->remaining_amount <= 0) {
            return 'paid';
        } elseif ($this->total_paid > 0) {
            return 'partially_paid';
        }
        return 'unpaid';
    }

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function getTaxAmountAttribute()
    {
        return $this->total_amount * 0.10; // 10% tax
    }

    // Tambahkan method untuk delivery orders
    public function isDeliveryOrder(): bool
    {
        return !empty($this->address);
    }

    public function canBeCancelled(): bool
    {
        // Order can be cancelled if:
        // 1. Status is pending or processing
        // 2. Not cancelled yet
        // 3. Created less than 30 minutes ago
        return in_array($this->status, ['pending', 'processing']) &&
               !$this->cancelled_at &&
               $this->created_at->diffInMinutes(now()) <= 30;
    }

    // Add method to cancel order
    public function cancel(string $reason): bool
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
        ]);

        return true;
    }

    public function getCancelledTimeAttribute(): ?string
    {
        // Pastikan cancelled_at adalah instance Carbon sebelum memanggil format()
        return $this->cancelled_at instanceof Carbon
            ? $this->cancelled_at->format('d M Y H:i')
            : null;
    }

    // Add method to get time remaining for cancellation
    public function getCancellationTimeRemainingAttribute(): ?string
    {
        if (!$this->canBeCancelled()) {
            return null;
        }

        $minutesLeft = 30 - $this->created_at->diffInMinutes(now());
        return $minutesLeft > 0 ? "{$minutesLeft} minutes" : null;
    }

    public function getOrderTypeBadgeClassAttribute(): string
    {
        return match($this->order_type) {
            'dine-in' => 'bg-green-100 text-green-800',
            'takeaway' => 'bg-blue-100 text-blue-800',
            'delivery' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get payment status badge class
     */
    public function getPaymentStatusBadgeAttribute()
    {
        return match($this->payment_status) {
            'paid' => 'bg-green-100 text-green-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'failed' => 'bg-red-100 text-red-800',
            'refunded' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
