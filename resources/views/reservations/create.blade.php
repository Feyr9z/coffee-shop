<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-2xl font-bold mb-6">Book a Table</h2>

                    @if($tables->isEmpty())
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
                            <strong class="font-bold">No tables available for selected time.</strong>
                            @if($nextAvailable)
                                <p class="mt-2">Next available slot: {{ $nextAvailable['formatted'] }}</p>
                            @endif
                        </div>
                    @endif

                    <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Customer Details -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Name</label>
                                    <p class="mt-1">{{ auth()->user()->name }}</p>
                                </div>

                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Email</label>
                                    <p class="mt-1">{{ auth()->user()->email }}</p>
                                </div>

                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Membership Level</label>
                                    <p class="mt-1">{{ ucfirst(auth()->user()->membership_level) }}</p>
                                </div>
                            </div>

                            <!-- Reservation Details -->
                            <div class="space-y-4">
                                <div>
                                    <label for="date" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Date</label>
                                    <input type="date" name="date" id="date"
                                        min="{{ now()->toDateString() }}"
                                        value="{{ old('date', now()->toDateString()) }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                    @error('date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="time" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Time</label>
                                    <select name="time" id="time" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                        @foreach($timeSlots as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('time')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="guests" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Number of Guests</label>
                                    <input type="number" name="guests" id="guests"
                                        min="1" max="8"
                                        value="{{ old('guests', 2) }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                    @error('guests')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                @if($tables->isNotEmpty())
                                    <div>
                                        <label for="table_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Select Table</label>
                                        <select name="table_id" id="table_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                            @foreach($tables as $table)
                                                <option value="{{ $table->id }}">
                                                    Table {{ $table->number }} ({{ $table->capacity }} persons)
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('table_id')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif

                                <div>
                                    <label for="notes" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Special Requests</label>
                                    <textarea name="notes" id="notes" rows="3"
                                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @if($tables->isNotEmpty())
                            <div class="flex justify-end">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Book Table
                                </button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
