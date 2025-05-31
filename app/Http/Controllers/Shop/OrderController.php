<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product'])
            ->latest()
            ->paginate(10);

        return view('shop.orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:delivery,pickup',
            'delivery_address' => 'required_if:order_type,delivery',
            'pickup_time' => 'required_if:order_type,pickup|nullable|date|after:now',
            'notes' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty');
        }

        try {
            DB::beginTransaction();

            // Calculate total amount
            $totalAmount = 0;
            foreach ($cart as $productId => $item) {
                $product = Product::findOrFail($productId);
                $totalAmount += $product->price * $item['quantity'];

                // Check stock availability
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }
            }

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_type' => $validated['order_type'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'delivery_address' => $validated['delivery_address'] ?? null,
                'pickup_time' => $validated['pickup_time'] ?? null,
                'notes' => $validated['notes'] ?? null
            ]);

            // Create order items and update stock
            foreach ($cart as $productId => $item) {
                $product = Product::findOrFail($productId);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'special_instructions' => $item['special_instructions'] ?? null
                ]);

                // Update product stock
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            // Clear cart
            session()->forget('cart');

            return redirect()->route('shop.orders.show', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product']);
        return view('shop.orders.show', compact('order'));
    }
}
