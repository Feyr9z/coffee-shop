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
                        <a href="{{ route('menu.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('menu') ? 'text-gray-900 border-b-2 border-[#C8A27A]' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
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
                <!-- Di bagian navigation, tambahkan sebelum Book a Table Button -->
                <div class="flex items-center gap-4">
                    @auth
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-gray-600 hover:text-gray-900">
                                <span class="mr-2">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown menu -->
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                <a href="{{ route('reservations.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Reservations</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Login</a>
                        <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900">Register</a>
                    @endauth

                    <!-- Book a Table Button -->
                    @auth
                        <a href="{{ route('reservations.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#C8A27A] hover:bg-[#B89165]">
                            Book a Table
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#C8A27A] hover:bg-[#B89165]">
                            Book a Table
                        </a>
                    @endauth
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
                        <li><a href="{{ route('menu.index') }}" class="text-gray-400 hover:text-white text-sm">Menu</a></li>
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
