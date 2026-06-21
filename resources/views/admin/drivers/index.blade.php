@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Driver Management</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary bg-gradient shadow-sm">
                    <i class="ri-add-fill align-bottom me-1"></i> Add New Driver
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-success text-white shadow-sm mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Driver Info</th>
                                <th>Contact & Address</th>
                                <th>License</th>
                                <th>Assigned Car</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($drivers as $driver)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            @if($driver->profile_photo)
                                                <img src="{{ asset('storage/' . $driver->profile_photo) }}" alt="" class="avatar-sm rounded-circle object-cover">
                                            @else
                                                <div class="avatar-sm rounded-circle bg-primary-subtle d-flex justify-content-center align-items-center">
                                                    <span class="text-primary fs-14 fw-bold">{{ strtoupper(substr($driver->user->name, 0, 2)) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="fs-14 mb-1"><a href="{{ route('admin.drivers.show', $driver->id) ?? '#' }}" class="text-dark">{{ $driver->user->name }}</a></h5>
                                            <p class="text-muted mb-0 fs-12">{{ $driver->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><i class="ri-phone-line text-info me-1"></i> {{ $driver->phone ?? 'N/A' }}</div>
                                    <div class="text-muted fs-12"><i class="ri-map-pin-line me-1"></i> {{ $driver->city ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $driver->license_number ?? 'Not Provided' }}</div>
                                </td>
                                <td>
                                    @if($driver->car)
                                        <a href="{{ route('admin.cars.show', $driver->car->id) }}" class="fw-medium text-primary">{{ $driver->car->car_number }}</a>
                                    @else
                                        <span class="text-muted fs-12">No Car Assigned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($driver->status == 'approved')
                                        <span class="badge bg-success-subtle text-success text-uppercase">Approved</span>
                                    @elseif($driver->status == 'pending')
                                        <span class="badge bg-warning-subtle text-warning text-uppercase">Pending</span>
                                    @elseif($driver->status == 'rejected')
                                        <span class="badge bg-danger-subtle text-danger text-uppercase">Rejected</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary text-uppercase">{{ $driver->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a href="{{ route('admin.drivers.edit', $driver->id) }}" class="dropdown-item"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
                                            
                                            @if($driver->status == 'pending' || $driver->status == 'rejected')
                                            <li>
                                                <form action="{{ route('admin.drivers.approve', $driver->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success"><i class="ri-check-line align-bottom me-2 text-success"></i> Approve</button>
                                                </form>
                                            </li>
                                            @endif
                                            @if($driver->status == 'pending' || $driver->status == 'approved')
                                            <li>
                                                <form action="{{ route('admin.drivers.reject', $driver->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-danger"><i class="ri-close-line align-bottom me-2 text-danger"></i> Reject</button>
                                                </form>
                                            </li>
                                            @endif
                                            
                                            <li class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.drivers.destroy', $driver->id) }}" method="POST" onsubmit="return confirm('Delete driver?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4">No drivers found. <a href="{{ route('admin.drivers.create') }}">Add one</a>.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $drivers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
