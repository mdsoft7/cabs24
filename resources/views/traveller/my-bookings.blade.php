@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">My Bookings</h4>
            <div class="page-title-right">
                <a href="{{ route('traveller.search-cars') }}" class="btn btn-primary bg-gradient shadow-sm px-4 rounded-pill">
                    <i class="ri-add-line align-bottom me-1"></i> Book a New Ride
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4 bg-success text-white">
                <i class="ri-check-line me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light text-muted fw-medium text-uppercase fs-12">
                            <tr>
                                <th class="ps-4">Booking Info</th>
                                <th>Route</th>
                                <th>Schedule</th>
                                <th>Driver & Car</th>
                                <th>Fare</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-primary mb-1">#{{ $booking->booking_number }}</div>
                                    <span class="text-muted fs-12">Booked: {{ $booking->created_at->format('d M') }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-start mb-1">
                                        <i class="ri-map-pin-line text-success fs-14 mt-1 me-2"></i>
                                        <div class="text-truncate" style="max-width: 150px;" title="{{ $booking->pickup_location }}">
                                            <span class="fw-medium text-dark">{{ $booking->pickup_location }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="ri-map-pin-fill text-danger fs-14 mt-1 me-2"></i>
                                        <div class="text-truncate" style="max-width: 150px;" title="{{ $booking->drop_location }}">
                                            <span class="fs-13 text-muted">{{ $booking->drop_location }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark mb-1"><i class="ri-calendar-event-line text-muted me-1"></i> {{ $booking->pickup_datetime->format('d M, Y') }}</div>
                                    <div class="text-muted fs-12"><i class="ri-time-line text-muted me-1"></i> {{ $booking->pickup_datetime->format('h:i A') }}</div>
                                </td>
                                <td>
                                    @if($booking->driver)
                                        <div class="d-flex align-items-center">
                                            @if($booking->driver->profile_photo)
                                                <img src="{{ asset('storage/' . $booking->driver->profile_photo) }}" class="avatar-xs rounded-circle object-cover me-2" alt="">
                                            @else
                                                <div class="avatar-xs rounded-circle bg-light d-flex justify-content-center align-items-center me-2">
                                                    <i class="ri-user-smile-line text-primary"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0 fs-13">{{ explode(' ', $booking->driver->user->name)[0] }}</h6>
                                                <span class="text-muted fs-11">{{ $booking->car->car_number ?? '' }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning">Searching Driver...</span>
                                    @endif
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold">₹{{ $booking->estimated_fare }}</h6>
                                </td>
                                <td>
                                    {!! $booking->status_badge !!}
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('traveller.booking.detail', $booking->id) }}" class="btn btn-sm btn-light btn-icon shadow-sm rounded-circle"><i class="ri-eye-line text-primary"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="avatar-md mx-auto mb-3">
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-24 shadow-sm">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                    <h5 class="text-dark fw-bold">No Bookings Found</h5>
                                    <p class="text-muted mb-4">You haven't booked any rides yet.</p>
                                    <a href="{{ route('traveller.search-cars') }}" class="btn btn-primary rounded-pill px-4">Find a Ride</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($bookings->hasPages())
            <div class="card-footer bg-transparent border-top p-4 d-flex justify-content-center">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
