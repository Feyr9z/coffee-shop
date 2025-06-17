<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    const METHOD_CASH = 'cash';
    const METHOD_TRANSFER = 'transfer';
    const METHOD_GOPAY = 'gopay';
    const METHOD_DANA = 'dana';
    const METHOD_OVO = 'ovo';
    const METHOD_SHOPEEPAY = 'shopeepay';
    const METHOD_BANK_TRANSFER = 'bank_transfer';

    public static function getValidPaymentMethods(): array
    {
        return [
            self::METHOD_CASH,
            self::METHOD_TRANSFER,
            self::METHOD_GOPAY,
            self::METHOD_DANA,
            self::METHOD_OVO,
            self::METHOD_SHOPEEPAY,
            self::METHOD_BANK_TRANSFER,
        ];
    }

    protected $fillable = [
        'order_id',
        'amount',
        'tax',
        'total_amount',
        'payment_method',
        'status',
        'payment_reference',
        'notes',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function generatePaymentReference(): string
    {
        // Format: PAY-YearMonthDay-OrderID-Random
        return 'PAY-' . now()->format('Ymd') . '-' . $this->order_id . '-' . strtoupper(substr(uniqid(), -4));
    }
}
