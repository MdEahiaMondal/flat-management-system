<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">Bill Details</h1>
                        <a href="{{ route('tenant.bills.index') }}" class="text-blue-600 hover:text-blue-900">
                            ← Back to Bills
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Bill Information -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Bill Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Category:</span>
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $bill->billCategory->name }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Month:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('F Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Amount:</span>
                                    <span class="ml-2 text-lg font-bold text-gray-900">${{ number_format($bill->amount, 2) }}</span>
                                </div>
                                @if($bill->due_amount > 0)
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Previous Due:</span>
                                        <span class="ml-2 text-sm font-bold text-red-600">${{ number_format($bill->due_amount, 2) }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Total Amount:</span>
                                        <span class="ml-2 text-xl font-bold text-red-600">${{ number_format($bill->total_amount, 2) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Due Date:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $bill->due_date->format('M d, Y') }}</span>
                                    @if($bill->due_date->isPast() && $bill->status !== 'paid')
                                        <span class="ml-2 text-xs text-red-600">({{ $bill->due_date->diffForHumans() }})</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Status:</span>
                                    @if($bill->status === 'paid')
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Paid
                                        </span>
                                    @elseif($bill->status === 'overdue')
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Overdue
                                        </span>
                                    @else
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Unpaid
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Property Information -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Property Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Building:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $bill->flat->building->name }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Flat:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $bill->flat->flat_number }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Flat Owner:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $bill->flat->flat_owner_name }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Address:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $bill->flat->building->address }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($bill->notes)
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                            <h4 class="text-sm font-semibold text-blue-900 mb-2">Notes:</h4>
                            <p class="text-sm text-blue-800 whitespace-pre-line">{{ $bill->notes }}</p>
                        </div>
                    @endif

                    @if($bill->status !== 'paid')
                        <!-- Payment Section -->
                        <div class="mt-8 border-t pt-6">
                            <h3 class="text-lg font-semibold mb-4">Make Payment</h3>
                            <div class="bg-yellow-50 p-4 rounded-lg mb-6">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-yellow-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-yellow-800">Total Amount Due</h3>
                                        <div class="mt-2 text-2xl font-bold text-yellow-900">${{ number_format($bill->total_amount, 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('tenant.bills.pay', $bill) }}" class="space-y-6">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                                    <select id="payment_method" name="payment_method" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Select payment method</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                        <option value="online_payment">Online Payment</option>
                                        <option value="mobile_banking">Mobile Banking</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="payment_notes" class="block text-sm font-medium text-gray-700">Payment Notes (Optional)</label>
                                    <textarea id="payment_notes" name="payment_notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Any additional notes about the payment..."></textarea>
                                </div>

                                <div class="bg-red-50 p-4 rounded-lg">
                                    <p class="text-sm text-red-800">
                                        <strong>Important:</strong> By clicking "Confirm Payment", you are confirming that you have made the payment of ${{ number_format($bill->total_amount, 2) }}. This action will notify your house owner and cannot be undone.
                                    </p>
                                </div>

                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('tenant.bills.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                        Cancel
                                    </a>
                                    <button type="submit" class="px-6 py-2 bg-green-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        Confirm Payment
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="mt-6 p-4 bg-green-50 rounded-lg">
                            <div class="flex">
                                <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Payment Completed</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        This bill was paid on {{ $bill->paid_date->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
