<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'menu_item_id',
        'quantity',
        'unit_price',
        'subtotal',
        'notes',
        // Tambahkan field baru
        'discount_percentage'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_percentage' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($orderItem) {
            // Hitung subtotal saat membuat item baru
            $price = $orderItem->unit_price;
            if ($orderItem->discount_percentage > 0) {
                $discount = $price * ($orderItem->discount_percentage / 100);
                $price = $price - $discount;
            }
            $orderItem->subtotal = $price * $orderItem->quantity;
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    // Tambahkan method untuk mendapatkan harga setelah diskon
    public function getDiscountedPriceAttribute()
    {
        $price = $this->unit_price;
        if ($this->discount_percentage > 0) {
            $discount = $price * ($this->discount_percentage / 100);
            $price = $price - $discount;
        }
        return $price;
    }
}
