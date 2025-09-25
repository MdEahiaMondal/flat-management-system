<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            <!-- Header -->
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">{{ $building->name }}</h1>
                <div class="flex gap-2">
                    <a href="{{ route('house-owner.buildings.edit', $building) }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-1"></i> Edit Building
                    </a>
                    <a href="{{ route('house-owner.buildings.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Building Details -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h5 class="text-lg font-semibold flex items-center">
                            <i class="fas fa-building mr-2"></i> Building Details
                        </h5>
                    </div>
                    <div class="px-6 py-4">
                        <table class="table-auto w-full text-sm text-gray-700">
                            <tr>
                                <td class="font-medium py-1">Name:</td>
                                <td class="py-1">{{ $building->name }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium py-1">Address:</td>
                                <td class="py-1">{{ $building->address }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium py-1">Total Flats:</td>
                                <td class="py-1">{{ $building->flats->count() }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium py-1">Tenants:</td>
                                <td class="py-1">{{ $building->tenants->where('status', 'active')->count() }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium py-1">Created:</td>
                                <td class="py-1">{{ $building->created_at->format('M d, Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Flats & Tenants Section -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Flats Card -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="flex justify-between items-center px-6 py-4 border-b">
                            <h5 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-home mr-2"></i> Flats
                            </h5>
                            <a href="{{ route('house-owner.flats.create') }}"
                               class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                <i class="fas fa-plus mr-1"></i> Add Flat
                            </a>
                        </div>
                        <div class="px-6 py-4">
                            @if($building->flats->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead>
                                        <tr class="bg-gray-50">
                                            <th class="px-3 py-2 text-left font-medium text-gray-700">Flat No.</th>
                                            <th class="px-3 py-2 text-left font-medium text-gray-700">Owner</th>
                                            <th class="px-3 py-2 text-left font-medium text-gray-700">Contact</th>
                                            <th class="px-3 py-2 text-left font-medium text-gray-700">Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                        @foreach($building->flats as $flat)
                                            <tr>
                                                <td class="px-3 py-2 font-semibold">{{ $flat->flat_number }}</td>
                                                <td class="px-3 py-2">{{ $flat->flat_owner_name }}</td>
                                                <td class="px-3 py-2 text-gray-600 text-xs">
                                                    @if($flat->flat_owner_phone)
                                                        {{ $flat->flat_owner_phone }}<br>
                                                    @endif
                                                    @if($flat->flat_owner_email)
                                                        {{ $flat->flat_owner_email }}
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2 flex gap-2">
                                                    <a href="{{ route('house-owner.flats.show', $flat) }}"
                                                       class="px-2 py-1 border border-blue-500 text-blue-600 rounded hover:bg-blue-50">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('house-owner.flats.edit', $flat) }}"
                                                       class="px-2 py-1 border border-gray-400 text-gray-700 rounded hover:bg-gray-100">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-6">
                                    <i class="fas fa-home fa-3x text-gray-400 mb-3"></i>
                                    <h6 class="text-gray-600 mb-1">No flats found</h6>
                                    <p class="text-gray-500 text-sm mb-3">Add flats to this building to get started.</p>
                                    <a href="{{ route('house-owner.flats.create') }}"
                                       class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                        <i class="fas fa-plus mr-1"></i> Add First Flat
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tenants Card -->
                    @if($building->tenants->count() > 0)
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b">
                                <h5 class="text-lg font-semibold flex items-center">
                                    <i class="fas fa-users mr-2"></i> Assigned Tenants
                                </h5>
                            </div>
                            <div class="px-6 py-4 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-3 py-2 text-left font-medium text-gray-700">Name</th>
                                        <th class="px-3 py-2 text-left font-medium text-gray-700">Email</th>
                                        <th class="px-3 py-2 text-left font-medium text-gray-700">Flat</th>
                                        <th class="px-3 py-2 text-left font-medium text-gray-700">Status</th>
                                        <th class="px-3 py-2 text-left font-medium text-gray-700">Move In</th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                    @foreach($building->tenants as $tenant)
                                        <tr>
                                            <td class="px-3 py-2">{{ $tenant->user->name }}</td>
                                            <td class="px-3 py-2">{{ $tenant->user->email }}</td>
                                            <td class="px-3 py-2">
                                                @if($tenant->flat)
                                                    <span
                                                        class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">{{ $tenant->flat->flat_number }}</span>
                                                @else
                                                    <span class="text-gray-400 text-xs">Not assigned</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2">
                                                @if($tenant->status === 'active')
                                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Active</span>
                                                @else
                                                    <span class="px-2 py-1 text-xs bg-gray-200 text-gray-700 rounded">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2">{{ $tenant->move_in_date->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
