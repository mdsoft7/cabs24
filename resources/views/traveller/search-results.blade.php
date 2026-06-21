@extends('layouts.app')

@section('content')
<style>
    /* Gradient Hero background */
    .search-hero {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 16px;
        padding: 40px;
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.2);
    }
    .search-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('https://www.transparenttextures.com/patterns/cubes.png') opacity(0.3);
        pointer-events: none;
    }
    .search-hero h2 { color: white; font-weight: 700; margin-bottom: 25px; }
    
    .car-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        transition: transform 0.25s, box-shadow 0.25s;
        overflow: hidden;
    }
    .car-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    .car-image {
        height: 200px;
        object-fit: cover;
        width: 100%;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    .car-features div { font-size: 0.82rem; color: #6c757d; }
    .car-features i { font-size: 1.1rem; color: #1e3c72; margin-right: 4px; vertical-align: middle; }
    
    .price-tag {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a1a1a;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="search-hero text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <h2 class="display-6 fw-bold">Find Your Perfect Ride</h2>
                    <div class="card border-0 shadow-lg" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <form action="{{ route('traveller.search-cars') }}" method="GET" class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label text-muted fw-medium fs-13">Pickup Location</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="ri-map-pin-line text-primary"></i></span>
                                        <input type="text" id="pickup_location" name="pickup_location" class="form-control border-start-0" placeholder="City or Stop" required value="{{ request('pickup_location') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-muted fw-medium fs-13">Drop Location</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="ri-map-pin-fill text-danger"></i></span>
                                        <input type="text" id="drop_location" name="drop_location" class="form-control border-start-0" placeholder="City or Stop" required value="{{ request('drop_location') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label text-muted fw-medium fs-13">Pickup Date/Time</label>
                                    <input type="text" class="form-control" name="pickup_date" data-provider="flatpickr" data-date-format="Y-m-d H:i" data-enable-time required placeholder="Select date" value="{{ request('pickup_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label text-muted fw-medium fs-13">Drop Date/Time</label>
                                    <input type="text" class="form-control" name="drop_date" data-provider="flatpickr" data-date-format="Y-m-d H:i" data-enable-time required placeholder="Select date" value="{{ request('drop_date') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100 btn-lg shadow" style="border-radius:8px;"><i class="ri-search-line me-1"></i> Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(request()->has('pickup_location'))
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <h4 class="mb-0 fw-bold text-dark">Available Cars</h4>
        <p class="text-muted mb-0 mt-1 fs-13">Route: <strong>{{ request('pickup_location') }}</strong> to <strong>{{ request('drop_location') }}</strong></p>
    </div>
</div>

<div class="row">
    @forelse($cars as $car)
    <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
        <div class="card car-card h-100">
            <img src="{{ $car->main_image }}" class="car-image" alt="{{ $car->brand }} {{ $car->name }}">
            <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-2 text-uppercase">{{ $car->car_type }}</span>
                        <h4 class="card-title mb-1 fw-bold">{{ $car->brand }} {{ $car->name }}</h4>
                        <p class="text-muted mb-0 fs-13">{{ $car->model }}</p>
                    </div>
                </div>
                
                <div class="car-features d-flex flex-wrap gap-3 mt-3 mb-4">
                    <div title="Seats"><i class="ri-user-3-fill"></i> {{ $car->seats }} Seats</div>
                    <div title="Transmission"><i class="ri-settings-4-fill"></i> {{ ucfirst($car->transmission) }}</div>
                    <div title="Fuel Type"><i class="ri-gas-station-fill"></i> {{ ucfirst($car->fuel_type) }}</div>
                    <div title="AC"><i class="ri-temp-cold-line"></i> AC Available</div>
                </div>

                <div class="mt-auto border-top pt-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block fs-12 mb-1">Starting from</span>
                        <div class="price-tag">₹{{ $car->price_per_km }}<span class="fs-14 text-muted fw-normal"> / km</span></div>
                    </div>
                    
                    <a href="{{ route('traveller.booking-form', ['carId' => $car->id, 'pickup_location' => request('pickup_location'), 'drop_location' => request('drop_location'), 'pickup_date' => request('pickup_date'), 'drop_date' => request('drop_date')]) }}" class="btn btn-success px-4" style="border-radius: 8px;">
                        Book Now <i class="ri-arrow-right-line ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="avatar-lg mx-auto mb-3">
            <div class="avatar-title bg-light text-muted rounded-circle fs-32 shadow-sm">
                <i class="ri-car-fill text-muted"></i>
            </div>
        </div>
        <h4 class="text-dark fw-bold">No Cars Available</h4>
        <p class="text-muted">Currently, no cars match your route criteria. Please try different dates or locations.</p>
    </div>
    @endforelse
</div>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pickupInput = document.getElementById('pickup_location');
        const dropInput = document.getElementById('drop_location');

        if (pickupInput && dropInput) {
            new google.maps.places.Autocomplete(pickupInput);
            new google.maps.places.Autocomplete(dropInput);
        }
    });
</script>
@endpush
