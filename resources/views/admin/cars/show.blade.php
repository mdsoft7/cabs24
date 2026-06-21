@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Car Details</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-soft-secondary px-3 rounded-pill"><i class="ri-arrow-left-line me-1"></i> Back to Cars</a>
                <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-primary px-3 rounded-pill shadow-sm"><i class="ri-edit-2-line me-1"></i> Edit Car</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-0">
                <div class="position-relative">
                    @if($car->main_image)
                        <img src="{{ $car->main_image }}" class="img-fluid w-100 object-cover" style="height: 350px;" alt="{{ $car->name }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                            <i class="ri-image-line text-muted" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                    <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                        <div class="d-flex justify-content-between align-items-end">
                            <div>
                                <span class="badge bg-white text-dark mb-2 px-2 py-1 fs-12 fw-bold text-uppercase">{{ $car->brand }}</span>
                                <h2 class="text-white fw-bold mb-0">{{ $car->name }}</h2>
                                <p class="text-white-75 mb-0">{{ $car->model }}</p>
                            </div>
                            <div class="text-end">
                                <span class="badge {{ $car->status == 'available' ? 'bg-success' : ($car->status == 'booked' ? 'bg-primary' : ($car->status == 'maintenance' ? 'bg-warning' : 'bg-danger')) }} fs-14 pb-1 mb-2 shadow px-3 py-2 rounded-pill">{{ ucfirst($car->status) }}</span>
                                <h4 class="text-white fw-bold mb-0 shadow-sm border border-light border-opacity-25 px-3 py-2 rounded bg-dark bg-opacity-50" style="font-family: monospace; letter-spacing: 2px;">{{ mb_strtoupper($car->car_number) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 bg-light-subtle">
                    <h5 class="fw-bold mb-3">Vehicle Specifications</h5>
                    <div class="row g-4">
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center bg-white p-3 rounded shadow-sm border border-light">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded">
                                        <i class="ri-car-line fs-20"></i>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Type</span>
                                    <h6 class="mb-0 fw-bold">{{ ucfirst($car->car_type) }}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center bg-white p-3 rounded shadow-sm border border-light">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded">
                                        <i class="ri-user-3-line fs-20"></i>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Seats</span>
                                    <h6 class="mb-0 fw-bold">{{ $car->seats }}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center bg-white p-3 rounded shadow-sm border border-light">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded">
                                        <i class="ri-settings-4-line fs-20"></i>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Transmission</span>
                                    <h6 class="mb-0 fw-bold">{{ ucfirst($car->transmission ?? 'Auto') }}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center bg-white p-3 rounded shadow-sm border border-light">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded">
                                        <i class="ri-gas-station-line fs-20"></i>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Fuel</span>
                                    <h6 class="mb-0 fw-bold">{{ ucfirst($car->fuel_type ?? 'Petrol') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($car->description)
                    <div class="mt-4 pt-4 border-top border-top-dashed">
                        <h6 class="fw-semibold text-muted text-uppercase fs-12 mb-2">Description</h6>
                        <p class="text-dark mb-0 fs-14">{{ $car->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3 px-4 px-4-2">
                <h5 class="fw-bold mb-0">Recent Trips with this Car</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap mb-0 align-middle">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="ps-4">Trip #</th>
                                <th>Traveller</th>
                                <th>Date</th>
                                <th>Fare</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($car->bookings->take(5) as $booking)
                            <tr>
                                <td class="ps-4 fw-medium text-primary"><a href="{{ route('admin.bookings.show', $booking->id) }}">#{{ $booking->booking_number }}</a></td>
                                <td>{{ $booking->traveller->name ?? 'Unknown' }}</td>
                                <td>{{ $booking->pickup_datetime->format('d M, Y') }}</td>
                                <td>₹{{ $booking->final_fare }}</td>
                                <td>{!! $booking->status_badge !!}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No trips found for this vehicle.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Assigned Driver -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-dark text-white p-3">
                <h6 class="card-title text-white mb-0 fw-semibold"><i class="ri-steering-2-line me-2 align-bottom"></i>Assigned Driver</h6>
            </div>
            <div class="card-body p-4 text-center">
                @if($car->driver)
                    <div class="avatar-lg mx-auto mb-3">
                        @if($car->driver->profile_photo)
                            <img src="{{ asset('storage/' . $car->driver->profile_photo) }}" alt="" class="rounded-circle img-thumbnail shadow-sm object-cover" style="width: 80px; height: 80px;">
                        @else
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle shadow-sm fw-bold fs-24">
                                {{ strtoupper(substr($car->driver->user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h5 class="fw-bold mb-1"><a href="{{ route('admin.drivers.show', $car->driver->id) }}" class="text-dark">{{ $car->driver->user->name }}</a></h5>
                    <p class="text-muted fs-13 mb-3"><i class="ri-phone-line me-1 align-bottom"></i> {{ $car->driver->phone }}</p>
                    
                    <button class="btn btn-outline-primary btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#assignDriverModal">Change Driver</button>
                @else
                    <div class="avatar-lg mx-auto mb-3 text-warning opacity-75">
                        <i class="ri-steering-fill" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">No Driver Assigned</h6>
                    <p class="text-muted fs-13 mb-3">This car is currently unattended.</p>
                    <button class="btn btn-primary rounded-pill px-4 shadow-sm bg-gradient" data-bs-toggle="modal" data-bs-target="#assignDriverModal">Assign Driver Now</button>
                @endif
            </div>
        </div>

        <!-- Pricing info -->
        <div class="card shadow-sm border-0 border-top border-4" style="border-radius: 12px; border-color: var(--vz-success)!important;">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted text-uppercase fw-bold fs-11 mb-4">Pricing Strategy</h6>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="bg-success-subtle rounded p-3 text-center border border-dashed border-success h-100 d-flex flex-column justify-content-center">
                            <span class="fs-11 text-success fw-bold text-uppercase d-block mb-1">Per Kilometre</span>
                            <h4 class="fw-bold text-success mb-0">₹{{ $car->price_per_km }}</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-primary-subtle rounded p-3 text-center border border-dashed border-primary h-100 d-flex flex-column justify-content-center">
                            <span class="fs-11 text-primary fw-bold text-uppercase d-block mb-1">Per Day</span>
                            <h4 class="fw-bold text-primary mb-0">₹{{ $car->price_per_day }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Driver Modal -->
<div class="modal fade" id="assignDriverModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px;">
            <form action="{{ route('admin.cars.assign-driver', $car->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-light p-4 border-0 pb-3">
                    <h5 class="modal-title fw-bold">Assign Driver to Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 pt-2">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted">Select Approved Driver <span class="text-danger">*</span></label>
                        <select name="driver_id" class="form-select bg-light border-0 shadow-none py-2" required>
                            <option value="">Choose...</option>
                            @php $availableDrivers = \App\Models\Driver::with('user')->where('status','approved')->get(); @endphp
                            @foreach($availableDrivers as $d)
                                <option value="{{ $d->id }}" {{ $car->driver_id == $d->id ? 'selected' : '' }}>{{ $d->user->name }} ({{ $d->phone }})</option>
                            @endforeach
                        </select>
                        <div class="form-text mt-2"><i class="ri-information-line"></i> Only approved drivers appear in this list.</div>
                    </div>
                </div>
                <div class="modal-footer p-3 border-0 bg-light-subtle d-flex justify-content-end">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Save / Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
