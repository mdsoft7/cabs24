@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Daily Transactions</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Transactions</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title text-white">Total Income</h5>
                <h3 class="text-white">₹{{ number_format($totalIncome, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title text-white">Total Expenses</h5>
                <h3 class="text-white">₹{{ number_format($totalExpense, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title text-white">Net Balance</h5>
                <h3 class="text-white">₹{{ number_format($balance, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.daily-transactions.index') }}" class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" name="start_date" class="form-control" value="{{ request('start_date') }}" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="Start Date">
                            <span class="input-group-text">To</span>
                            <input type="text" name="end_date" class="form-control" value="{{ request('end_date') }}" data-provider="flatpickr" data-date-format="Y-m-d" placeholder="End Date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="hstack gap-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="ri-filter-2-line me-1"></i> Filter</button>
                            <a href="{{ route('admin.daily-transactions.index') }}" class="btn btn-soft-secondary w-100"><i class="ri-refresh-line me-1"></i> Reset</a>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex justify-content-end">
                        <a href="{{ route('admin.daily-transactions.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ri-add-line fs-18"></i> Add New
                        </a>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: calc(100vh - 165px); overflow-y: auto;">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light position-sticky top-0" style="z-index: 1;">
                            <tr>
                                <th>Date</th>
                                <th>Branch</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount (₹)</th>
                                <th>Method</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}</td>
                                <td>{{ $transaction->branch->name }}</td>
                                <td>
                                    <span class="badge {{ $transaction->type == 'income' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->category }}</td>
                                <td>{{ Str::limit($transaction->description, 30) }}</td>
                                <td class="fw-bold">{{ number_format($transaction->amount, 2) }}</td>
                                <td>{{ ucfirst($transaction->payment_method) }}</td>
                                <td>
                                    <button class="btn btn-sm btn-danger delete-txn-btn" data-id="{{ $transaction->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center">No transactions found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    {{ $transactions->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('click', function(e) {
        if(e.target.closest('.delete-txn-btn')) {
            const btn = e.target.closest('.delete-txn-btn');
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const id = btn.dataset.id;
                    fetch("{{ route('admin.daily-transactions.destroy', ':id') }}".replace(':id', id), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire('Deleted!', 'Transaction deleted successfully.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', 'Error deleting transaction', 'error');
                        }
                    });
                }
            });
        }
    });
</script>
@endpush
@endsection
