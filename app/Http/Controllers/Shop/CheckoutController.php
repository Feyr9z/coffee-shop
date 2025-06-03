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
            return redirect()->route('cart.index')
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

        return view('shop.checkout.index', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cash,transfer',
            'table_id' => 'nullable|exists:coffee_tables,id',
        ]);

        $cartItems = auth()->user()->cartItems()->with('menuItem')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                           ->with('error', 'Your cart is empty');
        }

        try {
            DB::beginTransaction();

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

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'table_id' => $request->table_id,
                'customer_name' => $request->customer_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'notes' => $request->notes,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'total_amount' => $total,
                'tax_amount' => $tax,
            ]);

            // Create order items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item->menu_item_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->menuItem->price,
                    'discount_percentage' => $item->menuItem->discount_percentage,
                    'subtotal' => $item->menuItem->price * (1 - $item->menuItem->discount_percentage/100) * $item->quantity,
                    'notes' => $item->notes
                ]);
            }

            // Clear cart
            auth()->user()->cartItems()->delete();

            DB::commit();

            return redirect()->route('orders.show', $order)
                           ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong! Please try again.');
        }
    }
}
