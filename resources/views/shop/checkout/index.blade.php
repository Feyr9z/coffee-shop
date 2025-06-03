<x-guest-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Checkout</h2>

                    <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Order Summary -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Order Summary</h3>
                            @foreach($cartItems as $item)
                                <div class="flex justify-between mb-2 text-gray-700 dark:text-gray-300">
                                    <span>{{ $item->menuItem->name }} x {{ $item->quantity }}</span>
                                    <span>Rp {{ number_format($item->menuItem->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <div class="border-t border-gray-200 dark:border-gray-600 mt-4 pt-4">
                                <div class="flex justify-between mb-2 text-gray-700 dark:text-gray-300">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between mb-2 text-gray-700 dark:text-gray-300">
                                    <span>Tax (10%)</span>
                                    <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between font-bold text-gray-900 dark:text-white">
                                    <span>Total</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Details -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Customer Details</h3>

                            <div>
                                <x-input-label for="customer_name" value="Name" class="text-gray-700 dark:text-gray-300" />
                                <p class="mt-1 block w-full p-2 bg-gray-50 dark:bg-gray-700 rounded-md text-gray-900 dark:text-white">
                                    {{ auth()->user()->name }}
                                </p>
                            </div>

                            <div>
                                <x-input-label for="email" value="Email" class="text-gray-700 dark:text-gray-300" />
                                <p class="mt-1 block w-full p-2 bg-gray-50 dark:bg-gray-700 rounded-md text-gray-900 dark:text-white">
                                    {{ auth()->user()->email }}
                                </p>
                            </div>

                            <div>
                                <x-input-label for="phone" value="Phone" class="text-gray-700 dark:text-gray-300" />
                                <x-text-input id="phone" name="phone" type="text"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                                    :value="old('phone')"
                                    required />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="address" value="Address" class="text-gray-700 dark:text-gray-300" />
                                <textarea
                                    id="address"
                                    name="address"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-[#C8A27A] dark:focus:border-[#C8A27A] focus:ring-[#C8A27A] dark:focus:ring-[#C8A27A] rounded-md shadow-sm"
                                    required
                                >{{ old('address') }}</textarea>
                                <x-input-error :messages="$errors->get('address')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Payment Method</h3>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="radio" id="cash" name="payment_method" value="cash"
                                        class="h-4 w-4 text-[#C8A27A] focus:ring-[#C8A27A] border-gray-300"
                                        {{ old('payment_method') == 'cash' ? 'checked' : '' }}
                                        required>
                                    <label for="cash" class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Cash
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="transfer" name="payment_method" value="transfer"
                                        class="h-4 w-4 text-[#C8A27A] focus:ring-[#C8A27A] border-gray-300"
                                        {{ old('payment_method') == 'transfer' ? 'checked' : '' }}>
                                    <label for="transfer" class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Bank Transfer
                                    </label>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6 space-y-4">
                            <button type="submit"
                                class="w-full flex items-center justify-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-[#C8A27A] hover:bg-[#B89165]">
                                Place Order
                            </button>
                            <a href="{{ route('shop.cart.index') }}"
                                class="w-full flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-base font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Back to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
