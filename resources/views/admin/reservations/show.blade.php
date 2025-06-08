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

                    @if($reservation->cancelled_by_customer)
                    <div class="mb-4 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    This reservation was cancelled by the customer. Status cannot be changed back to pending or confirmed.
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($reservation->status === 'completed')
                    <div class="mb-4 bg-blue-50 border-l-4 border-blue-400 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    This reservation has been completed and cannot be modified.
                                </p>
                            </div>
                        </div>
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
                                              id="statusForm"
                                              class="inline-flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="confirmed" value="0" id="confirmInput">
                                            <select name="status"
                                                  {{ $reservation->status === 'completed' ? 'disabled' : '' }}
                                                  onchange="handleStatusChange(this)"
                                                  class="text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 {{ $reservation->status_badge }}">

                                                  <option value="pending"
                                                      {{ $reservation->status === 'pending' ? 'selected' : '' }}
                                                      {{ $reservation->cancelled_by_customer || $reservation->status === 'completed' ? 'disabled' : '' }}>
                                                      Pending
                                                  </option>

                                                  <option value="confirmed"
                                                      {{ $reservation->status === 'confirmed' ? 'selected' : '' }}
                                                      {{ $reservation->cancelled_by_customer || $reservation->status === 'completed' ? 'disabled' : '' }}>
                                                      Confirmed
                                                  </option>

                                                  <option value="cancelled"
                                                      {{ $reservation->status === 'cancelled' ? 'selected' : '' }}
                                                      {{ $reservation->status === 'completed' ? 'disabled' : '' }}>
                                                      Cancelled
                                                  </option>

                                                  <option value="completed"
                                                      {{ $reservation->status === 'completed' ? 'selected' : '' }}>
                                                      Completed
                                                  </option>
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
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.querySelector('select[name="status"]');
            const form = document.getElementById('statusForm');
            const confirmInput = document.getElementById('confirmInput');
            const currentStatus = '{{ $reservation->status }}';

            // Function to handle status changes
            window.handleStatusChange = function(select) {
                const newStatus = select.value;

                // Prevent changes if status is completed
                if (currentStatus === 'completed') {
                    alert('Cannot modify a completed reservation.');
                    select.value = currentStatus;
                    return false;
                }

                // If changing to completed status, show confirmation
                if (newStatus === 'completed' && currentStatus !== 'completed') {
                    const confirmed = confirm(
                        'Are you sure you want to mark this reservation as completed?\n' +
                        'This action cannot be undone and the reservation cannot be modified after completion.'
                    );

                    if (confirmed) {
                        confirmInput.value = "1";
                        form.submit();
                    } else {
                        select.value = currentStatus;
                        return false;
                    }
                } else {
                    form.submit();
                }
            };

            // Handle cancelled by customer restrictions
            @if($reservation->cancelled_by_customer)
                Array.from(statusSelect.options).forEach(option => {
                    if(['pending', 'confirmed'].includes(option.value)) {
                        option.disabled = true;
                    }
                });

                statusSelect.addEventListener('change', function(e) {
                    if(['pending', 'confirmed'].includes(this.value)) {
                        e.preventDefault();
                        alert('Cannot change status to pending or confirmed for a reservation cancelled by customer.');
                        this.value = 'cancelled';
                    }
                });
            @endif

            // Disable all options if status is completed
            @if($reservation->status === 'completed')
                Array.from(statusSelect.options).forEach(option => {
                    option.disabled = true;
                });
            @endif
        });
    </script>
    @endpush
</x-admin-layout>
