<x-admin-layout>
    <x-slot:header>
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Reservation Details
            </h2>
            <a href="{{ route('admin.reservations.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm flex items-center transition duration-150 ease-in-out">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Reservations
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if (session('success'))
                        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                            <p class="font-medium">Success!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Customer Information -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Customer Information
                            </h3>
                            <dl class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Name</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->customer_name }}</dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Email</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->customer_email ?? 'Not provided' }}</dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Phone</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->customer_phone ?? 'Not provided' }}</dd>
                                </div>
                                @if($reservation->user)
                                    <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                        <dt class="font-medium text-gray-600 dark:text-gray-400">Member Since</dt>
                                        <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->user->created_at->format('F j, Y') }}</dd>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <dt class="font-medium text-gray-600 dark:text-gray-400">Membership</dt>
                                        <dd>
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $reservation->user->membership_color }}">
                                                {{ ucfirst($reservation->user->membership_level) }}
                                            </span>
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        <!-- Reservation Details -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Reservation Details
                            </h3>
                            <dl class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Status</dt>
                                    <dd>
                                        <form action="{{ route('admin.reservations.update-status', $reservation) }}"
                                              method="POST"
                                              class="inline-flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status"
                                                onchange="this.form.submit()"
                                                class="text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 {{ $reservation->status_badge }}">
                                                <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="confirmed" {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                <option value="completed" {{ $reservation->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </form>
                                    </dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Date</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->formatted_date }}</dd>
                                </div>
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Time</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->formatted_time }}</dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Table</dt>
                                    <dd>
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">
                                            Table {{ $reservation->table->number }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Capacity</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->table->capacity }} persons</dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Number of Guests</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->guest_count }} persons</dd>
                                </div>
                                @if($reservation->notes)
                                    <div class="border-t dark:border-gray-600 pt-4">
                                        <dt class="font-medium text-gray-600 dark:text-gray-400 mb-2">Special Requests</dt>
                                        <dd class="text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-600 p-3 rounded-md">
                                            {{ $reservation->notes }}
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <!-- Audit Information -->
                    <div class="mt-8 bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Audit Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <dl class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Created At</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->created_at->format('F j, Y g:i A') }}</dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Created By</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->creator->name ?? 'System' }}</dd>
                                </div>
                            </dl>
                            <dl class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Last Updated</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->updated_at->format('F j, Y g:i A') }}</dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Updated By</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ $reservation->updater->name ?? 'System' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
