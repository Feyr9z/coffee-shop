<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Shopping Cart</h2>
                    <p class="text-gray-600 mb-8 animate-fade-in-up">Review and manage your items</p>

                    @if($cartItems->isNotEmpty())
                        <div class="flow-root animate-fade-in" style="animation-delay: 200ms">
                            <ul role="list" class="divide-y divide-gray-200">
                                @foreach($cartItems as $index => $item)
                                    <li class="py-6 animate-slide-in" style="animation-delay: {{ ($index + 3) * 100 }}ms">
                                        <div class="flex items-center space-x-6">
                                            <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-xl border border-gray-200 bg-gray-100">
                                                @if($item->menuItem->photo_url)
                                                    <img src="{{ Storage::url($item->menuItem->photo_url) }}"
                                                         alt="{{ $item->menuItem->name }}"
                                                         class="h-full w-full object-cover object-center">
                                                @else
                                                    <div class="h-full w-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="flex flex-1 flex-col sm:flex-row sm:items-center sm:justify-between">
                                                <div class="flex-1">
                                                    <h3 class="text-lg font-medium text-gray-900">{{ $item->menuItem->name }}</h3>
                                                    @if($item->notes)
                                                        <p class="mt-1.5 text-sm text-gray-500">{{ $item->notes }}</p>
                                                    @endif
                                                    <p class="mt-1.5 text-lg font-medium text-coffee-600">
                                                        @php
                                                            $price = $item->menuItem->price;
                                                            if($item->menuItem->discount_percentage > 0) {
                                                                $price = $price * (1 - $item->menuItem->discount_percentage / 100);
                                                            }
                                                            $subtotal = $price * $item->quantity;
                                                        @endphp
                                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                                    </p>
                                                </div>

                                                <div class="mt-4 sm:mt-0 sm:ml-6 flex items-center space-x-4">
                                                    <form action="{{ route('cart.update', $item) }}" method="POST"
                                                          class="flex items-center space-x-2">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="relative">
                                                            <input type="number"
                                                                   name="quantity"
                                                                   value="{{ $item->quantity }}"
                                                                   min="1"
                                                                   class="w-20 px-3 py-2 text-center border-2 border-gray-200 rounded-lg focus:ring-coffee-500 focus:border-coffee-500">
                                                        </div>
                                                        <button type="submit"
                                                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-colors duration-200">
                                                            Update
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex items-center text-sm font-medium text-red-600 hover:text-red-700">
                                                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                            Remove
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-8 border-t border-gray-200 pt-8 animate-fade-in" style="animation-delay: 400ms">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm text-gray-500">Subtotal</p>
                                    <p class="mt-1 text-2xl font-semibold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</p>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <form action="{{ route('cart.clear') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-4 py-2 border-2 border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-colors duration-200">
                                            Clear Cart
                                        </button>
                                    </form>

                                    <a href="{{ route('checkout.index') }}"
                                       class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-all duration-200 hover:scale-105">
                                        Proceed to Checkout
                                        <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-16 animate-fade-in">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Your cart is empty</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Start adding some items to your cart!</p>
                            <div class="mt-6">
                                <a href="{{ route('menu.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#C8A27A] hover:bg-[#B89165]">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                                    </svg>
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
