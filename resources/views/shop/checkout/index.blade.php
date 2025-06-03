<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-4">Checkout</h2>

                    <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Order Summary -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg mb-6">
                            <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                            @foreach($cartItems as $item)
                                <div class="flex justify-between mb-2">
                                    <span>{{ $item->menuItem->name }} x {{ $item->quantity }}</span>
                                    <span>{{ number_format($item->menuItem->price * $item->quantity, 2) }}</span>
                                </div>
                            @endforeach
                            <div class="border-t border-gray-200 dark:border-gray-600 mt-4 pt-4">
                                <div class="flex justify-between mb-2">
                                    <span>Subtotal</span>
                                    <span>{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span>Tax (10%)</span>
                                    <span>{{ number_format($tax, 2) }}</span>
                                </div>
                                <div class="flex justify-between font-bold">
                                    <span>Total</span>
                                    <span>{{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold">Customer Details</h3>

                            <div>
                                <x-input-label for="customer_name" value="Name" />
                                <p class="mt-1 block w-full p-2 bg-gray-50 dark:bg-gray-800 rounded-md">
                                    {{ auth()->user()->name }}
                                </p>
                            </div>

                            <div>
                                <x-input-label for="email" value="Email" />
                                <p class="mt-1 block w-full p-2 bg-gray-50 dark:bg-gray-800 rounded-md">
                                    {{ auth()->user()->email }}
                                </p>
                            </div>

                            <div>
                                <x-input-label for="phone" value="Phone" />
                                <x-text-input id="phone" name="phone" type="text"
                                    class="mt-1 block w-full"
                                    :value="old('phone')"
                                    required />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="address" value="Address" />
                                <textarea
                                    id="address"
                                    name="address"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                    required
                                >{{ old('address') }}</textarea>
                                <x-input-error :messages="$errors->get('address')" class="mt-2" />
                            </div>

                        <!-- Payment Method -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold">Payment Method</h3>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="radio" id="cash" name="payment_method" value="cash"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                        {{ old('payment_method') == 'cash' ? 'checked' : '' }}
                                        required>
                                    <label for="cash" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Cash
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="transfer" name="payment_method" value="transfer"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                        {{ old('payment_method') == 'transfer' ? 'checked' : '' }}>
                                    <label for="transfer" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Bank Transfer
                                    </label>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end mt-6">
                            <x-primary-button>
                                Place Order
                            </x-primary-button>
                        </div>
                    </form>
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
