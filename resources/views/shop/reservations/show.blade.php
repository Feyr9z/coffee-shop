<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <!-- Header with Back Button -->
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Reservation Details</h2>
                            <p class="text-gray-600 animate-fade-in-up">View and manage your reservation</p>
                        </div>
                        <a href="{{ route('reservations.index') }}"
                           class="inline-flex items-center px-4 py-2 border-2 border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-coffee-500 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Reservations
                        </a>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                            <p class="font-medium">Success!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                            <p class="font-medium">Error!</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Reservation Information Card -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Reservation Information
                            </h3>
                            <dl class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Status</dt>
                                    <dd>
                                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $reservation->status_badge }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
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
                                    <dd class="text-gray-800 dark:text-gray-200">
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

                        <!-- Debug Info -->
                        <!-- @php
                            $now = Carbon\Carbon::now();
                            $reservationDateTime = Carbon\Carbon::parse($reservation->date->format('Y-m-d') . ' ' . $reservation->time->format('H:i:s'));
                            $hoursUntil = $now->floatDiffInHours($reservationDateTime, false);
                            $pointDeduction = auth()->user()->membership_level === 'gold' ? '50' : '25';
                            $withinPenaltyPeriod = $hoursUntil < 24;
                            $canBeCancelled = $hoursUntil > 2;
                        @endphp

                        <div class="bg-gray-100 p-4 mb-4 rounded">
                            <h4 class="font-semibold">Debug Info:</h4>
                            <ul class="text-sm">
                                <li>Current Time: {{ $now->format('Y-m-d H:i:s') }}</li>
                                <li>Input Reservation Date: {{ $reservation->date->format('Y-m-d') }}</li>
                                <li>Input Reservation Time: {{ $reservation->time->format('H:i:s') }}</li>
                                <li>Parsed Reservation DateTime: {{ $reservationDateTime->format('Y-m-d H:i:s') }}</li>
                                <li>Hours Until Reservation: {{ number_format($hoursUntil, 2) }}</li>
                                <li>Can Be Cancelled: {{ $canBeCancelled ? 'Yes' : 'No' }}</li>
                                <li>Within Penalty Period: {{ $withinPenaltyPeriod ? 'Yes' : 'No' }}</li>
                                <li>Status: {{ $reservation->status }}</li>
                                <li>User ID Match: {{ auth()->id() === $reservation->user_id ? 'Yes' : 'No' }}</li>
                            </ul>
                        </div> -->

                        <!-- Points & Benefits Card -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Points & Benefits
                            </h3>
                            <dl class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Membership Level</dt>
                                    <dd>
                                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ auth()->user()->membership_color }}">
                                            {{ ucfirst(auth()->user()->membership_level) }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Current Points</dt>
                                    <dd class="text-gray-800 dark:text-gray-200">{{ auth()->user()->points }} pts</dd>
                                </div>
                                <div class="flex justify-between items-center">
                                    <dt class="font-medium text-gray-600 dark:text-gray-400">Points from this reservation</dt>
                                    <dd class="text-green-600 dark:text-green-400">
                                        +{{ auth()->user()->membership_level === 'gold' ? '100' : '50' }} pts
                                        <span class="text-sm text-gray-500 dark:text-gray-400">(on completion)</span>
                                    </dd>
                                </div>

                                @can('cancel', $reservation)
                                    @php
                                        $reservationDateTime = \Carbon\Carbon::parse($reservation->date)->setTimeFromTimeString($reservation->time);
                                        $pointDeduction = auth()->user()->membership_level === 'gold' ? '50' : '25';
                                        $withinPenaltyPeriod = $reservationDateTime->diffInHours(now()) < 24;
                                    @endphp

                                    <div class="border-t dark:border-gray-600 pt-4">
                                        <form action="{{ route('reservations.cancel', $reservation) }}"
                                            method="POST"
                                            class="mt-2"
                                            onsubmit="return confirm('Are you sure you want to cancel this reservation?\n\n{{ $withinPenaltyPeriod ? "Warning: This will deduct {$pointDeduction} points from your account." : "Your reservation will be cancelled." }}')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-md transition duration-150 ease-in-out flex items-center justify-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Cancel Reservation
                                            </button>
                                        </form>

                                        @if($withinPenaltyPeriod)
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 text-center">
                                                Note: Cancelling now will deduct {{ $pointDeduction }} points
                                            </p>
                                        @endif
                                    </div>
                                @endcan
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
