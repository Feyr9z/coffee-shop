<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-b from-[#1B1B1B] to-coffee-900 py-32">
        <div class="absolute inset-0 overflow-hidden">
            <img src="{{ asset('images/menu-hero.jpg') }}" alt="Menu Background"
                 class="w-full h-full object-cover opacity-20 transform scale-105 filter blur-sm">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl font-bold tracking-tight text-white sm:text-6xl font-serif">
                    Our Menu
                </h1>
                <p class="mt-6 text-xl text-gray-300 max-w-2xl mx-auto">
                    Discover our handcrafted coffee and delicious treats, made with passion and premium ingredients
                </p>
            </div>
        </div>
    </section>

    <!-- Category Navigation -->
    <div class="sticky top-16 z-10 bg-white/90 backdrop-blur-md border-b border-gray-200 dark:bg-gray-900/90 dark:border-gray-700 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-4 py-4 overflow-x-auto scrollbar-hide">
                <a href="{{ route('menu.index') }}"
                   class="whitespace-nowrap px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-200 transform hover:scale-105 {{ !request('category') ? 'bg-coffee-600 text-white shadow-lg shadow-coffee-600/30' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                    All Items
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('menu.index', ['category' => $category->id]) }}"
                       class="whitespace-nowrap px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-200 transform hover:scale-105 {{ request('category') == $category->id ? 'bg-coffee-600 text-white shadow-lg shadow-coffee-600/30' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-gray-50 dark:bg-gray-900 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('menu.index') }}" method="GET" class="relative">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-coffee-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="block w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl leading-5 bg-white dark:bg-gray-800 dark:border-gray-700 placeholder-gray-400 focus:outline-none focus:border-coffee-400 focus:ring-4 focus:ring-coffee-400/20 transition-all duration-200 sm:text-sm"
                           placeholder="Search for your favorite drinks and treats...">
                </div>
            </form>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="bg-gray-50 dark:bg-gray-900 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($menuItems as $categoryName => $items)
                <div class="mb-16">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 flex items-center">
                        <span class="border-b-2 border-coffee-400 pb-2">{{ $categoryName }}</span>
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($items as $menuItem)
                            <div class="group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                <div class="aspect-w-16 aspect-h-9 bg-gray-200 dark:bg-gray-700 relative overflow-hidden">
                                    @if($menuItem->photo_url)
                                        <img src="{{ Storage::url($menuItem->photo_url) }}"
                                             alt="{{ $menuItem->name }}"
                                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    @if($menuItem->discount_percentage > 0)
                                        <div class="absolute top-4 right-4">
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-500 text-white shadow-lg animate-pulse">
                                                Save {{ $menuItem->discount_percentage }}%
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white group-hover:text-coffee-600 dark:group-hover:text-coffee-400 transition-colors duration-200">
                                        {{ $menuItem->name }}
                                    </h3>
                                    @if($menuItem->description)
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">
                                            {{ $menuItem->description }}
                                        </p>
                                    @endif
                                    <form action="{{ route('cart.store', $menuItem) }}" method="POST" class="mt-6">
                                        @csrf
                                        <div class="flex items-end justify-between">
                                            <div class="space-y-1">
                                                @if($menuItem->discount_percentage > 0)
                                                    <div class="flex flex-col">
                                                        <span class="text-2xl font-bold text-coffee-600 dark:text-coffee-400">
                                                            Rp {{ number_format($menuItem->price * (1 - $menuItem->discount_percentage / 100), 0, ',', '.') }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-gray-400 line-through">
                                                            Rp {{ number_format($menuItem->price, 0, ',', '.') }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="text-2xl font-bold text-coffee-600 dark:text-coffee-400">
                                                        Rp {{ number_format($menuItem->price, 0, ',', '.') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                <div class="relative">
                                                    <input type="number"
                                                           name="quantity"
                                                           value="1"
                                                           min="1"
                                                           class="w-20 px-3 py-2 text-center border-2 border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 focus:border-coffee-400 focus:ring-4 focus:ring-coffee-400/20 transition-all duration-200">
                                                </div>
                                                <button type="submit"
                                                        class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-xl text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-4 focus:ring-coffee-500/50 transition-all duration-200 transform hover:scale-105 shadow-lg shadow-coffee-600/30">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    </svg>
                                                    Add to Cart
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <svg class="mx-auto h-16 w-16 text-coffee-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900 dark:text-white">No menu items found</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Try adjusting your search or filter to find what you're looking for.
                    </p>
                    <a href="{{ route('menu.index') }}" class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-xl text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-4 focus:ring-coffee-500/50 transition-all duration-200 transform hover:scale-105 shadow-lg shadow-coffee-600/30">
                        View All Items
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-guest-layout>
