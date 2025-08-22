<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="relative bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Contact Us</h2>
                    <p class="text-gray-600 mb-8 animate-fade-in-up">We'd love to hear from you</p>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Contact Form -->
                        <div class="bg-gray-50/50 backdrop-blur-sm p-8 rounded-xl shadow-sm animate-slide-in border border-gray-100">
                            @if(session('success'))
                                <div class="mt-4 bg-green-50 p-4 rounded-md">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-green-800">
                                                {{ session('success') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('contact.submit') }}" method="POST" class="mt-8 space-y-6">
                            @csrf
                            @auth
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                    <input type="text" name="name" id="name" value="{{ auth()->user()->name }}" readonly
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm text-gray-600 cursor-not-allowed">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" readonly
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm text-gray-600 cursor-not-allowed">
                                </div>
                            @else
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">
                                    @error('email')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endauth
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">
                                @error('subject')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                                <textarea name="message" id="message" rows="4" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <button type="submit"
                                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#C8A27A] hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                                    Send Message
                                </button>
                            </div>
                        </form>
                        </div>

                        <!-- Contact Information -->
                        <div class="space-y-8 animate-fade-in" style="animation-delay: 200ms">
                            <!-- Info Cards -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="p-6 rounded-xl bg-coffee-50/50 backdrop-blur-sm border border-coffee-100 animate-float">
                                    <div class="w-12 h-12 bg-coffee-600 rounded-lg flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">Visit Us</h3>
                                    <div class="mt-3 text-gray-600">
                                        <p>Jl. Suatu jalan di Pontianak</p>
                                        <p>Pontianak, Indonesia 12345</p>
                                    </div>
                                </div>

                                <div class="p-6 rounded-xl bg-coffee-50/50 backdrop-blur-sm border border-coffee-100 animate-float">
                                    <div class="w-12 h-12 bg-coffee-600 rounded-lg flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">Opening Hours</h3>
                                    <div class="mt-3 text-gray-600">
                                        <p>Monday - Friday: 7:00 AM - 10:00 PM</p>
                                        <p>Saturday - Sunday: 8:00 AM - 11:00 PM</p>
                                    </div>
                                </div>

                                <div class="p-6 rounded-xl bg-coffee-50/50 backdrop-blur-sm border border-coffee-100 animate-float md:col-span-2">
                                    <div class="w-12 h-12 bg-coffee-600 rounded-lg flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">Contact</h3>
                                    <div class="mt-3 text-gray-600">
                                        <p>Phone: (123) 456-7890</p>
                                        <p>Email: info@coffeehousetestleba12121.com</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Map -->
                            <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden shadow-lg">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31918.270519210746!2d109.390218!3d-0.23828964999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d492b4d68ad87%3A0x569070729f79c58e!2sAzizahmenikshop!5e0!3m2!1sid!2sid!4v1755845023573!5m2!1sid!2sid"
                                    width="100%"
                                    height="100%"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
