@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Driver Profile</h4>
            <div class="page-title-right d-flex gap-2">
                <a href="{{ route('admin.drivers.index') }}" class="btn btn-soft-secondary px-3 rounded-pill"><i class="ri-arrow-left-line me-1"></i> Back to List</a>
                <a href="{{ route('admin.drivers.edit', $driver->id) }}" class="btn btn-primary px-4 rounded-pill shadow-sm"><i class="ri-edit-2-line me-1"></i> Edit Details</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="bg-primary bg-gradient p-4 text-center position-relative">
                <div class="position-absolute end-0 top-0 p-3">
                    <span class="badge {{ $driver->status == 'approved' ? 'bg-success' : ($driver->status == 'pending' ? 'bg-warning' : 'bg-danger') }} border border-white shadow-sm fs-12 px-2 py-1">{{ ucfirst($driver->status) }}</span>
                </div>
                <div class="avatar-xl mx-auto mb-3 mt-2 position-relative">
                    @if($driver->profile_photo)
                        <img src="{{ asset('storage/' . $driver->profile_photo) }}" alt="" class="rounded-circle img-thumbnail shadow object-cover" style="width: 100px; height: 100px;">
                    @else
                        <div class="avatar-title bg-white text-primary rounded-circle shadow fw-bold fs-36" style="width: 100px; height: 100px;">
                            {{ strtoupper(substr($driver->user->name, 0, 1)) }}
                        </div>
                    @endif
                    @if($driver->is_online)
                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle translate-middle mt-1 shadow-sm"><span class="visually-hidden">Online</span></span>
                    @endif
                </div>
                <h5 class="text-white fw-bold mb-1 fs-18">{{ $driver->user->name }}</h5>
                <p class="text-white-75 fs-13 mb-0">{{ $driver->user->email }}</p>
            </div>
            
            <div class="card-body p-0">
                <ul class="list-group list-group-flush pt-2 pb-2">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-dashed py-3">
                        <span class="text-muted fw-medium fs-14"><i class="ri-phone-fill align-bottom mb-1 me-2 text-primary"></i> Phone</span>
                        <span class="fw-bold text-dark">{{ $driver->phone }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-dashed py-3">
                        <span class="text-muted fw-medium fs-14"><i class="ri-user-location-fill align-bottom mb-1 me-2 text-primary"></i> City</span>
                        <span class="fw-bold text-dark">{{ $driver->city ?? 'N/A' }}, {{ $driver->state ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-dashed py-3">
                        <span class="text-muted fw-medium fs-14"><i class="ri-calendar-event-fill align-bottom mb-1 me-2 text-primary"></i> Joined</span>
                        <span class="fw-bold text-dark">{{ $driver->created_at->format('M Y') }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-dark text-white p-3">
                <h6 class="card-title text-white mb-0 fw-semibold"><i class="ri-steering-2-fill text-white align-bottom me-2"></i>Assigned Vehicle</h6>
            </div>
            <div class="card-body p-4 text-center">
                @if($driver->car)
                    <a href="{{ route('admin.cars.show', $driver->car->id) }}" class="d-block mb-3">
                        @if($driver->car->main_image)
                            <img src="{{ $driver->car->main_image }}" class="img-fluid rounded shadow-sm object-cover border" style="height: 120px; width: 100%;" alt="Car">
                        @else
                            <div class="bg-light rounded d-flex justify-content-center align-items-center" style="height: 120px;">
                                <i class="ri-car-fill fs-36 text-muted"></i>
                            </div>
                        @endif
                    </a>
                    <h5 class="fw-bold mb-1"><a href="{{ route('admin.cars.show', $driver->car->id) }}" class="text-dark">{{ $driver->car->brand }} {{ $driver->car->name }}</a></h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-2 pb-1 mt-1 font-monospace">{{ mb_strtoupper($driver->car->car_number) }}</span>
                @else
                    <div class="py-4">
                        <i class="ri-car-line fs-36 text-muted mb-2 d-block"></i>
                        <p class="text-muted fw-bold mb-0">No vehicle assigned</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Identity & Status Control -->
        <div class="card border-0 shadow-sm mb-4 border-top border-4" style="border-radius: 12px; border-color: var(--vz-primary)!important;">
            <div class="card-header bg-transparent border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Identity & Verification</h5>
                
                @if($driver->status == 'pending')
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.drivers.approve', $driver->id) }}" method="POST">
                            @csrf <button class="btn btn-sm btn-success rounded-pill px-3 shadow-sm bg-gradient fw-medium">Approve</button>
                        </form>
                        <form action="{{ route('admin.drivers.reject', $driver->id) }}" method="POST">
                            @csrf <button class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm bg-gradient fw-medium">Reject</button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="card-body p-4 bg-light-subtle">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h6 class="text-muted text-uppercase fs-11 fw-bold mb-1">Aadhar Number</h6>
                        <h5 class="fw-bold text-dark font-monospace pe-3 border-end border-dashed">{{ $driver->aadhar_number ?? 'Not provided' }}</h5>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted text-uppercase fs-11 fw-bold mb-1">Driving License</h6>
                        <h5 class="fw-bold text-dark font-monospace">{{ $driver->license_number ?? 'Not provided' }}</h5>
                    </div>
                </div>
                
                @if($driver->license_image)
                <div class="mt-4 pt-3 border-top border-dashed">
                    <h6 class="text-muted text-uppercase fs-11 fw-bold mb-3">License Document</h6>
                    <a href="{{ asset('storage/' . $driver->license_image) }}" target="_blank" class="d-inline-block border rounded p-1 bg-white shadow-sm overflow-hidden text-center position-relative group" style="width: 200px; height: 130px;">
                        <img src="{{ asset('storage/' . $driver->license_image) }}" class="img-fluid object-cover w-100 h-100" style="transition: .3s;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center opacity-0 group-hover-opacity-100" style="transition: .3s;">
                            <i class="ri-eye-line text-white fs-24"></i>
                        </div>
                    </a>
                </div>
                <style>.group:hover .group-hover-opacity-100 { opacity: 1 !important; }</style>
                @endif
            </div>
        </div>

        <!-- Bio & Address -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-3 fs-11 border-bottom pb-2">Full Address</h6>
                <p class="text-dark fs-14 bg-light p-3 rounded border border-light">{{ $driver->address ?? 'No address provided.' }}</p>

                <h6 class="text-muted text-uppercase fw-semibold mb-3 fs-11 mt-4 border-bottom pb-2">Bio / About</h6>
                <p class="text-dark fs-14 fst-italic">"{{ $driver->bio ?? 'No bio provided.' }}"</p>
            </div>
        </div>

        <!-- Recent Trips -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center p-4">
                <h5 class="fw-bold mb-0">Trip History</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="ps-4">Trip #</th>
                                <th>Client</th>
                                <th>Total Fare</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($driver->bookings->take(5) as $booking)
                            <tr>
                                <td class="ps-4 fw-medium text-primary"><a href="{{ route('admin.bookings.show', $booking->id) }}">#{{ $booking->booking_number }}</a></td>
                                <td>{{ $booking->traveller->name ?? 'Guest' }}</td>
                                <td class="fw-bold text-dark">₹{{ $booking->final_fare }}</td>
                                <td>{!! $booking->status_badge !!}</td>
                                <td class="text-end pe-4 text-muted fs-13">{{ $booking->pickup_datetime->format('d M, Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No trips assigned to this driver yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
