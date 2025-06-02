<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative bg-[#1B1B1B] py-24">
        <div class="absolute inset-0 overflow-hidden">
            <img src="{{ asset('images/gallery-hero.jpg') }}" alt="Our Gallery"
                 class="w-full h-full object-cover opacity-20">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Our Gallery
                </h1>
                <p class="mt-4 text-xl text-gray-300">
                    A glimpse into our coffee house experience
                </p>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter Buttons -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <button class="px-6 py-2 rounded-full bg-[#C8A27A] text-white">
                    All
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-800 hover:bg-gray-200">
                    Interior
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-800 hover:bg-gray-200">
                    Drinks
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-800 hover:bg-gray-200">
                    Food
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-800 hover:bg-gray-200">
                    Events
                </button>
            </div>

            <!-- Gallery Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($galleries as $item)
                <div class="group relative">
                    <div class="aspect-w-3 aspect-h-4 rounded-lg overflow-hidden">
                        <img src="{{ asset($item['image']) }}"
                             alt="{{ $item['title'] }}"
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <div class="text-center">
                                <h3 class="text-xl font-bold text-white">{{ $item['title'] }}</h3>
                                <p class="text-sm text-gray-200">{{ $item['category'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
