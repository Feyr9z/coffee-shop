<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    protected function clearCart()
    {
        auth()->user()->cartItems()->delete();
    }

    public function process(Order $order)
    {
        // Check if the order belongs to the current user
        if ($order->user_id !== auth()->id()) {
            return redirect()->route('orders.index')
                ->with('error', 'Unauthorized access to order');
        }

        // Ensure we have a payment method
        if (!$order->payment_method) {
            return redirect()->route('checkout.index')
                ->with('error', 'Please select a payment method');
        }

        // Create Midtrans transaction
        $result = $this->paymentService->createTransaction($order, $order->payment_method);

        if (!$result['success']) {
            return back()->with('error', 'Failed to create payment transaction. Please try again.');
        }

        return view('shop.payments.process', [
            'snapToken' => $result['snap_token'],
            'order' => $order,
            'payment' => $result['payment']
        ]);
    }

    public function notification(Request $request)
    {
        Log::info('Payment Notification received', ['request' => $request->all()]);
        $notification = json_decode($request->getContent());

        Log::info('Payment Notification Data', ['data' => $notification]);

        $result = $this->paymentService->handleCallback($notification);

        if ($result) {
            $payment = Payment::where('payment_reference', $notification->order_id)->first();
            if ($payment && $payment->status === 'completed') {
                // CHANGE 1: Update order status to processing when payment is completed
                $payment->order->update(['status' => 'processing']);

                // Clear cart on successful payment notification
                $this->clearCart();
            }
        }

        return response()->json(['success' => $result]);
    }

    public function checkStatus(Order $order)
    {
        try {
            // Check if the order belongs to the current user
            if ($order->user_id !== auth()->id()) {
                return response()->json(['error' => 'Unauthorized access to order'], 403);
            }

            $payment = Payment::where('order_id', $order->id)->first();

            if (!$payment) {
                return response()->json(['error' => 'Payment not found'], 404);
            }

            // Call Midtrans API to check payment status
            $status = \Midtrans\Transaction::status($payment->payment_reference);

            Log::info('Midtrans Status Check Result:', ['status' => $status]);

            $mappedStatus = $this->mapMidtransStatus($status->transaction_status);

            // Update payment status based on Midtrans response
            $payment->update([
                'status' => $mappedStatus,
                'transaction_id' => $status->transaction_id ?? null,
                'payment_type' => $status->payment_type ?? null,
                'metadata' => json_encode($status),
            ]);

            // CHANGE 2: Update order payment status AND order status
            $orderUpdate = ['payment_status' => $mappedStatus];
            if ($mappedStatus === 'completed') {
                $orderUpdate['status'] = 'processing';
            }
            $payment->order->update($orderUpdate);

            return response()->json(['success' => true, 'status' => $mappedStatus]);

        } catch (\Exception $e) {
            Log::error('Payment Status Check Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => 'Failed to check payment status'], 500);
        }
    }

    public function finish(Request $request)
    {
        \Log::info('Payment Finish Request:', $request->all());

        $payment = Payment::with('order.user')->where('payment_reference', $request->order_id)->first();

        if (!$payment) {
            return redirect()->route('orders.index')
                ->with('error', 'Payment not found');
        }

        // Force clear cart for the user
        if ($payment->order->user) {
            $payment->order->user->cartItems()->delete();
        }

        // Update payment status based on transaction_status from Midtrans
        if ($request->has('transaction_status')) {
            $status = match ($request->transaction_status) {
                'capture', 'settlement' => 'completed',
                'pending' => 'pending',
                'deny', 'cancel', 'expire' => 'failed',
                default => $payment->status,
            };

            $payment->update([
                'status' => $status,
                'transaction_id' => $request->transaction_id ?? null,
                'payment_type' => $request->payment_type ?? null,
            ]);

            // CHANGE 3: Update order payment status AND order status
            $orderUpdate = ['payment_status' => $status];
            if ($status === 'completed') {
                $orderUpdate['status'] = 'completed';
            }
            $payment->order->update($orderUpdate);

            // Clear cart for successful payments
            if ($status === 'completed') {
                $this->clearCart();
            }
        }

        if ($payment->status === 'completed') {
            return redirect()->route('orders.show', $payment->order_id)
                ->with('success', 'Thank you! Your payment has been completed successfully.');
        }

        return redirect()->route('orders.show', $payment->order_id)
            ->with('info', 'Your payment is being processed. We will notify you once it is confirmed.');
    }

    public function error()
    {
        return redirect()->route('orders.index')
            ->with('error', 'Payment failed. Please try again.');
    }

    public function cancel()
    {
        return redirect()->route('orders.index')
            ->with('info', 'Payment was cancelled. Your cart items are still saved.');
    }

    // You need to add this method if it doesn't exist
    private function mapMidtransStatus($status)
    {
        return match ($status) {
            'capture', 'settlement' => 'completed',
            'pending' => 'pending',
            'deny', 'cancel', 'expire' => 'failed',
            default => 'pending',
        };
    }
}
