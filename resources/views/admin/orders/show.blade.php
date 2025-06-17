<x-admin-layout>
    <x-slot:header>
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Order Details
            </h2>
            <a href="{{ route('admin.orders.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm flex items-center transition duration-150 ease-in-out">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Order details... -->

                    <!-- Payment Information Section -->
                    <div class="mt-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Payment Information</h3>

                        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Status</dt>
                                        <dd class="mt-1">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $order->payment_status_badge }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Amount</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Amount Paid</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($order->total_amount - $order->remaining_amount, 0, ',', '.') }}
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Remaining Amount</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}
                                        </dd>
                                    </div>
                                </dl>

                                @if($order->canAcceptPayment())
                                    <div class="mt-6">
                                        <a href="{{ route('admin.payments.create', $order) }}"
                                           class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            Record New Payment
                                        </a>
                                    </div>
                                @endif
                            </div>

                            @if($order->payments->isNotEmpty())
                                <div class="border-t border-gray-200 dark:border-gray-700">
                                    <div class="px-4 py-5 sm:p-6">
                                        <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">Payment History</h4>
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                                <thead>
                                                    <tr>
                                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Reference</th>
                                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Method</th>
                                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                                    @foreach($order->payments as $payment)
                                                        <tr>
                                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                                <a href="{{ route('admin.payments.show', $payment) }}"
                                                                   class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                                                    {{ $payment->payment_reference }}
                                                                </a>
                                                            </td>
                                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                                {{ ucfirst($payment->payment_type ?: $payment->payment_method) }}
                                                            </td>
                                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                                Rp {{ number_format($payment->total_amount, 0, ',', '.') }}
                                                            </td>
                                                            <td class="px-4 py-3 whitespace-nowrap">
                                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                                    {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' :
                                                                       ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                                                       ($payment->status === 'failed' ? 'bg-red-100 text-red-800' :
                                                                       'bg-gray-100 text-gray-800')) }}">
                                                                    {{ ucfirst($payment->status) }}
                                                                </span>
                                                            </td>
                                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                                {{ $payment->created_at->format('d M Y H:i') }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
