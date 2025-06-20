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
                                                       class="peer sr-only"
                                                       {{ $value === 'dine-in' ? ($confirmedReservation ? 'checked' : 'disabled') : '' }}
                                                       onchange="toggleOrderType('{{ $value }}')">
                                                <div class="peer-checked:bg-coffee-600 peer-checked:text-white flex flex-1 items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm font-medium {{ $value === 'dine-in' && !$confirmedReservation ? 'opacity-50 cursor-not-allowed' : 'text-gray-900 hover:bg-gray-50' }} transition-all duration-200">
                                                    <span>{{ $label }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>

                                    @if(!$confirmedReservation)
                                        <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                                            <div class="flex">
                                                <div class="flex-shrink-0">
                                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M8.485 3.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 3.495zM10 6a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 6zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                                <div class="ml-3">
                                                    <h3 class="text-sm font-medium text-yellow-800">Dine In Information</h3>
                                                    <div class="mt-2 text-sm text-yellow-700">
                                                        <p>To order for dine-in, you need a confirmed table reservation.</p>
                                                        <a href="{{ route('reservations.create') }}"
                                                           class="inline-flex items-center mt-2 text-yellow-800 font-medium hover:text-yellow-900">
                                                            Make a reservation
                                                            <svg class="ml-1 w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Reservation Info (for dine-in) -->
                                @if($confirmedReservation)
                                    <div id="reservation-info" class="bg-gray-50/50 rounded-xl p-6 border border-gray-100" style="display: none;">
                                        <h3 class="text-sm font-medium text-gray-900 mb-4">Your Reservation</h3>
                                        <div class="text-sm text-gray-600">
                                            <p>Table: <span class="font-medium text-gray-900">{{ $confirmedReservation->table->number }}</span></p>
                                            <p>Date: <span class="font-medium text-gray-900">{{ Carbon\Carbon::parse($confirmedReservation->date)->format('l, F j, Y') }}</span></p>
                                            <p>Time: <span class="font-medium text-gray-900">{{ Carbon\Carbon::parse($confirmedReservation->time)->format('g:i A') }}</span></p>
                                        </div>
                                        <input type="hidden" name="reservation_id" value="{{ $confirmedReservation->id }}">
                                    </div>
                                @endif

                                <!-- Tables Section (for non-reservation dine-in) -->
                                <div id="table-section" class="bg-gray-50/50 rounded-xl p-6 border border-gray-100" style="display: none;">
                                    <div>
                                        <label for="table_id" class="block text-sm font-medium text-gray-900">Select Table</label>
                                        <select name="table_id" id="table_id"
                                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500">
                                            <option value="">Choose a table</option>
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
                                </div>

                                <!-- Delivery Address -->
                                <div id="address-section" class="bg-gray-50/50 rounded-xl p-6 border border-gray-100" style="display: none;">
                                    <div>
                                        <label for="address" class="block text-sm font-medium text-gray-900">Delivery Address</label>
                                        <textarea name="address" id="address" rows="3"
                                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500">{{ old('address') }}</textarea>
                                        @error('address')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Contact Information -->
                                <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                    <h3 class="text-sm font-medium text-gray-900 mb-4">Contact Information</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <label for="phone" class="block text-sm font-medium text-gray-900">Phone Number</label>
                                            <input type="text" name="phone" id="phone" required
                                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500"
                                                   value="{{ old('phone') }}">
                                            @error('phone')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="notes" class="block text-sm font-medium text-gray-900">Order Notes (Optional)</label>
                                            <textarea name="notes" id="notes" rows="3"
                                                      class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500">{{ old('notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Method -->
                                <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                    <h3 class="text-sm font-medium text-gray-900 mb-4">Payment Method</h3>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="payment_method" value="cash" class="peer sr-only" {{ old('payment_method') == 'cash' ? 'checked' : '' }}>
                                            <div class="w-full rounded-lg border-2 p-4 peer-checked:border-coffee-600 peer-checked:ring-1 peer-checked:ring-coffee-600">
                                                <div class="flex items-center justify-center">
                                                    <svg class="h-6 w-6 text-gray-600 peer-checked:text-coffee-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    </svg>
                                                </div>
                                                <p class="mt-2 text-center text-sm font-medium">Cash</p>
                                            </div>
                                        </label>

                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="payment_method" value="gopay" class="peer sr-only" {{ old('payment_method') == 'gopay' ? 'checked' : '' }}>
                                            <div class="w-full rounded-lg border-2 p-4 peer-checked:border-coffee-600 peer-checked:ring-1 peer-checked:ring-coffee-600">
                                                <div class="flex items-center justify-center">
                                                    <img src="{{ asset('images/payment/gopay.png') }}" alt="GoPay" class="h-6">
                                                </div>
                                                <p class="mt-2 text-center text-sm font-medium">GoPay</p>
                                            </div>
                                        </label>

                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="payment_method" value="dana" class="peer sr-only" {{ old('payment_method') == 'dana' ? 'checked' : '' }}>
                                            <div class="w-full rounded-lg border-2 p-4 peer-checked:border-coffee-600 peer-checked:ring-1 peer-checked:ring-coffee-600">
                                                <div class="flex items-center justify-center">
                                                    <img src="{{ asset('images/payment/dana.png') }}" alt="DANA" class="h-6">
                                                </div>
                                                <p class="mt-2 text-center text-sm font-medium">DANA</p>
                                            </div>
                                        </label>

                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="payment_method" value="ovo" class="peer sr-only" {{ old('payment_method') == 'ovo' ? 'checked' : '' }}>
                                            <div class="w-full rounded-lg border-2 p-4 peer-checked:border-coffee-600 peer-checked:ring-1 peer-checked:ring-coffee-600">
                                                <div class="flex items-center justify-center">
                                                    <img src="{{ asset('images/payment/ovo.png') }}" alt="OVO" class="h-6">
                                                </div>
                                                <p class="mt-2 text-center text-sm font-medium">OVO</p>
                                            </div>
                                        </label>

                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="payment_method" value="shopeepay" class="peer sr-only" {{ old('payment_method') == 'shopeepay' ? 'checked' : '' }}>
                                            <div class="w-full rounded-lg border-2 p-4 peer-checked:border-coffee-600 peer-checked:ring-1 peer-checked:ring-coffee-600">
                                                <div class="flex items-center justify-center">
                                                    <img src="{{ asset('images/payment/shopeepay.png') }}" alt="ShopeePay" class="h-6">
                                                </div>
                                                <p class="mt-2 text-center text-sm font-medium">ShopeePay</p>
                                            </div>
                                        </label>

                                        <label class="relative flex cursor-pointer">
                                            <input type="radio" name="payment_method" value="bank_transfer" class="peer sr-only" {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
                                            <div class="w-full rounded-lg border-2 p-4 peer-checked:border-coffee-600 peer-checked:ring-1 peer-checked:ring-coffee-600">
                                                <div class="flex items-center justify-center">
                                                    <svg class="h-6 w-6 text-gray-600 peer-checked:text-coffee-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                                    </svg>
                                                </div>
                                                <p class="mt-2 text-center text-sm font-medium">Bank Transfer</p>
                                            </div>
                                         </label>
                                    </div>
                                    @error('payment_method')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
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
                                            <div class="flex items-start">
                                                @if($item->menuItem->image)
                                                    <img src="{{ asset('storage/' . $item->menuItem->image) }}"
                                                         alt="{{ $item->menuItem->name }}"
                                                         class="w-20 h-20 object-cover rounded-lg">
                                                @endif
                                                <div class="ml-4 flex-1">
                                                    <div class="flex justify-between">
                                                        <div>
                                                            <h4 class="text-sm font-medium text-gray-900">{{ $item->menuItem->name }}</h4>
                                                            <p class="mt-1 text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                                                            @if($item->notes)
                                                                <p class="mt-1 text-sm text-gray-500">Note: {{ $item->notes }}</p>
                                                            @endif
                                                        </div>
                                                        <div class="text-right">
                                                            @php
                                                                $price = $item->menuItem->price;
                                                                if ($item->menuItem->discount_percentage > 0) {
                                                                    $discount = $price * ($item->menuItem->discount_percentage / 100);
                                                                    $price = $price - $discount;
                                                                }
                                                                $subtotal = $price * $item->quantity;
                                                            @endphp
                                                            <p class="text-sm font-medium text-gray-900">Rp {{ number_format($subtotal) }}</p>
                                                            @if($item->menuItem->discount_percentage > 0)
                                                                <p class="mt-1 text-sm text-green-600">-{{ $item->menuItem->discount_percentage }}% OFF</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="p-6 bg-gray-50 border-t border-gray-100">
                                    <div class="space-y-4">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Subtotal</span>
                                            <span class="font-medium text-gray-900">Rp {{ number_format($subtotal) }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Tax (10%)</span>
                                            <span class="font-medium text-gray-900">Rp {{ number_format($tax) }}</span>
                                        </div>
                                        <div class="pt-4 border-t border-gray-200">
                                            <div class="flex justify-between">
                                                <span class="text-base font-medium text-gray-900">Total</span>
                                                <span class="text-base font-medium text-gray-900">Rp {{ number_format($total) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6 border-t border-gray-100">
                                    <div class="space-y-4">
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
            const reservationInfo = document.getElementById('reservation-info');

            if (type === 'dine-in') {
                if (reservationInfo) {
                    reservationInfo.style.display = 'block';
                    tableSection.style.display = 'none';
                } else {
                    tableSection.style.display = 'block';
                }
                addressSection.style.display = 'none';
            } else if (type === 'delivery') {
                if (reservationInfo) reservationInfo.style.display = 'none';
                tableSection.style.display = 'none';
                addressSection.style.display = 'block';
            } else {
                if (reservationInfo) reservationInfo.style.display = 'none';
                tableSection.style.display = 'none';
                addressSection.style.display = 'none';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const orderType = document.querySelector('input[name="order_type"]:checked')?.value;
            if (orderType) toggleOrderType(orderType);
        });
    </script>
    @endpush
</x-guest-layout>
