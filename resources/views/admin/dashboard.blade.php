<x-admin-layout>
    @section('title', 'Admin Dashboard')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Today's Orders -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-indigo-100 dark:bg-indigo-900">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Today's Orders</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $todayOrders }}</p>
                        </div>
                    </div>
                </div>

                <!-- Today's Revenue -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Today's Revenue</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Week: Rp {{ number_format($weekRevenue, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tables Status -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="ml-4 text-gray-500 dark:text-gray-400 text-sm font-medium">Tables Status</h3>
                    </div>
                    <div class="space-y-2">
                        @foreach($tables as $tableStatus)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-300 capitalize">{{ $tableStatus->status }}</span>
                                <span class="px-2 py-1 text-sm rounded-full
                                    @if($tableStatus->status === 'available') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                    @elseif($tableStatus->status === 'occupied') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300 @endif">
                                    {{ $tableStatus->count }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Orders by Status -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="ml-4 text-gray-500 dark:text-gray-400 text-sm font-medium">Orders Status</h3>
                    </div>
                    <div class="space-y-2">
                        @foreach($ordersByStatus as $orderStatus)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-300 capitalize">{{ $orderStatus->status }}</span>
                                <span class="px-2 py-1 text-sm rounded-full
                                    @if($orderStatus->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                    @elseif($orderStatus->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                    @elseif($orderStatus->status === 'processing') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300 @endif">
                                    {{ $orderStatus->count }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Popular Menu Items -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Popular Menu Items (Last 30 Days)</h3>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($popularItems as $item)
                                <div class="py-3">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $item->name }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                                @if($item->discount_percentage > 0)
                                                    <span class="text-green-600 dark:text-green-400">
                                                        (-{{ $item->discount_percentage }}%)
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 capitalize">
                                                {{ $item->category_name }}
                                            </div>
                                        </div>
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $item->total_ordered }} sold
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
                                            <div class="flex items-center">
                                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $order->order_number }}
                                                </span>
                                                <span class="ml-2 px-2 py-1 text-xs rounded-full
                                                    @if($order->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                                    @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300 @endif">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $order->customer_name }} • {{ $order->created_at->diffForHumans() }}
                                                @if($order->table)
                                                    • Table {{ $order->table->number }}
                                                @endif
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                @foreach($order->items as $item)
                                                    {{ $item->menuItem->name }} ({{ $item->quantity }}x){{ !$loop->last ? ',' : '' }}
                                                @endforeach
                                            </div>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900 dark:text-gray-100 text-right">
                                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 text-right">
                                                {{ $order->payment_method }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                View all orders →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Revenue by Category -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg lg:col-span-2">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Revenue by Category (Last 30 Days)</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @forelse($revenueByCategory as $category)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100 capitalize">
                                        {{ $category->category_name }}
                                    </div>
                                    <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($category->total_revenue, 0, ',', '.') }}
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-4 text-center text-gray-500 dark:text-gray-400">
                                    No revenue data available
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
