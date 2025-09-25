<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">User Management</h1>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.users.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i> Create User
                    </a>
                    <a href="{{ route('admin.tenants.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-building mr-2"></i> Assign Tenant
                    </a>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-lg shadow-md mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.users.index') }}">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-3">
                                <select name="role"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">All Roles</option>
                                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin
                                    </option>
                                    <option
                                        value="house_owner" {{ request('role') === 'house_owner' ? 'selected' : '' }}>
                                        House Owner
                                    </option>
                                    <option value="tenant" {{ request('role') === 'tenant' ? 'selected' : '' }}>Tenant
                                    </option>
                                </select>
                            </div>
                            <div class="md:col-span-4">
                                <input type="text" name="search"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Search by name or email..." value="{{ request('search') }}">
                            </div>
                            <div class="md:col-span-5 flex gap-2">
                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 border border-blue-500 text-blue-500 rounded-md hover:bg-blue-50 transition-colors">
                                    <i class="fas fa-search mr-2"></i> Filter
                                </button>
                                <a href="{{ route('admin.users.index') }}"
                                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-times mr-2"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    @if($users->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Name
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Email
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Phone
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Role
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Created
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($users as $user)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div
                                                    class="flex-shrink-0 h-8 w-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div class="ml-3">
                                                    <div
                                                        class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                    @if($user->assignedTo)
                                                        <div class="text-xs text-gray-500">Assigned
                                                            to: {{ $user->assignedTo->name }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->phone ?? '-' }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($user->roles as $role)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                            {{ $role->name === 'admin' ? 'bg-red-100 text-red-800' :
                                                               ($role->name === 'house_owner' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                                        </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if($user->email_verified_at)
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Verified
                                                    </span>
                                            @else
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Unverified
                                                    </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->created_at->format('M d, Y') }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-1">
                                                <a href="{{ route('admin.users.show', $user) }}"
                                                   class="inline-flex items-center p-2 border border-blue-300 text-blue-600 rounded-md hover:bg-blue-50 transition-colors"
                                                   title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                   class="inline-flex items-center p-2 border border-blue-300 text-blue-600 rounded-md hover:bg-blue-50 transition-colors"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Role Change Dropdown -->
                                                <div class="relative inline-block text-left">
                                                    <button type="button"
                                                            class="inline-flex items-center p-2 border border-gray-300 text-gray-600 rounded-md hover:bg-gray-50 transition-colors"
                                                            title="Change Role">
                                                        <i class="fas fa-user-tag"></i>
                                                    </button>
                                                    <div
                                                        class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none hidden">
                                                        <div class="py-1">
                                                            @if(!$user->hasRole('admin'))
                                                                <form
                                                                    action="{{ route('admin.users.change-role', $user) }}"
                                                                    method="POST" class="w-full">
                                                                    @csrf
                                                                    <input type="hidden" name="role" value="admin">
                                                                    <button type="submit"
                                                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                                        <i class="fas fa-crown mr-2"></i> Make Admin
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            @if(!$user->hasRole('house_owner'))
                                                                <form
                                                                    action="{{ route('admin.users.change-role', $user) }}"
                                                                    method="POST" class="w-full">
                                                                    @csrf
                                                                    <input type="hidden" name="role"
                                                                           value="house_owner">
                                                                    <button type="submit"
                                                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                                        <i class="fas fa-building mr-2"></i> Make House
                                                                        Owner
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            @if(!$user->hasRole('tenant'))
                                                                <form
                                                                    action="{{ route('admin.users.change-role', $user) }}"
                                                                    method="POST" class="w-full">
                                                                    @csrf
                                                                    <input type="hidden" name="role" value="tenant">
                                                                    <button type="submit"
                                                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                                        <i class="fas fa-user mr-2"></i> Make Tenant
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                @if($user->id !== auth()->id())
                                                    <button type="button"
                                                            class="inline-flex items-center p-2 border border-red-300 text-red-600 rounded-md hover:bg-red-50 transition-colors"
                                                            onclick="openDeleteModal('deleteModal{{ $user->id }}')"
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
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
                            <h5 class="text-lg font-medium text-gray-500 mb-2">No Users Found</h5>
                            <p class="text-gray-400 mb-4">Start by creating your first user.</p>
                            <a href="{{ route('admin.users.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i> Create User
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Modals -->
    @foreach($users as $user)
        @if($user->id !== auth()->id())
            <div id="deleteModal{{ $user->id }}"
                 class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
                <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-2 text-center">
                            <h3 class="text-lg font-medium text-gray-900">Delete User</h3>
                            <div class="mt-2 px-7 py-3">
                                <p class="text-sm text-gray-500">Are you sure you want to delete "{{ $user->name }}
                                    "?</p>
                                <div class="mt-3 p-3 bg-yellow-50 rounded-md">
                                    <p class="text-xs text-yellow-800"><strong>Warning:</strong> This action cannot be
                                        undone and will delete all associated data.</p>
                                </div>
                            </div>
                        </div>
                        <div class="items-center px-4 py-3 flex justify-end gap-2">
                            <button onclick="closeDeleteModal('deleteModal{{ $user->id }}')"
                                    class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition-colors">
                                Cancel
                            </button>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                                    Delete User
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <script>
        function openDeleteModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeDeleteModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            document.querySelectorAll('[id^="deleteModal"]').forEach(modal => {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        }

        // Role dropdown functionality
        document.addEventListener('DOMContentLoaded', function () {
            const roleButtons = document.querySelectorAll('.relative.inline-block.text-left button');
            roleButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const dropdown = this.nextElementSibling;
                    dropdown.classList.toggle('hidden');
                });
            });

            // Close dropdowns when clicking elsewhere
            document.addEventListener('click', function (event) {
                if (!event.target.closest('.relative.inline-block.text-left')) {
                    document.querySelectorAll('.relative.inline-block.text-left .absolute').forEach(dropdown => {
                        dropdown.classList.add('hidden');
                    });
                }
            });
        });
    </script>
</x-app-layout>
