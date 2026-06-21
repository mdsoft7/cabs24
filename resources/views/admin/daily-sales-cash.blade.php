@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Daily Cash Sales</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.daily-sales.index') }}">Daily Sales</a></li>
                    <li class="breadcrumb-item active">Cash Sales</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-0 align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Daily Party wise Cash Payment</h4>
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-4">
                        <input type="date" class="form-control" id="fromdate" name="fromdate" placeholder="From">
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <input type="date" class="form-control" id="todate" name="todate" placeholder="To">
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <button class="btn btn-primary waves-effect waves-light" onclick="getcashdetails()">
                            <i class="ri-filter-2-line align-bottom me-1"></i> Filter
                        </button>
                        <button type="button" onclick="exportsale()" class="btn btn-success waves-effect waves-light">
                            <i class="ri-file-excel-2-line align-bottom me-1"></i> Export
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body" id="resultarea">
                <div class="table-responsive">
                    <table id="alternative-pagination" class="table nowrap dt-responsive align-middle table-hover table-bordered" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>Sl</th>
                                <th>Party Name</th>
                                <th>Date</th>
                                <th>Paid Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daily_sales_cash as $val)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-medium">{{ $val->party_name }}</td>
                                    <td>{{ $val->created_at->format('d-m-Y') }}</td>
                                    <td><span class="text-success fw-bold">{{ number_format($val->paid_amnt, 2) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No cash records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $daily_sales_cash->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function getcashdetails() {
        const fromdate = $('#fromdate').val();
        const todate = $('#todate').val();
        
        $.ajax({
            url: "{{ route('admin.daily-sales.get-cash-details') }}",
            type: "GET",
            data: { fromdate: fromdate, todate: todate },
            success: function(response) {
                $('#resultarea').html(response);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('An error occurred while fetching details.');
            }
        });
    }

    function exportsale() {
        // Implement export logic here if needed
        alert('Export logic not yet implemented.');
    }
</script>
@endpush
