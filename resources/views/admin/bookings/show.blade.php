@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Booking Details: <span class="text-primary">#{{ $booking->booking_number }}</span></h4>
            <div class="page-title-right">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-light"><i class="ri-arrow-left-line me-1"></i> Back to Bookings</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-bottom align-items-center d-flex">
                <h4 class="card-title fw-bold mb-0 flex-grow-1">Ride Information</h4>
                <div class="flex-shrink-0">
                    {!! $booking->status_badge !!}
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-success text-white">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger border-0 bg-danger text-white">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 border border-dashed rounded bg-light-subtle">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2">Pickup Details</h6>
                            <p class="fs-15 mb-1 fw-medium"><i class="ri-map-pin-line text-success fs-16 me-1 align-bottom"></i> {{ $booking->pickup_location }}</p>
                            <p class="text-muted mb-0"><i class="ri-calendar-line fs-14 me-1 align-bottom"></i> {{ $booking->pickup_datetime->format('d M, Y h:i A') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-3 mt-sm-0">
                        <div class="p-3 border border-dashed rounded bg-light-subtle">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2">Drop Details</h6>
                            <p class="fs-15 mb-1 fw-medium"><i class="ri-map-pin-fill text-danger fs-16 me-1 align-bottom"></i> {{ $booking->drop_location }}</p>
                            <p class="text-muted mb-0"><i class="ri-calendar-event-line fs-14 me-1 align-bottom"></i> {{ $booking->drop_datetime->format('d M, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <h5 class="fs-15 mb-3">Fare Details</h5>
                <div class="table-responsive">
                    <table class="table table-borderless table-sm mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted">Estimated Distance :</td>
                                <td class="text-end fw-medium">{{ $booking->estimated_km ? $booking->estimated_km . ' km' : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Fare Type :</td>
                                <td class="text-end fw-medium">{{ $booking->fare_type == 'per_km' ? 'Per Kilometer' : 'Per Day' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Estimated Fare :</td>
                                <td class="text-end fw-medium">₹{{ $booking->estimated_fare }}</td>
                            </tr>
                            @if($booking->actual_km)
                            <tr>
                                <td class="text-muted">Actual Distance :</td>
                                <td class="text-end fw-medium">{{ $booking->actual_km }} km</td>
                            </tr>
                            @endif
                            <tr class="border-top border-top-dashed mt-2">
                                <th class="fs-15 py-3">Total Amount :</th>
                                <th class="text-end fs-15 py-3 text-primary">₹{{ $booking->final_fare }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($booking->special_notes)
                <div class="mt-4 border-top border-top-dashed pt-3">
                    <h5 class="fs-15 mb-2">Special Notes</h5>
                    <p class="text-muted mb-0">{{ $booking->special_notes }}</p>
                </div>
                @endif
                
                @if($booking->cancellation_reason)
                <div class="mt-4 border-top border-top-dashed pt-3">
                    <h5 class="fs-15 mb-2 text-danger">Cancellation Reason</h5>
                    <p class="text-danger mb-0">{{ $booking->cancellation_reason }}</p>
                </div>
                @endif
            </div>
        </div>
        
        {{-- Booking Administration Actions --}}
        <div class="card border-0 shadow-sm mt-4" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-bottom">
                <h4 class="card-title fw-bold mb-0">Manage Ride</h4>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @if($booking->status == 'pending')
                    <form action="{{ route('admin.bookings.confirm', $booking->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success"><i class="ri-check-line align-bottom me-1"></i> Confirm Booking</button>
                    </form>
                    @endif
                    
                    @if(in_array($booking->status, ['confirmed', 'pending']))
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignDriverModal">
                        <i class="ri-user-add-line align-bottom me-1"></i> Assign Driver
                    </button>
                    @endif
                    
                    @if(in_array($booking->status, ['pending', 'confirmed', 'driver_assigned']))
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="ri-close-line align-bottom me-1"></i> Cancel Ride
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
        <!-- Traveller Details -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="card-title mb-0">Traveller Details</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-lg mx-auto mb-3">
                    <div class="avatar-title bg-light text-primary rounded-circle shadow">
                        <i class="ri-user-3-fill fs-24"></i>
                    </div>
                </div>
                <h5 class="fs-16 mb-1">{{ $booking->traveller->name ?? 'Unknown' }}</h5>
                <p class="text-muted mb-3">{{ $booking->traveller->email ?? '' }}</p>
                
                <div class="p-3 bg-light-subtle rounded mt-3 text-start">
                    <div class="d-flex align-items-center mb-2">
                        <div class="flex-shrink-0">
                            <i class="ri-phone-fill text-muted fs-16"></i>
                        </div>
                        <div class="flex-grow-1 ms-2 fw-medium">
                            <a href="tel:{{ $booking->traveller->phone ?? '' }}">{{ $booking->traveller->phone ?? 'No Phone Provided' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Driver & Car Details -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="card-title mb-0">Assigned Driver & Car</h5>
            </div>
            <div class="card-body">
                @if($booking->driver)
                <div class="d-flex align-items-center mb-4">
                    <div class="flex-shrink-0">
                        @if($booking->driver->profile_photo)
                            <img src="{{ asset('storage/' . $booking->driver->profile_photo) }}" alt="" class="avatar-md rounded-circle object-cover shadow-sm">
                        @else
                            <div class="avatar-md rounded-circle bg-info-subtle text-info d-flex justify-content-center align-items-center fs-20 fw-bold">
                                {{ strtoupper(substr($booking->driver->user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="fs-15 mb-1"><a href="{{ route('admin.drivers.show', $booking->driver->id) }}" class="text-dark">{{ $booking->driver->user->name }}</a></h6>
                        <p class="text-muted mb-0"><i class="ri-phone-line me-1 align-bottom"></i> {{ $booking->driver->phone }}</p>
                    </div>
                </div>
                
                <div class="p-3 border rounded border-dashed d-flex align-items-center bg-light-subtle">
                    @if($booking->car->main_image)
                        <img src="{{ $booking->car->main_image }}" class="rounded avatar-md object-cover me-3" alt="Car Image">
                    @else
                        <div class="avatar-md rounded bg-secondary-subtle text-secondary d-flex justify-content-center align-items-center me-3">
                            <i class="ri-car-fill fs-24"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><a href="{{ route('admin.cars.show', $booking->car->id) }}" class="text-dark">{{ $booking->car->brand }} {{ $booking->car->name }}</a></h6>
                        <span class="badge bg-dark">{{ $booking->car->car_number }}</span>
                    </div>
                </div>
                @else
                <div class="text-center py-4">
                    <div class="avatar-md mx-auto mb-3">
                        <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-24">
                            <i class="ri-user-unfollow-line"></i>
                        </div>
                    </div>
                    <h5 class="fs-15 text-muted">No Driver Assigned</h5>
                    <p class="text-muted">A driver has not been assigned to this ride yet.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Assign Driver Modal --}}
<div class="modal fade" id="assignDriverModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden;">
            <form action="{{ route('admin.bookings.assign-driver', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-light border-bottom p-3">
                    <h5 class="modal-title">Assign Driver & Car</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Select Driver</label>
                        <select name="driver_id" class="form-select select2 w-100" required>
                            <option value="">Select a ready driver...</option>
                            @foreach($availableDrivers as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->user->name }} ({{ $driver->phone }}) - {{ $driver->car ? $driver->car->car_number : 'No Car' }}</option>
                            @endforeach
                        </select>
                        <div class="text-muted mt-2 fs-12">Note: Only approved drivers are shown here.</div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3 bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary bg-gradient shadow-sm">Assign Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Cancel Modal --}}
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden;">
            <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger-subtle border-bottom p-3">
                    <h5 class="modal-title text-danger">Cancel Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Cancellation Reason <span class="text-danger">*</span></label>
                        <textarea name="cancellation_reason" class="form-control" rows="3" required placeholder="Reason for cancelling this ride..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($('.select2').length) {
            $('.select2').select2({
                dropdownParent: $('#assignDriverModal')
            });
        }
    });
</script>
@endpush
