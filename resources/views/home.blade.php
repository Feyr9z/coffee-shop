<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-bg.jpg') }}" alt="Coffee Shop" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black opacity-50"></div>
        </div>

        <!-- Content -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl md:text-6xl">
                    Welcome to Coffee House
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-300">
                    Experience the perfect blend of artisanal coffee and cozy ambiance
                </p>
                <div class="mt-10 flex justify-center gap-4">
                    <a href="{{ route('menu.index') }}" class="rounded-md bg-[#C8A27A] px-6 py-3 text-lg font-semibold text-white shadow-sm hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                        View Menu
                    </a>
                    <a href="{{ route('reservations.index') }}" class="rounded-md bg-white px-6 py-3 text-lg font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
                        Book a Table
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="mt-4 text-lg text-gray-600">Discover our handcrafted coffee selections</p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Product Cards -->
                @foreach($featuredProducts as $product)
                <div class="group relative">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg">
                        <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:opacity-75">
                    </div>
                    <div class="mt-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ $product->description }}</p>
                        <p class="mt-2 text-lg font-medium text-[#C8A27A]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Our Story</h2>
                    <p class="mt-4 text-lg text-gray-600">
                        Founded in 2023, Coffee House has been serving premium quality coffee to our valued customers.
                        We source our beans from sustainable farms and roast them to perfection to bring you the best coffee experience.
                    </p>
                    <a href="{{ route('about') }}" class="mt-8 inline-flex items-center text-[#C8A27A] hover:text-[#B89165]">
                        Learn more about us
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="relative h-96">
                    <img src="{{ asset('images/about-coffee.jpg') }}" alt="About Coffee House" class="absolute inset-0 w-full h-full object-cover rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">What Our Customers Say</h2>
                <p class="mt-4 text-lg text-gray-600">Don't just take our word for it</p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Testimonial Cards -->
                @foreach($testimonials as $testimonial)
                <div class="bg-gray-50 p-6 rounded-lg">
                    <div class="flex items-center">
                        <img class="h-12 w-12 rounded-full" src="{{ asset($testimonial->avatar) }}" alt="">
                        <div class="ml-4">
                            <h4 class="text-lg font-medium text-gray-900">{{ $testimonial->name }}</h4>
                            <div class="flex items-center mt-1">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="h-5 w-5 {{ $i < $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="mt-4 text-gray-600">{{ $testimonial->content }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

        <!-- Newsletter -->
    <section class="bg-gray-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-white">Stay Updated</h2>
                <p class="mt-4 text-lg text-gray-300">Subscribe to our newsletter for exclusive offers and updates</p>

                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-8 max-w-md mx-auto">
                    @csrf
                    <div class="flex gap-4">
                        <input type="email" name="email" required
                               class="flex-1 rounded-md border-0 bg-white/5 px-3.5 py-2 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-[#C8A27A]"
                               placeholder="Enter your email">
                        <button type="submit"
                                class="rounded-md bg-[#C8A27A] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                            Subscribe
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-guest-layout>
