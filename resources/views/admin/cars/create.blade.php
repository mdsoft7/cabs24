@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add New Car</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-light"><i class="ri-arrow-left-line me-1"></i> Back to Fleet</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Car Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Brand/Make</label>
                            <input type="text" name="brand" class="form-control" required placeholder="e.g. Toyota">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Model Name</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Innova Crysta">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Manufacturing Year / Trim</label>
                            <input type="text" name="model" class="form-control" required placeholder="e.g. 2023 V">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Registration Number</label>
                            <input type="text" name="car_number" class="form-control" required placeholder="e.g. MH01 AB 1234">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Car Type</label>
                            <select name="car_type" class="form-select select2" required>
                                <option value="sedan">Sedan</option>
                                <option value="suv">SUV</option>
                                <option value="hatchback">Hatchback</option>
                                <option value="minivan">Minivan</option>
                                <option value="luxury">Luxury</option>
                                <option value="electric">Electric</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Seating Capacity</label>
                            <input type="number" name="seats" class="form-control" min="1" max="20" required value="4">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Price Per Km (₹)</label>
                            <input type="number" step="0.01" name="price_per_km" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price Per Day (₹)</label>
                            <input type="number" step="0.01" name="price_per_day" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Assign Driver (Optional)</label>
                            <select name="driver_id" class="form-select select2">
                                <option value="">Select a driver...</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->user->name }} ({{ $driver->phone }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Main Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mb-4">
                <button type="submit" class="btn btn-primary btn-label px-4 bg-gradient shadow-sm"><i class="ri-save-line label-icon align-middle fs-16 me-2"></i> Save Car</button>
            </div>
        </form>
    </div>
</div>
@endsection
