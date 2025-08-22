<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-bg.jpg') }}" alt="Coffee Shop"
                class="w-full h-full object-cover transform scale-105 animate-ken-burns">
            <div class="absolute inset-0 bg-gradient-to-b from-black/70 to-black/50"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 animate-fade-in-up">
                    Welcome to <span class="text-[#C8A27A]">Kafe Loteng</span>
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-200 animate-fade-in-up-delay">
                    Kopi yang kami bikin selalu dengan do'a yang terbaik
                </p>
                <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4 animate-fade-in-up-delay-2">
                    <a href="{{ route('menu.index') }}"
                        class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-[#C8A27A] rounded-full overflow-hidden transition-all duration-300 ease-out hover:bg-[#B89165] hover:scale-105">
                        <span
                            class="absolute inset-0 bg-gradient-to-r from-[#C8A27A] to-[#B89165] opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        <span class="relative flex items-center">
                            Explore Menu
                            <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </span>
                    </a>
                    @auth
                        <a href="{{ route('reservations.index') }}"
                            class="rounded-md bg-white px-6 py-3 text-lg font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
                            Booking Table
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="group inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-gray-900 bg-white rounded-full transition-all duration-300 ease-out hover:bg-gray-100 hover:scale-105">
                            <span class="flex items-center">
                                Sign In
                                <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="mt-4 text-lg text-gray-600">Discover our Menu Selections</p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts as $product)
                    <div class="group relative">
                        <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-200">
                            @if($product->photo_url)
                                <img src="{{ Storage::url($product->photo_url) }}" alt="{{ $product->name }}"
                                    class="h-full w-full object-cover object-center group-hover:opacity-75">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-200">
                                    <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="mt-4">
                            <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ Str::limit($product->description, 100) }}
                            </p>
                            <div class="mt-2">
                                @if($product->discount_percentage > 0)
                                    <div class="flex items-center space-x-2">
                                        <span class="text-lg font-medium text-[#C8A27A]">
                                            Rp
                                            {{ number_format($product->price * (1 - $product->discount_percentage / 100), 0, ',', '.') }}
                                        </span>
                                        <span class="text-sm text-gray-500 line-through">
                                            Rp
                                            {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-sm font-semibold text-red-600">
                                            -{{ $product->discount_percentage }}%
                                        </span>
                                    </div>
                                @else
                                    <span class="text-lg font-medium text-[#C8A27A]">
                                        Rp
                                        {{ number_format($product->price, 0, ',', '.') }}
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
                    <h2 class="text-3xl font-bold text-gray-900">About Us</h2>
                    <p class="mt-4 text-lg text-gray-600">
                        Kafe Loteng adalah kafe yang memanfaatkan teknologi kekinian, seperti teknologi pemesanan online dan pemesanan meja bisa secara online.
                        Tidak lupa kopi kami selalu dengan do'a yang terbaik.
                    </p>
                    <div class="mt-8 grid grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-2xl font-bold text-[#C8A27A]">5+</h3>
                            <p class="mt-2 text-sm text-gray-600">Years Experience</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-96">
                    <img src="{{ asset('images/about/aboutUs.jpg') }}" alt="About Coffee House"
                        class="absolute inset-0 w-full h-full object-cover rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Rating Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Rate Pengalamanmu</h2>
                <p class="mt-4 text-lg text-gray-600">Bagi Pikiranmu Tentang Kita</p>
            </div>

            @auth
                <div class="max-w-2xl mx-auto">
                    <form action="{{ route('ratings.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                            <div class="flex space-x-2" x-data="{ rating: 0, hover: 0 }">
                                @for($i = 1; $i <= 5; $i++)
                                    <div class="relative">
                                        <input type="radio" id="rating{{ $i }}" name="rating" value="{{ $i }}"
                                            class="sr-only peer" required x-on:click="rating = {{ $i }}"
                                            :checked="rating === {{ $i }}">
                                        <label for="rating{{ $i }}" class="block cursor-pointer"
                                            x-on:mouseenter="hover = {{ $i }}" x-on:mouseleave="hover = rating">
                                            <svg class="w-8 h-8 transition-colors duration-200"
                                                :class="(hover >= {{ $i }} || rating >= {{ $i }}) ? 'text-yellow-400' : 'text-gray-300'"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </label>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <div>
                            <div class="relative">
                                <label for="review" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                                <textarea id="review" name="review" rows="4" maxlength="200"
                                    x-data="{ charCount: 0 }"
                                    x-on:input="charCount = $el.value.length"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#C8A27A] focus:border-[#C8A27A]"
                                    placeholder="Tell us about your experience..."></textarea>
                                <div class="absolute bottom-2 right-2 text-sm text-gray-500">
                                    <span x-text="charCount"></span>/200
                                </div>
                            </div>
                        </div>

                        <div>
                            <button type="submit"
                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#C8A27A] hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="text-center">
                    <p class="text-gray-600">Please <a href="{{ route('login') }}"
                            class="text-[#C8A27A] hover:underline">login</a> to leave a review.</p>
                </div>
            @endauth
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">What Our Customers Say</h2>
                <p class="mt-4 text-lg text-gray-600">Don't just take our word for it</p>
            </div>

            <div class="mt-12 relative">
                <div class="relative w-full overflow-x-auto pb-4" style="-webkit-overflow-scrolling: touch;">
                    <div class="flex gap-6 w-fit">
                        @foreach($testimonials as $testimonial)
                            <div class="bg-gray-50 p-6 rounded-lg min-w-[300px] max-w-[300px]">
                                <div class="flex items-center">
                                    <img class="h-12 w-12 rounded-full" src="{{ asset($testimonial->avatar) }}" alt="">
                                    <div class="ml-4">
                                        <h4 class="text-lg font-medium text-gray-900">{{ $testimonial->name }}</h4>
                                        <div class="flex items-center mt-1">
                                            @for($i = 0; $i < 5; $i++)
                                                <svg class="h-5 w-5 {{ $i < $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}"
                                                    fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-4 text-gray-600 break-words overflow-wrap-anywhere">{{ $testimonial->content }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Navigation arrows -->
                <button class="absolute left-0 top-1/2 -translate-y-1/2 bg-white/80 p-2 rounded-full shadow-lg hover:bg-white transition-all z-10">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button class="absolute right-0 top-1/2 -translate-y-1/2 bg-white/80 p-2 rounded-full shadow-lg hover:bg-white transition-all z-10">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.querySelector('.overflow-x-auto');
                const leftButton = container.parentElement.querySelector('button:first-of-type');
                const rightButton = container.parentElement.querySelector('button:last-of-type');
                const scrollAmount = 300; // Width of one card

                leftButton.addEventListener('click', () => {
                    container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                });

                rightButton.addEventListener('click', () => {
                    container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                });

                // Hide arrows if no overflow
                function updateArrowVisibility() {
                    leftButton.style.display = container.scrollLeft <= 0 ? 'none' : 'block';
                    rightButton.style.display =
                        container.scrollLeft + container.clientWidth >= container.scrollWidth ? 'none' : 'block';
                }

                container.addEventListener('scroll', updateArrowVisibility);
                window.addEventListener('resize', updateArrowVisibility);
                // Initial check
                updateArrowVisibility();
            });
        </script>
    </section>

    <!-- Newsletter -->
    <section class="bg-gray-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-white">Stay Updated</h2>
                <p class="mt-4 text-lg text-gray-300">Subscribe to our newsletter for exclusive offers and updates</p>

                <form action="{{ route('newsletter.subscribe') }}" method="POST"
                    class="mt-8 max-w-md mx-auto">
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
