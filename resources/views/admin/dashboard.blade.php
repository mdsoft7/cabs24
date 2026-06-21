@extends('layouts.app')

@section('content')
<style>
    /* ──── Dashboard Custom Styles ──── */
    .dash-stat-card {
        border: none;
        border-radius: 14px;
        transition: transform .22s, box-shadow .22s;
        overflow: hidden;
        position: relative;
    }
    .dash-stat-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.13)!important; }
    .dash-stat-card .card-body { padding: 1.4rem 1.5rem; }
    .dash-stat-card .icon-box {
        width: 52px; height: 52px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; flex-shrink: 0;
    }
    .dash-stat-card .stat-label { font-size: .72rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: #8898aa; margin-bottom: 4px; }
    .dash-stat-card .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1; }
    .dash-stat-card .stat-sub   { font-size: .78rem; color: #8898aa; margin-top: 4px; }

    /* Gradient icon boxes */
    .icon-success  { background: linear-gradient(135deg, #11cdef, #1171ef); color: #fff; }
    .icon-danger   { background: linear-gradient(135deg, #f5365c, #f56036); color: #fff; }
    .icon-warning  { background: linear-gradient(135deg, #fb6340, #fbb140); color: #fff; }
    .icon-purple   { background: linear-gradient(135deg, #7928ca, #ff0080); color: #fff; }
    .icon-teal     { background: linear-gradient(135deg, #2dce89, #2dcecc); color: #fff; }
    .icon-info     { background: linear-gradient(135deg, #11cdef, #1da2f2); color: #fff; }
    .icon-dark     { background: linear-gradient(135deg, #212529, #495057); color: #fff; }
    .icon-pink     { background: linear-gradient(135deg, #e83e8c, #d63384); color: #fff; }

    .section-header {
        display: flex; align-items: center; gap: .5rem;
        font-size: .82rem; font-weight: 700; letter-spacing: .07em;
        text-transform: uppercase; color: #525f7f; margin-bottom: 1rem;
        padding-bottom: .5rem; border-bottom: 2px solid #f0f3f9;
    }
    .section-header i { font-size: 1rem; }

    .mini-badge { font-size: .68rem; padding: 2px 8px; border-radius: 30px; font-weight: 600; }
    .badge-income  { background: #d4edda; color: #155724; }
    .badge-expense { background: #f8d7da; color: #721c24; }

    .branch-card { border-radius: 12px; border: 1px solid #eef0f4; transition: box-shadow .2s; }
    .branch-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.09); }

    .inv-badge-ok  { background: #d4edda; color: #155724; }
    .inv-badge-low { background: #fff3cd; color: #856404; }
    .inv-badge-out { background: #f8d7da; color: #721c24; }

    .top-item-bar { height: 6px; border-radius: 4px; background: linear-gradient(90deg, #667eea, #764ba2); }
    .chart-card { border-radius: 14px; border: none; }
    .att-circle { width: 88px; height: 88px; border-radius: 50%; display: flex; flex-direction:column; align-items:center; justify-content:center; font-size: 1.4rem; font-weight: 700; }
</style>

<!-- Page Title -->
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1">Dashboard</h4>
                <p class="text-muted mb-0" style="font-size:.82rem;">
                    <i class="ri-calendar-line me-1"></i>
                    {{ \Carbon\Carbon::now()->format('l, d F Y') }}
                </p>
            </div>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </div>
    </div>
</div>


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

@endpush
@endsection