<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 animate-fade-in-up">Complete Your Payment</h2>
                    <p class="text-gray-600 mb-8 animate-fade-in-up">Order #{{ $order->order_number }}</p>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Order Summary -->
                        <div class="animate-fade-in" style="animation-delay: 200ms">
                            <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                                <div class="space-y-4">
                                    <!-- Order Items -->
                                    @foreach($order->items as $item)
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium">{{ $item->menuItem->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $item->quantity }}x @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                            </div>
                                            <p class="font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    @endforeach

                                    <!-- Order Total -->
                                    <div class="border-t pt-4 mt-4">
                                        <div class="flex justify-between items-center">
                                            <p class="text-gray-600">Subtotal</p>
                                            <p class="font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="flex justify-between items-center mt-2">
                                            <p class="text-gray-600">Tax (10%)</p>
                                            <p class="font-medium">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="flex justify-between items-center mt-4 text-lg font-bold">
                                            <p>Total</p>
                                            <p>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Section -->
                        <div class="animate-fade-in" style="animation-delay: 400ms">
                            <div class="bg-gray-50/50 rounded-xl p-6 border border-gray-100">
                                <h3 class="text-lg font-semibold mb-4">Payment Details</h3>
                                <div id="snap-container"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Midtrans Snap.js -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <!-- Payment initialization -->
    <script>
        // Show initial loading state
        document.getElementById('snap-container').innerHTML = '<div class="text-center"><p class="text-gray-600">Preparing payment gateway...</p></div>';

        // Debug output
        function debugLog(message, data = null) {
            console.log(message, data);
            const debugOutput = document.getElementById('debug-output');
            if (debugOutput) {
                debugOutput.classList.remove('hidden');
                debugOutput.innerHTML += `<div class="mb-1">${message}</div>`;
                if (data) {
                    debugOutput.innerHTML += `<div class="pl-4 mb-2 text-gray-600">${JSON.stringify(data)}</div>`;
                }
            }
        }

        // Debug info
        const config = {
            clientKey: '{{ config('midtrans.client_key') }}',
            snapToken: '{{ $snapToken }}',
            merchantId: '{{ config('midtrans.merchant_id') }}',
            isProduction: {{ config('midtrans.is_production') ? 'true' : 'false' }}
        };
        debugLog('Midtrans Configuration:', config);

        // Initialize payment when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            debugLog('Document loaded, waiting for Snap to initialize...');

            let attempts = 0;
            const maxAttempts = 20;

            const checkInterval = setInterval(function() {
                attempts++;
                debugLog(`Checking if Snap is ready (attempt ${attempts}/${maxAttempts})`);

                if (typeof window.snap !== 'undefined') {
                    clearInterval(checkInterval);
                    debugLog('Snap is ready');

                    if (!config.snapToken) {
                        debugLog('Error: No snap token provided');
                        document.getElementById('snap-container').innerHTML = '<div class="text-center text-red-600">Invalid payment token. Please try again.</div>';
                        return;
                    }

                    debugLog('Initializing payment with token:', config.snapToken);
                    try {
                        window.snap.pay(config.snapToken, {
                            onSuccess: function(result) {
                                console.log('Payment success:', result);
                                document.getElementById('snap-container').innerHTML = '<div class="text-center text-green-600">Payment successful! Redirecting...</div>';
                                setTimeout(() => {
                                    window.location.href = '{{ route('payment.finish') }}' + '?order_id=' + result.order_id + '&transaction_status=' + result.transaction_status;
                                }, 1000);
                            },
                            onPending: function(result) {
                                console.log('Payment pending:', result);
                                document.getElementById('snap-container').innerHTML = '<div class="text-center text-yellow-600">Payment is pending. Redirecting to confirmation page...</div>';
                                setTimeout(() => {
                                    window.location.href = '{{ route('payment.finish') }}' + '?order_id=' + result.order_id + '&transaction_status=' + result.transaction_status;
                                }, 1000);
                            },
                            onError: function(result) {
                                console.error('Payment error:', result);
                                document.getElementById('snap-container').innerHTML = '<div class="text-center text-red-600">Payment failed. Please try again.</div>';
                                setTimeout(() => {
                                    window.location.href = '{{ route('payment.error') }}';
                                }, 1000);
                            },
                            onClose: function() {
                                console.log('Snap popup closed');
                                if (!document.getElementById('snap-container').innerHTML.includes('successful')) {
                                    window.location.href = '{{ route('payment.cancel') }}';
                                }
                            }
                        });
                    } catch (error) {
                        console.error('Error initializing payment:', error);
                        document.getElementById('snap-container').innerHTML = '<div class="text-center text-red-600">Error initializing payment. Please try again.</div>';
                    }
                } else if (attempts >= maxAttempts) {
                    clearInterval(checkInterval);
                    debugLog('Error: Timed out waiting for Snap to initialize');
                    document.getElementById('snap-container').innerHTML =
                        '<div class="text-center"><div class="text-red-600 mb-4">Payment gateway failed to initialize</div>' +
                        '<button onclick="window.location.reload()" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Try Again</button></div>';
                }
            }, 500);
        });
    </script>

    <!-- Debug output element -->
    <div id="debug-output" class="hidden mt-4 p-4 bg-gray-100 rounded text-sm font-mono overflow-auto max-h-48"></div>
    @endpush
</x-guest-layout>
