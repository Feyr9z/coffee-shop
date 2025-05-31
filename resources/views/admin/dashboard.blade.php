<x-admin-layout>
    <x-slot:header>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Today's Orders -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 dark:text-gray-400 text-sm font-medium">Today's Orders</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $todayOrders }}
                        </div>
                    </div>
                </div>

                <!-- Today's Revenue -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 dark:text-gray-400 text-sm font-medium">Today's Revenue</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">
                            Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Tables Status -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 dark:text-gray-400 text-sm font-medium">Tables Status</div>
                        <div class="mt-2">
                            @foreach($tables as $tableStatus)
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm text-gray-600 dark:text-gray-300 capitalize">{{ $tableStatus->status }}</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $tableStatus->count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Orders by Status -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 dark:text-gray-400 text-sm font-medium">Orders Status</div>
                        <div class="mt-2">
                            @foreach($ordersByStatus as $orderStatus)
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm text-gray-600 dark:text-gray-300 capitalize">{{ $orderStatus->status }}</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $orderStatus->count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Popular Products -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Popular Products (Last 30 Days)</h3>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($popularProducts as $product)
                                <div class="py-3">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $product->total_ordered }} sold
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Recent Orders</h3>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($recentOrders as $order)
                                <div class="py-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $order->order_number }}
                                                @if($order->table)
                                                    <span class="text-gray-500 dark:text-gray-400">(Table: {{ $order->table->number }})</span>
                                                @endif
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $order->customer_name }} • {{ $order->created_at->diffForHumans() }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                @foreach($order->items as $item)
                                                    {{ $item->product->name }} ({{ $item->quantity }}x){{ !$loop->last ? ',' : '' }}
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
