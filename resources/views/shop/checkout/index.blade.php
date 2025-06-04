<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Checkout</h2>
                    <p class="text-gray-600 mb-8 animate-fade-in-up">Complete your order details</p>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Order Details Section -->
                        <div class="animate-fade-in" style="animation-delay: 200ms">
                            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6" id="checkout-form">
                                @csrf

                                <!-- Order Type -->
                                <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                    <label class="block text-sm font-medium text-gray-900 mb-4">Order Type</label>
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach(['dine-in' => 'Dine In', 'takeaway' => 'Takeaway', 'delivery' => 'Delivery'] as $value => $label)
                                            <label class="relative flex">
                                                <input type="radio" name="order_type" value="{{ $value }}"
                                                       class="peer sr-only" {{ $value === 'dine-in' ? 'checked' : '' }}
                                                       onchange="toggleOrderType('{{ $value }}')">
                                                <div class="peer-checked:bg-coffee-600 peer-checked:text-white flex flex-1 items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-50 transition-all duration-200">
                                                    <span>{{ $label }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Dynamic Sections -->
                                <div id="table-section" class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                    <label class="block text-sm font-medium text-gray-900 mb-2">Select Table</label>
                                    <select name="table_id"
                                            class="w-full rounded-lg border-gray-200 focus:ring-coffee-500 focus:border-coffee-500">
                                        <option value="">Select a table</option>
                                        @foreach($tables as $table)
                                            <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                                Table {{ $table->number }} ({{ $table->capacity }} persons)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('table_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div id="address-section" style="display: none"
                                     class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                    <label class="block text-sm font-medium text-gray-700">Delivery Address</label>
                                    <textarea name="address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('address') }}</textarea>
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Contact Details -->
                                <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100 space-y-4">
                                    <!-- Phone Number -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        @error('phone')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Notes -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Payment Method -->
                                <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                    <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                                    <select name="payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">Select payment method</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                    </select>
                                    @error('payment_method')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </form>
                        </div>

                        <!-- Order Summary Section -->
                        <div class="animate-fade-in" style="animation-delay: 400ms">
                            <div class="bg-gray-50/50 rounded-xl border border-gray-100 overflow-hidden sticky top-24">
                                <div class="p-6 border-b border-gray-100">
                                    <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>
                                </div>

                                <div class="divide-y divide-gray-100">
                                    @foreach($cartItems as $item)
                                        <div class="p-6">
                                            <div class="flex justify-between">
                                                <div>
                                                    <h4 class="text-sm font-medium text-gray-900">{{ $item->menuItem->name }}</h4>
                                                    <p class="mt-1 text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                                                    @if($item->notes)
                                                        <p class="mt-1 text-xs text-gray-500">Note: {{ $item->notes }}</p>
                                                    @endif
                                                </div>
                                                <div class="text-right">
                                                    @if($item->menuItem->discount_percentage > 0)
                                                        <p class="text-sm text-gray-500 line-through">
                                                            Rp {{ number_format($item->menuItem->price * $item->quantity) }}
                                                        </p>
                                                        <p class="text-sm font-medium text-coffee-600">
                                                            Rp {{ number_format(($item->menuItem->price * (1 - $item->menuItem->discount_percentage/100)) * $item->quantity) }}
                                                        </p>
                                                    @else
                                                        <p class="text-sm font-medium text-gray-900">
                                                            Rp {{ number_format($item->menuItem->price * $item->quantity) }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="p-6 bg-white">
                                    <div class="flex justify-between text-base font-medium text-gray-900">
                                        <p>Subtotal</p>
                                        <p>Rp {{ number_format($subtotal) }}</p>
                                    </div>
                                    <div class="flex justify-between text-base font-medium text-gray-900">
                                        <p>Tax (10%)</p>
                                        <p>Rp {{ number_format($tax) }}</p>
                                    </div>
                                    <div class="flex justify-between text-base font-medium text-gray-900 mt-4">
                                        <p>Total</p>
                                        <p>Rp {{ number_format($total) }}</p>
                                    </div>

                                    <div class="mt-6 space-y-3">
                                        <button type="submit" form="checkout-form"
                                                class="w-full flex items-center justify-center px-6 py-3 border border-transparent rounded-lg text-base font-medium text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-all duration-200">
                                            Place Order
                                        </button>
                                        <a href="{{ route('cart.index') }}"
                                           class="w-full flex items-center justify-center px-6 py-3 border-2 border-gray-200 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-all duration-200">
                                            Back to Cart
                                        </a>
                                    </div>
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
        function toggleOrderType(type) {
            const tableSection = document.getElementById('table-section');
            const addressSection = document.getElementById('address-section');

            if (type === 'dine-in') {
                tableSection.style.display = 'block';
                addressSection.style.display = 'none';
            } else if (type === 'delivery') {
                tableSection.style.display = 'none';
                addressSection.style.display = 'block';
            } else {
                tableSection.style.display = 'none';
                addressSection.style.display = 'none';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const orderType = document.querySelector('input[name="order_type"]:checked')?.value || 'dine-in';
            toggleOrderType(orderType);
        });
    </script>
    @endpush
</x-guest-layout>
