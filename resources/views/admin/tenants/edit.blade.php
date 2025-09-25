<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h5 class="text-lg font-semibold text-gray-800">Edit Tenant Assignment</h5>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.tenants.update', $tenant) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Select Tenant <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('user_id') border-red-500 @enderror"
                                        id="user_id" name="user_id" required>
                                    <option value="">Choose a tenant...</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id', $tenant->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="building_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Select Building <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('building_id') border-red-500 @enderror"
                                        id="building_id" name="building_id" required>
                                    <option value="">Choose a building...</option>
                                    @foreach($buildings as $building)
                                        <option value="{{ $building->id }}"
                                            {{ old('building_id', $tenant->building_id) == $building->id ? 'selected' : '' }}>
                                            {{ $building->name }} ({{ $building->houseOwner->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('building_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="flat_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Select Flat (Optional)
                                </label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('flat_id') border-red-500 @enderror"
                                        id="flat_id" name="flat_id">
                                    <option value="">Choose a flat...</option>
                                    @foreach($flats as $flat)
                                        <option value="{{ $flat->id }}"
                                            {{ old('flat_id', $tenant->flat_id) == $flat->id ? 'selected' : '' }}>
                                            {{ $flat->flat_number }} ({{ $flat->flat_owner_name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('flat_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror"
                                        id="status" name="status" required>
                                    <option value="active" {{ old('status', $tenant->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $tenant->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="move_in_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Move In Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('move_in_date') border-red-500 @enderror"
                                       id="move_in_date" name="move_in_date"
                                       value="{{ old('move_in_date', $tenant->move_in_date->format('Y-m-d')) }}" required>
                                @error('move_in_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="move_out_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Move Out Date (Optional)
                                </label>
                                <input type="date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('move_out_date') border-red-500 @enderror"
                                       id="move_out_date" name="move_out_date"
                                       value="{{ old('move_out_date', $tenant->move_out_date?->format('Y-m-d')) }}">
                                @error('move_out_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('admin.tenants.show', $tenant) }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i> Back to Tenant Details
                            </a>
                            <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <i class="fas fa-save mr-2"></i> Update Assignment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buildingSelect = document.getElementById('building_id');
            const flatSelect = document.getElementById('flat_id');
            const currentFlatId = {{ $tenant->flat_id ?? 'null' }};

            buildingSelect.addEventListener('change', function() {
                const buildingId = this.value;

                // Clear existing options except the first one
                while (flatSelect.options.length > 1) {
                    flatSelect.remove(1);
                }

                // Disable flat select while loading
                flatSelect.disabled = true;
                flatSelect.innerHTML = '<option value="">Loading flats...</option>';

                if (buildingId) {
                    fetch(`/admin/tenants/buildings/${buildingId}/flats`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(flats => {
                            flatSelect.innerHTML = '<option value="">Choose a flat...</option>';

                            if (flats.length > 0) {
                                flats.forEach(flat => {
                                    const option = document.createElement('option');
                                    option.value = flat.id;
                                    option.textContent = `${flat.flat_number} (${flat.flat_owner_name})`;
                                    // Maintain current selection
                                    if (flat.id == currentFlatId) {
                                        option.selected = true;
                                    }
                                    flatSelect.appendChild(option);
                                });
                            } else {
                                const option = document.createElement('option');
                                option.value = "";
                                option.textContent = "No flats available";
                                option.disabled = true;
                                flatSelect.appendChild(option);
                            }

                            flatSelect.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error fetching flats:', error);
                            flatSelect.innerHTML = '<option value="">Error loading flats</option>';
                            flatSelect.disabled = false;
                        });
                } else {
                    flatSelect.innerHTML = '<option value="">Choose a flat...</option>';
                    flatSelect.disabled = false;
                }
            });

            // Load flats on page load if building is selected
            if (buildingSelect.value) {
                buildingSelect.dispatchEvent(new Event('change'));
            }

            // Date validation: move_out_date should not be before move_in_date
            const moveInDate = document.getElementById('move_in_date');
            const moveOutDate = document.getElementById('move_out_date');

            function validateDates() {
                if (moveInDate.value && moveOutDate.value) {
                    if (new Date(moveOutDate.value) < new Date(moveInDate.value)) {
                        moveOutDate.setCustomValidity('Move out date cannot be before move in date');
                    } else {
                        moveOutDate.setCustomValidity('');
                    }
                }
            }

            moveInDate.addEventListener('change', validateDates);
            moveOutDate.addEventListener('change', validateDates);
        });
    </script>
</x-app-layout>
