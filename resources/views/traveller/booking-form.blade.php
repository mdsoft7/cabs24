@extends('layouts.app')

@section('content')
<style>
    .booking-summary-card {
        border-radius: 16px;
        background: #f8f9fa;
        border: 1px solid #eef0f3;
    }
    .map-container {
        height: 350px;
        border-radius: 12px;
        background-color: #e9ecef;
        overflow: hidden;
        position: relative;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Confirm Your Booking</h4>
            <div class="page-title-right">
                <a href="{{ url()->previous() }}" class="btn btn-soft-secondary"><i class="ri-arrow-left-line me-1"></i> Back to Search</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('traveller.booking.store') }}" method="POST">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">
            <input type="hidden" name="pickup_location" value="{{ request('pickup_location') }}">
            <input type="hidden" name="drop_location" value="{{ request('drop_location') }}">
            <input type="hidden" name="pickup_datetime" value="{{ request('pickup_date') }}">
            <input type="hidden" name="drop_datetime" value="{{ request('drop_date') }}">
            <input type="hidden" name="estimated_km" id="estimated_km_input" value="">
            <input type="hidden" name="estimated_fare" id="estimated_fare_input" value="">
            <input type="hidden" name="pickup_lat" id="pickup_lat" value="">
            <input type="hidden" name="pickup_lng" id="pickup_lng" value="">
            <input type="hidden" name="drop_lat" id="drop_lat" value="">
            <input type="hidden" name="drop_lng" id="drop_lng" value="">

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="card-title fw-semibold mb-0">Booking Details</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-1">
                                <i class="ri-map-pin-line text-success fs-20 me-2"></i>
                                <h6 class="mb-0 fw-semibold text-muted text-uppercase">Pickup</h6>
                            </div>
                            <div class="ps-4 ms-1">
                                <p class="mb-1 text-dark fw-medium fs-15">{{ request('pickup_location') }}</p>
                                <p class="text-muted fs-13 mb-0">{{ \Carbon\Carbon::parse(request('pickup_date'))->format('D, d M Y, h:i A') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 border-start border-start-dashed">
                            <div class="d-flex align-items-center mb-1">
                                <i class="ri-map-pin-fill text-danger fs-20 me-2"></i>
                                <h6 class="mb-0 fw-semibold text-muted text-uppercase">Drop</h6>
                            </div>
                            <div class="ps-4 ms-1">
                                <p class="mb-1 text-dark fw-medium fs-15">{{ request('drop_location') }}</p>
                                <p class="text-muted fs-13 mb-0">{{ \Carbon\Carbon::parse(request('drop_date'))->format('D, d M Y, h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top border-top-dashed">
                        <h6 class="fw-semibold mb-3">Fare Options & Payment</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Select Fare Type</label>
                                <select name="fare_type" id="fare_type" class="form-select" required>
                                    <option value="per_km" data-rate="{{ $car->price_per_km }}">Per km (₹{{ $car->price_per_km }}/km)</option>
                                    <option value="per_day" data-rate="{{ $car->price_per_day }}">Per Day (₹{{ $car->price_per_day }}/day)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="cash">Cash to Driver</option>
                                    <option value="online">Pay Online (Razorpay/Stripe)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Special Notes / Requests (Optional)</label>
                                <textarea name="special_notes" class="form-control" rows="2" placeholder="Any specific requirements..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary btn-lg shadow fs-16 px-5" style="border-radius: 8px;">
                    Confirm & Proceed <i class="ri-arrow-right-line ms-1 align-bottom"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card booking-summary-card shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Car Information</h5>
                
                <div class="text-center mb-4">
                    <img src="{{ $car->main_image }}" class="img-fluid rounded" alt="{{ $car->name }}">
                </div>
                
                <h5 class="fw-bold">{{ $car->brand }} {{ $car->name }}</h5>
                <p class="text-muted mb-3">{{ $car->car_type }} • {{ $car->seats }} Seats • {{ ucfirst($car->transmission) }}</p>

                <div class="border-top pt-3 mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Estimated Distance</span>
                        <span class="fw-medium" id="display_distance">Calculating...</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Estimated Duration</span>
                        <span class="fw-medium" id="display_duration">Calculating...</span>
                    </div>
                </div>

                <div class="border-top pt-3 mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-0">
                        <h5 class="fw-bold mb-0">Total Estimated Fare</h5>
                        <h4 class="text-primary fw-bold mb-0" id="display_fare">₹0</h4>
                    </div>
                    <p class="text-muted fs-12 mt-2 mb-0"><i class="ri-information-line"></i> Final amount may vary based on actual distance traveled.</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-3">
                <h6 class="fw-semibold mb-3"><i class="ri-route-line text-primary me-2"></i>Route Map</h6>
                <!-- Placeholder for Google Maps -->
                <div class="map-container d-flex justify-content-center align-items-center">
                    <div class="text-center text-muted">
                        <i class="ri-map-2-line fs-36 d-block mb-2"></i>
                        <span>Google Maps Integration<br>Pending API Key</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Dummy calculation for demonstration since Google Maps API is not connected
    $(document).ready(function() {
        const dummyDistance = Math.floor(Math.random() * 200) + 10; // Random distance between 10-210 km
        const dummyDuration = Math.round(dummyDistance * 1.5); // Random duration
        
        $('#display_distance').text(dummyDistance + ' km');
        $('#display_duration').text(dummyDuration + ' mins');
        $('#estimated_km_input').val(dummyDistance);
        
        function calculateFare() {
            let type = $('#fare_type').val();
            let fare = 0;
            
            if (type === 'per_km') {
                let rate = parseFloat($('#fare_type option:selected').data('rate'));
                fare = dummyDistance * rate;
            } else if (type === 'per_day') {
                let rate = parseFloat($('#fare_type option:selected').data('rate'));
                fare = rate; // Simplifying 1 day
            }
            
            $('#display_fare').text('₹' + fare.toFixed(2));
            $('#estimated_fare_input').val(fare.toFixed(2));
        }
        
        calculateFare();
        $('#fare_type').change(calculateFare);
    });
</script>
@endpush
