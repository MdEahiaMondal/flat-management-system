<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Tenant Management</h1>
                <a href="{{ route('admin.tenants.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i> Assign Tenant
                </a>
            </div>

            <!-- Tenant Table -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    @if($tenants->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Building</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">House Owner</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flat</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Move In Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($tenants as $tenant)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $tenant->user->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $tenant->user->email }}</div>
                                                @if($tenant->user->phone)
                                                    <div class="text-sm text-gray-500">{{ $tenant->user->phone }}</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $tenant->building->name }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($tenant->building->address, 40) }}</div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $tenant->building->houseOwner->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $tenant->building->houseOwner->email }}</div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if($tenant->flat)
                                                <div>
                                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                            {{ $tenant->flat->flat_number }}
                                                        </span>
                                                    <div class="text-sm text-gray-500 mt-1">{{ $tenant->flat->flat_owner_name }}</div>
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400">Not assigned</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $tenant->move_in_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if($tenant->status === 'active')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                        Inactive
                                                    </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-1">
                                                <a href="{{ route('admin.tenants.show', $tenant) }}"
                                                   class="inline-flex items-center p-2 border border-blue-300 text-blue-600 rounded-md hover:bg-blue-50 transition-colors"
                                                   title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.tenants.edit', $tenant) }}"
                                                   class="inline-flex items-center p-2 border border-blue-300 text-blue-600 rounded-md hover:bg-blue-50 transition-colors"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button"
                                                        class="inline-flex items-center p-2 border border-red-300 text-red-600 rounded-md hover:bg-red-50 transition-colors"
                                                        onclick="openDeleteModal('deleteModal{{ $tenant->id }}')"
                                                        title="Remove">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <h5 class="text-lg font-medium text-gray-500 mb-2">No Tenants Found</h5>
                            <p class="text-gray-400 mb-4">Start by assigning tenants to buildings.</p>
                            <a href="{{ route('admin.tenants.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i> Assign Tenant
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pagination -->
            @if($tenants->hasPages())
                <div class="mt-6">
                    {{ $tenants->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Modals -->
    @foreach($tenants as $tenant)
        <div id="deleteModal{{ $tenant->id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <div class="mt-2 text-center">
                        <h3 class="text-lg font-medium text-gray-900">Remove Tenant</h3>
                        <div class="mt-2 px-7 py-3">
                            <p class="text-sm text-gray-500">
                                Are you sure you want to remove "{{ $tenant->user->name }}" from "{{ $tenant->building->name }}"?
                            </p>
                        </div>
                    </div>
                    <div class="items-center px-4 py-3 flex justify-end gap-2">
                        <button onclick="closeDeleteModal('deleteModal{{ $tenant->id }}')"
                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                        <form action="{{ route('admin.tenants.destroy', $tenant) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                                Remove
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        function openDeleteModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeDeleteModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            document.querySelectorAll('[id^="deleteModal"]').forEach(modal => {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        }
    </script>
</x-app-layout>
