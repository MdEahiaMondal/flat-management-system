<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold">Flats Management</h1>
                <a href="{{ route('house-owner.flats.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md shadow hover:bg-indigo-700">
                    <i class="fas fa-plus mr-1"></i> Add Flat
                </a>
            </div>

            <!-- Flats Table -->
            <div class="bg-white shadow rounded-lg p-6">
                @if($flats->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Building</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Flat No.</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Owner Name</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Contact</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Actions</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            @foreach($flats as $flat)
                                <tr>
                                    <td class="px-4 py-2">{{ $flat->building->name }}</td>
                                    <td class="px-4 py-2 font-semibold">{{ $flat->flat_number }}</td>
                                    <td class="px-4 py-2">{{ $flat->flat_owner_name }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        @if($flat->flat_owner_phone)
                                            <div>{{ $flat->flat_owner_phone }}</div>
                                        @endif
                                        @if($flat->flat_owner_email)
                                            <div>{{ $flat->flat_owner_email }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 space-x-2">
                                        <a href="{{ route('house-owner.flats.show', $flat) }}"
                                           class="inline-flex items-center px-2 py-1 border border-blue-500 text-blue-600 text-xs rounded hover:bg-blue-50">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('house-owner.flats.edit', $flat) }}"
                                           class="inline-flex items-center px-2 py-1 border border-indigo-500 text-indigo-600 text-xs rounded hover:bg-indigo-50">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10">
                        <i class="fas fa-home fa-3x text-gray-400 mb-3"></i>
                        <h5 class="text-gray-500">No Flats Found</h5>
                        <p class="text-gray-400">Start by adding your first flat.</p>
                        <a href="{{ route('house-owner.flats.create') }}"
                           class="mt-3 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded shadow hover:bg-indigo-700">
                            <i class="fas fa-plus mr-1"></i> Add Flat
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($flats->hasPages())
                <div class="mt-6">
                    {{ $flats->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
