{{--<x-app-layout>--}}
{{--    <div class="flex flex-wrap">--}}
{{--        <div class="w-full">--}}
{{--            <h1 class="mb-4 text-3xl font-bold">Admin Dashboard</h1>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- Stats Cards -->--}}
{{--    <div class="flex flex-wrap mb-8 -mx-2">--}}
{{--        <div class="w-full md:w-1/4 p-2">--}}
{{--            <div class="bg-blue-600 text-white rounded-lg shadow-md overflow-hidden">--}}
{{--                <div class="p-6">--}}
{{--                    <div class="flex justify-between items-center">--}}
{{--                        <div>--}}
{{--                            <h5 class="text-lg font-medium">Total Users</h5>--}}
{{--                            <h2 class="text-3xl font-bold">{{ $stats['total_users'] }}</h2>--}}
{{--                        </div>--}}
{{--                        <div class="self-center">--}}
{{--                            <i class="fas fa-users text-2xl"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="w-full md:w-1/4 p-2">--}}
{{--            <div class="bg-green-600 text-white rounded-lg shadow-md overflow-hidden">--}}
{{--                <div class="p-6">--}}
{{--                    <div class="flex justify-between items-center">--}}
{{--                        <div>--}}
{{--                            <h5 class="text-lg font-medium">Buildings</h5>--}}
{{--                            <h2 class="text-3xl font-bold">{{ $stats['total_buildings'] }}</h2>--}}
{{--                        </div>--}}
{{--                        <div class="self-center">--}}
{{--                            <i class="fas fa-building text-2xl"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="w-full md:w-1/4 p-2">--}}
{{--            <div class="bg-blue-500 text-white rounded-lg shadow-md overflow-hidden">--}}
{{--                <div class="p-6">--}}
{{--                    <div class="flex justify-between items-center">--}}
{{--                        <div>--}}
{{--                            <h5 class="text-lg font-medium">Total Flats</h5>--}}
{{--                            <h2 class="text-3xl font-bold">{{ $stats['total_flats'] }}</h2>--}}
{{--                        </div>--}}
{{--                        <div class="self-center">--}}
{{--                            <i class="fas fa-home text-2xl"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="w-full md:w-1/4 p-2">--}}
{{--            <div class="bg-yellow-600 text-white rounded-lg shadow-md overflow-hidden">--}}
{{--                <div class="p-6">--}}
{{--                    <div class="flex justify-between items-center">--}}
{{--                        <div>--}}
{{--                            <h5 class="text-lg font-medium">Unpaid Bills</h5>--}}
{{--                            <h2 class="text-3xl font-bold">{{ $stats['unpaid_bills'] }}</h2>--}}
{{--                        </div>--}}
{{--                        <div class="self-center">--}}
{{--                            <i class="fas fa-exclamation-triangle text-2xl"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- Recent Activity -->--}}
{{--    <div class="flex flex-wrap">--}}
{{--        <div class="w-full">--}}
{{--            <div class="bg-white rounded-lg shadow-md overflow-hidden">--}}
{{--                <div class="px-6 py-4 border-b border-gray-200">--}}
{{--                    <h5 class="mb-0 text-lg font-semibold">Recent Bills</h5>--}}
{{--                </div>--}}
{{--                <div class="p-6">--}}
{{--                    @if($recentBills->count() > 0)--}}
{{--                        <div class="overflow-x-auto">--}}
{{--                            <table class="min-w-full divide-y divide-gray-200">--}}
{{--                                <thead class="bg-gray-50">--}}
{{--                                <tr>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">House Owner</th>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Building</th>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flat</th>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>--}}
{{--                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>--}}
{{--                                </tr>--}}
{{--                                </thead>--}}
{{--                                <tbody class="bg-white divide-y divide-gray-200">--}}
{{--                                @foreach($recentBills as $bill)--}}
{{--                                    <tr class="hover:bg-gray-50">--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->building->houseOwner->name }}</td>--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->building->name }}</td>--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->flat_number }}</td>--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $bill->billCategory->name }}</td>--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($bill->total_amount, 2) }}</td>--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm">--}}
{{--                                            @if($bill->status === 'paid')--}}
{{--                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>--}}
{{--                                            @elseif($bill->status === 'overdue')--}}
{{--                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>--}}
{{--                                            @else--}}
{{--                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Unpaid</span>--}}
{{--                                            @endif--}}
{{--                                        </td>--}}
{{--                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $bill->created_at->diffForHumans() }}</td>--}}
{{--                                    </tr>--}}
{{--                                @endforeach--}}
{{--                                </tbody>--}}
{{--                            </table>--}}
{{--                        </div>--}}
{{--                    @else--}}
{{--                        <p class="text-gray-500 text-center py-8">No recent bills found.</p>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</x-app-layout>--}}

<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-4 md:p-6">
        <!-- Header Section -->
        <div class="flex flex-wrap">
            <div class="w-full">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Admin Dashboard</h1>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-user-plus mr-2"></i> Create User
                        </a>
                        <a href="{{ route('admin.tenants.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-building mr-2"></i> Assign Tenant
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-600 text-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h5 class="text-lg font-medium">Total Users</h5>
                            <h2 class="text-3xl font-bold">{{ $stats['total_users'] }}</h2>
                        </div>
                        <div class="self-center">
                            <i class="fas fa-users text-3xl opacity-80"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-green-600 text-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h5 class="text-lg font-medium">Buildings</h5>
                            <h2 class="text-3xl font-bold">{{ $stats['total_buildings'] }}</h2>
                        </div>
                        <div class="self-center">
                            <i class="fas fa-building text-3xl opacity-80"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue-500 text-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h5 class="text-lg font-medium">Total Flats</h5>
                            <h2 class="text-3xl font-bold">{{ $stats['total_flats'] }}</h2>
                        </div>
                        <div class="self-center">
                            <i class="fas fa-home text-3xl opacity-80"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-yellow-600 text-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h5 class="text-lg font-medium">Unpaid Bills</h5>
                            <h2 class="text-3xl font-bold">{{ $stats['unpaid_bills'] }}</h2>
                        </div>
                        <div class="self-center">
                            <i class="fas fa-exclamation-triangle text-3xl opacity-80"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- User Management Card -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h5 class="text-lg font-semibold flex items-center">
                        <i class="fas fa-users mr-2 text-blue-500"></i>User Management
                    </h5>
                    <a href="{{ route('admin.users.index') }}" class="text-sm px-3 py-1 border border-blue-500 text-blue-500 rounded-lg hover:bg-blue-50 transition-colors">
                        View All
                    </a>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-3 text-center mb-4">
                        <div>
                            <h4 class="text-xl font-bold text-red-600">{{ \App\Models\User::role('admin')->count() }}</h4>
                            <small class="text-gray-500">Admins</small>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-blue-600">{{ \App\Models\User::role('house_owner')->count() }}</h4>
                            <small class="text-gray-500">House Owners</small>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-green-600">{{ \App\Models\User::role('tenant')->count() }}</h4>
                            <small class="text-gray-500">Tenants</small>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus mr-1"></i> Create User
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-list mr-1"></i> Manage Users
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tenant Management Card -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h5 class="text-lg font-semibold flex items-center">
                        <i class="fas fa-building mr-2 text-green-500"></i>Tenant Management
                    </h5>
                    <a href="{{ route('admin.tenants.index') }}" class="text-sm px-3 py-1 border border-green-500 text-green-500 rounded-lg hover:bg-green-50 transition-colors">
                        View All
                    </a>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 text-center mb-4">
                        <div>
                            <h4 class="text-xl font-bold text-green-600">{{ \App\Models\Tenant::where('status', 'active')->count() }}</h4>
                            <small class="text-gray-500">Active Tenants</small>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-600">{{ \App\Models\Tenant::where('status', 'inactive')->count() }}</h4>
                            <small class="text-gray-500">Inactive Tenants</small>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.tenants.create') }}" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-plus mr-1"></i> Assign Tenant
                        </a>
                        <a href="{{ route('admin.tenants.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-list mr-1"></i> Manage Tenants
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h5 class="text-lg font-semibold">Recent Bills</h5>
            </div>
            <div class="p-6">
                @if($recentBills->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">House Owner</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Building</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flat</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentBills as $bill)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->building->houseOwner->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->building->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->flat_number }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->billCategory->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">${{ number_format($bill->total_amount, 2) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        @if($bill->status === 'paid')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                        @elseif($bill->status === 'overdue')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No recent bills found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
