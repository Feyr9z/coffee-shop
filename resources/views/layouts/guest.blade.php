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
</head>
<body class="font-sans antialiased bg-[#F5F5F5]">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800">
                            Coffee House
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="{{ route('home') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('home') ? 'text-gray-900 border-b-2 border-[#C8A27A]' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Home
                        </a>
                        <a href="{{ route('menu') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('menu') ? 'text-gray-900 border-b-2 border-[#C8A27A]' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Menu
                        </a>
                        <a href="{{ route('about') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('about') ? 'text-gray-900 border-b-2 border-[#C8A27A]' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            About
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('contact') ? 'text-gray-900 border-b-2 border-[#C8A27A]' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Contact
                        </a>
                    </div>
                </div>
                
                <!-- Book a Table Button -->
                <div class="flex items-center">
                    <a href="{{ route('reservation') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#C8A27A] hover:bg-[#B89165] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8A27A]">
                        Book a Table
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Coffee House</h3>
                    <p class="text-gray-400 text-sm">
                        Experience the perfect brew, where every cup tells a story.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white text-sm">Home</a></li>
                        <li><a href="{{ route('menu') }}" class="text-gray-400 hover:text-white text-sm">Menu</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white text-sm">About</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white text-sm">Contact</a></li>
                    </ul>
                </div>

                <!-- Opening Hours -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Opening Hours</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-400 text-sm">Monday - Friday: 8AM - 10PM</li>
                        <li class="text-gray-400 text-sm">Saturday: 9AM - 11PM</li>
                        <li class="text-gray-400 text-sm">Sunday: 9AM - 9PM</li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Contact Info</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-400 text-sm">123 Coffee Street</li>
                        <li class="text-gray-400 text-sm">Jakarta, Indonesia</li>
                        <li class="text-gray-400 text-sm">Phone: (123) 456-7890</li>
                        <li class="text-gray-400 text-sm">Email: info@coffeehouse.com</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 border-t border-gray-800 pt-8">
                <p class="text-gray-400 text-sm text-center">
                    © {{ date('Y') }} Coffee House. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
