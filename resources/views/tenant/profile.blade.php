<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-6">My Flat Information</h1>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Building Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Building Details</h3>
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Building Name:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->building->name }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Address:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->building->address }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">House Owner:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->building->houseOwner->name }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Flat Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Flat Details</h3>
                            <div class="space-y-2">
                                @if($tenantProfile->flat)
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Flat Number:</span>
                                        <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->flat->flat_number }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Flat Owner:</span>
                                        <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->flat->flat_owner_name }}</span>
                                    </div>
                                @else
                                    <div class="text-sm text-yellow-600">
                                        Not assigned to a specific flat
                                    </div>
                                @endif
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Move In Date:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->move_in_date->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Status:</span>
                                    @if($tenantProfile->status === 'active')
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">House Owner Email:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->building->houseOwner->email }}</span>
                                </div>
                                @if($tenantProfile->building->houseOwner->phone)
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">House Owner Phone:</span>
                                        <span class="ml-2 text-sm text-gray-900">{{ $tenantProfile->building->houseOwner->phone }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
