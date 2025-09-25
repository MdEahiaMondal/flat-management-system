<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h5 class="text-lg font-semibold">Create Bill Category</h5>
                </div>
                <div class="px-6 py-4">
                    <form action="{{ route('house-owner.bill-categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Category Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   placeholder="e.g., Electricity Bill, Water Bill, Gas Bill"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 @error('name') border-red-500 @enderror">
                            @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Description (Optional)
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="3"
                                      placeholder="Brief description of this bill category..."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400 text-blue-700 rounded-md">
                            <div class="flex items-center">
                                <i class="fas fa-lightbulb mr-2"></i>
                                <strong>Suggested Categories:</strong>
                            </div>
                            <ul class="mt-2 ml-6 list-disc list-inside">
                                <li>Electricity Bill</li>
                                <li>Gas Bill</li>
                                <li>Water Bill</li>
                                <li>Utility Charges</li>
                                <li>Internet Bill</li>
                                <li>Security Charges</li>
                                <li>Maintenance Fee</li>
                            </ul>
                        </div>

                        <div class="flex justify-between">
                            <a href="{{ route('house-owner.bill-categories.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-300">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">
                                <i class="fas fa-save mr-1"></i> Create Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
