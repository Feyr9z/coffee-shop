<x-guest-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">{{ auth()->user()->role === 'admin' ? 'All Reservations' : 'My Reservations' }}</h2>
                        <a href="{{ route('reservations.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Book Table
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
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
                            <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($reservations as $reservation)
                                    <tr>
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
                                        <td colspan="{{ auth()->user()->role === 'admin' ? '6' : '5' }}" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No reservations found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $reservations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
