<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <!-- Header -->
                    <div class="mb-8 animate-fade-in-up">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-2">Order #{{ $order->order_number }}</h2>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-coffee-50 text-coffee-700 ring-1 ring-inset ring-coffee-600/20">
                                        {{ ucfirst($order->order_type) }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $order->status_badge_class }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>

                            @if($order->canBeCancelled())
                                <button type="button"
                                        @click="$dispatch('open-cancel-modal', { orderId: {{ $order->id }} })"
                                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Cancel Order
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Cancel Modal -->
                    <div x-data="{
                        show: false,
                        init() {
                            window.addEventListener('open-cancel-modal', () => {
                                this.show = true;
                            });
                        }
                    }"
                         x-show="show"
                         class="fixed inset-0 z-50"
                         x-cloak>
                        <!-- Backdrop -->
                        <div class="fixed inset-0 bg-gray-500/75 transition-opacity"></div>

                        <!-- Modal Panel -->
                        <div class="fixed inset-0 z-10 overflow-y-auto">
                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                <div x-show="show"
                                     @click.away="show = false"
                                     x-transition:enter="ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                     x-transition:leave="ease-in duration-200"
                                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                     class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">

                                    <form action="{{ route('orders.cancel', $order) }}" method="POST">
                                        @csrf
                                        <div class="absolute right-0 top-0 pr-4 pt-4">
                                            <button type="button" @click="show = false" class="text-gray-400 hover:text-gray-500">
                                                <span class="sr-only">Close</span>
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="sm:flex sm:items-start">
                                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0">
                                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                            </div>
                                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                                <h3 class="text-base font-semibold leading-6 text-gray-900">Cancel Order</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-500">Are you sure you want to cancel this order? This action cannot be undone.</p>
                                                    <div class="mt-4">
                                                        <label for="reason" class="block text-sm font-medium text-gray-700">Reason for cancellation</label>
                                                        <textarea name="cancellation_reason" id="reason" rows="3" required
                                                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500 sm:text-sm"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                            <button type="submit"
                                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                                                Confirm Cancel
                                            </button>
                                            <button type="button"
                                                    @click="show = false"
                                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                                Close
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Order Details -->
                        <div class="lg:col-span-2 space-y-8">
                            <!-- Items -->
                            <div class="bg-gray-50/50 rounded-xl border border-gray-100 overflow-hidden animate-fade-in" style="animation-delay: 200ms">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Items</h3>
                                    <div class="divide-y divide-gray-200">
                                        @foreach($order->items as $item)
                                            <div class="py-4 flex justify-between items-start">
                                                <div>
                                                    <h4 class="text-sm font-medium text-gray-800">
                                                        {{ $item->menuItem->name }}
                                                        <span class="text-gray-600">× {{ $item->quantity }}</span>
                                                    </h4>
                                                    @if($item->notes)
                                                        <p class="text-sm text-gray-500">Note: {{ $item->notes }}</p>
                                                    @endif
                                                </div>
                                                <div class="text-sm">
                                                    @if($item->menuItem->discount_percentage > 0)
                                                        <span class="line-through text-gray-400">
                                                            ${{ number_format($item->unit_price * $item->quantity, 2) }}
                                                        </span>
                                                        <span class="text-red-600">
                                                            ${{ number_format($item->subtotal, 2) }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-600">
                                                            ${{ number_format($item->subtotal, 2) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Order Information -->
                            <div class="bg-gray-50/50 rounded-xl border border-gray-100 overflow-hidden animate-fade-in" style="animation-delay: 400ms">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Information</h3>
                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Order Date</dt>
                                            <dd class="mt-1 text-sm text-gray-900">
                                                {{ $order->created_at->format('M d, Y H:i') }}
                                            </dd>
                                        </div>

                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                                            <dd class="mt-1 text-sm text-gray-900">
                                                {{ ucfirst($order->payment_method) }}
                                            </dd>
                                        </div>

                                        @if($order->order_type === 'dine-in' && $order->table)
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Table Number</dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    Table {{ $order->table->number }}
                                                    ({{ $order->table->capacity }} persons)
                                                </dd>
                                            </div>
                                        @endif

                                        @if($order->order_type === 'takeaway')
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Pickup Address</dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    {{ $order->address }}
                                                </dd>
                                            </div>
                                        @endif

                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Contact Number</dt>
                                            <dd class="mt-1 text-sm text-gray-900">
                                                {{ $order->phone }}
                                            </dd>
                                        </div>

                                        @if($order->notes)
                                            <div class="sm:col-span-2">
                                                <dt class="text-sm font-medium text-gray-500">Order Notes</dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    {{ $order->notes }}
                                                </dd>
                                            </div>
                                        @endif

                                        @if($order->cancelled_at)
                                            <div class="sm:col-span-2">
                                                <dt class="text-sm font-medium text-gray-500">Cancellation Reason</dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    {{ $order->cancellation_reason }}
                                                </dd>
                                            </div>
                                        @endif
                                    </dl>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="lg:col-span-1 animate-fade-in" style="animation-delay: 600ms">
                            <div class="bg-gray-50/50 rounded-xl border border-gray-100 overflow-hidden sticky top-24">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Summary</h3>
                                    <div class="space-y-4">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Subtotal</span>
                                            <span class="text-gray-800">${{ number_format($order->subtotal, 2) }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Tax (10%)</span>
                                            <span class="text-gray-800">${{ number_format($order->tax_amount, 2) }}</span>
                                        </div>
                                        <div class="pt-4 border-t border-gray-200">
                                            <div class="flex justify-between items-center">
                                                <span class="text-lg font-semibold text-gray-900">Total</span>
                                                <span class="text-xl font-bold text-coffee-600">
                                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    @if($order->status === 'pending' || $order->status === 'processing')
                                        <div class="mt-6 bg-coffee-50/50 rounded-lg p-4 border border-coffee-100">
                                            <div class="flex">
                                                <div class="flex-shrink-0">
                                                    <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </div>
                                                <div class="ml-3">
                                                    <h3 class="text-sm font-medium text-yellow-800">
                                                        Order Processing
                                                    </h3>
                                                    <div class="mt-2 text-sm text-yellow-700">
                                                        <p>
                                                            Your order is being processed. We'll notify you once it's ready.
                                                            @if($order->canBeCancelled())
                                                                You can still cancel this order within the next {{ $order->cancellation_time_remaining }}.
                                                            @endif
                                                        </p>
                                                    </div>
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
        </div>
    </div>

    @push('scripts')
    <script>
        function showCancelModal() {
            window.dispatchEvent(new CustomEvent('open-cancel-modal'));
        }
    </script>
    @endpush
</x-guest-layout>
