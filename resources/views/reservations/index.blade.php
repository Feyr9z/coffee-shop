<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">
                                {{ auth()->user()->role === 'admin' ? 'All Reservations' : 'My Reservations' }}
                            </h2>
                            <p class="text-gray-600 animate-fade-in-up">Manage your table reservations</p>
                        </div>
                        <a href="{{ route('reservations.create') }}"
                           class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-coffee-600 hover:bg-coffee-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-all duration-200 hover:scale-105">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Book Table
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto animate-fade-in" style="animation-delay: 200ms">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left">
                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Date & Time</span>
                                    </th>
                                    @if(auth()->user()->role === 'admin')
                                        <th class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Customer</span>
                                        </th>
                                    @endif
                                    <th class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left">
                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Table</span>
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left">
                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Guests</span>
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left">
                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</span>
                                    </th>
                                    <th class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-right">
                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($reservations as $index => $reservation)
                                    <tr class="hover:bg-gray-50/50 transition-colors duration-200 animate-fade-in"
                                        style="animation-delay: {{ ($index + 3) * 100 }}ms">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-gray-300">{{ $reservation->formatted_date }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $reservation->formatted_time }}</div>
                                        </td>
                                        @if(auth()->user()->role === 'admin')
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900 dark:text-gray-300">{{ $reservation->user->name }}</div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $reservation->user->email }}</div>
                                            </td>
                                        @endif
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-gray-300">Table {{ $reservation->table->number }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $reservation->table->capacity }} persons</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-gray-300">{{ $reservation->guest_count }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $reservation->status_badge }}">
                                                {{ ucfirst($reservation->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('reservations.show', $reservation) }}"
                                               class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                                View
                                            </a>
                                            @if($reservation->status === 'pending' || $reservation->status === 'confirmed')
                                                @if($reservation->canBeCancelled())
                                                    <form action="{{ route('reservations.cancel', $reservation) }}"
                                                          method="POST"
                                                          class="inline-block ml-2"
                                                          onsubmit="return confirm('Are you sure you want to cancel this reservation?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? '6' : '5' }}" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                <span class="block text-sm text-gray-500 dark:text-gray-400">
                                                    No reservations found.
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $reservations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
