@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Car: {{ $car->brand }} {{ $car->name }}</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-light"><i class="ri-arrow-left-line me-1"></i> Back to Fleet</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Brand/Make</label>
                            <input type="text" name="brand" class="form-control" value="{{ $car->brand }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Model Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $car->name }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Manufacturing Year / Trim</label>
                            <input type="text" name="model" class="form-control" value="{{ $car->model }}" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Registration Number</label>
                            <input type="text" name="car_number" class="form-control" value="{{ $car->car_number }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Car Type</label>
                            <select name="car_type" class="form-select select2" required>
                                <option value="sedan" @selected($car->car_type == 'sedan')>Sedan</option>
                                <option value="suv" @selected($car->car_type == 'suv')>SUV</option>
                                <option value="hatchback" @selected($car->car_type == 'hatchback')>Hatchback</option>
                                <option value="minivan" @selected($car->car_type == 'minivan')>Minivan</option>
                                <option value="luxury" @selected($car->car_type == 'luxury')>Luxury</option>
                                <option value="electric" @selected($car->car_type == 'electric')>Electric</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Seating Capacity</label>
                            <input type="number" name="seats" class="form-control" min="1" max="20" required value="{{ $car->seats }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Price Per Km (₹)</label>
                            <input type="number" step="0.01" name="price_per_km" class="form-control" value="{{ $car->price_per_km }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Price Per Day (₹)</label>
                            <input type="number" step="0.01" name="price_per_day" class="form-control" value="{{ $car->price_per_day }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="available" @selected($car->status == 'available')>Available</option>
                                <option value="booked" @selected($car->status == 'booked')>Booked</option>
                                <option value="maintenance" @selected($car->status == 'maintenance')>Maintenance</option>
                                <option value="inactive" @selected($car->status == 'inactive')>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Assign Driver (Optional)</label>
                            <select name="driver_id" class="form-select select2">
                                <option value="">Select a driver...</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" @selected($car->driver_id == $driver->id)>{{ $driver->user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Main Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @if($car->image)
                                <div class="mt-2 text-muted">Current image: <img src="{{ $car->main_image }}" width="50" class="rounded"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mb-4">
                <button type="submit" class="btn btn-info btn-label px-4 shadow-sm"><i class="ri-refresh-line label-icon align-middle fs-16 me-2"></i> Update Car</button>
            </div>
        </form>
    </div>
</div>
@endsection
