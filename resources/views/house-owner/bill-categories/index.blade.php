<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Bill Categories</h1>
                <a href="{{ route('house-owner.bill-categories.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-1"></i> Create Category
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($categories as $category)
                    <div class="bg-white rounded-lg shadow flex flex-col">
                        <div class="p-4 flex-1">
                            <h5 class="text-lg font-semibold">{{ $category->name }}</h5>
                            @if($category->description)
                                <p class="text-gray-600 text-sm mt-2">{{ Str::limit($category->description, 100) }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-3 flex items-center">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Created {{ $category->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="px-4 py-2 border-t flex gap-2">
                            <a href="{{ route('house-owner.bill-categories.edit', $category) }}"
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-blue-500 text-blue-600 text-sm rounded hover:bg-blue-50">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <button type="button"
                                    class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-red-500 text-red-600 text-sm rounded hover:bg-red-50"
                                    data-modal-target="deleteModal{{ $category->id }}"
                                    data-modal-toggle="deleteModal{{ $category->id }}">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </button>
                        </div>
                    </div>

                    <!-- Delete Modal -->
                    <div id="deleteModal{{ $category->id }}"
                         class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                        <div class="bg-white rounded-lg shadow w-full max-w-md">
                            <div class="flex justify-between items-center px-4 py-2 border-b">
                                <h5 class="text-lg font-semibold">Delete Category</h5>
                                <button type="button" class="text-gray-500 hover:text-gray-800"
                                        data-modal-hide="deleteModal{{ $category->id }}">✖
                                </button>
                            </div>
                            <div class="p-4">
                                Are you sure you want to delete <strong>"{{ $category->name }}"</strong>?
                                This will also delete all associated bills.
                            </div>
                            <div class="flex justify-end gap-2 px-4 py-3 border-t">
                                <button type="button"
                                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600"
                                        data-modal-hide="deleteModal{{ $category->id }}">Cancel
                                </button>
                                <form action="{{ route('house-owner.bill-categories.destroy', $category) }}"
                                      method="POST"
                                      class="inline">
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
                @empty
                    <div class="col-span-full">
                        <div class="bg-white rounded-lg shadow p-8 text-center">
                            <i class="fas fa-tags fa-3x text-gray-400 mb-3"></i>
                            <h5 class="text-gray-600 text-lg">No Categories Found</h5>
                            <p class="text-gray-500 text-sm">Create categories to organize your bills (Electricity,
                                Water,
                                Gas, etc.)</p>
                            <a href="{{ route('house-owner.bill-categories.create') }}"
                               class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-plus mr-1"></i> Create Category
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @if($categories->hasPages())
        <div class="mt-6">
            {{ $categories->links() }}
        </div>
    @endif
</x-app-layout>
