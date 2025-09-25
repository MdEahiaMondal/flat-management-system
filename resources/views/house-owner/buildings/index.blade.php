<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">My Buildings</h1>
                <a href="{{ route('house-owner.buildings.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-1"></i> Add Building
                </a>
            </div>

            <!-- Buildings Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($buildings as $building)
                    <div class="bg-white rounded-lg shadow flex flex-col">
                        <div class="p-4 flex-1">
                            <h5 class="text-lg font-semibold">{{ $building->name }}</h5>
                            <p class="text-gray-600 text-sm mt-2 flex items-center">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ Str::limit($building->address, 50) }}
                            </p>
                            <p class="text-gray-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-home mr-1"></i>
                                {{ $building->flats->count() }} Flats
                            </p>
                        </div>
                        <div class="px-4 py-2 border-t flex gap-2">
                            <a href="{{ route('house-owner.buildings.show', $building) }}"
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-blue-500 text-blue-600 text-sm rounded hover:bg-blue-50">
                                <i class="fas fa-eye mr-1"></i> View
                            </a>
                            <a href="{{ route('house-owner.buildings.edit', $building) }}"
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>

                            <!-- Alpine.js Delete Modal -->
                            <div x-data="{ open: false }" class="flex-1">
                                <button @click="open = true"
                                        class="w-full inline-flex items-center justify-center px-3 py-2 border border-red-500 text-red-600 text-sm rounded hover:bg-red-50">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>

                                <div x-show="open" x-transition
                                     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                    <div class="bg-white rounded-lg shadow w-full max-w-md">
                                        <div class="flex justify-between items-center px-4 py-2 border-b">
                                            <h5 class="text-lg font-semibold">Delete Building</h5>
                                            <button @click="open = false" class="text-gray-500 hover:text-gray-800">✖</button>
                                        </div>
                                        <div class="p-4">
                                            Are you sure you want to delete <strong>"{{ $building->name }}"</strong>?
                                            This action cannot be undone.
                                        </div>
                                        <div class="flex justify-end gap-2 px-4 py-3 border-t">
                                            <button @click="open = false"
                                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                                                Cancel
                                            </button>
                                            <form action="{{ route('house-owner.buildings.destroy', $building) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white rounded-lg shadow p-8 text-center">
                            <i class="fas fa-building fa-3x text-gray-400 mb-3"></i>
                            <h5 class="text-gray-600 text-lg">No Buildings Found</h5>
                            <p class="text-gray-500 text-sm">Start by creating your first building.</p>
                            <a href="{{ route('house-owner.buildings.create') }}"
                               class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-plus mr-1"></i> Create Building
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($buildings->hasPages())
                <div class="mt-6">
                    {{ $buildings->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Alpine.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</x-app-layout>
