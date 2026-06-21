@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Booking Management</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-success text-white shadow-sm mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search booking ID or traveller name..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" @selected(request('status')=='pending')>Pending</option>
                            <option value="confirmed" @selected(request('status')=='confirmed')>Confirmed</option>
                            <option value="driver_assigned" @selected(request('status')=='driver_assigned')>Driver Assigned</option>
                            <option value="started" @selected(request('status')=='started')>Started / Complete</option>
                            <option value="completed" @selected(request('status')=='completed')>Completed</option>
                            <option value="cancelled" @selected(request('status')=='cancelled')>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="ri-search-line me-1"></i> Search</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Booking ID</th>
                                <th>Traveller</th>
                                <th>Route & Date</th>
                                <th>Driver / Car</th>
                                <th>Fare</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="fw-medium text-primary">{{ $booking->booking_number }}</span>
                                    <div class="text-muted fs-12">{{ $booking->created_at->format('d M Y') }}</div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $booking->traveller->name ?? 'Deleted User' }}</div>
                                    <div class="text-muted fs-12">{{ $booking->traveller->phone ?? '' }}</div>
                                </td>
                                <td>
                                    <div class="fs-13 text-truncate" style="max-width:200px;" title="{{ $booking->pickup_location }}"><i class="ri-map-pin-line text-success"></i> {{ $booking->pickup_location }}</div>
                                    <div class="fs-13 text-truncate mt-1" style="max-width:200px;" title="{{ $booking->drop_location }}"><i class="ri-map-pin-fill text-danger"></i> {{ $booking->drop_location }}</div>
                                    <div class="text-muted fs-12 mt-1"><i class="ri-calendar-line"></i> {{ $booking->pickup_datetime->format('d M, h:i A') }}</div>
                                </td>
                                <td>
                                    @if($booking->driver)
                                        <div class="fw-medium text-info">{{ $booking->driver->user->name }}</div>
                                        <div class="text-muted fs-12">{{ $booking->car->car_number ?? '' }}</div>
                                    @else
                                        <span class="text-danger fs-12 fw-medium">Not Assigned</span>
                                        @if($booking->status == 'confirmed')
                                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-soft-primary d-block mt-1">Assign Now</a>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">₹{{ $booking->final_fare }}</div>
                                    <div class="text-muted fs-12 badge bg-light text-dark">{{ ucfirst($booking->payment_method) }}</div>
                                </td>
                                <td>
                                    {!! $booking->status_badge !!}
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary btn-label"><i class="ri-eye-line label-icon"></i> View</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-4">No bookings found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
