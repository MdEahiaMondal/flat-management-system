<x-app-layout>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Bill Details</h1>
        <div class="space-x-2">
            @if($bill->status !== 'paid')
                <a href="{{ route('house-owner.bills.edit', $bill) }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-edit mr-1"></i> Edit Bill
                </a>
            @endif
            <a href="{{ route('house-owner.bills.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Bill Information -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-3 border-b">
                    <h5 class="font-semibold flex items-center">
                        <i class="fas fa-file-invoice mr-2"></i> Bill Information
                    </h5>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <table class="w-full text-sm">
                            <tr>
                                <td class="font-medium w-32">Building:</td>
                                <td>{{ $bill->flat->building->name }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium">Flat Number:</td>
                                <td>{{ $bill->flat->flat_number }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium">Flat Owner:</td>
                                <td>{{ $bill->flat->flat_owner_name }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium">Category:</td>
                                <td>
                                    <span class="px-2 py-1 bg-gray-200 text-gray-700 text-xs rounded">
                                        {{ $bill->billCategory->name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-medium">Bill Month:</td>
                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('F Y') }}</td>
                            </tr>
                        </table>

                        <table class="w-full text-sm">
                            <tr>
                                <td class="font-medium w-32">Amount:</td>
                                <td>${{ number_format($bill->amount, 2) }}</td>
                            </tr>
                            @if($bill->due_amount > 0)
                                <tr>
                                    <td class="font-medium">Previous Due:</td>
                                    <td class="text-red-600">${{ number_format($bill->due_amount, 2) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="font-medium">Total Amount:</td>
                                <td><h5 class="text-blue-600 font-bold">${{ number_format($bill->total_amount, 2) }}</h5></td>
                            </tr>
                            <tr>
                                <td class="font-medium">Status:</td>
                                <td>
                                    @if($bill->status === 'paid')
                                        <span class="px-2 py-1 bg-green-500 text-white text-xs rounded">Paid</span>
                                    @elseif($bill->status === 'overdue')
                                        <span class="px-2 py-1 bg-red-500 text-white text-xs rounded">Overdue</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-500 text-white text-xs rounded">Unpaid</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="font-medium">Due Date:</td>
                                <td>
                                    {{ $bill->due_date->format('F d, Y') }}
                                    @if($bill->due_date->isPast() && $bill->status !== 'paid')
                                        <br><small class="text-red-600">Overdue by {{ $bill->due_date->diffForHumans() }}</small>
                                    @endif
                                </td>
                            </tr>
                            @if($bill->paid_date)
                                <tr>
                                    <td class="font-medium">Paid Date:</td>
                                    <td>{{ $bill->paid_date->format('F d, Y') }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>

                    @if($bill->notes)
                        <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded text-blue-700">
                            <strong>Notes:</strong> {{ $bill->notes }}
                        </div>
                    @endif

                    <div class="mt-3 text-xs text-gray-500">
                        Created {{ $bill->created_at->diffForHumans() }} •
                        Last updated {{ $bill->updated_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg mb-4">
                <div class="px-4 py-3 border-b">
                    <h5 class="font-semibold flex items-center">
                        <i class="fas fa-bolt mr-2"></i> Quick Actions
                    </h5>
                </div>
                <div class="p-4 space-y-2">
                    @if($bill->status !== 'paid')
                        <button type="button"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
                                data-modal-target="payModal" data-modal-toggle="payModal">
                            <i class="fas fa-check mr-1"></i> Mark as Paid
                        </button>
                        <a href="{{ route('house-owner.bills.edit', $bill) }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-edit mr-1"></i> Edit Bill
                        </a>
                    @endif
                    <a href="{{ route('house-owner.flats.show', $bill->flat) }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-teal-500 text-white rounded-lg hover:bg-teal-600">
                        <i class="fas fa-home mr-1"></i> View Flat
                    </a>
                    <a href="{{ route('house-owner.bills.create', ['flat_id' => $bill->flat_id]) }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-plus mr-1"></i> Create New Bill
                    </a>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-3 border-b">
                    <h5 class="font-semibold flex items-center">
                        <i class="fas fa-address-card mr-2"></i> Contact Info
                    </h5>
                </div>
                <div class="p-4 space-y-2 text-sm">
                    @if($bill->flat->flat_owner_phone)
                        <p><i class="fas fa-phone mr-2"></i>{{ $bill->flat->flat_owner_phone }}</p>
                    @endif
                    @if($bill->flat->flat_owner_email)
                        <p><i class="fas fa-envelope mr-2"></i>{{ $bill->flat->flat_owner_email }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Mark as Paid Modal -->
    @if($bill->status !== 'paid')
        <div id="payModal" tabindex="-1"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
                <div class="flex justify-between items-center px-4 py-2 border-b">
                    <h5 class="text-lg font-semibold">Mark Bill as Paid</h5>
                    <button type="button" class="text-gray-600 hover:text-gray-900" data-modal-hide="payModal">✖</button>
                </div>
                <div class="p-4">
                    <p>Are you sure you want to mark this bill as paid?</p>
                    <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded text-sm">
                        <strong>Total Amount:</strong> ${{ number_format($bill->total_amount, 2) }}<br>
                        <strong>Bill Category:</strong> {{ $bill->billCategory->name }}<br>
                        <strong>Month:</strong> {{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('F Y') }}
                    </div>
                </div>
                <div class="flex justify-end gap-2 px-4 py-3 border-t">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600"
                            data-modal-hide="payModal">Cancel</button>
                    <form action="{{ route('house-owner.bills.mark-paid', $bill) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Mark as Paid
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
