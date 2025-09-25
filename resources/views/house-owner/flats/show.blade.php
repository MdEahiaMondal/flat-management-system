<x-app-layout>
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Flat {{ $flat->flat_number }} - {{ $flat->building->name }}</h1>
                <div>
                    <a href="{{ route('house-owner.flats.edit', $flat) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit Flat
                    </a>
                    <a href="{{ route('house-owner.flats.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Flat Details -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-home me-2"></i>Flat Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Building:</strong></td>
                            <td>{{ $flat->building->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Flat Number:</strong></td>
                            <td>{{ $flat->flat_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Owner Name:</strong></td>
                            <td>{{ $flat->flat_owner_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Owner Phone:</strong></td>
                            <td>{{ $flat->flat_owner_phone ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Owner Email:</strong></td>
                            <td>{{ $flat->flat_owner_email ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Created:</strong></td>
                            <td>{{ $flat->created_at->format('M d, Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('house-owner.bills.create', ['flat_id' => $flat->id]) }}" class="btn btn-success btn-sm d-block mb-2">
                        <i class="fas fa-plus me-1"></i> Create Bill
                    </a>
                    <a href="{{ route('house-owner.bills.index', ['flat_id' => $flat->id]) }}" class="btn btn-info btn-sm d-block">
                        <i class="fas fa-list me-1"></i> View All Bills
                    </a>
                </div>
            </div>
        </div>

        <!-- Bills History -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Bills History</h5>
                    <a href="{{ route('house-owner.bills.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Create Bill
                    </a>
                </div>
                <div class="card-body">
                    @if($flat->bills->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Month</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($flat->bills->sortByDesc('created_at') as $bill)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">{{ $bill->billCategory->name }}</span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('M Y') }}</td>
                                        <td>${{ number_format($bill->total_amount, 2) }}</td>
                                        <td>
                                            @if($bill->status === 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @elseif($bill->status === 'overdue')
                                                <span class="badge bg-danger">Overdue</span>
                                            @else
                                                <span class="badge bg-warning">Unpaid</span>
                                            @endif
                                        </td>
                                        <td>{{ $bill->due_date->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('house-owner.bills.show', $bill) }}"
                                                   class="btn btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($bill->status !== 'paid')
                                                    <a href="{{ route('house-owner.bills.edit', $bill) }}"
                                                       class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Bills Summary -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Total Bills</h6>
                                        <h4>{{ $flat->bills->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h6>Paid</h6>
                                        <h4>{{ $flat->bills->where('status', 'paid')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h6>Unpaid</h6>
                                        <h4>{{ $flat->bills->where('status', 'unpaid')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h6>Overdue</h6>
                                        <h4>{{ $flat->bills->where('status', 'overdue')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No bills found</h6>
                            <p class="text-muted">Create the first bill for this flat.</p>
                            <a href="{{ route('house-owner.bills.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Create First Bill
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
