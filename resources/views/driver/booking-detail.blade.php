@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Manage Ride ID: <span class="text-primary">#{{ $booking->booking_number }}</span></h4>
            <div class="page-title-right">
                <a href="{{ route('driver.bookings') }}" class="btn btn-light shadow-sm rounded-pill px-3"><i class="ri-arrow-left-line me-1"></i> Back</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        @if(session('success'))
            <div class="alert alert-success border-0 bg-success text-white shadow-sm mb-4">
                <i class="ri-check-line me-2 align-bottom fs-16"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-dark text-white p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="text-white mb-1 fw-bold">Ride Route</h4>
                        <p class="text-light mb-0 fs-13 opacity-75"><i class="ri-calendar-2-line me-1"></i> {{ $booking->pickup_datetime->format('D, d M Y - h:i A') }}</p>
                    </div>
                    <div>
                        {!! $booking->status_badge !!}
                    </div>
                </div>
            </div>
            <div class="card-body p-4 bg-light-subtle">
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li class="d-flex position-relative">
                        <div class="flex-shrink-0 mt-1 z-2 bg-white rounded-circle p-1 border shadow-sm me-3 ms-1" style="width: 28px; height: 28px;">
                            <div class="w-100 h-100 rounded-circle bg-success"></div>
                        </div>
                        <div class="position-absolute h-100 border-start border-2 border-dashed border-success opacity-50 z-1" style="left: 17px; top: 25px;"></div>
                        <div class="flex-grow-1 bg-white p-3 rounded shadow-sm border border-light">
                            <h6 class="text-muted text-uppercase fs-11 fw-bold mb-1">Pickup Location</h6>
                            <h5 class="fw-bold mb-0 text-dark">{{ $booking->pickup_location }}</h5>
                        </div>
                    </li>
                    <li class="d-flex position-relative mt-2">
                        <div class="flex-shrink-0 mt-1 z-2 bg-white rounded-circle p-1 border shadow-sm me-3 ms-1" style="width: 28px; height: 28px;">
                            <div class="w-100 h-100 rounded-circle bg-danger"></div>
                        </div>
                        <div class="flex-grow-1 bg-white p-3 rounded shadow-sm border border-light">
                            <h6 class="text-muted text-uppercase fs-11 fw-bold mb-1">Drop Destination</h6>
                            <h5 class="fw-bold mb-0 text-dark">{{ $booking->drop_location }}</h5>
                            <p class="text-muted fs-12 mb-0 mt-1"><i class="ri-time-line align-bottom me-1"></i> Dropoff by {{ $booking->drop_datetime->format('h:i A') }}</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Controls -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4 text-center">
                <h5 class="fw-bold mb-4 fs-16 text-uppercase text-muted border-bottom border-bottom-dashed pb-3">Actions</h5>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    
                    @if($booking->status == 'driver_assigned' || $booking->status == 'confirmed')
                    <!-- Step 1: Accept/Reject -->
                        <!-- The system automatically treats confirmed/driver_assigned as the driver's next ride. 
                             To make it explicit, the driver could accept/reject. 
                             In this system, if assigned, they just start it.-->
                        <form action="{{ route('driver.booking.start', $booking->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow bg-gradient" onclick="return confirm('Are you sure you want to start this trip now?');">
                                <i class="ri-play-fill fs-18 align-bottom me-1"></i> Start Trip
                            </button>
                        </form>
                    @endif

                    @if($booking->status == 'started')
                    <!-- Step 2: End Trip -->
                        <button type="button" class="btn btn-danger btn-lg px-5 rounded-pill shadow bg-gradient" data-bs-toggle="modal" data-bs-target="#endTripModal">
                            <i class="ri-stop-fill fs-18 align-bottom me-1"></i> End Trip & Generate Bill
                        </button>
                    @endif

                    @if($booking->status == 'completed')
                    <!-- Step 3: Finished -->
                        <div class="p-3 bg-success-subtle text-success rounded-pill fw-bold fs-16 w-100"><i class="ri-check-double-line align-bottom me-2 text-success"></i> Trip Completed Successfully</div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <!-- Traveller Info -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-bottom px-4">
                <h6 class="card-title fw-semibold mb-0 py-1">Customer Info</h6>
            </div>
            <div class="card-body p-4 text-center">
                <div class="avatar-lg mx-auto mb-3">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle shadow-sm fw-bold fs-24">
                        {{ strtoupper(substr($booking->traveller->name ?? 'U', 0, 1)) }}
                    </div>
                </div>
                <h5 class="fw-bold mb-1 fs-16">{{ $booking->traveller->name ?? 'Guest User' }}</h5>
                <p class="text-muted fs-13"><i class="ri-mail-line me-1 align-bottom"></i> {{ $booking->traveller->email ?? 'No email' }}</p>
                
                <div class="d-flex justify-content-center gap-2 mt-3 w-100">
                    <a href="tel:{{ $booking->traveller->phone ?? '' }}" class="btn btn-outline-success rounded-pill px-4 flex-grow-1 bg-gradient {{ empty($booking->traveller->phone) ? 'disabled' : '' }}">
                        <i class="ri-phone-fill align-bottom me-1"></i> Call
                    </a>
                </div>

                @if($booking->special_notes)
                <div class="text-start mt-4 pt-4 border-top border-top-dashed">
                    <h6 class="fw-semibold text-muted text-uppercase fs-11 mb-2">Special Request from Customer</h6>
                    <div class="bg-warning-subtle text-dark p-3 rounded fs-13 border border-warning shadow-sm">
                        <i class="ri-error-warning-fill text-warning me-1"></i> "{{ $booking->special_notes }}"
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Payment Info -->
        <div class="card border-0 shadow-sm mb-4 border-top border-3" style="border-radius: 12px; border-color: var(--vz-primary)!important;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-uppercase text-muted mb-4 fs-12">Fare Estimation & Payment</h6>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Rate Type</span>
                    <span class="fw-semibold">{{ $booking->fare_type == 'per_km' ? '₹'.$booking->car->price_per_km.' / km' : '₹'.$booking->car->price_per_day.' / day' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom border-bottom-dashed pb-3">
                    <span class="text-muted">Dist. / Dur.</span>
                    <span class="fw-semibold text-end">{{ $booking->estimated_km ? $booking->estimated_km.' km' : 'N/A' }}</span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center bg-light-subtle p-3 rounded shadow-sm border border-light">
                    <div>
                        <span class="fs-11 fw-bold text-uppercase text-muted d-block mb-1">To Collect</span>
                        @if($booking->payment_method == 'cash')
                            <span class="badge bg-warning text-dark text-uppercase shadow-sm"><i class="ri-money-rupee-circle-line bg-bottom me-1"></i> Cash</span>
                        @else
                            <span class="badge bg-success-subtle text-success shadow-sm"><i class="ri-bank-card-line align-bottom me-1"></i> Paid Online</span>
                        @endif
                    </div>
                    <div class="text-end">
                        <h3 class="mb-0 fw-bold text-primary">₹{{ $booking->status == 'completed' ? $booking->final_fare : $booking->estimated_fare }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- End Trip Modal (Generates Bill based on Actuals) -->
<div class="modal fade" id="endTripModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px; overflow: hidden;">
            <form action="{{ route('driver.booking.end', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger p-4 border-0">
                    <h5 class="modal-title fw-bold text-white"><i class="ri-stop-mini-fill align-bottom text-white me-2"></i> End Trip</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <div class="text-center mb-4">
                        <div class="avatar-sm mx-auto mb-2 text-primary bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center">
                            <i class="ri-route-line fs-24 text-primary"></i>
                        </div>
                        <h6 class="fw-bold">Generate Final Bill</h6>
                        <p class="text-muted fs-13">Enter the exact distance to close the bill.</p>
                    </div>

                    @if($booking->fare_type == 'per_km')
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-14">Actual Kilometres Traveled <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg shadow-sm">
                            <input type="number" step="0.1" name="actual_km" id="actualKmInput" class="form-control" required placeholder="e.g. 52.5" value="{{ $booking->estimated_km }}">
                            <span class="input-group-text bg-light text-muted fw-bold">km</span>
                        </div>
                    </div>
                    
                    <div class="bg-light-subtle rounded p-3 text-center border border-dashed border-primary mb-3">
                        <p class="mb-1 text-uppercase text-muted fw-semibold fs-11">Calculated Final Fare</p>
                        <h2 class="text-primary fw-bold mb-0" id="calculatedFareDisplay">₹{{ $booking->estimated_fare }}</h2>
                    </div>
                    @else
                    <div class="bg-light-subtle rounded p-3 text-center border border-dashed border-primary mb-3 mt-3">
                        <p class="mb-1 text-uppercase text-muted fw-semibold fs-11">Per Day Fare</p>
                        <h2 class="text-primary fw-bold mb-0">₹{{ $booking->estimated_fare }}</h2>
                    </div>
                    @endif

                    @if($booking->payment_method == 'cash')
                    <div class="alert alert-warning border-0 shadow-sm mt-3 d-flex pb-3 pt-3">
                        <i class="ri-error-warning-fill align-middle fs-20 text-warning me-3"></i>
                        <div>
                            <strong class="text-dark">Please collect cash!</strong>
                            <p class="mb-0 fs-13 text-muted">A total of <span class="fw-bold text-dark" id="cashToCollectDisplay">₹{{ $booking->estimated_fare }}</span> from the customer before ending.</p>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-0 p-4 pt-0 bg-white d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 flex-grow-1 bg-gradient" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger shadow px-4 flex-grow-1 bg-gradient" style="border-radius: 8px;">Finalize & End Trip</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const ratePerKm = {{ $booking->car->price_per_km ?? 0 }};
        const fareType = '{{ $booking->fare_type }}';
        const estimatedFare = {{ $booking->estimated_fare ?? 0 }};
        
        $('#actualKmInput').on('input', function() {
            if(fareType === 'per_km') {
                let km = parseFloat($(this).val()) || 0;
                let total = (km * ratePerKm).toFixed(2);
                $('#calculatedFareDisplay').text('₹' + total);
                $('#cashToCollectDisplay').text('₹' + total);
            }
        });
    });
</script>
@endpush
