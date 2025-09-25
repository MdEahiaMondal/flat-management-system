<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="min-h-screen bg-gray-50 p-4 md:p-6">
                <div class="space-y-6">
                    <h1 class="text-2xl font-semibold">Tenant Dashboard</h1>

                    @if(auth()->user()->tenantProfile)
                        <!-- Tenant Information -->
                        <div class="bg-white shadow rounded-lg">
                            <div class="border-b px-6 py-4">
                                <h5 class="text-lg font-medium flex items-center gap-2">
                                    <i class="fas fa-home"></i> My Assignment
                                </h5>
                            </div>
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <table class="w-full text-sm text-gray-700">
                                        <tr>
                                            <td class="font-semibold">Building:</td>
                                            <td>{{ auth()->user()->tenantProfile->building->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-semibold">Address:</td>
                                            <td>{{ auth()->user()->tenantProfile->building->address }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div>
                                    <table class="w-full text-sm text-gray-700">
                                        <tr>
                                            <td class="font-semibold">Assigned Flat:</td>
                                            <td>
                                                @if(auth()->user()->tenantProfile->flat)
                                                    <span
                                                        class="inline-block px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded">
                                            {{ auth()->user()->tenantProfile->flat->flat_number }}
                                        </span>
                                                @else
                                                    <span class="text-gray-400">Not assigned to specific flat</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-semibold">Move In Date:</td>
                                            <td>{{ auth()->user()->tenantProfile->move_in_date->format('M d, Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Bills -->
                        @if(auth()->user()->tenantProfile->flat)
                            @php
                                $recentBills = auth()->user()->tenantProfile->flat->bills()->with('billCategory')->latest()->take(10)->get();
                            @endphp

                            <div class="bg-white shadow rounded-lg">
                                <div class="border-b px-6 py-4">
                                    <h5 class="text-lg font-medium flex items-center gap-2">
                                        <i class="fas fa-file-invoice"></i> Recent Bills
                                    </h5>
                                </div>
                                <div class="p-6">
                                    @if($recentBills->count() > 0)
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full divide-y divide-gray-200">
                                                <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                                                <tr>
                                                    <th class="px-4 py-2 text-left">Category</th>
                                                    <th class="px-4 py-2 text-left">Month</th>
                                                    <th class="px-4 py-2 text-left">Amount</th>
                                                    <th class="px-4 py-2 text-left">Status</th>
                                                    <th class="px-4 py-2 text-left">Due Date</th>
                                                </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-100">
                                                @foreach($recentBills as $bill)
                                                    <tr>
                                                        <td class="px-4 py-2">
                                                <span
                                                    class="inline-block px-2 py-1 text-xs font-medium bg-gray-200 text-gray-700 rounded">
                                                    {{ $bill->billCategory->name }}
                                                </span>
                                                        </td>
                                                        <td class="px-4 py-2">{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('M Y') }}</td>
                                                        <td class="px-4 py-2">
                                                            ${{ number_format($bill->total_amount, 2) }}</td>
                                                        <td class="px-4 py-2">
                                                            @if($bill->status === 'paid')
                                                                <span
                                                                    class="inline-block px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded">Paid</span>
                                                            @elseif($bill->status === 'overdue')
                                                                <span
                                                                    class="inline-block px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded">Overdue</span>
                                                            @else
                                                                <span
                                                                    class="inline-block px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded">Unpaid</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-2">{{ $bill->due_date->format('M d, Y') }}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Bills Summary -->
                                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mt-6">
                                            <div class="bg-gray-100 text-center rounded-lg p-4">
                                                <h6 class="text-sm font-medium">Total Bills</h6>
                                                <h4 class="text-lg font-semibold">{{ auth()->user()->tenantProfile->flat->bills->count() }}</h4>
                                            </div>
                                            <div class="bg-green-500 text-white text-center rounded-lg p-4">
                                                <h6 class="text-sm font-medium">Paid</h6>
                                                <h4 class="text-lg font-semibold">{{ auth()->user()->tenantProfile->flat->bills->where('status', 'paid')->count() }}</h4>
                                            </div>
                                            <div class="bg-yellow-500 text-white text-center rounded-lg p-4">
                                                <h6 class="text-sm font-medium">Unpaid</h6>
                                                <h4 class="text-lg font-semibold">{{ auth()->user()->tenantProfile->flat->bills->where('status', 'unpaid')->count() }}</h4>
                                            </div>
                                            <div class="bg-red-500 text-white text-center rounded-lg p-4">
                                                <h6 class="text-sm font-medium">Overdue</h6>
                                                <h4 class="text-lg font-semibold">{{ auth()->user()->tenantProfile->flat->bills->where('status', 'overdue')->count() }}</h4>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-6 text-gray-400">
                                            <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                            <h6 class="text-gray-500">No bills found</h6>
                                            <p>Bills will appear here when they are created by your house owner.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Contact Information -->
                        <div class="bg-white shadow rounded-lg mt-6">
                            <div class="border-b px-6 py-4">
                                <h5 class="text-lg font-medium flex items-center gap-2">
                                    <i class="fas fa-address-book"></i> House Owner Contact
                                </h5>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <h6 class="font-medium">{{ auth()->user()->tenantProfile->building->houseOwner->name }}</h6>
                                        <p class="text-gray-500 mb-1">
                                            <i class="fas fa-envelope mr-2"></i>
                                            {{ auth()->user()->tenantProfile->building->houseOwner->email }}
                                        </p>
                                        @if(auth()->user()->tenantProfile->building->houseOwner->phone)
                                            <p class="text-gray-500 mb-0">
                                                <i class="fas fa-phone mr-2"></i>
                                                {{ auth()->user()->tenantProfile->building->houseOwner->phone }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Not assigned to any building -->
                        <div class="bg-white shadow rounded-lg text-center p-6">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-3"></i>
                            <h5 class="text-gray-500 font-medium">Not Assigned to Building</h5>
                            <p class="text-gray-400">You haven't been assigned to any building yet. Please contact the
                                administrator.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
