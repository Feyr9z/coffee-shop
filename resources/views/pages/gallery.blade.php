<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="relative bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Our Gallery</h2>
                    <p class="text-gray-600 mb-12 animate-fade-in-up">Capturing moments, one cup at a time</p>

                    <!-- Filter Buttons -->
                    <div class="flex flex-wrap gap-3 mb-12 animate-slide-in">
                        <button onclick="filterGallery('all')"
                                class="filter-btn px-6 py-2.5 rounded-full transition-all duration-300 hover:scale-102"
                                data-filter="all">
                            All
                        </button>
                        <button onclick="filterGallery('interior')"
                                class="filter-btn px-6 py-2.5 rounded-full bg-gray-100 text-gray-800 transition-all duration-300 hover:scale-102"
                                data-filter="interior">
                            Interior
                        </button>
                        <button onclick="filterGallery('exterior')"
                                class="filter-btn px-6 py-2.5 rounded-full bg-gray-100 text-gray-800 transition-all duration-300 hover:scale-102"
                                data-filter="exterior">
                            Exterior
                        </button>
                        <button onclick="filterGallery('events')"
                                class="filter-btn px-6 py-2.5 rounded-full bg-gray-100 text-gray-800 transition-all duration-300 hover:scale-102"
                                data-filter="events">
                            Events
                        </button>
                    </div>

                    <!-- Gallery Grid -->
                    <div class="columns-1 sm:columns-2 lg:columns-3 gap-8 space-y-8">
                        @foreach($galleries as $index => $item)
                            <div class="break-inside-avoid group relative animate-scale-in gallery-item"
                                 data-category="{{ $item['category'] }}"
                                 style="animation-delay: {{ $index * 100 }}ms">
                                <div class="rounded-xl overflow-hidden bg-gray-100 transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                                    <img src="{{ asset($item['image']) }}"
                                         alt="{{ $item['title'] }}"
                                         class="w-full h-auto object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                                        <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                            <h3 class="text-xl font-bold text-white">{{ $item['title'] }}</h3>
                                            <p class="text-sm text-gray-300 mt-2 opacity-0 group-hover:opacity-100 transition-opacity delay-100">
                                                {{ $item['description'] ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function filterGallery(category) {
            // Update button states
            document.querySelectorAll('.filter-btn').forEach(btn => {
                if (btn.dataset.filter === category) {
                    btn.classList.add('bg-coffee-600', 'text-white', 'shadow-lg', 'shadow-coffee-600/20');
                    btn.classList.remove('bg-gray-100', 'text-gray-800');
                } else {
                    btn.classList.remove('bg-coffee-600', 'text-white', 'shadow-lg', 'shadow-coffee-600/20');
                    btn.classList.add('bg-gray-100', 'text-gray-800');
                }
            });

            // Filter gallery items
            const items = document.querySelectorAll('.gallery-item');
            items.forEach(item => {
                const itemCategory = item.dataset.category;
                if (category === 'all' || itemCategory === category) {
                    item.style.display = '';
                    item.classList.add('animate-scale-in');
                } else {
                    item.style.display = 'none';
                    item.classList.remove('animate-scale-in');
                }
            });
        }

        // Set initial state
        document.addEventListener('DOMContentLoaded', () => {
            const activeBtn = document.querySelector('.filter-btn[data-filter="all"]');
            activeBtn.classList.add('bg-coffee-600', 'text-white', 'shadow-lg', 'shadow-coffee-600/20');
            activeBtn.classList.remove('bg-gray-100', 'text-gray-800');
        });
    </script>
    @endpush
</x-guest-layout>
