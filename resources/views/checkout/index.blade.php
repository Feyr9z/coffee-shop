<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold text-gray-900">Checkout</h2>
                    </div>

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Order Summary -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                            <div class="space-y-4 bg-gray-50 p-4 rounded">
                                @foreach($cartItems as $item)
                                    <div class="flex justify-between">
                                        <div>
                                            <h4 class="font-medium">{{ $item->menuItem->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $item->quantity }}x @
                                                @if($item->menuItem->discount_percentage > 0)
                                                    <span class="line-through text-gray-500">
                                                        Rp {{ number_format($item->menuItem->price, 0, ',', '.') }}
                                                    </span>
                                                    <span class="text-coffee-600">
                                                        Rp {{ number_format($item->menuItem->price * (1 - $item->menuItem->discount_percentage/100), 0, ',', '.') }}
                                                    </span>
                                                @else
                                                    Rp {{ number_format($item->menuItem->price, 0, ',', '.') }}
                                                @endif
                                            </p>
                                            @if($item->notes)
                                                <p class="text-sm text-gray-500">Note: {{ $item->notes }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium">
                                                Rp {{ number_format($item->menuItem->price * (1 - $item->menuItem->discount_percentage/100) * $item->quantity, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="border-t pt-4 mt-4">
                                    <div class="flex justify-between">
                                        <span>Subtotal</span>
                                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <span>Tax (11%)</span>
                                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between mt-2 font-semibold">
                                        <span>Total</span>
                                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Checkout Form -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Delivery Information</h3>
                            <form action="{{ route('checkout.store') }}" method="POST">
                                @csrf

                                <div class="space-y-4">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                        <input type="text"
                                               name="name"
                                               id="name"
                                               value="{{ auth()->user()->name }}"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500">
                                        @error('name')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email"
                                               name="email"
                                               id="email"
                                               value="{{ auth()->user()->email }}"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500">
                                        @error('email')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                        <input type="text"
                                               name="phone"
                                               id="phone"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500">
                                        @error('phone')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="address" class="block text-sm font-medium text-gray-700">Delivery Address</label>
                                        <textarea name="address"
                                                  id="address"
                                                  rows="3"
                                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500"></textarea>
                                        @error('address')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="notes" class="block text-sm font-medium text-gray-700">Order Notes (Optional)</label>
                                        <textarea name="notes"
                                                  id="notes"
                                                  rows="2"
                                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-coffee-500 focus:ring-coffee-500"></textarea>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                                        <div class="space-y-2">
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       name="payment_method"
                                                       id="cash"
                                                       value="cash"
                                                       class="focus:ring-coffee-500 h-4 w-4 text-coffee-600 border-gray-300">
                                                <label for="cash" class="ml-3 block text-sm font-medium text-gray-700">
                                                    Cash on Delivery
                                                </label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio"
                                                       name="payment_method"
                                                       id="transfer"
                                                       value="transfer"
                                                       class="focus:ring-coffee-500 h-4 w-4 text-coffee-600 border-gray-300">
                                                <label for="transfer" class="ml-3 block text-sm font-medium text-gray-700">
                                                    Bank Transfer
                                                </label>
                                            </div>
                                        </div>
                                        @error('payment_method')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <button type="submit"
                                            class="w-full bg-coffee-600 text-white px-6 py-3 rounded-md hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500">
                                        Place Order
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validasi form sebelum submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethod) {
                e.preventDefault();
                alert('Please select a payment method');
            }
        });

        // Format nomor telepon
        const phoneInput = document.querySelector('input[name="phone"]');
        phoneInput.addEventListener('input', function(e) {
            // Hapus semua karakter non-digit
            let phone = this.value.replace(/\D/g, '');

            // Batasi panjang nomor telepon
            if (phone.length > 12) {
                phone = phone.substr(0, 12);
            }

            // Format nomor telepon
            if (phone.length >= 4) {
                phone = phone.substr(0, 4) + '-' + phone.substr(4);
            }
            if (phone.length >= 9) {
                phone = phone.substr(0, 9) + '-' + phone.substr(9);
            }

            this.value = phone;
        });
    });
</script>
