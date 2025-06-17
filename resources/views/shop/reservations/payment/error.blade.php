<x-guest-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <!-- Error Header -->
                    <div class="text-center mb-8">
                        <div class="flex justify-center mb-4">
                            <svg class="w-16 h-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Payment Failed</h2>
                        <p class="text-gray-600">We encountered an issue while processing your reservation deposit payment.</p>
                    </div>

                    <!-- Error Details -->
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg mb-8">
                        <div class="flex">
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Payment Error Details</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    @if(request('message'))
                                        <p>{{ request('message') }}</p>
                                    @else
                                        <p>The payment could not be processed. This could be due to:</p>
                                        <ul class="list-disc pl-5 mt-2 space-y-1">
                                            <li>Insufficient funds</li>
                                            <li>Bank declined transaction</li>
                                            <li>Network connectivity issues</li>
                                            <li>Payment session expired</li>
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ url()->previous() }}"
                           class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            Try Again
                        </a>
                        <a href="{{ route('reservations.index') }}"
                           class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            View My Reservations
                        </a>
                    </div>

                    <!-- Help Text -->
                    <div class="mt-8 text-center text-sm text-gray-600">
                        <p>Need help? Please contact our support team at:</p>
                        <p class="mt-1 font-medium text-gray-900">support@coffee-shop.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
