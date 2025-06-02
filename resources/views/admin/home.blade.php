<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-semibold mb-4">Admin Home</h2>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow">
                            <h3 class="text-lg font-medium text-gray-900">Total Users</h3>
                            <p class="text-3xl font-bold text-[#C8A27A]">{{ \App\Models\User::count() }}</p>
                        </div>

                        <div class="bg-white p-4 rounded-lg shadow">
                            <h3 class="text-lg font-medium text-gray-900">Active Users Today</h3>
                            <p class="text-3xl font-bold text-[#C8A27A]">{{ \App\Models\User::whereDate('last_login', today())->count() }}</p>
                        </div>

                        <div class="bg-white p-4 rounded-lg shadow">
                            <h3 class="text-lg font-medium text-gray-900">Total Admin</h3>
                            <p class="text-3xl font-bold text-[#C8A27A]">{{ \App\Models\User::where('role', 'admin')->count() }}</p>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#C8A27A] text-white rounded-md hover:bg-[#B89165]">
                                Dashboard
                            </a>
                            <!-- Add more quick action buttons as needed -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
