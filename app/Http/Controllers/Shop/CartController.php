<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('menuItem')->get();
        $total = $cartItems->sum(function($item) {
            $price = $item->menuItem->price;
            if ($item->menuItem->discount_percentage > 0) {
                $discount = $price * ($item->menuItem->discount_percentage / 100);
                $price = $price - $discount;
            }
            return $price * $item->quantity;
        });

        return view('shop.cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $cartItem = auth()->user()->cartItems()
            ->where('menu_item_id', $menuItem->id)
            ->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $validated['quantity']
            ]);
        } else {
            auth()->user()->cartItems()->create([
                'menu_item_id' => $menuItem->id,
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'] ?? null
            ]);
        }

        return redirect()->back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem->update([
            'quantity' => $validated['quantity']
        ]);

        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        auth()->user()->cartItems()->delete();

        return redirect()->back()->with('success', 'Cart has been cleared!');
    }

    public function showCart()
    {
        $cartItems = Cart::session(auth()->id())->getContent();
        $total = Cart::session(auth()->id())->getTotal();

        // Check if user has any active reservation
        $hasReservation = Reservation::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) {
                $query->whereDate('date', '>', now()->format('Y-m-d'))
                    ->orWhere(function ($q) {
                        $q->whereDate('date', '=', now()->format('Y-m-d'))
                            ->whereTime('time', '>', now()->format('H:i:s'));
                    });
            })
            ->exists();

        return view('shop.cart.index', compact('cartItems', 'total', 'hasReservation'));
        }

        public function placeOrder(Request $request)
        {
            $request->validate([
                'order_type' => 'required|in:takeaway,dine_in',
            ]);

            // If dine-in selected, redirect to reservation page
            if ($request->order_type === 'dine_in') {
                if (!$request->has('reservation_id')) {
                    return redirect()
                        ->route('reservations.create')
                        ->with('info', 'Please make a table reservation first for dine-in orders.');
                }
            }

            // Process takeaway order
            if ($request->order_type === 'takeaway') {
                DB::beginTransaction();
                try {
                    $order = Order::create([
                        'user_id' => auth()->id(),
                        'total_amount' => Cart::session(auth()->id())->getTotal(),
                        'status' => 'pending',
                        'order_type' => 'takeaway',
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id()
                    ]);

                    // Create order items
                    foreach (Cart::session(auth()->id())->getContent() as $item) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'menu_id' => $item->id,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->price,
                            'subtotal' => $item->getPriceSum()
                        ]);
                    }

                    // Clear cart
                    Cart::session(auth()->id())->clear();

                    DB::commit();

                    return redirect()
                        ->route('orders.show', $order)
                        ->with('success', 'Order placed successfully!');

                } catch (\Exception $e) {
                    DB::rollBack();
                    return back()->with('error', 'Failed to place order. Please try again.');
                }
            }
        }

}
