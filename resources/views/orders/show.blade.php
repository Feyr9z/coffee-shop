<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold text-gray-900">
                            Order Details - {{ $order->order_number }}
                        </h2>
                        <a href="{{ route('orders.index') }}"
                           class="text-coffee-600 hover:text-coffee-700">
                            Back to Orders
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Order Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-lg font-medium mb-2">Order Information</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                <p><span class="font-medium">Status:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $order->status === 'processing' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $order->status === 'pending' ? 'bg-gray-100 text-gray-800' : '' }}
                                        {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $order->status === 'delivered' ? 'bg-blue-100 text-blue-800' : '' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </p>
                                <p><span class="font-medium">Date:</span> {{ $order->created_at->format('d M Y H:i') }}</p>
                                <p><span class="font-medium">Customer:</span> {{ $order->customer_name }}</p>
                                @if($order->table)
                                    <p><span class="font-medium">Table:</span> {{ $order->table->name }}</p>
                                @endif
                                @if($order->address)
                                    <p><span class="font-medium">Type:</span> Delivery</p>
                                    <p><span class="font-medium">Address:</span> {{ $order->address }}</p>
                                    <p><span class="font-medium">Phone:</span> {{ $order->phone }}</p>
                                    <p><span class="font-medium">Email:</span> {{ $order->email }}</p>
                                @else
                                    <p><span class="font-medium">Type:</span> Dine-in</p>
                                @endif
                                @if($order->notes)
                                    <p><span class="font-medium">Notes:</span> {{ $order->notes }}</p>
                                @endif
                                <p><span class="font-medium">Payment Method:</span> {{ ucfirst($order->payment_method) }}</p>
                            </div>
                        </div>

                        <!-- Status Update -->
                        <div>
                            <h3 class="text-lg font-medium mb-2">Update Status</h3>
                            <form action="{{ route('orders.update-status', $order) }}" method="POST" class="bg-gray-50 p-4 rounded">
                                @csrf
                                @method('PATCH')
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-4">
                                        @foreach(['pending', 'processing', 'completed', 'cancelled', 'delivered'] as $status)
                                            <label class="inline-flex items-center">
                                                <input type="radio"
                                                       name="status"
                                                       value="{{ $status }}"
                                                       {{ $order->status === $status ? 'checked' : '' }}
                                                       class="form-radio text-coffee-600 focus:ring-coffee-500">
                                                <span class="ml-2 text-gray-700">{{ ucfirst($status) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <button type="submit"
                                            class="bg-coffee-600 text-white px-4 py-2 rounded hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500">
                                        Update Status
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div>
                        <h3 class="text-lg font-medium mb-2">Order Items</h3>
                        <div class="bg-gray-50 rounded overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="px-6 py-4">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $item->menuItem->name }}
                                                    </div>
                                                    @if($item->notes)
                                                        <div class="text-sm text-gray-500">
                                                            Note: {{ $item->notes }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($item->discount_percentage > 0)
                                                    <span class="line-through text-gray-500">
                                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                                    </span>
                                                    <span class="text-coffee-600">
                                                        Rp {{ number_format($item->unit_price * (1 - $item->discount_percentage/100), 0, ',', '.') }}
                                                    </span>
                                                @else
                                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="px-6 py-4">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-right font-medium">Subtotal</td>
                                        <td class="px-6 py-3">
                                            Rp {{ number_format($order->total_amount - $order->tax_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-right font-medium">Tax (10%)</td>
                                        <td class="px-6 py-3">
                                            Rp {{ number_format($order->tax_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-right font-medium">Total</td>
                                        <td class="px-6 py-3 font-bold">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
