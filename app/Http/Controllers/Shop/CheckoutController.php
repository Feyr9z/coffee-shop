<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Reservation;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('menuItem')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                        ->with('error', 'Your cart is empty');
        }

        // Get confirmed reservation for dine-in option
        $confirmedReservation = Reservation::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->where(function ($query) {
                $query->whereDate('date', '>', now()->format('Y-m-d'))
                    ->orWhere(function ($q) {
                        $q->whereDate('date', '=', now()->format('Y-m-d'))
                           ->whereTime('time', '>', now()->format('H:i:s'));
                    });
            })
            ->first();

        // Ambil data meja yang tersedia (untuk non-reservation dine-in)
        $tables = Table::where('status', 'available')->get();

        // Hitung subtotal
        $subtotal = $cartItems->sum(function($item) {
            $price = $item->menuItem->price;
            if ($item->menuItem->discount_percentage > 0) {
                $discount = $price * ($item->menuItem->discount_percentage / 100);
                $price = $price - $discount;
            }
            return $price * $item->quantity;
        });

        // Hitung tax (10%)
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        // Ambil data user yang sedang login
        $user = auth()->user();

        return view('shop.checkout.index', compact(
            'cartItems',
            'subtotal',
            'tax',
            'total',
            'user',
            'tables',
            'confirmedReservation'
        ));
    }

    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $user = auth()->user();
            // Validasi dasar
            $rules = [
                'order_type' => 'required|in:dine-in,takeaway,delivery',
                'phone' => 'required|string|max:20',
                'notes' => 'nullable|string|max:1000',
                'payment_method' => 'required|in:' . implode(',', Order::getValidPaymentMethods()),
            ];

            // Validasi khusus berdasarkan order_type
            switch ($request->order_type) {
                case 'dine-in':
                    if ($request->has('reservation_id')) {
                        $rules['reservation_id'] = 'required|exists:reservations,id';
                    } else {
                        $rules['table_id'] = 'required|exists:tables,id';
                    }
                    break;
                case 'delivery':
                    $rules['address'] = 'required|string|max:1000';
                    break;
                case 'takeaway':
                    // Tidak perlu validasi tambahan
                    break;
            }

            $validated = $request->validate($rules);

            $cartItems = $user->cartItems()->with('menuItem')->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('shop.cart.index')
                            ->with('error', 'Your cart is empty');
            }

            // Cek ketersediaan meja atau reservasi untuk dine-in
            if ($request->order_type === 'dine-in') {
                if ($request->has('reservation_id')) {
                    // Verify reservation is confirmed and belongs to user
                    $reservation = Reservation::where('id', $request->reservation_id)
                        ->where('user_id', auth()->id())
                        ->where('status', 'confirmed')
                        ->where(function ($query) {
                            $query->whereDate('date', '>', now()->format('Y-m-d'))
                                ->orWhere(function ($q) {
                                    $q->whereDate('date', '=', now()->format('Y-m-d'))
                                       ->whereTime('time', '>', now()->format('H:i:s'));
                                });
                        })
                        ->first();

                    if (!$reservation) {
                        return back()->with('error', 'Invalid or expired reservation.');
                    }
                } else {
                    $table = Table::find($request->table_id);

                    if (!$table) {
                        return back()->with('error', 'Selected table not found');
                    }

                    if ($table->status !== 'available') {
                        return back()->with('error', 'Selected table is not available');
                    }

                    // Update status meja
                    $table->update(['status' => 'occupied']);
                }
            }

            // Hitung total
            $subtotal = $cartItems->sum(function($item) {
                $price = $item->menuItem->price;
                if ($item->menuItem->discount_percentage > 0) {
                    $discount = $price * ($item->menuItem->discount_percentage / 100);
                    $price = $price - $discount;
                }
                return $price * $item->quantity;
            });

            $tax = $subtotal * 0.10;
            $total = $subtotal + $tax;

            // Generate nomor order
            $lastOrder = Order::latest()->first();
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(($lastOrder ? intval(substr($lastOrder->order_number, -4)) + 1 : 1), 4, '0', STR_PAD_LEFT);

            // Siapkan data order
            $orderData = [
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'order_type' => $request->order_type,
                'customer_name' => $user->name,
                'email' => $user->email,
                'phone' => $request->phone,
                'notes' => $request->notes,
                'status' => 'pending',
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'total_amount' => $total,
            ];

            // Set table_id, reservation_id, dan address berdasarkan order_type
            switch ($request->order_type) {
                case 'dine-in':
                    if ($request->has('reservation_id')) {
                        $orderData['reservation_id'] = $request->reservation_id;
                        $orderData['table_id'] = $reservation->table_id;
                    } else {
                        $orderData['table_id'] = $request->table_id;
                        $orderData['reservation_id'] = null;
                    }
                    $orderData['address'] = null;
                    break;
                case 'delivery':
                    $orderData['table_id'] = null;
                    $orderData['reservation_id'] = null;
                    $orderData['address'] = $request->address;
                    break;
                case 'takeaway':
                    $orderData['table_id'] = null;
                    $orderData['reservation_id'] = null;
                    $orderData['address'] = null;
                    break;
            }

            // Buat order
            $order = Order::create($orderData);

            // Buat order items
            foreach ($cartItems as $item) {
                $itemPrice = $item->menuItem->price;
                $itemDiscount = $item->menuItem->discount_percentage ?? 0;
                $discountedPrice = $itemPrice * (1 - $itemDiscount/100);
                $itemSubtotal = $discountedPrice * $item->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item->menuItem->id,
                    'quantity' => $item->quantity,
                    'unit_price' => $itemPrice,
                    'discount_percentage' => $itemDiscount,
                    'subtotal' => $itemSubtotal,
                    'notes' => $item->notes
                ]);
            }

            DB::commit();

            // Store payment method in order
            $order->update(['payment_method' => $request->payment_method]);

            // Redirect to payment process
            return redirect()->route('payment.process', ['order' => $order->id]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }
}
