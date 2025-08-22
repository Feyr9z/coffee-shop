<!-- Navigation Bar -->
<nav x-data="{ open: false }" class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <x-application-logo class="block h-8 w-auto fill-current text-coffee-600 dark:text-coffee-400" />
                        <span class="font-semibold text-xl text-coffee-800 dark:text-coffee-200">Kopi Tuan Haji</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @foreach([
                        ['route' => 'home', 'label' => 'Home'],
                        ['route' => 'menu.index', 'label' => 'Menu'],
                        ['route' => 'about', 'label' => 'About'],
                        ['route' => 'gallery', 'label' => 'Gallery'],
                        ['route' => 'contact', 'label' => 'Contact'],
                        ...Auth::check() ? [
                            ['route' => 'reservations.index', 'label' => 'Reservations'],
                            ['route' => 'orders.index', 'label' => 'Orders']
                        ] : []
                    ] as $link)
                        <x-nav-link :href="route($link['route'])"
                            :active="request()->routeIs($link['route'])"
                            class="inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                   {{ request()->routeIs($link['route'])
                                        ? 'text-coffee-600 dark:text-coffee-400 border-b-2 border-coffee-600 dark:border-coffee-400'
                                        : 'text-gray-500 dark:text-gray-400 hover:text-coffee-600 dark:hover:text-coffee-400' }}">
                            {{ __($link['label']) }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <!-- Right Side Navigation with increased spacing -->
            <div class="hidden sm:flex sm:items-center sm:ml-10 space-x-4">
                @auth
                    <div class="flex items-center space-x-4">
                        <!-- Cart Icon with smaller badge -->
                        <a href="{{ route('cart.index') }}" class="relative group">
                            <div class="p-2 rounded-full hover:bg-coffee-50 dark:hover:bg-coffee-900/50 transition-all duration-200">
                                <svg class="w-6 h-6 text-coffee-600 dark:text-coffee-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                @if(auth()->user()->cartItems()->count() > 0)
                                    <span class="absolute -top-1 -right-1 flex items-center justify-center w-4 h-4 text-xs
                                               text-white bg-red-500 rounded-full font-medium">
                                        {{ auth()->user()->cartItems()->count() }}
                                    </span>
                                @endif
                            </div>
                        </a>

                        <!-- Book Table Button -->
                        <a href="{{ route('reservations.create') }}"
                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-coffee-600
                                  rounded-md shadow-sm hover:bg-coffee-700 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Book Table
                        </a>

                        <!-- User Menu -->
                        <div class="relative ml-3">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center transition duration-150 ease-in-out
                                                group hover:bg-coffee-50 dark:hover:bg-coffee-900/50 rounded-full p-1">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ Storage::url(Auth::user()->avatar) }}"
                                                alt="{{ Auth::user()->name }}"
                                                class="h-8 w-8 rounded-full object-cover">
                                        @else
                                            <div class="h-8 w-8 rounded-full bg-coffee-100 dark:bg-coffee-800 flex items-center justify-center">
                                                <span class="text-sm font-medium text-coffee-600 dark:text-coffee-400">
                                                    {{ substr(Auth::user()->name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="bg-white dark:bg-gray-800 rounded-md shadow-lg py-1">
                                        @if(Auth::user()->isAdmin())
                                            <x-dropdown-link :href="route('admin.dashboard')"
                                                class="px-4 py-2 text-sm text-coffee-600 dark:text-coffee-400
                                                       hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                                                {{ __('Admin Dashboard') }}
                                            </x-dropdown-link>
                                        @endif

                                        <x-dropdown-link :href="route('profile.edit')"
                                            class="px-4 py-2 text-sm text-coffee-600 dark:text-coffee-400
                                                   hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                                            {{ __('Profile') }}
                                        </x-dropdown-link>

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="px-4 py-2 text-sm text-red-600 dark:text-red-400
                                                       hover:bg-red-50 dark:hover:bg-red-900/50">
                                                {{ __('Log Out') }}
                                            </x-dropdown-link>
                                        </form>
                                    </div>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-coffee-600 dark:text-coffee-400
                                  hover:text-coffee-800 dark:hover:text-coffee-200">
                            Log in
                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-white
                                  bg-coffee-600 rounded-md shadow-sm hover:bg-coffee-700
                                  transition-colors duration-200">
                            Register
                        </a>

                        <!-- Book Table Button for guests -->
                        <button onclick="showLoginModal()"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-coffee-600
                                       bg-coffee-50 border border-coffee-200 rounded-md shadow-sm
                                       hover:bg-coffee-100 dark:bg-coffee-900/50 dark:border-coffee-700
                                       dark:text-coffee-400 dark:hover:bg-coffee-800/50
                                       transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Book Table
                        </button>
                    </div>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button type="button" @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400
                               hover:text-coffee-600 hover:bg-coffee-50 focus:outline-none
                               focus:bg-coffee-50 focus:text-coffee-600 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach([
                ['route' => 'home', 'label' => 'Home'],
                ['route' => 'menu.index', 'label' => 'Menu'],
                ['route' => 'about', 'label' => 'About'],
                ['route' => 'gallery', 'label' => 'Gallery'],
                ['route' => 'contact', 'label' => 'Contact']
            ] as $link)
                <x-responsive-nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'])"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium
                        {{ request()->routeIs($link['route'])
                            ? 'border-coffee-400 text-coffee-700 bg-coffee-50 dark:bg-coffee-900/50 dark:text-coffee-300'
                            : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    {{ __($link['label']) }}
                </x-responsive-nav-link>
            @endforeach

            <!-- Mobile Authentication Links -->
            @auth
                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center px-4">
                        <div class="flex-shrink-0">
                            @if(Auth::user()->avatar)
                                <img src="{{ Storage::url(Auth::user()->avatar) }}"
                                    alt="{{ Auth::user()->name }}"
                                    class="h-8 w-8 rounded-full object-cover">
                            @else
                                <div class="h-8 w-8 rounded-full bg-coffee-100 dark:bg-coffee-800 flex items-center justify-center">
                                    <span class="text-sm font-medium text-coffee-600 dark:text-coffee-400">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="ml-3">
                            <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        @if(Auth::user()->isAdmin())
                            <x-responsive-nav-link :href="route('admin.dashboard')"
                                class="block px-4 py-2 text-base font-medium text-coffee-600 dark:text-coffee-400
                                       hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                                {{ __('Admin Dashboard') }}
                            </x-responsive-nav-link>
                        @endif

                        <x-responsive-nav-link :href="route('profile.edit')"
                            class="block px-4 py-2 text-base font-medium text-coffee-600 dark:text-coffee-400
                                   hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                            {{ __('Profile') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('cart.index')"
                            class="block px-4 py-2 text-base font-medium text-coffee-600 dark:text-coffee-400
                                   hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                            {{ __('Cart') }}
                            @if(auth()->user()->cartItems()->count() > 0)
                                <span class="ml-2 text-xs bg-red-500 text-white px-2 py-1 rounded-full">
                                    {{ auth()->user()->cartItems()->count() }}
                                </span>
                            @endif
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('reservations.create')"
                            class="block px-4 py-2 text-base font-medium text-coffee-600 dark:text-coffee-400
                                   hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                            {{ __('Book Table') }}
                        </x-responsive-nav-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}" class="space-y-1">
                            @csrf
                            <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="block px-4 py-2 text-base font-medium text-red-600 dark:text-red-400
                                       hover:bg-red-50 dark:hover:bg-red-900/50">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </div>
                </div>
            @else
                <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-700">
                    <div class="space-y-1">
                        <x-responsive-nav-link :href="route('login')"
                            class="block px-4 py-2 text-base font-medium text-coffee-600 dark:text-coffee-400
                                   hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                            {{ __('Login') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('register')"
                            class="block px-4 py-2 text-base font-medium text-coffee-600 dark:text-coffee-400
                                   hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                            {{ __('Register') }}
                        </x-responsive-nav-link>

                        <button onclick="showLoginModal()"
                            class="w-full text-left px-4 py-2 text-base font-medium text-coffee-600
                                   dark:text-coffee-400 hover:bg-coffee-50 dark:hover:bg-coffee-900/50">
                            {{ __('Book Table') }}
                        </button>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>

<!-- Login Modal -->
<div id="loginModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm transition-opacity"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div id="modalContent"
             class="relative bg-white dark:bg-gray-800 rounded-xl max-w-md w-full p-6 shadow-xl
                    transform transition-all duration-300 scale-95 opacity-0">
            <div class="absolute top-4 right-4">
                <button onclick="hideLoginModal()"
                        class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full
                           bg-coffee-100 dark:bg-coffee-900 mb-4">
                    <svg class="h-6 w-6 text-coffee-600 dark:text-coffee-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Login Required</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">
                    Please login to your account to make a reservation
                </p>
                <div class="flex flex-col space-y-3">
                    <a href="{{ route('login') }}"
                       class="w-full inline-flex justify-center items-center px-4 py-2 bg-coffee-600
                              text-white text-sm font-medium rounded-md hover:bg-coffee-700
                              transition-colors duration-200">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="w-full inline-flex justify-center items-center px-4 py-2 bg-gray-100
                              dark:bg-gray-700 text-coffee-800 dark:text-coffee-200 text-sm
                              font-medium rounded-md hover:bg-gray-200 dark:hover:bg-gray-600
                              transition-colors duration-200">
                        Register
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showLoginModal() {
        const modal = document.getElementById('loginModal');
        const modalContent = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Add animation
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function hideLoginModal() {
        const modal = document.getElementById('loginModal');
        const modalContent = document.getElementById('modalContent');

        // Reverse animation
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 200);
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            hideLoginModal();
        }
    });

    // Close modal when clicking outside
    document.getElementById('loginModal').addEventListener('click', function(event) {
        if (event.target === this) {
            hideLoginModal();
        }
    });
</script>
