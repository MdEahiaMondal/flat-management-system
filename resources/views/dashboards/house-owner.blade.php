<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex flex-wrap">
                <div class="w-full">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">House Owner Dashboard</h1>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Buildings Card -->
                <div class="bg-blue-600 text-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <h5 class="text-lg font-medium">Buildings</h5>
                                <h2 class="text-3xl font-bold">{{ $stats['total_buildings'] }}</h2>
                            </div>
                            <div class="self-center">
                                <i class="fas fa-building text-3xl opacity-80"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Flats Card -->
                <div class="bg-green-600 text-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <h5 class="text-lg font-medium">Flats</h5>
                                <h2 class="text-3xl font-bold">{{ $stats['total_flats'] }}</h2>
                            </div>
                            <div class="self-center">
                                <i class="fas fa-home text-3xl opacity-80"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Unpaid Bills Card -->
                <div class="bg-yellow-600 text-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <h5 class="text-lg font-medium">Unpaid Bills</h5>
                                <h2 class="text-3xl font-bold">{{ $stats['unpaid_bills'] }}</h2>
                            </div>
                            <div class="self-center">
                                <i class="fas fa-exclamation-triangle text-3xl opacity-80"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue Card -->
                <div class="bg-blue-500 text-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <h5 class="text-lg font-medium">Total Revenue</h5>
                                <h2 class="text-3xl font-bold">${{ number_format($stats['total_revenue'], 2) }}</h2>
                            </div>
                            <div class="self-center">
                                <i class="fas fa-dollar-sign text-3xl opacity-80"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bills -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <h5 class="text-lg font-semibold text-gray-800">Recent Bills</h5>
                    <a href="{{ route('house-owner.bills.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i> Create Bill
                    </a>
                </div>
                <div class="p-6">
                    @if($recentBills->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Building</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flat</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Month</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($recentBills as $bill)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->building->name }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->flat->flat_number }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->billCategory->name }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('M Y') }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">${{ number_format($bill->total_amount, 2) }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                                            @if($bill->status === 'paid')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                            @elseif($bill->status === 'overdue')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Unpaid</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $bill->due_date->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-receipt text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500">No bills found.</p>
                            <a href="{{ route('house-owner.bills.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors mt-2">
                                <i class="fas fa-plus mr-2"></i> Create Your First Bill
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
