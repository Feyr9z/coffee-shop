<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased">
    <div class="bg-white">
        <!-- Header -->
        <header class="relative bg-white">
            <nav aria-label="Top" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="border-b border-gray-200">
                    <div class="flex h-16 items-center justify-between">
                        <!-- Logo -->
                        <div class="flex lg:ml-0">
                            <a href="{{ route('home') }}">
                                <span class="sr-only">Coffee Shop</span>
                                <img class="h-8 w-auto" src="{{ asset('images/logo.png') }}" alt="">
                            </a>
                        </div>

                        <!-- Navigation -->
                        <div class="hidden lg:ml-8 lg:block lg:self-stretch">
                            <div class="flex h-full space-x-8">
                                <a href="{{ route('menu.index') }}" class="flex items-center text-sm font-medium text-gray-700 hover:text-coffee-600">Menu</a>

                                @auth
                                    <a href="{{ route('shop.bookings.index') }}" class="flex items-center text-sm font-medium text-gray-700 hover:text-coffee-600">Bookings</a>
                                    <a href="{{ route('shop.orders.index') }}" class="flex items-center text-sm font-medium text-gray-700 hover:text-coffee-600">Orders</a>
                                @endauth
                            </div>
                        </div>

                        <div class="flex items-center">
                            @auth
                                <!-- Cart -->
                                <div class="ml-4 flow-root lg:ml-6">
                                    <a href="{{ route('shop.cart.index') }}" class="group -m-2 flex items-center p-2">
                                        <svg class="h-6 w-6 flex-shrink-0 text-gray-400 group-hover:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                        </svg>
                                        <span class="ml-2 text-sm font-medium text-gray-700 group-hover:text-gray-800">{{ count(session('cart', [])) }}</span>
                                        <span class="sr-only">items in cart, view bag</span>
                                    </a>
                                </div>

                                <!-- Profile dropdown -->
                                <div x-data="{ open: false }" class="relative ml-3">
                                    <div>
                                        <button @click="open = !open" type="button" class="flex items-center gap-x-1 text-sm font-medium text-gray-700 hover:text-gray-800" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                            {{ Auth::user()->name }}
                                        </button>
                                    </div>

                                    <div x-show="open" @click.away="open = false" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Profile</a>

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Logout</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-end lg:space-x-6">
                                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-800">Sign in</a>
                                    <span class="h-6 w-px bg-gray-200" aria-hidden="true"></span>
                                    <a href="{{ route('register') }}" class="text-sm font-medium text-gray-700 hover:text-gray-800">Create account</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-12 md:flex md:items-center md:justify-between lg:px-8">
                <div class="flex justify-center space-x-6 md:order-2">
                    <!-- Social Links -->
                </div>
                <div class="mt-8 md:order-1 md:mt-0">
                    <p class="text-center text-xs leading-5 text-gray-500">&copy; {{ date('Y') }} Coffee Shop. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
