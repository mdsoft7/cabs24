@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Edit Driver: <span class="text-primary">{{ $driver->user->name }}</span></h4>
            <div class="page-title-right d-flex gap-2">
                <a href="{{ route('admin.drivers.show', $driver->id) }}" class="btn btn-soft-secondary px-3 rounded-pill"><i class="ri-arrow-left-line me-1"></i> Back to Profile</a>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        @if($errors->any())
            <div class="alert alert-danger border-0 bg-danger text-white shadow-sm mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.drivers.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-dark text-white p-4">
                    <h5 class="fw-semibold text-white d-flex align-items-center mb-0"><i class="ri-user-settings-fill fs-20 me-2 text-white"></i> Edit Driver Details</h5>
                </div>
                <div class="card-body p-4 bg-light-subtle">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg bg-white shadow-sm border-light" value="{{ old('name', $driver->user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Account Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select form-select-lg bg-white shadow-sm border-light" required>
                                <option value="pending" {{ $driver->status == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                <option value="approved" {{ $driver->status == 'approved' ? 'selected' : '' }}>Approved / Active</option>
                                <option value="rejected" {{ $driver->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="inactive" {{ $driver->status == 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control bg-white shadow-sm border-light" value="{{ old('phone', $driver->phone) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">License Number</label>
                            <input type="text" name="license_number" class="form-control bg-white shadow-sm border-light" value="{{ old('license_number', $driver->license_number) }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-medium text-muted">Address</label>
                            <textarea name="address" class="form-control bg-white shadow-sm border-light" rows="2">{{ old('address', $driver->address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">City</label>
                            <input type="text" name="city" class="form-control bg-white shadow-sm border-light" value="{{ old('city', $driver->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">State</label>
                            <input type="text" name="state" class="form-control bg-white shadow-sm border-light" value="{{ old('state', $driver->state) }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-medium text-muted">Update License Document</label>
                            <input type="file" name="license_image" class="form-control bg-white shadow-sm border-light" accept="image/*">
                            @if($driver->license_image)
                                <div class="mt-2 text-muted fs-12"><i class="ri-check-line text-success"></i> Previous document <a href="{{ asset('storage/'.$driver->license_image) }}" target="_blank">viewable here</a>. Uploading a new one will replace it.</div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top p-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.drivers.index') }}" class="btn btn-light rounded-pill px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary shadow rounded-pill px-5 bg-gradient">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
