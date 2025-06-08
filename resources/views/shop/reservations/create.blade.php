<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Book a Table</h2>
                            <p class="text-gray-600 animate-fade-in-up">Reserve your perfect dining experience</p>
                        </div>
                        <a href="{{ route('reservations.index') }}"
                           class="inline-flex items-center px-4 py-2 border-2 border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Reservations
                        </a>
                    </div>

                    @if($tables->isEmpty())
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <p class="font-medium text-yellow-700">No tables available for selected time.</p>
                                    @if($nextAvailable)
                                        <p class="text-sm text-yellow-600 mt-1">Next available slot: {{ $nextAvailable['formatted'] }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Customer Details -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Your Details
                                </h3>

                                <div class="space-y-4">
                                    <div class="flex justify-between items-center">
                                        <dt class="font-medium text-gray-600 dark:text-gray-400">Name</dt>
                                        <dd class="text-gray-800 dark:text-gray-200">{{ auth()->user()->name }}</dd>
                                    </div>

                                    <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
                                        <dt class="font-medium text-gray-600 dark:text-gray-400">Email</dt>
                                        <dd class="text-gray-800 dark:text-gray-200">{{ auth()->user()->email }}</dd>
                                    </div>

                                    <div class="flex justify-between items-center border-t dark:border-gray-600 pt-4">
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
                                </div>
                            </div>

                            <!-- Reservation Details -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Reservation Details
                                </h3>

                                <div class="space-y-4">
                                      <div class="space-y-4">
                                        <div>
                                            <label for="date" class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Date</label>
                                            <input type="date" name="date" id="date"
                                                min="{{ now()->toDateString() }}"
                                                value="{{ old('date', now()->toDateString()) }}"
                                                class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                            @error('date')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="time" class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Time</label>
                                            <select name="time" id="time"
                                                class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                                @foreach($timeSlots as $value => $label)
                                                    <option value="{{ $value }}" {{ old('time') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('time')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    @if($tables->isNotEmpty())
                                        <div>
                                            <label for="table_id" class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Select Table</label>
                                            <select name="table_id" id="table_id"
                                                class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                                @foreach($tables as $table)
                                                    <option value="{{ $table->id }}"
                                                        data-capacity="{{ $table->capacity }}"
                                                        {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                                        Table {{ $table->number }} ({{ $table->capacity }} persons)
                                                        @if($table->description)
                                                            - {{ $table->description }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('table_id')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="guests" class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Number of Guests</label>
                                            <div class="flex items-center space-x-2">
                                                <input type="number" name="guests" id="guests"
                                                    min="1"
                                                    value="{{ old('guests', 2) }}"
                                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                                <span class="text-sm text-gray-500 dark:text-gray-400">(Max: <span id="max-guests-display">-</span>)</span>
                                            </div>
                                            @error('guests')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @endif

                                    <div>
                                        <label for="notes" class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Special Requests</label>
                                        <textarea name="notes" id="notes" rows="3"
                                            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                            placeholder="Any special requests or preferences?">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reservation Policy section remains the same -->

                        @if($tables->isNotEmpty())
                            <div class="flex justify-end">
                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-md transition duration-150 ease-in-out flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Confirm Reservation
                                </button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const form = document.querySelector('form');
            const tableSelect = document.getElementById('table_id');
            const guestsInput = document.getElementById('guests');
            const maxGuestsDisplay = document.getElementById('max-guests-display');
            const dateInput = document.getElementById('date');
            const timeSelect = document.getElementById('time');
            const submitButton = form.querySelector('button[type="submit"]');

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            dateInput.min = today;
            if (!dateInput.value) {
                dateInput.value = today;
            }

            // Update max guests based on selected table
            function updateMaxGuests() {
                const selectedOption = tableSelect.options[tableSelect.selectedIndex];
                const capacity = selectedOption.getAttribute('data-capacity');

                // Update input attributes
                guestsInput.max = capacity;
                guestsInput.setAttribute('max', capacity);

                // Update display text
                maxGuestsDisplay.textContent = capacity;

                // If current value exceeds capacity, adjust it
                if (parseInt(guestsInput.value) > parseInt(capacity)) {
                    guestsInput.value = capacity;
                }
            }

            function parseTime(timeString) {
                const [hours, minutes] = timeString.split(':').map(Number);
                return { hours, minutes };
            }
            // Form validation
            function validateForm() {
                let isValid = true;
                const errors = [];

                // Validate date
                const selectedDate = new Date(dateInput.value + 'T00:00:00');
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());

                if (selectedDate < today) {
                    errors.push('Please select a date from today onwards');
                    isValid = false;
                }

                // Validate time only for today's date
                if (selectedDate.getTime() === today.getTime()) {
                    const { hours, minutes } = parseTime(timeSelect.value);
                    const selectedTime = new Date(now);
                    selectedTime.setHours(hours, minutes, 0, 0);

                    const minBookingTime = new Date(now);
                    minBookingTime.setHours(now.getHours() + 4);

                    if (selectedTime < minBookingTime) {
                        errors.push('For today\'s reservations, please select a time at least 4 hours from now');
                        isValid = false;
                    }
                }

                // Check if time is within operating hours (10 AM - 10 PM)
                const { hours } = parseTime(timeSelect.value);
                if (hours < 10 || hours >= 22) {
                    errors.push('Please select a time between 10 AM and 10 PM');
                    isValid = false;
                }

                // Rest of your validation code...

                // Display errors
                const errorContainer = document.getElementById('form-errors');
                if (!errorContainer) {
                    // Create error container if it doesn't exist
                    const container = document.createElement('div');
                    container.id = 'form-errors';
                    container.className = 'bg-red-50 border-l-4 border-red-400 p-4 mb-6';
                    container.style.display = 'none';
                    form.insertBefore(container, form.firstChild);
                }

                if (errors.length > 0) {
                    errorContainer.innerHTML = `
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700">
                                    ${errors.join('<br>')}
                                </p>
                            </div>
                        </div>
                    `;
                    errorContainer.style.display = 'block';
                } else if (errorContainer) {
                    errorContainer.style.display = 'none';
                }

                return isValid;
            }

            // Add an event listener to refresh time slots when date changes
            dateInput.addEventListener('change', async function() {
                try {
                    const response = await fetch(`/reservations/time-slots?date=${this.value}`);
                    const data = await response.json();
                    const slots = data.slots;

                    timeSelect.innerHTML = '';

                    if (Object.keys(slots).length === 0) {
                        timeSelect.innerHTML = '<option value="">No available time slots</option>';
                        timeSelect.disabled = true;
                    } else {
                        timeSelect.disabled = false;
                        Object.entries(slots).forEach(([value, label]) => {
                            const option = new Option(label, value);
                            timeSelect.add(option);
                        });
                    }

                    // Debug info
                    console.log('Server time:', data.debug);

                    validateForm();
                } catch (error) {
                    console.error('Error fetching time slots:', error);
                }
            });

            // Prevent form submission if validation fails
            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                    return;
                }

                // Disable submit button to prevent double submission
                submitButton.disabled = true;
                submitButton.innerHTML = `
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing...
                `;
            });

            // Event listeners
            tableSelect.addEventListener('change', updateMaxGuests);
            dateInput.addEventListener('change', validateForm);
            timeSelect.addEventListener('change', validateForm);
            guestsInput.addEventListener('input', validateForm);

            // Initial validation
            updateMaxGuests();
            validateForm();

            // Re-enable submit button if form submission fails
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = `
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Confirm Reservation
                    `;
                }
            });
        });
    </script>
    @endpush
</x-guest-layout>
