<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h5 class="text-lg font-semibold">Add New Flat</h5>
                </div>
                <div class="px-6 py-4">
                    <form action="{{ route('house-owner.flats.store') }}" method="POST">
                        @csrf

                        <!-- Building & Flat Number -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="building_id" class="block text-gray-700 font-medium mb-1">
                                    Select Building <span class="text-red-600">*</span>
                                </label>
                                <select id="building_id" name="building_id" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('building_id') border-red-500 @enderror">
                                    <option value="">Choose a building...</option>
                                    @foreach($buildings as $building)
                                        <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                            {{ $building->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('building_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="flat_number" class="block text-gray-700 font-medium mb-1">
                                    Flat Number <span class="text-red-600">*</span>
                                </label>
                                <input type="text" id="flat_number" name="flat_number" required
                                       value="{{ old('flat_number') }}"
                                       placeholder="e.g., 101, A-1, 2B"
                                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('flat_number') border-red-500 @enderror">
                                @error('flat_number')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Flat Owner Name -->
                        <div class="mt-4">
                            <label for="flat_owner_name" class="block text-gray-700 font-medium mb-1">
                                Flat Owner Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="flat_owner_name" name="flat_owner_name" required
                                   value="{{ old('flat_owner_name') }}"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('flat_owner_name') border-red-500 @enderror">
                            @error('flat_owner_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Owner Phone & Email -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label for="flat_owner_phone" class="block text-gray-700 font-medium mb-1">
                                    Owner Phone
                                </label>
                                <input type="text" id="flat_owner_phone" name="flat_owner_phone"
                                       value="{{ old('flat_owner_phone') }}"
                                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('flat_owner_phone') border-red-500 @enderror">
                                @error('flat_owner_phone')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="flat_owner_email" class="block text-gray-700 font-medium mb-1">
                                    Owner Email
                                </label>
                                <input type="email" id="flat_owner_email" name="flat_owner_email"
                                       value="{{ old('flat_owner_email') }}"
                                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 @error('flat_owner_email') border-red-500 @enderror">
                                @error('flat_owner_email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Note -->
                        <div class="mt-4 bg-blue-50 border-l-4 border-blue-400 p-4 text-blue-700 text-sm rounded">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Note:</strong> Owner email is used for bill notifications.
                            If provided, the flat owner will receive email notifications when bills are created.
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between mt-6">
                            <a href="{{ route('house-owner.flats.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-save mr-1"></i> Add Flat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
