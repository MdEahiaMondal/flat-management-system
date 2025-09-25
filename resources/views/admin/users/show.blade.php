<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">User Details</h1>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i> Edit User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- User Information Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-user mr-2 text-blue-500"></i>User Information
                            </h5>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Name:</label>
                                        <p class="text-gray-900">{{ $user->name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email:</label>
                                        <p class="text-gray-900">{{ $user->email }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone:</label>
                                        <p class="text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Role:</label>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($user->roles as $role)
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                    {{ $role->name === 'admin' ? 'bg-red-100 text-red-800' :
                                                       ($role->name === 'house_owner' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Address:</label>
                                        <p class="text-gray-900">{{ $user->address ?? 'Not provided' }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Verified:</label>
                                        <div class="flex items-center gap-2">
                                            @if($user->email_verified_at)
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Verified
                                                </span>
                                                <span class="text-sm text-gray-500">{{ $user->email_verified_at->format('M d, Y') }}</span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Not Verified
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Created:</label>
                                        <p class="text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated:</label>
                                        <p class="text-gray-900">{{ $user->updated_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($user->assignedTo)
                                <div class="mt-4 p-3 bg-blue-50 rounded-md border border-blue-200">
                                    <p class="text-sm text-blue-800">
                                        <strong>Assigned to:</strong> {{ $user->assignedTo->name }} ({{ $user->assignedTo->email }})
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Buildings Owned Section -->
                    @if($user->hasRole('house_owner') && $user->buildings->count() > 0)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h5 class="text-lg font-semibold flex items-center">
                                    <i class="fas fa-building mr-2 text-green-500"></i>Buildings Owned
                                </h5>
                            </div>
                            <div class="p-6">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flats</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($user->buildings as $building)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $building->name }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-900">{{ Str::limit($building->address, 50) }}</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $building->flats->count() }}</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $building->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Tenant Information Section -->
                    @if($user->hasRole('tenant') && $user->tenantProfile)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h5 class="text-lg font-semibold flex items-center">
                                    <i class="fas fa-home mr-2 text-purple-500"></i>Tenant Information
                                </h5>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Building:</label>
                                        <p class="text-gray-900">{{ $user->tenantProfile->building->name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Flat:</label>
                                        <p class="text-gray-900">
                                            @if($user->tenantProfile->flat)
                                                {{ $user->tenantProfile->flat->flat_number }}
                                            @else
                                                Not assigned
                                            @endif
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Move In Date:</label>
                                        <p class="text-gray-900">{{ $user->tenantProfile->move_in_date->format('M d, Y') }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Status:</label>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $user->tenantProfile->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($user->tenantProfile->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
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
                            <a href="{{ route('admin.users.edit', $user) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                <i class="fas fa-edit mr-2"></i> Edit User
                            </a>

                            @if($user->hasRole('tenant'))
                                <a href="{{ route('admin.tenants.create', ['user_id' => $user->id]) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                                    <i class="fas fa-building mr-2"></i> Assign to Building
                                </a>
                            @endif

                            @if($user->id !== auth()->id())
                                <button type="button"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                                        onclick="openDeleteModal()">
                                    <i class="fas fa-trash mr-2"></i> Delete User
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    @if($user->hasRole('house_owner'))
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h5 class="text-lg font-semibold flex items-center">
                                    <i class="fas fa-chart-bar mr-2 text-purple-500"></i>Statistics
                                </h5>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-4 text-center">
                                    <div class="p-3 bg-blue-50 rounded-lg">
                                        <h4 class="text-2xl font-bold text-blue-600">{{ $user->buildings->count() }}</h4>
                                        <p class="text-sm text-gray-600">Buildings</p>
                                    </div>
                                    <div class="p-3 bg-green-50 rounded-lg">
                                        <h4 class="text-2xl font-bold text-green-600">
                                            {{ $user->buildings->sum(function($building) { return $building->flats->count(); }) }}
                                        </h4>
                                        <p class="text-sm text-gray-600">Total Flats</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    @if($user->id !== auth()->id())
        <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div class="mt-2 text-center">
                        <h3 class="text-lg font-medium text-gray-900">Delete User</h3>
                        <div class="mt-2 px-7 py-3">
                            <p class="text-sm text-gray-500">Are you sure you want to delete "{{ $user->name }}"?</p>
                            <div class="mt-3 p-3 bg-yellow-50 rounded-md border border-yellow-200">
                                <p class="text-xs text-yellow-800">
                                    <strong>Warning:</strong> This action cannot be undone. All associated data will be permanently deleted.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="items-center px-4 py-3 flex justify-end gap-2">
                        <button onclick="closeDeleteModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                                Delete User
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        function openDeleteModal() {
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }
    </script>
</x-app-layout>
