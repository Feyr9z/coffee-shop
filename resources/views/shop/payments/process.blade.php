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
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        // Show loading state
        document.getElementById('snap-container').innerHTML = '<div class="text-center"><p class="text-gray-600">Preparing payment gateway...</p></div>';

        // Initialize Snap payment
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                // Show success message before redirect
                document.getElementById('snap-container').innerHTML = '<div class="text-center text-green-600">Payment successful! Redirecting...</div>';
                setTimeout(() => {
                    window.location.href = '{{ route('payment.finish') }}' + '?order_id=' + result.order_id;
                }, 1000);
            },
            onPending: function(result) {
                // Show pending message before redirect
                document.getElementById('snap-container').innerHTML = '<div class="text-center text-yellow-600">Payment is pending. Redirecting to confirmation page...</div>';
                setTimeout(() => {
                    window.location.href = '{{ route('payment.finish') }}' + '?order_id=' + result.order_id;
                }, 1000);
            },
            onError: function(result) {
                // Show error message before redirect
                document.getElementById('snap-container').innerHTML = '<div class="text-center text-red-600">Payment failed. Redirecting...</div>';
                setTimeout(() => {
                    window.location.href = '{{ route('payment.error') }}';
                }, 1000);
            },
            onClose: function() {
                // Only redirect if payment is not yet completed
                if (!document.getElementById('snap-container').innerHTML.includes('successful')) {
                    window.location.href = '{{ route('payment.cancel') }}';
                }
            }
        });
    </script>
    @endpush
</x-guest-layout>
