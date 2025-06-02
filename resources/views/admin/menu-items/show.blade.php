<x-admin-layout>
    <x-slot:header>
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Menu Item Details
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('admin.menu-items.edit', $menuItem) }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm flex items-center transition duration-150 ease-in-out">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('admin.menu-items.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm flex items-center transition duration-150 ease-in-out">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Photo Section -->
                        <div class="md:col-span-1">
                            <div class="aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-200 dark:bg-gray-700">
                                @if($menuItem->photo_url)
                                    <img src="{{ Storage::url($menuItem->photo_url) }}"
                                         alt="{{ $menuItem->name }}"
                                         class="w-full h-full object-center object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Details Section -->
                        <div class="md:col-span-2 space-y-6">
                            <!-- Basic Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        {{ $menuItem->name }}
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $menuItem->category->name }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($menuItem->price, 0, ',', '.') }}
                                    </p>
                                    @if($menuItem->discount_percentage > 0)
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                            Discount: {{ $menuItem->discount_percentage }}%
                                        </p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            Final Price: Rp {{ number_format($menuItem->price * (1 - $menuItem->discount_percentage / 100), 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="flex items-center">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $menuItem->status === 'available'
                                        ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100'
                                        : 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100' }}">
                                    {{ ucfirst($menuItem->status) }}
                                </span>
                            </div>

                            <!-- Description -->
                            @if($menuItem->description)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Description</h4>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $menuItem->description }}
                                    </p>
                                </div>
                            @endif

                            <!-- Metadata -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created At</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                            {{ $menuItem->created_at->format('d M Y, H:i') }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                            {{ $menuItem->updated_at->format('d M Y, H:i') }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            <!-- Delete Button -->
                            <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                                <form action="{{ route('admin.menu-items.destroy', $menuItem) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this menu item?')"
                                      class="flex justify-end">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm flex items-center transition duration-150 ease-in-out">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete Menu Item
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
