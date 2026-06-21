@extends('layouts.app')

@section('content')
<style>
    .map-container {
        height: 60vh;
        width: 100%;
        border-radius: 16px;
        background: #e9ecef url('https://kassiesa.net/uefa/maps/empty-map-light-blue.png') center/cover no-repeat;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
    }
    .driver-pin {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 40px;
        height: 40px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #ff3366;
        animation: pulse 2s infinite;
        z-index: 10;
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 51, 102, 0.4); }
        70% { box-shadow: 0 0 0 20px rgba(255, 51, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 51, 102, 0); }
    }
</style>

<div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold">Live Tracking: <span class="text-primary">#{{ $booking->booking_number }}</span></h4>
        <a href="{{ route('traveller.booking.detail', $booking->id) }}" class="btn btn-light shadow-sm rounded-pill"><i class="ri-arrow-left-line align-bottom"></i> Back to Details</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4 mb-lg-0">
        <!-- Map View -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="map-container" id="trackingMap">
                <!-- Fallback marker until maps API loads -->
                <div class="driver-pin">
                    <i class="ri-car-fill"></i>
                </div>
                
                <div class="position-absolute bottom-0 start-0 m-3 bg-white p-2 rounded shadow-sm d-flex align-items-center z-3">
                    <div class="spinner-grow spinner-grow-sm text-success me-2" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <span class="fw-medium text-dark fs-12" id="trackingStatusText">Connecting to Driver GPS...</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Driver Status Card -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
            <div class="card-body p-4 text-center">
                @if($booking->driver->profile_photo)
                    <img src="{{ asset('storage/' . $booking->driver->profile_photo) }}" alt="" class="rounded-circle img-thumbnail shadow-sm mb-3 object-cover" style="width: 80px; height: 80px;">
                @else
                    <div class="avatar-sm rounded-circle bg-light d-flex justify-content-center align-items-center shadow-sm mx-auto mb-3" style="width: 80px; height: 80px;">
                        <span class="fs-24 text-primary fw-bold">{{ strtoupper(substr($booking->driver->user->name, 0, 1)) }}</span>
                    </div>
                @endif
                
                <h5 class="fw-bold mb-1">{{ $booking->driver->user->name }}</h5>
                <p class="text-muted fs-13 mb-3">{{ $booking->car->brand }} {{ $booking->car->name }} • <span class="fw-medium text-dark">{{ mb_strtoupper($booking->car->car_number) }}</span></p>
                
                <div class="d-flex gap-2 justify-content-center">
                    <a href="tel:{{ $booking->driver->phone }}" class="btn btn-outline-success rounded-pill px-4 flex-grow-1"><i class="ri-phone-fill align-bottom me-1"></i> Call</a>
                    <a href="https://wa.me/91{{ $booking->driver->phone }}" target="_blank" class="btn btn-success rounded-pill px-4 flex-grow-1 bg-gradient"><i class="ri-whatsapp-line align-bottom"></i> Text</a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 fs-15 text-uppercase text-muted">Trip Progress</h6>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar-xs flex-shrink-0">
                        <div class="avatar-title bg-success-subtle text-success rounded-circle">
                            <i class="ri-map-pin-line"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3 border-start border-start-dashed border-2 ps-3">
                        <span class="text-dark fw-medium d-block mb-1">{{ explode(',', $booking->pickup_location)[0] }}</span>
                        <span class="text-muted fs-12">Pickup</span>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="avatar-xs flex-shrink-0">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle">
                            <i class="ri-map-pin-fill"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3 border-start border-start-dashed border-2 ps-3 border-light">
                        <span class="text-dark fw-medium d-block mb-1">{{ explode(',', $booking->drop_location)[0] }}</span>
                        <span class="text-muted fs-12">Destination</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const fetchLocation = () => {
            $.get('{{ route("traveller.booking.driver-location", $booking->id) }}', function(data) {
                if(data.error) {
                    $('#trackingStatusText').text(data.error).removeClass('text-dark').addClass('text-danger');
                } else if(data.is_online) {
                    $('#trackingStatusText').text('Live Location Tracking Active').removeClass('text-danger text-warning').addClass('text-success');
                    // In a real app, you would update the Google Map marker here using data.lat and data.lng
                } else {
                    $('#trackingStatusText').text('Driver Offline or GPS disabled').removeClass('text-dark text-success').addClass('text-warning');
                }
            });
        };

        // Poll every 10 seconds
        fetchLocation();
        setInterval(fetchLocation, 10000);
    });
</script>
@endpush
