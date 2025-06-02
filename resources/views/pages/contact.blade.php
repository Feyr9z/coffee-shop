<x-guest-layout>
    <!-- Hero Section -->
    <section class="relative bg-[#1B1B1B] py-24">
        <div class="absolute inset-0 overflow-hidden">
            <img src="{{ asset('images/contact-hero.jpg') }}" alt="Contact Us"
                 class="w-full h-full object-cover opacity-20">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Contact Us
                </h1>
                <p class="mt-4 text-xl text-gray-300">
                    Get in touch with us
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white p-8 rounded-xl shadow-sm">
                    <h2 class="text-2xl font-bold text-gray-900">Send us a message</h2>
                    <p class="mt-2 text-gray-600">We'd love to hear from you</p>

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
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" id="name" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                            <input type="text" name="subject" id="subject" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]">
                            @error('subject')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea name="message" id="message" rows="4" required
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#C8A27A] focus:ring-[#C8A27A]"></textarea>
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
                <div class="space-y-8">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Visit Us</h3>
                        <div class="mt-3 text-gray-600">
                            <p>123 Coffee Street</p>
                            <p>Jakarta, Indonesia 12345</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Opening Hours</h3>
                        <div class="mt-3 text-gray-600">
                            <p>Monday - Friday: 7:00 AM - 10:00 PM</p>
                            <p>Saturday - Sunday: 8:00 AM - 11:00 PM</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Contact</h3>
                        <div class="mt-3 text-gray-600">
                            <p>Phone: (123) 456-7890</p>
                            <p>Email: info@coffeehouse.com</p>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="aspect-w-16 aspect-h-9 mt-8">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=YOUR_EMBED_URL"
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
    </section>
</x-guest-layout>
