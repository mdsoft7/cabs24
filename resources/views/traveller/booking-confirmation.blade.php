@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-5 mt-4">
            <div class="avatar-lg mx-auto mb-4">
                <div class="avatar-title bg-success text-white rounded-circle fs-36 shadow-lg">
                    <i class="ri-check-line"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-2">Booking Requested Successfully!</h2>
            <p class="text-muted fs-15">Your ride request has been submitted. We'll notify you once a driver confirms it.</p>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header bg-primary py-3 px-4 border-bottom-0">
                <div class="d-flex align-items-center">
                    <h5 class="card-title text-white mb-0 flex-grow-1">Booking Reference: <span class="fw-bold">#{{ $booking->booking_number }}</span></h5>
                    <div class="flex-shrink-0">
                        {!! $booking->status_badge !!}
                    </div>
                </div>
            </div>
            <div class="card-body p-4 bg-light-subtle">
                <div class="row g-4 border-bottom border-bottom-dashed pb-4 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="ri-map-pin-line text-success fs-20 mt-1 me-3"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">Pickup</h6>
                                <p class="mb-1 text-dark">{{ $booking->pickup_location }}</p>
                                <p class="text-muted fs-13 mb-0">{{ $booking->pickup_datetime->format('d M, Y h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="ri-map-pin-fill text-danger fs-20 mt-1 me-3"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">Drop</h6>
                                <p class="mb-1 text-dark">{{ $booking->drop_location }}</p>
                                <p class="text-muted fs-13 mb-0">{{ $booking->drop_datetime->format('d M, Y h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="d-flex align-items-center">
                            @if($booking->car->main_image)
                                <img src="{{ $booking->car->main_image }}" class="rounded avatar-lg object-cover me-3 shadow-sm" alt="Car Image">
                            @endif
                            <div>
                                <h5 class="fw-bold mb-1">{{ $booking->car->brand }} {{ $booking->car->name }}</h5>
                                <p class="text-muted mb-0 fs-13">{{ $booking->car->car_type }} | {{ $booking->car->seats }} Seats</p>
                                <div class="mt-2 text-dark fw-medium"><i class="ri-bank-card-line text-muted me-1"></i> Payment: {{ ucfirst($booking->payment_method) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 mt-4 mt-md-0 text-md-end border-start border-start-dashed ps-md-4">
                        <p class="text-muted mb-1 fs-13">Estimated Total Fare</p>
                        <h2 class="text-primary fw-bold mb-0">₹{{ $booking->estimated_fare }}</h2>
                        <span class="badge bg-secondary-subtle text-secondary mt-2">{{ $booking->fare_type == 'per_km' ? 'Per Kilometre Rate' : 'Per Day Rate' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('traveller.bookings') }}" class="btn btn-outline-primary btn-lg px-4 me-2 rounded-pill fw-medium">View My Bookings</a>
            <a href="{{ route('traveller.dashboard') }}" class="btn btn-primary btn-lg px-5 shadow rounded-pill fw-medium">Go to Dashboard</a>
        </div>
    </div>
</div>
@endsection
