<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <!-- Header -->
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Reservation Deposit</h2>
                        <p class="text-gray-600">Complete your table reservation by paying the deposit</p>
                    </div>

                    <!-- Reservation Details -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Reservation Summary</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Date</p>
                                <p class="font-medium">{{ $reservation->formatted_date }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Time</p>
                                <p class="font-medium">{{ $reservation->formatted_time }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Table</p>
                                <p class="font-medium">Table {{ $reservation->table->number }} ({{ $reservation->guest_count }} guests)</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $reservation->status_badge }}">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Deposit Breakdown -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Deposit Details</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Base Deposit Amount</span>
                                <span class="font-medium">IDR {{ number_format($depositDetails['base_amount'], 0, ',', '.') }}</span>
                            </div>

                            @foreach($depositDetails['adjustments'] as $adjustment)
                                <div class="flex justify-between items-center {{ $adjustment['amount'] < 0 ? 'text-green-600' : 'text-gray-600' }}">
                                    <span>{{ $adjustment['reason'] }}</span>
                                    <span class="font-medium">{{ $adjustment['amount'] < 0 ? '-' : '+' }} IDR {{ number_format(abs($adjustment['amount']), 0, ',', '.') }}</span>
                                </div>
                            @endforeach

                            <div class="border-t border-gray-200 pt-3 mt-3">
                                <div class="flex justify-between items-center text-lg font-semibold">
                                    <span>Final Deposit Amount</span>
                                    <span>IDR {{ number_format($depositDetails['final_amount'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deposit Policy -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-8 rounded-lg">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Deposit Policy</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li>Full deposit amount will be deducted from your final bill</li>
                                        <li>100% refundable if cancelled before {{ $depositDetails['refundable_until']->format('l, F j, Y g:i A') }}</li>
                                        <li>Non-refundable for late cancellations or no-shows</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Button -->
                    <div class="flex justify-end">
                        <button type="button" id="pay-button"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-md transition duration-150 ease-in-out flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            Pay Deposit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Include Midtrans SDK -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script type="text/javascript">
        // Debug information
        console.log('Payment initialization started');
        console.log('Client Key:', '{{ config('midtrans.client_key') }}');
        console.log('Snap Token:', '{{ $snapToken }}');

        const payButton = document.getElementById('pay-button');
        let isProcessing = false;

        function showLoading() {
            payButton.disabled = true;
            payButton.innerHTML = `
                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing Payment...
            `;
        }

        function hideLoading() {
            payButton.disabled = false;
            payButton.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                </svg>
                Pay Deposit
            `;
        }

        // Initialize payment when button is clicked
        payButton.onclick = function() {
            if (isProcessing) return;
            isProcessing = true;
            showLoading();

            console.log('Payment button clicked, initializing Snap...');

            // Check if snap is loaded
            if (typeof window.snap === 'undefined') {
                console.error('Snap is not loaded!');
                alert('Payment system is not ready. Please refresh the page and try again.');
                hideLoading();
                isProcessing = false;
                return;
            }

            try {
                window.snap.pay('{{ $snapToken }}', {
                    onSuccess: function(result) {
                        console.log('Payment success:', result);
                        window.location.href = '{{ route('reservation.payment.finish') }}?order_id=' + result.order_id + '&transaction_status=' + result.transaction_status;
                    },
                    onPending: function(result) {
                        console.log('Payment pending:', result);
                        window.location.href = '{{ route('reservation.payment.finish') }}?order_id=' + result.order_id + '&transaction_status=' + result.transaction_status;
                    },
                    onError: function(result) {
                        console.error('Payment error:', result);
                        window.location.href = '{{ route('reservation.payment.finish') }}?order_id=' + result.order_id + '&transaction_status=error';
                    },
                    onClose: function() {
                        console.log('Payment widget closed');
                        hideLoading();
                        isProcessing = false;
                    }
                });
            } catch (error) {
                console.error('Error initializing payment:', error);
                alert('Failed to initialize payment. Please try again.');
                hideLoading();
                isProcessing = false;
            }
        };

        // Check if Snap is loaded
        let snapCheckAttempts = 0;
        const maxSnapCheckAttempts = 20;

        function checkSnapLoaded() {
            if (typeof window.snap !== 'undefined') {
                console.log('Snap is loaded and ready');
                return;
            }

            snapCheckAttempts++;
            if (snapCheckAttempts >= maxSnapCheckAttempts) {
                console.error('Failed to load Snap after multiple attempts');
                alert('Payment system failed to load. Please refresh the page.');
                return;
            }

            setTimeout(checkSnapLoaded, 500);
        }

        // Start checking if Snap is loaded
        checkSnapLoaded();
    </script>
    @endpush
</x-guest-layout>
