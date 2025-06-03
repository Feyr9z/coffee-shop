<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-bg.jpg') }}" alt="Coffee Shop img" class="w-full h-full object-cover">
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
                    <a href="{{ route('menu.index') }}"
                       class="rounded-md bg-[#C8A27A] px-6 py-3 text-lg font-semibold text-white shadow-sm hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                        View Menu
                    </a>
                    @auth
                        <a href="{{ route('reservations.index') }}"
                           class="rounded-md bg-white px-6 py-3 text-lg font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
                            Booking Table
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-md bg-white px-6 py-3 text-lg font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
                            Sign In
                        </a>
                    @endauth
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
                @foreach($featuredProducts as $product)
                <div class="group relative">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-200">
                        @if($product->photo_url)
                            <img src="{{ Storage::url($product->photo_url) }}"
                                 alt="{{ $product->name }}"
                                 class="h-full w-full object-cover object-center group-hover:opacity-75">
                        @else
                            <div class="flex items-center justify-center h-full bg-gray-200">
                                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-2">
                            @if($product->discount_percentage > 0)
                                <div class="flex items-center space-x-2">
                                    <span class="text-lg font-medium text-[#C8A27A]">
                                        Rp {{ number_format($product->price * (1 - $product->discount_percentage / 100), 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500 line-through">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm font-semibold text-red-600">
                                        -{{ $product->discount_percentage }}%
                                    </span>
                                </div>
                            @else
                                <span class="text-lg font-medium text-[#C8A27A]">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('menu.index') }}"
                   class="inline-block rounded-md bg-[#C8A27A] px-6 py-3 text-lg font-semibold text-white shadow-sm hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                    View All Menu
                </a>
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
                    <div class="mt-8 grid grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-2xl font-bold text-[#C8A27A]">5+</h3>
                            <p class="mt-2 text-sm text-gray-600">Years Experience</p>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-[#C8A27A]">50+</h3>
                            <p class="mt-2 text-sm text-gray-600">Coffee Varieties</p>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-[#C8A27A]">1000+</h3>
                            <p class="mt-2 text-sm text-gray-600">Happy Customers</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-96">
                    <img src="{{ asset('images/about-coffee.jpg') }}"
                         alt="About Coffee House"
                         class="absolute inset-0 w-full h-full object-cover rounded-lg shadow-lg">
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
                @foreach($testimonials as $testimonial)
                <div class="bg-gray-50 p-6 rounded-lg">
                    <div class="flex items-center">
                        <img class="h-12 w-12 rounded-full" src="{{ asset($testimonial->avatar) }}" alt="">
                        <div class="ml-4">
                            <h4 class="text-lg font-medium text-gray-900">{{ $testimonial->name }}</h4>
                            <div class="flex items-center mt-1">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="h-5 w-5 {{ $i < $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}"
                                         fill="currentColor" viewBox="0 0 20 20">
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
