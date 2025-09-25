<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Tenant Details</h1>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.tenants.edit', $tenant) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i> Edit Assignment
                    </a>
                    <a href="{{ route('admin.tenants.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Tenant Information Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-user mr-2 text-blue-500"></i>Tenant Information
                            </h5>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h6 class="text-md font-medium text-gray-700 mb-3">Personal Details</h6>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Name:</label>
                                            <p class="text-gray-900">{{ $tenant->user->name }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Email:</label>
                                            <p class="text-gray-900">{{ $tenant->user->email }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Phone:</label>
                                            <p class="text-gray-900">{{ $tenant->user->phone ?? 'Not provided' }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Address:</label>
                                            <p class="text-gray-900">{{ $tenant->user->address ?? 'Not provided' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="text-md font-medium text-gray-700 mb-3">Assignment Details</h6>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Building:</label>
                                            <p class="text-gray-900">{{ $tenant->building->name }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">House Owner:</label>
                                            <p class="text-gray-900">{{ $tenant->building->houseOwner->name }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Assigned Flat:</label>
                                            <div>
                                                @if($tenant->flat)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                        {{ $tenant->flat->flat_number }}
                                                    </span>
                                                    <p class="text-sm text-gray-500 mt-1">{{ $tenant->flat->flat_owner_name }}</p>
                                                @else
                                                    <span class="text-sm text-gray-400">Not assigned to specific flat</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Move In Date:</label>
                                            <p class="text-gray-900">{{ $tenant->move_in_date->format('M d, Y') }}</p>
                                        </div>
                                        @if($tenant->move_out_date)
                                            <div>
                                                <label class="block text-sm font-medium text-gray-600">Move Out Date:</label>
                                                <p class="text-gray-900">{{ $tenant->move_out_date->format('M d, Y') }}</p>
                                            </div>
                                        @endif
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600">Status:</label>
                                            @if($tenant->status === 'active')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Building Information Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-building mr-2 text-green-500"></i>Building Information
                            </h5>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Building Name:</label>
                                        <p class="text-gray-900">{{ $tenant->building->name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Address:</label>
                                        <p class="text-gray-900">{{ $tenant->building->address }}</p>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">House Owner:</label>
                                        <p class="text-gray-900">{{ $tenant->building->houseOwner->name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Owner Contact:</label>
                                        <div>
                                            <p class="text-gray-900">{{ $tenant->building->houseOwner->email }}</p>
                                            @if($tenant->building->houseOwner->phone)
                                                <p class="text-gray-900">{{ $tenant->building->houseOwner->phone }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-bolt mr-2 text-yellow-500"></i>Quick Actions
                            </h5>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="{{ route('admin.tenants.edit', $tenant) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                <i class="fas fa-edit mr-2"></i> Edit Assignment
                            </a>
                            <a href="{{ route('admin.users.show', $tenant->user) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                                <i class="fas fa-user mr-2"></i> View User Profile
                            </a>
                            <button type="button"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                                    onclick="openRemoveModal()">
                                <i class="fas fa-trash mr-2"></i> Remove Assignment
                            </button>
                        </div>
                    </div>

                    <!-- Status Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-info-circle mr-2 text-purple-500"></i>Status Information
                            </h5>
                        </div>
                        <div class="p-6 space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Current Status:</label>
                                <div class="mt-1">
                                    @if($tenant->status === 'active')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Duration:</label>
                                <p class="text-gray-900">
                                    @if($tenant->move_out_date)
                                        {{ $tenant->move_in_date->diffInDays($tenant->move_out_date) }} days
                                    @else
                                        {{ $tenant->move_in_date->diffInDays(now()) }} days (ongoing)
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Assigned:</label>
                                <p class="text-gray-900">{{ $tenant->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Remove Assignment Modal -->
    <div id="removeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="mt-2 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Remove Tenant Assignment</h3>
                    <div class="mt-2 px-7 py-3">
                        <p class="text-sm text-gray-500">
                            Are you sure you want to remove "{{ $tenant->user->name }}" from "{{ $tenant->building->name }}"?
                        </p>
                        <div class="mt-3 p-3 bg-yellow-50 rounded-md border border-yellow-200">
                            <p class="text-xs text-yellow-800">
                                <strong>Warning:</strong> This action will remove the tenant assignment but will not delete the user account.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="items-center px-4 py-3 flex justify-end gap-2">
                    <button onclick="closeRemoveModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <form action="{{ route('admin.tenants.destroy', $tenant) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                            Remove Assignment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openRemoveModal() {
            document.getElementById('removeModal').classList.remove('hidden');
        }

        function closeRemoveModal() {
            document.getElementById('removeModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('removeModal');
            if (event.target === modal) {
                closeRemoveModal();
            }
        }
    </script>
</x-app-layout>
