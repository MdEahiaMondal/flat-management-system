<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h5 class="text-lg font-semibold">Edit Building</h5>
                </div>
                <div class="px-6 py-4">
                    <form action="{{ route('house-owner.buildings.update', $building) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Building Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 font-medium mb-1">
                                Building Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $building->name) }}"
                                   required
                                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('name') border-red-500 @enderror">
                            @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="block text-gray-700 font-medium mb-1">
                                Address <span class="text-red-600">*</span>
                            </label>
                            <textarea id="address" name="address" rows="3" required
                                      class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('address') border-red-500 @enderror">{{ old('address', $building->address) }}</textarea>
                            @error('address')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between mt-6">
                            <a href="{{ route('house-owner.buildings.show', $building) }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-save mr-1"></i> Update Building
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
