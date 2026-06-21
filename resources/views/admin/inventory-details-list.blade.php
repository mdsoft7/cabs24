@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Inventory Details</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.daily-sales.index') }}">Daily Sales</a></li>
                    <li class="breadcrumb-item active">Inventory Details</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Stock & Sales Summary</h4>
            </div>
            <div class="card-body" id="resultarea">
                <div class="table-responsive">
                    <table id="alternative-pagination" class="table nowrap dt-responsive align-middle table-hover table-bordered" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>Sl</th>
                                <th>Item</th>
                                <th>Total Stock Added</th>
                                <th>Total Sales</th>
                                <th>In Stock Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stockqty as $val)
                                @php
                                    $pendingqty = $val->totqty - ($val->tot_sales_qty ?: 0);
                                    
                                    // Mapping item slugs to labels
                                    $itemLabel = $val->item;
                                    $mapping = [
                                        'small_egg' => 'Small Egg',
                                        '1_noegg' => '1 No Egg',
                                        'big_egg' => 'Big Egg',
                                        'mid_egg' => 'Mid Egg',
                                        'double_egg' => 'Double Egg',
                                        'cult_bird' => 'Cutl Bird',
                                        'litter' => 'Litter',
                                        'scrap_material' => 'Scrap Material'
                                    ];
                                    if(isset($mapping[$val->item])) {
                                        $itemLabel = $mapping[$val->item];
                                    } else {
                                        // Fallback to title case if not in mapping
                                        $itemLabel = ucwords(str_replace('_', ' ', $val->item));
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-medium">{{ $itemLabel }}</td>
                                    <td><span class="badge badge-soft-primary fs-12">{{ number_format($val->totqty) }}</span></td>
                                    <td><span class="badge badge-soft-warning fs-12">{{ number_format($val->tot_sales_qty ?: 0) }}</span></td>
                                    <td>
                                        <span class="badge {{ $pendingqty > 10 ? 'badge-soft-success' : 'badge-soft-danger' }} fs-12">
                                            {{ number_format($pendingqty) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Datatables can be initialized here if needed -->
<script>
    $(document).ready(function() {
        // You can add datatables initialization here if the assets are loaded
    });
</script>
@endpush
