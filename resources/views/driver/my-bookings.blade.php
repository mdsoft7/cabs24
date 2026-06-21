@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Active Rides</h4>
            <div class="page-title-right">
                <span class="badge bg-success shadow-sm rounded-pill px-3 py-2 fs-13"><i class="ri-wifi-line algin-bottom me-1"></i> You are Online</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light text-muted fw-medium text-uppercase fs-12">
                            <tr>
                                <th class="ps-4">Ride Ref #</th>
                                <th>Traveller details</th>
                                <th>Route</th>
                                <th>Schedule</th>
                                <th>Fare to Collect</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold fs-15 text-primary">#{{ $booking->booking_number }}</span>
                                    <div class="text-muted fs-11 mt-1">Booked {{ $booking->created_at->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="avatar-xs flex-shrink-0 me-2">
                                            <div class="avatar-title bg-info-subtle text-info rounded-circle fs-14 fw-bold shadow-sm">
                                                {{ strtoupper(substr($booking->traveller->name ?? 'U', 0, 1)) }}
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fs-13 fw-semibold">{{ $booking->traveller->name ?? 'Guest User' }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="text-truncate fs-13 fw-semibold text-success ms-1"><i class="ri-map-pin-line fw-bold me-1 align-bottom"></i> {{ $booking->pickup_location }}</div>
                                        <div class="text-truncate fs-12 text-muted mt-1"><i class="ri-arrow-down-line fs-14 ms-1 ps-1 text-light d-block text-start" style="line-height: .5;"></i> <i class="ri-map-pin-fill text-danger fw-bold me-1 align-bottom d-inline-block mt-1"></i> {{ $booking->drop_location }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="badge bg-light text-dark mb-1"><i class="ri-calendar-event-line text-muted align-bottom me-1"></i> {{ $booking->pickup_datetime->format('d M y') }}</div>
                                    <div class="text-muted fs-12 ms-1"><i class="ri-time-line text-muted align-bottom me-1"></i> <strong>{{ $booking->pickup_datetime->format('h:i A') }}</strong></div>
                                </td>
                                <td>
                                    <div class="fs-15 fw-bold text-dark">₹{{ $booking->estimated_fare }}</div>
                                    <div class="text-muted fs-11 text-uppercase">{{ $booking->payment_method }} @if($booking->payment_method == 'cash')<span class="text-warning fw-bold">(Collect)</span>@endif</div>
                                </td>
                                <td>
                                    {!! $booking->status_badge !!}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('driver.booking.detail', $booking->id) }}" class="btn btn-sm btn-primary bg-gradient shadow-sm rounded-pill px-3">Manage</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="avatar-md mx-auto mb-3">
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-24 shadow-sm">
                                            <i class="ri-steering-2-line text-muted"></i>
                                        </div>
                                    </div>
                                    <h5 class="text-dark fw-bold">No Active Rides</h5>
                                    <p class="text-muted mb-4">You have no active rides assigned to you at the moment.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
