<x-guest-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Order #{{ $order->id }}</h2>
                        <span class="px-3 py-1 text-sm rounded-full
                            @if($order->status === 'pending') bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200
                            @elseif($order->status === 'processing') bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200
                            @elseif($order->status === 'completed') bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200
                            @else bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <!-- Order Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Customer Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Customer Information</h3>
                            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <p class="text-gray-700 dark:text-gray-300"><strong>Name:</strong> {{ $order->customer_name }}</p>
                                <p class="text-gray-700 dark:text-gray-300"><strong>Email:</strong> {{ $order->email }}</p>
                                <p class="text-gray-700 dark:text-gray-300"><strong>Phone:</strong> {{ $order->phone }}</p>
                                <p class="text-gray-700 dark:text-gray-300"><strong>Address:</strong> {{ $order->address }}</p>
                                @if($order->notes)
                                    <p class="text-gray-700 dark:text-gray-300"><strong>Notes:</strong> {{ $order->notes }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Payment Information</h3>
                            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <p class="text-gray-700 dark:text-gray-300"><strong>Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                                <p class="text-gray-700 dark:text-gray-300"><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Order Items</h3>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                                <thead class="bg-gray-100 dark:bg-gray-600">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Item</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Quantity</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-600">
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-300">
                                            {{ $item->menuItem->name }}
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap text-gray-900 dark:text-gray-300">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap text-gray-900 dark:text-gray-300">
                                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap text-gray-900 dark:text-gray-300">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50 dark:bg-gray-600">
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-right font-medium text-gray-900 dark:text-white">Subtotal:</td>
                                        <td class="px-6 py-3 text-right text-gray-900 dark:text-white">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-6 py-3 text-right font-medium text-gray-900 dark:text-white">Tax (10%):</td>
                                        <td class="px-6 py-3 text-right text-gray-900 dark:text-white">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="font-bold">
                                        <td colspan="3" class="px-6 py-3 text-right text-gray-900 dark:text-white">Total:</td>
                                        <td class="px-6 py-3 text-right text-gray-900 dark:text-white">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-6">
                        <a href="{{ route('orders.index') }}"
                           class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                            </svg>
                            Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
