@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Car Management</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.cars.create') }}" class="btn btn-primary bg-gradient shadow-sm">
                    <i class="ri-add-fill align-bottom me-1"></i> Add New Car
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
                                <th>Car Details</th>
                                <th>Type & Seats</th>
                                <th>Driver</th>
                                <th>Pricing</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cars as $car)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <img src="{{ $car->main_image }}" alt="" class="avatar-sm rounded-circle object-cover">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="fs-14 mb-1"><a href="{{ route('admin.cars.show', $car->id) }}" class="text-dark">{{ $car->brand }} {{ $car->name }}</a></h5>
                                            <p class="text-muted mb-0"><span class="badge bg-secondary-subtle text-secondary">{{ $car->car_number }}</span></p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><i class="ri-car-line text-primary me-1"></i> {{ ucfirst($car->car_type) }}</div>
                                    <div class="text-muted fs-12"><i class="ri-user-line me-1"></i> {{ $car->seats }} Seats</div>
                                </td>
                                <td>
                                    @if($car->driver)
                                        <div class="fw-medium">{{ $car->driver->user->name }}</div>
                                        <div class="text-muted fs-12">{{ $car->driver->phone }}</div>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Unassigned</span>
                                        <button class="btn btn-sm btn-soft-primary ms-1" data-bs-toggle="modal" data-bs-target="#assignDriverModal{{ $car->id }}">Assign</button>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">₹{{ $car->price_per_km }}/km</div>
                                    <div class="text-muted fs-12">₹{{ $car->price_per_day }}/day</div>
                                </td>
                                <td>
                                    @if($car->status == 'available')
                                        <span class="badge bg-success-subtle text-success text-uppercase">Available</span>
                                    @elseif($car->status == 'booked')
                                        <span class="badge bg-warning-subtle text-warning text-uppercase">Booked</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger text-uppercase">{{ $car->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <ul class="list-inline hstack gap-2 mb-0">
                                        <li class="list-inline-item">
                                            <a href="{{ route('admin.cars.show', $car->id) }}" class="text-primary d-inline-block" data-bs-toggle="tooltip" title="View">
                                                <i class="ri-eye-fill fs-16"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="text-info d-inline-block" data-bs-toggle="tooltip" title="Edit">
                                                <i class="ri-pencil-fill fs-16"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this car?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 delete-item"><i class="ri-delete-bin-5-fill fs-16"></i></button>
                                            </form>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4">No cars found. <a href="{{ route('admin.cars.create') }}">Add one</a>.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $cars->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Render modals for assign driver if needed --}}
@endsection
