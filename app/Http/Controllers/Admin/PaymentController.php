<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order', 'creator'])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function create(Order $order)
    {
        return view('admin.payments.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0', 'max:' . $order->remaining_amount],
            'payment_method' => ['required', 'in:cash,credit_card,debit_card,e-wallet,midtrans'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            DB::beginTransaction();

            // Calculate tax (10% of amount)
            $tax = $validated['amount'] * 0.10;
            $totalAmount = $validated['amount'] + $tax;

            $payment = new Payment([
                'order_id' => $order->id,
                'amount' => $validated['amount'],
                'tax' => $tax,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'status' => $validated['payment_method'] === 'midtrans' ? 'pending' : 'completed',
                'notes' => $validated['notes'],
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            $payment->payment_reference = $payment->generatePaymentReference();

            // If payment method is Midtrans, create a new transaction
            if ($validated['payment_method'] === 'midtrans') {
                $paymentService = app(PaymentService::class);
                $result = $paymentService->createTransaction($order);

                if (!$result['success']) {
                    return back()
                        ->withInput()
                        ->withErrors(['error' => 'Failed to create Midtrans transaction']);
                }

                $payment->snap_token = $result['snap_token'];
            }

            $payment->save();

            // Update order status if fully paid (for non-Midtrans payments)
            if ($validated['payment_method'] !== 'midtrans' && $order->remaining_amount <= 0) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing'
                ]);
            }

            DB::commit();

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to record payment. ' . $e->getMessage()]);
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['order', 'creator', 'updater']);

        // If payment is through Midtrans, decode the metadata
        if ($payment->payment_method === 'midtrans' && $payment->metadata) {
            $payment->midtrans_data = json_decode($payment->metadata, true);
        }

        return view('admin.payments.show', compact('payment'));
    }

    // Optional: method untuk generate invoice
    public function generateInvoice(Payment $payment)
    {
        // TODO: Implement invoice generation
        return back()->with('info', 'Invoice generation will be implemented soon.');
    }
}
