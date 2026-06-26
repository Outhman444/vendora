<x-filament-panels::page>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Superadmin Dashboard</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900">Total Tenants</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ \App\Tenant::count() }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900">Total Admins</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ \App\Models\Admin::count() }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900">System Status</h3>
                <p class="text-3xl font-bold text-purple-600 mt-2">Online</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Welcome, Super Admin!</h3>
            <p class="text-gray-600">You are logged in as {{ auth()->guard('admin')->user()->name }} ({{ auth()->guard('admin')->user()->email }})</p>
        </div>
    </div>
</x-filament-panels::page>
