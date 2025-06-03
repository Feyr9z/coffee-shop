<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('menuItem')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.cart.index')
                        ->with('error', 'Your cart is empty');
        }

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

        return view('shop.checkout.index', compact('cartItems', 'subtotal', 'tax', 'total', 'user'));
    }

   public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            \Log::info('Starting checkout process', ['user_id' => auth()->id()]);

            $user = auth()->user();

            $validated = $request->validate([
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:1000',
                'notes' => 'nullable|string|max:1000',
                'payment_method' => 'required|in:cash,transfer',
            ]);

            \Log::info('Validation passed', $validated);

            $cartItems = $user->cartItems()->with('menuItem')->get();

            if ($cartItems->isEmpty()) {
                \Log::warning('Cart is empty during checkout', ['user_id' => $user->id]);
                return redirect()->route('shop.cart.index')
                            ->with('error', 'Your cart is empty');
            }

            \Log::info('Cart items found', ['count' => $cartItems->count()]);

            // Calculate totals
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

            \Log::info('Calculated totals', [
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total
            ]);

            // Generate order number
            $lastOrder = Order::latest()->first();
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(($lastOrder ? intval(substr($lastOrder->order_number, -4)) + 1 : 1), 4, '0', STR_PAD_LEFT);

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'customer_name' => $user->name,
                'email' => $user->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'notes' => $request->notes,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'total_amount' => $total,
            ]);

            \Log::info('Order created', ['order_id' => $order->id]);

            // Create order items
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

            \Log::info('Order items created');

            // Clear cart
            $user->cartItems()->delete();

            \Log::info('Cart cleared');

            DB::commit();

            \Log::info('Checkout completed successfully', ['order_id' => $order->id]);

            return redirect()->route('orders.show', $order)
                        ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Something went wrong! Please try again. Error: ' . $e->getMessage());
        }
    }
}
