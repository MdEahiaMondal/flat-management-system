<x-app-layout>
    <div class="flex justify-center">
        <div class="w-full max-w-5xl">
            <div class="bg-white shadow rounded-lg">
                <div class="border-b px-6 py-4">
                    <h5 class="text-lg font-semibold">Create New Bill</h5>
                </div>
                <div class="p-6">
                    <form action="{{ route('house-owner.bills.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Flat & Category -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="flat_id" class="block text-sm font-medium text-gray-700">
                                    Select Flat <span class="text-red-500">*</span>
                                </label>
                                <select id="flat_id" name="flat_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('flat_id') border-red-500 @enderror">
                                    <option value="">Choose a flat...</option>
                                    @foreach($flats->groupBy('building.name') as $buildingName => $buildingFlats)
                                        <optgroup label="{{ $buildingName }}">
                                            @foreach($buildingFlats as $flat)
                                                <option value="{{ $flat->id }}" {{ old('flat_id') == $flat->id ? 'selected' : '' }}>
                                                    {{ $flat->flat_number }} - {{ $flat->flat_owner_name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('flat_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="bill_category_id" class="block text-sm font-medium text-gray-700">
                                    Bill Category <span class="text-red-500">*</span>
                                </label>
                                <select id="bill_category_id" name="bill_category_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('bill_category_id') border-red-500 @enderror">
                                    <option value="">Choose a category...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('bill_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('bill_category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Month, Amount, Due Date -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="month" class="block text-sm font-medium text-gray-700">
                                    Bill Month <span class="text-red-500">*</span>
                                </label>
                                <input type="month" id="month" name="month"
                                       value="{{ old('month') ? \Carbon\Carbon::parse(old('month'))->format('Y-m') : now()->format('Y-m') }}"
                                       required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('month') border-red-500 @enderror">
                                @error('month')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-700">
                                    Amount <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 bg-gray-50 px-3 text-gray-500 text-sm">$</span>
                                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}" step="0.01" min="0" required
                                           class="block w-full min-w-0 flex-1 rounded-none rounded-r-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('amount') border-red-500 @enderror">
                                </div>
                                @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="due_date" class="block text-sm font-medium text-gray-700">
                                    Due Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('due_date') border-red-500 @enderror">
                                @error('due_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">
                                Notes (Optional)
                            </label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Any additional notes or instructions..."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info Alert -->
                        <div class="rounded-md bg-blue-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Note:</h3>
                                    <p class="mt-1 text-sm text-blue-700">
                                        If the selected flat has unpaid bills for this category,
                                        the due amount will be automatically calculated and added to this bill.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-between">
                            <a href="{{ route('house-owner.bills.index') }}"
                               class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
                                <i class="fas fa-save mr-1"></i> Create Bill
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
