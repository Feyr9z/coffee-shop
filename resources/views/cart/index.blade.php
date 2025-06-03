<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold text-gray-900">Shopping Cart</h2>
                        <a href="{{ route('menu.index') }}" class="text-coffee-600 hover:text-coffee-700">
                            Continue Shopping
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    @if($cartItems->count() > 0)
                        <div class="space-y-4">
                            @foreach($cartItems as $item)
                                <div class="flex items-center justify-between border-b pb-4">
                                    <div class="flex items-center space-x-4">
                                        @if($item->menuItem->photo_url)
                                            <img src="{{ $item->menuItem->photo_url }}"
                                                 alt="{{ $item->menuItem->name }}"
                                                 class="w-24 h-24 object-cover rounded">
                                        @endif
                                        <div>
                                            <h3 class="font-semibold">{{ $item->menuItem->name }}</h3>
                                            @if($item->menuItem->discount_percentage > 0)
                                                <div class="text-sm">
                                                    <span class="text-gray-500 line-through">
                                                        Rp {{ number_format($item->menuItem->price, 0, ',', '.') }}
                                                    </span>
                                                    <span class="text-coffee-600 ml-2">
                                                        Rp {{ number_format($item->menuItem->price * (1 - $item->menuItem->discount_percentage/100), 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @else
                                                <p class="text-coffee-600">
                                                    Rp {{ number_format($item->menuItem->price, 0, ',', '.') }}
                                                </p>
                                            @endif
                                            @if($item->notes)
                                                <p class="text-sm text-gray-600 mt-1">Notes: {{ $item->notes }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-4">
                                        <form action="{{ route('cart.update', $item) }}"
                                              method="POST"
                                              class="flex items-center space-x-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ $item->quantity }}"
                                                   min="1"
                                                   class="w-20 px-2 py-1 border rounded">
                                            <button type="submit"
                                                    class="text-sm text-gray-600 hover:text-coffee-600">
                                                Update
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.remove', $item) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-sm text-red-500 hover:text-red-700">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach

                            <div class="mt-6 flex flex-col items-end space-y-4">
                                <div class="text-xl font-semibold">
                                    Total: Rp {{ number_format($total, 0, ',', '.') }}
                                </div>
                                <a href="{{ route('checkout.index') }}"
                                   class="bg-coffee-600 text-white px-6 py-2 rounded hover:bg-coffee-700">
                                    Proceed to Checkout
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Your cart is empty</h3>
                            <p class="mt-1 text-sm text-gray-500">Start adding some items to your cart!</p>
                            <div class="mt-6">
                                <a href="{{ route('menu.index') }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500">
                                    View Menu
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
