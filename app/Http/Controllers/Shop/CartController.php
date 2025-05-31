<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('shop.cart.index');
    }

    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'special_instructions' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);

        $cart[$product->id] = [
            'name' => $product->name,
            'quantity' => $validated['quantity'],
            'price' => $product->price,
            'special_instructions' => $validated['special_instructions'] ?? '',
            'image' => $product->image
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed successfully!');
    }

    public function update(Request $request)
    {
        if($request->has('quantities')) {
            $cart = session()->get('cart', []);

            foreach($request->quantities as $productId => $quantity) {
                if(isset($cart[$productId])) {
                    $cart[$productId]['quantity'] = max(1, (int)$quantity);
                }
            }

            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Cart updated successfully!');
    }
}
