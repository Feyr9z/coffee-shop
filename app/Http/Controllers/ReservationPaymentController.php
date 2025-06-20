<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\PaymentService;
use App\Services\ReservationDepositService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationPaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
        private ReservationDepositService $depositService
    ) {}

    public function process(Reservation $reservation)
    {
        try {
            \Log::info('Starting reservation payment process', [
                'reservation_id' => $reservation->id,
                'user_id' => $reservation->user_id,
                'table_id' => $reservation->table_id
            ]);

            // Calculate deposit amount
            $reservationDateTime = Carbon::parse($reservation->date->format('Y-m-d') . ' ' . $reservation->time->format('H:i:s'));
            $depositDetails = $this->depositService->calculateDeposit(
                $reservation->table,
                $reservation->user,
                $reservationDateTime,
                $reservation->guest_count
            );

            \Log::info('Calculated deposit details', [
                'deposit_details' => $depositDetails,
                'reservation_date' => $reservationDateTime->format('Y-m-d H:i:s')
            ]);

            // Start database transaction
            DB::beginTransaction();

            // Update reservation with deposit amount
            $reservation->update([
                'deposit_amount' => $depositDetails['final_amount'],
                'deposit_status' => 'pending'
            ]);

            // Create Midtrans payment
            $paymentData = [
                'amount' => $depositDetails['final_amount'],
                'description' => "Table Reservation Deposit - {$reservation->table->number} ({$reservation->formatted_date})",
                'order_id' => 'RES-' . $reservation->id . '-' . time(),
                'customer' => [
                    'first_name' => $reservation->user->name,
                    'email' => $reservation->user->email,
                ],
                'item_details' => [[
                    'id' => 'DEPOSIT-' . $reservation->id,
                    'price' => $depositDetails['final_amount'],
                    'quantity' => 1,
                    'name' => "Reservation Deposit - Table {$reservation->table->number}",
                    'brand' => 'Coffee Shop',
                    'category' => 'Reservation Deposit'
                ]],
                'custom_field1' => 'reservation_deposit',
                'custom_field2' => $reservation->id
            ];

            \Log::info('Creating Midtrans payment', ['payment_data' => $paymentData]);

            // Get snap token from Midtrans
            try {
                $snapToken = $this->paymentService->createReservationTransaction($paymentData);
                \Log::info('Got snap token', ['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                \Log::error('Failed to get Midtrans snap token', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }

            DB::commit();

            return view('shop.reservations.payment', [
                'reservation' => $reservation,
                'snapToken' => $snapToken,
                'depositDetails' => $depositDetails
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error('Reservation payment process failed', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->route('reservations.show', $reservation)
                ->with('error', 'Unable to process payment at this time. Please try again later.');
        }
    }

    public function finish(Request $request)
    {
        try {
            $orderId = $request->input('order_id');
            $reservationId = explode('-', $orderId)[1] ?? null;

            if (!$reservationId) {
                throw new \Exception('Invalid order ID format');
            }

            $reservation = Reservation::findOrFail($reservationId);

            // Verify payment status with Midtrans
            $status = $this->paymentService->getTransactionStatus($orderId);

            DB::beginTransaction();

            if ($status === 'settlement' || $status === 'capture') {
                $reservation->update([
                    'deposit_status' => 'paid',
                    'deposit_paid_at' => now(),
                    'status' => 'confirmed' // Auto-confirm reservation upon payment
                ]);

                // Create payment record
                $payment = $this->paymentService->createPaymentRecord([
                    'user_id' => $reservation->user_id,
                    'amount' => $reservation->deposit_amount,
                    'payment_type' => $request->input('payment_type'),
                    'status' => 'completed',
                    'transaction_id' => $request->input('transaction_id'),
                    'metadata' => json_encode($request->except(['_token']))
                ]);

                $reservation->payment()->associate($payment);
                $reservation->save();

                DB::commit();

                return redirect()
                    ->route('reservations.show', $reservation)
                    ->with('success', 'Reservation deposit payment successful! Your table is now confirmed.');
            }

            DB::rollBack();
            throw new \Exception('Payment not completed');

        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error('Reservation payment finish failed', [
                'order_id' => $request->input('order_id'),
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->route('reservations.index')
                ->with('error', 'Unable to verify payment. Please contact support if your payment was deducted.');
        }
    }

    public function error(Request $request)
    {
        // Log the error details
        logger()->error('Reservation payment failed', [
            'order_id' => $request->input('order_id'),
            'transaction_status' => $request->input('transaction_status'),
            'status_code' => $request->input('status_code'),
            'status_message' => $request->input('status_message')
        ]);

        // If we have an order ID, try to update the reservation
        if ($orderId = $request->input('order_id')) {
            try {
                $reservationId = explode('-', $orderId)[1] ?? null;
                if ($reservationId) {
                    $reservation = Reservation::find($reservationId);
                    if ($reservation) {
                        // Update reservation status
                        $reservation->update([
                            'deposit_status' => 'failed',
                            'status' => 'pending'
                        ]);
                    }
                }
            } catch (\Exception $e) {
                logger()->error('Failed to update reservation after payment error', [
                    'error' => $e->getMessage(),
                    'reservation_id' => $reservationId ?? null
                ]);
            }
        }

        return view('shop.reservations.payment.error', [
            'message' => $request->input('status_message')
        ]);
    }

    public function cancel(Request $request)
    {
        // Log the cancellation
        logger()->info('Reservation payment cancelled', [
            'order_id' => $request->input('order_id'),
            'transaction_status' => 'cancel'
        ]);

        // Try to update reservation if we have the order ID
        if ($orderId = $request->input('order_id')) {
            try {
                $reservationId = explode('-', $orderId)[1] ?? null;
                if ($reservationId) {
                    $reservation = Reservation::find($reservationId);
                    if ($reservation) {
                        // Update reservation status
                        $reservation->update([
                            'deposit_status' => 'pending',
                            'status' => 'pending'
                        ]);
                    }
                }
            } catch (\Exception $e) {
                logger()->error('Failed to update reservation after payment cancellation', [
                    'error' => $e->getMessage(),
                    'reservation_id' => $reservationId ?? null
                ]);
            }
        }

        return view('shop.reservations.payment.cancel');
    }
}
