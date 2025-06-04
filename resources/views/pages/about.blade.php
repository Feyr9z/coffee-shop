<x-guest-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-4">Our Story</h2>

                    <!-- Story Section -->
                    <div class="mb-12">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900">Our Journey</h2>
                                <p class="mt-4 text-lg text-gray-600 leading-relaxed">
                                    Founded in 2023, Coffee House began with a simple mission: to serve exceptional coffee in a
                                    warm,
                                    welcoming environment. Our journey started with a passionate team of coffee enthusiasts who
                                    believed
                                    in creating more than just a cafe - we wanted to build a community.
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
                                <img src="{{ asset('images/about/story.jpg') }}"
                                     alt="Our Story"
                                     class="absolute inset-0 w-full h-full object-cover rounded-lg shadow-xl">
                            </div>
                        </div>
                    </div>

                    <!-- Values Section -->
                    <div class="mb-12">
                        <h2 class="text-2xl font-bold mb-4">Our Values</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="bg-white p-8 rounded-xl shadow-sm">
                                <div class="w-12 h-12 bg-[#C8A27A] rounded-lg flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Quality</h3>
                                <p class="mt-2 text-gray-600">We source the finest beans and ingredients to ensure every
                                    cup meets our high standards.</p>
                            </div>
                            <div class="bg-white p-8 rounded-xl shadow-sm">
                                <div class="w-12 h-12 bg-[#C8A27A] rounded-lg flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Community</h3>
                                <p class="mt-2 text-gray-600">Creating a warm and welcoming space for our community to
                                    gather and connect.</p>
                            </div>
                            <div class="bg-white p-8 rounded-xl shadow-sm">
                                <div class="w-12 h-12 bg-[#C8A27A] rounded-lg flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Sustainability</h3>
                                <p class="mt-2 text-gray-600">Committed to environmental responsibility in every aspect of
                                    our business.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Team Section -->
                    <div>
                        <h2 class="text-2xl font-bold mb-4">Meet Our Team</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($team as $member)
                                <div class="bg-gray-50 rounded-xl overflow-hidden">
                                    <img src="{{ asset($member['image']) }}"
                                         alt="{{ $member['name'] }}"
                                         class="w-full h-64 object-cover">
                                    <div class="p-6">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $member['name'] }}</h3>
                                        <p class="text-[#C8A27A] font-medium">{{ $member['position'] }}</p>
                                        <p class="mt-2 text-gray-600">{{ $member['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
