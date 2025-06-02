<x-app-layout>
    <div class="py-24">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-4">Make a Reservation</h2>

                    @if (session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <!-- Operating Hours Info -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="font-medium text-gray-900 mb-2">Operating Hours</h3>
                        <p class="text-sm text-gray-600">
                            Open daily from 10:00 AM to 10:00 PM<br>
                            Reservations can be made up to 3 months in advance
                        </p>
                    </div>

                    <form method="POST" action="{{ route('reservation.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date -->
                            <div>
                                <x-input-label for="date" :value="__('Date')" />
                                <x-text-input
                                    id="date"
                                    type="date"
                                    name="date"
                                    :value="old('date')"
                                    required
                                    class="block mt-1 w-full"
                                    min="{{ $minDate }}"
                                    max="{{ $maxDate }}"
                                />
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>

                            <!-- Time -->
                            <div>
                                <x-input-label for="time" :value="__('Time')" />
                                <x-text-input
                                    id="time"
                                    type="time"
                                    name="time"
                                    :value="old('time')"
                                    required
                                    class="block mt-1 w-full"
                                    min="10:00"
                                    max="22:00"
                                    step="1800"
                                />
                                <x-input-error :messages="$errors->get('time')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Available time slots between 10:00 AM and 10:00 PM</p>
                            </div>
                        </div>

                        <!-- Number of Guests -->
                        <div>
                            <x-input-label for="guests" :value="__('Number of Guests')" />
                            <x-text-input
                                id="guests"
                                type="number"
                                name="guests"
                                :value="old('guests')"
                                required
                                min="1"
                                max="20"
                                class="block mt-1 w-full"
                            />
                            <x-input-error :messages="$errors->get('guests')" class="mt-2" />
                            <p class="mt-1 text-sm text-gray-500">Maximum 20 guests per reservation</p>
                        </div>

                        <!-- Occasion -->
                        <div>
                            <x-input-label for="occasion" :value="__('Occasion (Optional)')" />
                            <select id="occasion" name="occasion" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Select Occasion</option>
                                @foreach($occasions as $occasion)
                                    <option value="{{ $occasion }}" {{ old('occasion') == $occasion ? 'selected' : '' }}>
                                        {{ $occasion }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('occasion')" class="mt-2" />
                        </div>

                        <!-- Special Requests -->
                        <div>
                            <x-input-label for="special_requests" :value="__('Special Requests (Optional)')" />
                            <textarea
                                id="special_requests"
                                name="special_requests"
                                rows="3"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                placeholder="Any allergies, dietary restrictions, or special occasions we should know about?"
                            >{{ old('special_requests') }}</textarea>
                            <x-input-error :messages="$errors->get('special_requests')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Make Reservation') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
