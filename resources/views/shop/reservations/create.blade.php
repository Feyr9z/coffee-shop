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

                    {{-- Debug information --}}
                    <div class="bg-gray-50 p-4 mb-4 rounded-lg">
                        <p class="text-sm text-gray-600">Debug:</p>
                        <ul class="list-disc pl-4 text-sm text-gray-600">
                            <li>Form action: {{ route('reservations.store') }}</li>
                            <li>Auth check: {{ auth()->check() ? 'Authenticated' : 'Not authenticated' }}</li>
                            <li>User: {{ auth()->user()->name ?? 'None' }}</li>
                        </ul>
                    </div>

                    <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
                        @csrf
                        {{-- Add AJAX debugging --}}
                        <div id="form-debug" class="hidden"></div>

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

                        <!-- Reservation Policy section -->
                        <div class="mt-8 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Reservation & Deposit Policy</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <p class="font-medium mb-2">A deposit is required to secure your reservation:</p>
                                        <ul class="list-disc pl-5 space-y-1">
                                            <li>Base deposit: IDR 50,000</li>
                                            <li>Additional charges may apply for peak times and large groups</li>
                                            <li>{{ ucfirst(auth()->user()->membership_level) }} members receive {{ match(auth()->user()->membership_level) {
                                                'bronze' => '5%',
                                                'silver' => '10%',
                                                'gold' => '15%',
                                                'platinum' => '20%',
                                                default => '0%'
                                            } }} discount on deposit</li>
                                            <li>Deposit is fully refundable if cancelled 24 hours before reservation</li>
                                            <li>Deposit will be deducted from your final bill</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($tables->isNotEmpty())
                            <div class="flex justify-end">
                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-md transition duration-150 ease-in-out flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Continue to Payment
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

                // Get server time from hidden input or API
                const now = new Date();
                const selectedDate = new Date(dateInput.value + 'T00:00:00');

                // Validate date is not in past
                if (selectedDate < new Date().setHours(0,0,0,0)) {
                    errors.push('Please select a date from today onwards');
                    isValid = false;
                }

                if (timeSelect.value) {
                    const [hours, minutes] = timeSelect.value.split(':').map(Number);
                    const selectedDateTime = new Date(selectedDate);
                    selectedDateTime.setHours(hours, minutes, 0, 0);

                    // Check business hours (10 AM - 10 PM)
                    if (hours < 10 || hours >= 22) {
                        errors.push('Please select a time between 10 AM and 10 PM');
                        isValid = false;
                    }

                    // Only apply 4-hour minimum for same-day reservations
                    if (isToday(selectedDate)) {
                        const nowPlus4Hours = new Date(now.getTime() + (4 * 60 * 60 * 1000));
                        if (selectedDateTime < nowPlus4Hours) {
                            errors.push('For same-day reservations, booking must be made at least 4 hours in advance');
                            isValid = false;
                        }
                    }
                }

                // Display errors
                const errorContainer = document.getElementById('form-errors') || createErrorContainer();
                if (errors.length > 0) {
                    errorContainer.innerHTML = `
                        <div class="flex items-center p-4 bg-red-50 border-l-4 border-red-400">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700">${errors.join('<br>')}</p>
                            </div>
                        </div>
                    `;
                    errorContainer.style.display = 'block';
                } else {
                    errorContainer.style.display = 'none';
                }

                return isValid;
            }

            function createErrorContainer() {
                const container = document.createElement('div');
                container.id = 'form-errors';
                container.className = 'mb-4';
                container.style.display = 'none';
                form.insertBefore(container, form.firstChild);
                return container;
            }

            function formatTime(date) {
                return date.toLocaleTimeString('en-US', {
                    hour12: true,
                    hour: 'numeric',
                    minute: '2-digit'
                });
            }

            function isToday(date) {
                const today = new Date();
                return date.getDate() === today.getDate() &&
                      date.getMonth() === today.getMonth() &&
                      date.getFullYear() === today.getFullYear();
            }

            // Add an event listener to refresh time slots when date changes
            dateInput.addEventListener('change', async function() {
                try {
                    // Store the currently selected time before updating
                    const currentSelectedTime = timeSelect.value;

                    // Show loading state and disable the select
                    timeSelect.disabled = true;
                    timeSelect.innerHTML = '<option value="">Loading time slots...</option>';

                    // Clear any existing error messages
                    const existingError = timeSelect.parentNode.querySelector('.text-red-600');
                    if (existingError) {
                        existingError.remove();
                    }

                    // Get the CSRF token from the meta tag
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    const response = await fetch(`/reservations/time-slots?date=${this.value}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    // Clear the select element
                    timeSelect.innerHTML = '';

                    // Handle no available slots
                    if (!data.slots || Object.keys(data.slots).length === 0) {
                        timeSelect.innerHTML = '<option value="">No available time slots</option>';
                        timeSelect.disabled = true;

                        if (isToday(new Date(this.value))) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'mt-2 text-sm text-red-600';
                            errorDiv.textContent = 'No more reservations available for today';
                            timeSelect.parentNode.appendChild(errorDiv);
                        }
                        return;
                    }

                    // Populate time slots
                    timeSelect.disabled = false;

                    // Add a default option
                    timeSelect.add(new Option('Select a time', '', true, false));

                    // Add time slots
                    Object.entries(data.slots).forEach(([value, label]) => {
                        const option = new Option(label, value, false, value === currentSelectedTime);
                        timeSelect.add(option);
                    });

                    // Try to restore the previous selection if it exists in new options
                    if (currentSelectedTime) {
                        const matchingOption = Array.from(timeSelect.options).find(opt => opt.value === currentSelectedTime);
                        if (matchingOption) {
                            timeSelect.value = currentSelectedTime;
                        } else {
                            timeSelect.selectedIndex = 0; // Select the default "Select a time" option
                        }
                    }

                    validateForm();
                } catch (error) {
                    console.error('Error fetching time slots:', error);

                    timeSelect.innerHTML = '<option value="">Error loading time slots</option>';
                    timeSelect.disabled = true;

                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'mt-2 text-sm text-red-600';
                    errorDiv.textContent = 'Failed to load time slots. Please try again or refresh the page.';
                    timeSelect.parentNode.appendChild(errorDiv);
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
