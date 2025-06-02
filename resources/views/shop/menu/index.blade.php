<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative bg-[#1B1B1B] py-24">
        <div class="absolute inset-0 overflow-hidden">
            <img src="{{ asset('images/menu-hero.jpg') }}" alt="Menu Background"
                 class="w-full h-full object-cover opacity-20">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Our Menu
                </h1>
                <p class="mt-4 text-xl text-gray-300">
                    Discover our handcrafted coffee and delicious treats
                </p>
            </div>
        </div>
    </section>

    <!-- Category Navigation -->
    <div class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-gray-200 dark:bg-gray-900/80 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-4 py-4 overflow-x-auto scrollbar-hide">
                <a href="{{ route('menu.index') }}"
                   class="whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium {{ !request('category') ? 'bg-[#C8A27A] text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                    All Items
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('menu.index', ['category' => $category->id]) }}"
                       class="whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium {{ request('category') == $category->id ? 'bg-[#C8A27A] text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white dark:bg-gray-900 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('menu.index') }}" method="GET" class="relative">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl leading-5 bg-white dark:bg-gray-800 dark:border-gray-700 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#C8A27A] focus:border-transparent sm:text-sm"
                           placeholder="Search for drinks, foods, or desserts...">
                </div>
            </form>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="bg-gray-50 dark:bg-gray-900 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($menuItems as $categoryName => $items)
                <div class="mb-16">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">{{ $categoryName }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($items as $item)
                            <div class="group relative bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                                <!-- Image -->
                                <div class="aspect-w-16 aspect-h-9 bg-gray-200 dark:bg-gray-700">
                                    @if($item->photo_url)
                                        <img src="{{ Storage::url($item->photo_url) }}"
                                             alt="{{ $item->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    @if($item->discount_percentage > 0)
                                        <div class="absolute top-4 right-4">
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                -{{ $item->discount_percentage }}%
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="p-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white group-hover:text-[#C8A27A] transition-colors duration-200">
                                        {{ $item->name }}
                                    </h3>

                                    @if($item->description)
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                            {{ Str::limit($item->description, 100) }}
                                        </p>
                                    @endif

                                    <div class="mt-4 flex items-end justify-between">
                                        <div>
                                            @if($item->discount_percentage > 0)
                                                <div class="flex flex-col">
                                                    <span class="text-lg font-bold text-[#C8A27A]">
                                                        Rp {{ number_format($item->price * (1 - $item->discount_percentage / 100), 0, ',', '.') }}
                                                    </span>
                                                    <span class="text-sm text-gray-500 dark:text-gray-400 line-through">
                                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-lg font-bold text-[#C8A27A]">
                                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Order Button (if implementing order functionality) -->
                                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-[#C8A27A] hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A] transition-colors duration-200">
                                            Order Now
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No menu items found</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Try adjusting your search or filter to find what you're looking for.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-guest-layout>
