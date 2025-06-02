<x-app-layout>
    <div class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">Our Menu</h1>
                <p class="text-lg text-gray-600">Discover our selection of premium coffee and delicious treats</p>
            </div>

            <!-- Menu Categories -->
            <div class="mb-12">
                <div class="flex justify-center space-x-4">
                    <button class="px-4 py-2 text-sm font-medium text-gray-900 bg-white rounded-md hover:bg-gray-100">
                        All
                    </button>
                    <button class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-900">
                        Coffee
                    </button>
                    <button class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-900">
                        Non-Coffee
                    </button>
                    <button class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-900">
                        Foods
                    </button>
                </div>
            </div>

            <!-- Menu Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Sample Menu Items -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="https://via.placeholder.com/400x300" alt="Cappuccino" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Cappuccino</h3>
                        <p class="text-gray-600 mb-4">Espresso with steamed milk foam</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-[#C8A27A]">$4.50</span>
                            @auth
                                <button class="px-4 py-2 bg-[#C8A27A] text-white rounded-md hover:bg-[#B89165]">
                                    Add to Cart
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="https://via.placeholder.com/400x300" alt="Latte" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Cafe Latte</h3>
                        <p class="text-gray-600 mb-4">Espresso with steamed milk</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-[#C8A27A]">$4.00</span>
                            @auth
                                <button class="px-4 py-2 bg-[#C8A27A] text-white rounded-md hover:bg-[#B89165]">
                                    Add to Cart
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="https://via.placeholder.com/400x300" alt="Americano" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Americano</h3>
                        <p class="text-gray-600 mb-4">Espresso with hot water</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-[#C8A27A]">$3.50</span>
                            @auth
                                <button class="px-4 py-2 bg-[#C8A27A] text-white rounded-md hover:bg-[#B89165]">
                                    Add to Cart
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
