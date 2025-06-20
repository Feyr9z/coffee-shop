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
        try {
            // Debug all environment variables and config values (excluding sensitive data)
            Log::debug('Midtrans Environment Variables:', [
                'APP_ENV' => env('APP_ENV'),
                'MIDTRANS_IS_PRODUCTION' => env('MIDTRANS_IS_PRODUCTION'),
                'MIDTRANS_MERCHANT_ID' => env('MIDTRANS_MERCHANT_ID'),
                'HAS_CLIENT_KEY' => !empty(env('MIDTRANS_CLIENT_KEY')),
                'HAS_SERVER_KEY' => !empty(env('MIDTRANS_SERVER_KEY')),
            ]);

            // Log configuration for debugging
            Log::info('Midtrans Configuration:', [
                'is_production' => config('midtrans.is_production'),
                'merchant_id' => config('midtrans.merchant_id'),
                'client_key_prefix' => substr(config('midtrans.client_key'), 0, 10) . '...',
                'server_key_prefix' => substr(config('midtrans.server_key'), 0, 10) . '...'
            ]);

            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = config('midtrans.is_sanitized');
            Config::$is3ds = config('midtrans.is_3ds');

            // Verify Midtrans configuration
            if (empty(Config::$serverKey)) {
                throw new \Exception('Midtrans server key is not configured');
            }
        } catch (\Exception $e) {
            Log::error('Midtrans Configuration Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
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
                    'finish' => config('app.url') . '/payment/finish',
                    'error' => config('app.url') . '/payment/error',
                    'cancel' => config('app.url') . '/payment/cancel',
                ],
                'custom_field1' => $order->order_type,
                'custom_field2' => $order->reservation_id ? "Reservation #{$order->reservation_id}" : null
            ];

            // Test Midtrans connection
            Log::info('Testing Midtrans connection...');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.midtrans.com/v2');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Basic ' . base64_encode(Config::$serverKey . ':')
            ]);
            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $info = curl_getinfo($ch);
            curl_close($ch);

            Log::info('Midtrans connection test result:', [
                'http_code' => $httpcode,
                'response' => $response,
                'info' => $info,
                'can_connect' => ($httpcode !== 0 && $httpcode !== false)
            ]);

            // Log transaction params for debugging
            Log::info('Creating Midtrans transaction with params:', array_merge(
                $params,
                ['server_key_prefix' => substr(Config::$serverKey, 0, 10) . '...']
            ));

            try {
                $snapToken = Snap::getSnapToken($params);
                Log::info('Successfully generated Snap token');
            } catch (\Exception $e) {
                Log::error('Failed to generate Snap token:', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }
            Log::info('Generated Snap token:', ['token' => $snapToken]);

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
        Log::info('Payment Callback received', ['notification' => $notification]);
        try {
            $payment = Payment::where('payment_reference', $notification->order_id)->first();

            if (!$payment) {
                Log::error('Payment not found for order_id: ' . $notification->order_id);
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

    public function createReservationTransaction(array $data)
    {
        try {
            Log::info('Creating reservation transaction', ['data' => $data]);

            $params = [
                'transaction_details' => [
                    'order_id' => $data['order_id'],
                    'gross_amount' => (int) $data['amount']
                ],
                'customer_details' => [
                    'first_name' => $data['customer']['first_name'],
                    'email' => $data['customer']['email']
                ],
                'item_details' => $data['item_details'],
                'enabled_payments' => $this->getEnabledPayments(null),
                'callbacks' => [
                    'finish' => route('reservations.payment.finish'),
                    'error' => route('reservations.payment.error'),
                    'cancel' => route('reservations.payment.cancel')
                ],
                'custom_field1' => $data['custom_field1'],
                'custom_field2' => $data['custom_field2']
            ];

            // Get snap token from Midtrans
            $snapToken = Snap::getSnapToken($params);
            Log::info('Got snap token', ['token' => $snapToken]);

            // Create payment record
            $payment = Payment::create([
                'reservation_id' => $data['custom_field2'],
                'amount' => $data['amount'],
                'total_amount' => $data['amount'],
                'payment_method' => 'midtrans',
                'status' => 'pending',
                'payment_reference' => $data['order_id'],
                'snap_token' => $snapToken,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id()
            ]);

            return $snapToken;

        } catch (\Exception $e) {
            Log::error('Failed to create reservation transaction', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}
