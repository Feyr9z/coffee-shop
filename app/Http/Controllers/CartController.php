<?php

namespace App\Http\Controllers;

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

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request, MenuItem $menuItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $cartItem = CartItem::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'menu_item_id' => $menuItem->id,
            ],
            [
                'quantity' => $request->quantity,
                'notes' => $request->notes,
            ]
        );

        return back()->with('success', 'Item added to cart successfully');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($cartItem->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized action');
        }

        if ($cartItem->menuItem->status === 'unavailable') {
            return back()->with('error', 'This item is no longer available');
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Cart updated successfully');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized action');
        }

        $cartItem->delete();
        return back()->with('success', 'Item removed from cart');
    }
}
