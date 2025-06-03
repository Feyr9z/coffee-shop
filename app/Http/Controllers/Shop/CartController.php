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
}
