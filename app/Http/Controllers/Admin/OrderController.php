<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'items.menuItem'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $tables = Table::where('status', 'available')->get();
        $products = Product::where('is_available', true)->get();
        return view('admin.orders.create', compact('tables', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:coffee_tables,id',
            'customer_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

        $order = Order::create([
            'table_id' => $validated['table_id'],
            'customer_name' => $validated['customer_name'],
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'notes' => $item['notes'] ?? null,
            ]);
        }

        // Update table status
        $table = Table::find($validated['table_id']);
        $table->update(['status' => 'occupied']);

        $order->calculateTotal();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['table', 'items.menuItem']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update($validated);

        // If order is completed or cancelled, make table available again
        if (in_array($validated['status'], ['completed', 'cancelled']) && $order->table) {
            $order->table->update(['status' => 'available']);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully.');
    }

    public function destroy(Order $order)
    {
        // Make table available again if order is deleted
        if ($order->table) {
            $order->table->update(['status' => 'available']);
        }

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}
