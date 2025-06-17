<x-admin-layout>
    <x-slot:header>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Payment Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-medium mb-4">Payment Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Reference Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $payment->payment_reference }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Amount</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">Rp {{ number_format($payment->amount, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tax (10%)</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">Rp {{ number_format($payment->tax, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Amount</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Method</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                    <dd class="mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' :
                                               ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                               ($payment->status === 'failed' ? 'bg-red-100 text-red-800' :
                                               'bg-gray-100 text-gray-800')) }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium mb-4">Order Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Order Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">#{{ $payment->order_id }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Order Total</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Status</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ ucfirst($payment->order->payment_status) }}</dd>
                                </div>
                            </dl>

                            <div class="mt-6">
                                <a href="{{ route('admin.orders.show', $payment->order_id) }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    View Order Details
                                </a>
                            </div>
                        </div>
                    </div>

                    @if($payment->notes)
                        <div class="mt-6">
                            <h3 class="text-lg font-medium mb-2">Notes</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $payment->notes }}</p>
                        </div>
                    @endif

                    <div class="mt-6 text-sm text-gray-500 dark:text-gray-400">
                        <p>Created by: {{ $payment->creator->name }} on {{ $payment->created_at->format('d M Y H:i') }}</p>
                        @if($payment->updated_by && $payment->updated_at != $payment->created_at)
                            <p>Last updated by: {{ $payment->updater->name }} on {{ $payment->updated_at->format('d M Y H:i') }}</p>
                        @endif
                    </div>

                    <div class="mt-6 border-t pt-6">
                        <h3 class="text-lg font-medium mb-4">Midtrans Payment Details</h3>
                        <dl class="grid grid-cols-1 gap-4">
                            @if(isset($payment->midtrans_data['payment_type']))
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Payment Type</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $payment->midtrans_data['payment_type'])) }}</dd>
                                </div>
                            @endif

                            @if(isset($payment->midtrans_data['transaction_time']))
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Transaction Time</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $payment->midtrans_data['transaction_time'] }}</dd>
                                </div>
                            @endif

                            @if(isset($payment->midtrans_data['transaction_status']))
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Transaction Status</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($payment->midtrans_data['transaction_status']) }}</dd>
                                </div>
                            @endif

                            @if(isset($payment->midtrans_data['bank']))
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Bank</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ strtoupper($payment->midtrans_data['bank']) }}</dd>
                                </div>
                            @endif

                            @if(isset($payment->midtrans_data['va_number']))
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Virtual Account Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $payment->midtrans_data['va_number'] }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
