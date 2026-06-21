@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Trip History</h4>
            <div class="page-title-right">
                <div class="bg-primary-subtle text-primary fw-medium px-4 py-2 rounded-pill shadow-sm border border-primary">
                    Total Completed: <span class="fw-bold">{{ $bookings->total() }}</span> Rides
                </div>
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
                                <th class="ps-4">Date & Time</th>
                                <th>Traveller details</th>
                                <th>Route</th>
                                <th>Vehicle</th>
                                <th>Review</th>
                                <th>Collected Amount</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="ri-calendar-event-fill text-primary me-2 mt-1"></i>
                                        <div>
                                            <h6 class="mb-0 fs-13 fw-semibold">{{ $booking->pickup_datetime->format('d M, Y') }}</h6>
                                            <span class="text-muted fs-12">{{ $booking->pickup_datetime->format('h:i A') }}</span>
                                        </div>
                                    </div>
                                    
                                </td>
                                <td>
                                    <h6 class="mb-1 fs-14 fw-semibold">{{ $booking->traveller->name ?? 'Guest User' }}</h6>
                                    <span class="badge bg-light text-dark fs-11 px-2"><i class="ri-file-list-3-line"></i> #{{ $booking->booking_number }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1 w-100" style="max-width: 200px;">
                                        <div class="text-truncate fs-13 text-success" title="{{ $booking->pickup_location }}"><i class="ri-map-pin-line align-bottom me-1"></i> {{ $booking->pickup_location }}</div>
                                        <div class="text-truncate fs-13 text-danger" title="{{ $booking->drop_location }}"><i class="ri-map-pin-fill align-bottom me-1"></i> {{ $booking->drop_location }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark"><i class="ri-car-fill text-muted me-1"></i> {{ mb_strtoupper($booking->car->car_number ?? '') }}</div>
                                    <div class="text-muted fs-12">{{ $booking->car->name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    @if($booking->review)
                                    <div class="text-warning fs-13 d-flex align-items-center gap-1">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="ri-star-{{ $i <= $booking->review->rating ? 'fill' : 'line' }}"></i>
                                        @endfor
                                    </div>
                                    @else
                                    <span class="text-muted fs-12 fst-italic">No Review</span>
                                    @endif
                                </td>
                                <td>
                                    <h5 class="mb-0 fw-bold text-dark">₹{{ $booking->final_fare }}</h5>
                                    <span class="text-muted fs-11 text-uppercase">{{ $booking->payment_method }}</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('driver.booking.detail', $booking->id) }}" class="btn btn-sm btn-light btn-icon shadow-sm rounded-circle"><i class="ri-eye-line text-primary"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="avatar-lg mx-auto mb-3">
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-36 shadow-sm">
                                            <i class="ri-history-line"></i>
                                        </div>
                                    </div>
                                    <h5 class="text-dark fw-bold">No Trip History</h5>
                                    <p class="text-muted mb-4">You have not completed any rides yet.</p>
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
