<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold">Bills Management</h1>
                <a href="{{ route('house-owner.bills.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md shadow hover:bg-indigo-700">
                    <i class="fas fa-plus mr-1"></i> Create Bill
                </a>
            </div>

            <!-- Filter Card -->
            <div class="bg-white shadow rounded-lg mb-6 p-6">
                <form method="GET" action="{{ route('house-owner.bills.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <select name="status"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">All Status</option>
                                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid
                                </option>
                                <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>
                                    Overdue
                                </option>
                            </select>
                        </div>
                        <div>
                            <input type="month" name="month" value="{{ request('month') }}"
                                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div class="flex items-center space-x-2">
                            <button type="submit"
                                    class="inline-flex items-center px-3 py-2 border border-indigo-500 text-indigo-600 rounded-md text-sm font-medium hover:bg-indigo-50">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <a href="{{ route('house-owner.bills.index') }}"
                               class="inline-flex items-center px-3 py-2 border border-gray-300 text-gray-600 rounded-md text-sm font-medium hover:bg-gray-50">
                                <i class="fas fa-times mr-1"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Bills Table -->
            <div class="bg-white shadow rounded-lg p-6">
                @if($bills->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Building
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Flat</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Category
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Month</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Due Amount
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Total</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Due Date
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Actions</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            @foreach($bills as $bill)
                                <tr>
                                    <td class="px-4 py-2">{{ $bill->flat->building->name }}</td>
                                    <td class="px-4 py-2">
                                        <strong>{{ $bill->flat->flat_number }}</strong><br>
                                        <span class="text-sm text-gray-500">{{ $bill->flat->flat_owner_name }}</span>
                                    </td>
                                    <td class="px-4 py-2">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-medium rounded bg-gray-200 text-gray-700">
                                    {{ $bill->billCategory->name }}
                                </span>
                                    </td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('M Y') }}</td>
                                    <td class="px-4 py-2">${{ number_format($bill->amount, 2) }}</td>
                                    <td class="px-4 py-2">
                                        @if($bill->due_amount > 0)
                                            <span class="text-red-600">${{ number_format($bill->due_amount, 2) }}</span>
                                        @else
                                            <span class="text-gray-500">$0.00</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 font-semibold">
                                        ${{ number_format($bill->total_amount, 2) }}</td>
                                    <td class="px-4 py-2">
                                        @if($bill->status === 'paid')
                                            <span
                                                class="inline-flex px-2 py-1 text-xs rounded bg-green-100 text-green-700">Paid</span>
                                        @elseif($bill->status === 'overdue')
                                            <span class="inline-flex px-2 py-1 text-xs rounded bg-red-100 text-red-700">Overdue</span>
                                        @else
                                            <span
                                                class="inline-flex px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $bill->due_date->format('M d, Y') }}
                                        @if($bill->due_date->isPast() && $bill->status !== 'paid')
                                            <br><span class="text-xs text-red-600">Overdue</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 space-x-2">
                                        <a href="{{ route('house-owner.bills.show', $bill) }}"
                                           class="inline-flex items-center px-2 py-1 border border-blue-500 text-blue-600 text-xs rounded hover:bg-blue-50">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($bill->status !== 'paid')
                                            <a href="{{ route('house-owner.bills.edit', $bill) }}"
                                               class="inline-flex items-center px-2 py-1 border border-indigo-500 text-indigo-600 text-xs rounded hover:bg-indigo-50">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Mark Paid button (toggle modal) -->
                                            <button type="button"
                                                    x-data
                                                    @click="$dispatch('open-modal', { id: 'payModal{{ $bill->id }}' })"
                                                    class="inline-flex items-center px-2 py-1 border border-green-500 text-green-600 text-xs rounded hover:bg-green-50">
                                                <i class="fas fa-check"></i>
                                            </button>

                                            <!-- Modal (Tailwind + Alpine.js) -->
                                            <div x-data="{ open: false }"
                                                 x-show="open"
                                                 @open-modal.window="if($event.detail.id === 'payModal{{ $bill->id }}') open = true"
                                                 x-cloak
                                                 class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                                <div class="bg-white rounded-lg shadow-lg max-w-md w-full p-6">
                                                    <h2 class="text-lg font-semibold mb-4">Mark Bill as Paid</h2>
                                                    <p class="mb-4">Are you sure you want to mark this bill as paid?</p>
                                                    <div
                                                        class="bg-blue-50 border border-blue-200 rounded p-3 text-sm mb-4">
                                                        <strong>Total Amount:</strong>
                                                        ${{ number_format($bill->total_amount, 2) }}<br>
                                                        <strong>Flat:</strong> {{ $bill->flat->flat_number }}
                                                        ({{ $bill->flat->building->name }})<br>
                                                        <strong>Category:</strong> {{ $bill->billCategory->name }}<br>
                                                        <strong>Month:</strong> {{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('M Y') }}
                                                    </div>
                                                    <div class="flex justify-end space-x-2">
                                                        <button @click="open = false"
                                                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                                            Cancel
                                                        </button>
                                                        <form action="{{ route('house-owner.bills.mark-paid', $bill) }}"
                                                              method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                                                Mark as Paid
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10">
                        <i class="fas fa-file-invoice fa-3x text-gray-400 mb-3"></i>
                        <h5 class="text-gray-500">No Bills Found</h5>
                        <p class="text-gray-400">Start by creating your first bill.</p>
                        <a href="{{ route('house-owner.bills.create') }}"
                           class="mt-3 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded shadow hover:bg-indigo-700">
                            <i class="fas fa-plus mr-1"></i> Create Bill
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($bills->hasPages())
                <div class="mt-6">
                    {{ $bills->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
