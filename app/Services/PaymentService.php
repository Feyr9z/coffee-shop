<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentService
{
    protected $enabledPayments = [
        'gopay' => ['gopay'],
        'dana' => ['gopay', 'shopeepay', 'dana'],  // Dana uses these channels
        'ovo' => ['ovo'],
        'shopeepay' => ['shopeepay'],
        'bank_transfer' => ['bca_va', 'bni_va', 'bri_va', 'mandiri_va', 'permata_va'],
        'credit_card' => ['credit_card'],
    ];

    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    protected function getEnabledPayments($paymentMethod)
    {
        if ($paymentMethod && isset($this->enabledPayments[$paymentMethod])) {
            return $this->enabledPayments[$paymentMethod];
        }

        // If no specific payment method is selected, return all available methods
        return array_merge(...array_values($this->enabledPayments));
    }

    public function createTransaction(Order $order, $paymentMethod = null)
    {
        try {
            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => (int) $order->total_amount,
                ],
                'customer_details' => [
                    'first_name' => $order->user->name,
                    'email' => $order->user->email,
                    'phone' => $order->phone,
                    'billing_address' => [
                        'address' => $order->address ?: 'In Store Purchase',
                    ],
                ],
                'item_details' => $this->prepareItemDetails($order),
                'enabled_payments' => $this->getEnabledPayments($paymentMethod),
                'callbacks' => [
                    'finish' => route('payment.finish'),
                    'error' => route('payment.error'),
                    'cancel' => route('payment.cancel'),
                ],
                'custom_field1' => $order->order_type,
                'custom_field2' => $order->reservation_id ? "Reservation #{$order->reservation_id}" : null
            ];

            $snapToken = Snap::getSnapToken($params);

            // Create payment record with proper escaping
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->subtotal,
                'tax' => $order->tax_amount,
                'total_amount' => $order->total_amount,
                'payment_method' => strval($paymentMethod),  // Convert to string explicitly
                'status' => 'pending',
                'payment_reference' => $order->order_number,
                'snap_token' => $snapToken,
                'created_by' => $order->user_id,
                'updated_by' => $order->user_id,
            ]);

            // Update the order status since we have a snap token
            $order->update(['payment_status' => 'processing']);

            return [
                'success' => true,
                'snap_token' => $snapToken,
                'payment' => $payment,
            ];

        } catch (\Exception $e) {
            Log::error('Payment Creation Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    protected function prepareItemDetails(Order $order)
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->id,
                'price' => (int) $item->unit_price,
                'quantity' => $item->quantity,
                'name' => $item->menuItem->name,
            ];
        }

        // Add tax as a separate item if exists
        if ($order->tax_amount > 0) {
            $items[] = [
                'id' => 'TAX',
                'price' => (int) $order->tax_amount,
                'quantity' => 1,
                'name' => 'Tax (10%)',
            ];
        }

        return $items;
    }

    public function handleCallback($notification)
    {
        try {
            $payment = Payment::where('payment_reference', $notification->order_id)->first();

            if (!$payment) {
                throw new \Exception('Payment not found');
            }

            // Update payment status based on notification
            $payment->update([
                'status' => $this->mapMidtransStatus($notification->transaction_status),
                'transaction_id' => $notification->transaction_id ?? null,
                'payment_type' => $notification->payment_type ?? null,
                'metadata' => json_encode($notification),
                'updated_by' => $payment->created_by,
            ]);

            // Update order payment status
            $payment->order->update([
                'payment_status' => $this->mapMidtransStatus($notification->transaction_status)
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Payment Callback Error:', [
                'message' => $e->getMessage(),
                'notification' => $notification,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    protected function mapMidtransStatus($status)
    {
        return match ($status) {
            'capture', 'settlement' => 'completed',
            'pending' => 'pending',
            'deny', 'cancel', 'expire' => 'failed',
            'refund' => 'refunded',
            default => 'pending',
        };
    }
}
