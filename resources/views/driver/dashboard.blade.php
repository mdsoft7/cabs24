@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Driver Dashboard</h4>
            <div class="page-title-right">
                <form action="{{ route('driver.location.update') }}" method="POST" id="locationForm" class="d-inline-flex gap-2 align-items-center">
                    @csrf
                    <input type="hidden" name="latitude" id="lat" value="19.0760">
                    <input type="hidden" name="longitude" id="lng" value="72.8777">
                    
                    @if(auth()->user()->driverProfile && auth()->user()->driverProfile->is_online)
                    <span class="badge bg-success shadow-sm rounded-pill px-3 py-2 fs-13"><i class="ri-wifi-line algin-bottom me-1"></i> You are Online</span>
                    <button type="button" class="btn btn-warning shadow-sm rounded-pill px-3 fs-13" onclick="document.getElementById('offlineForm').submit();"><i class="ri-wifi-off-line align-bottom me-1"></i> Go Offline</button>
                    @else
                    <span class="badge bg-secondary shadow-sm rounded-pill px-3 py-2 fs-13"><i class="ri-wifi-off-line algin-bottom me-1"></i> Offline</span>
                    <button type="submit" class="btn btn-success shadow-sm rounded-pill px-3 fs-13"><i class="ri-wifi-line align-bottom me-1"></i> Go Online Now</button>
                    @endif
                </form>
                <form action="{{ route('driver.go-offline') }}" method="POST" id="offlineForm" class="d-none">@csrf</form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate text-center shadow-sm" style="border-radius: 16px; border-bottom: 3px solid var(--vz-success);">
            <div class="card-body p-4">
                <div class="avatar-sm mx-auto mb-3">
                    <span class="avatar-title bg-success-subtle rounded text-success fs-24 shadow-sm">
                        <i class="ri-car-fill"></i>
                    </span>
                </div>
                <h5 class="text-muted text-uppercase fs-13">Active Rides</h5>
                <h3 class="mb-0 fw-bold"><span class="counter-value" data-target="{{ $activeBookings }}">{{ $activeBookings }}</span></h3>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate text-center shadow-sm" style="border-radius: 16px; border-bottom: 3px solid var(--vz-primary);">
            <div class="card-body p-4">
                <div class="avatar-sm mx-auto mb-3">
                    <span class="avatar-title bg-primary-subtle rounded text-primary fs-24 shadow-sm">
                        <i class="ri-check-double-line"></i>
                    </span>
                </div>
                <h5 class="text-muted text-uppercase fs-13">Completed Trips</h5>
                <h3 class="mb-0 fw-bold"><span class="counter-value" data-target="{{ $completedBookings }}">{{ $completedBookings }}</span></h3>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate text-center shadow-sm" style="border-radius: 16px; border-bottom: 3px solid var(--vz-warning);">
            <div class="card-body p-4">
                <div class="avatar-sm mx-auto mb-3">
                    <span class="avatar-title bg-warning-subtle rounded text-warning fs-24 shadow-sm">
                        <i class="ri-money-rupee-circle-fill"></i>
                    </span>
                </div>
                <h5 class="text-muted text-uppercase fs-13">Today's Earnings</h5>
                <h3 class="mb-0 fw-bold">₹<span class="counter-value" data-target="{{ $todayEarnings }}">{{ $todayEarnings }}</span></h3>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate text-center shadow-sm" style="border-radius: 16px; border-bottom: 3px solid var(--vz-info);">
            <div class="card-body p-4">
                <div class="avatar-sm mx-auto mb-3">
                    <span class="avatar-title bg-info-subtle rounded text-info fs-24 shadow-sm">
                        <i class="ri-wallet-3-fill"></i>
                    </span>
                </div>
                <h5 class="text-muted text-uppercase fs-13">Total Earnings</h5>
                <h3 class="mb-0 fw-bold">₹<span class="counter-value" data-target="{{ $totalEarnings }}">{{ $totalEarnings }}</span></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0" style="border-radius: 16px;">
            <div class="card-header border-bottom-dashed align-items-center d-flex p-4">
                <h4 class="card-title mb-0 flex-grow-1 fw-bold">Recent Assigned Rides</h4>
                <div class="flex-shrink-0">
                    <a href="{{ route('driver.bookings') }}" class="text-primary text-decoration-underline fw-medium">View All Rides</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light text-muted fw-bold">
                            <tr>
                                <th class="ps-4">No.</th>
                                <th>Traveller</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings as $booking)
                            <tr class="border-bottom border-bottom-dashed">
                                <td class="ps-4 fw-medium text-primary">#{{ $booking->booking_number }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-xs me-2">
                                            <span class="avatar-title bg-primary-subtle rounded-circle text-primary fw-bold">{{ substr($booking->traveller->name ?? 'G', 0, 1) }}</span>
                                        </div>
                                        <h6 class="fs-13 mb-0">{{ $booking->traveller->name ?? 'Guest User' }}</h6>
                                    </div>
                                </td>
                                <td>
                                    <h6 class="fs-13 mb-1"><i class="ri-calendar-line text-muted"></i> {{ $booking->pickup_datetime->format('d M, Y') }}</h6>
                                    <span class="text-muted fs-11">{{ $booking->pickup_datetime->format('h:i A') }}</span>
                                </td>
                                <td>{!! $booking->status_badge !!}</td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('driver.booking.detail', $booking->id) }}" class="btn btn-sm btn-light btn-icon rounded-circle shadow-sm"><i class="ri-eye-line"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No rides assigned recently.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Assigned Car widget -->
        <div class="card shadow-sm border-0 bg-primary bg-gradient position-relative" style="border-radius: 16px; overflow: hidden;">
            <div class="position-absolute" style="top: -20px; right: -20px; opacity: 0.1;">
                <i class="ri-steering-2-fill text-white" style="font-size: 15rem;"></i>
            </div>
            <div class="card-body p-4 position-relative z-1 text-white">
                <h5 class="text-white-50 text-uppercase fs-12 mb-3 fw-semibold">Your Assigned Vehicle</h5>
                
                @if(auth()->user()->driverProfile && auth()->user()->driverProfile->car)
                    @php $car = auth()->user()->driverProfile->car; @endphp
                    <div class="d-flex align-items-center mb-4">
                        @if($car->main_image)
                            <img src="{{ $car->main_image }}" class="rounded avatar-md object-cover me-3 shadow-sm border border-light" alt="Car">
                        @else
                            <div class="avatar-md bg-white rounded object-cover me-3 shadow-sm d-flex justify-content-center align-items-center text-primary fs-24">
                                <i class="ri-car-fill"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="text-white fw-bold mb-1">{{ $car->brand }} {{ $car->name }}</h4>
                            <span class="badge bg-white text-primary px-2 fs-12 mt-1">{{ mb_strtoupper($car->car_number) }}</span>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-0 d-flex justify-content-between text-white-50 border-top border-white border-top-dashed pt-3 mt-3">
                        <li><i class="ri-user-3-fill me-1"></i> {{ $car->seats }} Seats</li>
                        <li><i class="ri-settings-4-fill me-1"></i> {{ ucfirst($car->transmission) }}</li>
                        <li><i class="ri-gas-station-fill me-1"></i> {{ ucfirst($car->fuel_type) }}</li>
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="ri-error-warning-line fs-36 text-white-75 mb-2 d-block"></i>
                        <h5 class="text-white">Navigating without a Car</h5>
                        <p class="text-white-50 fs-13 mb-0">Contact the admin to get a vehicle assigned to your profile before taking rides.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Notifications -->
        <div class="card shadow-sm border-0" style="border-radius: 16px;">
            <div class="card-header border-bottom-dashed p-4">
                <h5 class="card-title fw-bold mb-0">Recent Alerts</h5>
            </div>
            <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                <ul class="list-group list-group-flush border-dashed px-3 py-2">
                    @forelse($notifications as $notification)
                    <li class="list-group-item bg-transparent text-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 avatar-xs">
                                <div class="avatar-title bg-info-subtle text-info rounded-circle shadow-sm">
                                    <i class="ri-notification-3-line"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1 d-block text-dark fw-medium">{{ $notification->title }}</h6>
                                <p class="text-muted fs-12 mb-0">{{ $notification->message }}</p>
                                <p class="text-muted fs-11 mb-0 mt-1"><i class="ri-time-line"></i> {{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item bg-transparent text-center text-muted py-4 border-0">
                        <i class="ri-check-double-line text-success fs-24 d-block mb-2"></i> All caught up! No recent alerts.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection