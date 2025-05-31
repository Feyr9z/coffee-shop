@if (session()->has('success'))
    <div x-data="{ show: true }"
         x-show="show"
         x-transition
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-0 right-0 m-6 p-4 rounded-lg bg-green-50 dark:bg-green-900 text-green-700 dark:text-green-100">
        <p class="text-sm font-medium">
            {{ session('success') }}
        </p>
    </div>
@endif

@if (session()->has('error'))
    <div x-data="{ show: true }"
         x-show="show"
         x-transition
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-0 right-0 m-6 p-4 rounded-lg bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-100">
        <p class="text-sm font-medium">
            {{ session('error') }}
        </p>
    </div>
@endif
