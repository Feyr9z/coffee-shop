<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Coffee Shop') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Styles -->
    <style>
        /* Custom Scrollbar */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Animation Classes */
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        .animate-slide-up {
            animation: slideUp 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Hero Image Zoom Animation */
        @keyframes subtle-zoom {
            from { transform: scale(1); }
            to { transform: scale(1.05); }
        }

        .animate-subtle-zoom {
            animation: subtle-zoom 10s ease-in-out infinite alternate;
        }
    </style>
</head>
<body class="font-sans antialiased" x-data="{ showNotification: false, notificationMessage: '' }">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <!-- Navigation -->
        @include('layouts.guest-navigation')

        <!-- Notification System -->
        <div x-show="showNotification"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform translate-y-2"
             @notification.window="
                showNotification = true;
                notificationMessage = $event.detail;
                setTimeout(() => showNotification = false, 3000)
             "
             class="fixed top-4 right-4 z-50">
            <div class="bg-[#C8A27A] text-white px-6 py-3 rounded-lg shadow-lg">
                <span x-text="notificationMessage"></span>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 3000)"
                 class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 3000)"
                 class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Brand -->
                    <div class="col-span-1">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
                            {{ config('app.name') }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Your cozy corner for premium coffee and delightful treats.
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-span-1">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Quick Links</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('menu.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-[#C8A27A] dark:hover:text-[#C8A27A] transition-colors duration-200">
                                    Menu
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}" class="text-gray-600 dark:text-gray-400 hover:text-[#C8A27A] dark:hover:text-[#C8A27A] transition-colors duration-200">
                                    About Us
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact') }}" class="text-gray-600 dark:text-gray-400 hover:text-[#C8A27A] dark:hover:text-[#C8A27A] transition-colors duration-200">
                                    Contact
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-span-1">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Contact Us</h3>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                            <li class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>123 Coffee Street, Jakarta</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span>+62 123 4567 890</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span>info@coffeeshop.com</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Opening Hours -->
                    <div class="col-span-1">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Opening Hours</h3>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                            <li class="flex justify-between">
                                <span>Monday - Friday</span>
                                <span>7:00 AM - 10:00 PM</span>
                            </li>
                            <li class="flex justify-between">
                                <span>Saturday</span>
                                <span>8:00 AM - 11:00 PM</span>
                            </li>
                            <li class="flex justify-between">
                                <span>Sunday</span>
                                <span>8:00 AM - 9:00 PM</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-center text-gray-600 dark:text-gray-400">
                        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts Stack -->http://127.0.0.1:8000/images/menu-hero.jpg
    @stack('scripts')

    <!-- Custom Scripts -->
    <script>
        // Fungsi untuk menampilkan notifikasi
        window.showNotification = (message) => {
            window.dispatchEvent(new CustomEvent('notification', {
                detail: message
            }));
        }

        // Smooth scroll untuk semua anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
