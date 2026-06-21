@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">My Profile</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-4 text-center border-bottom border-bottom-dashed">
                <div class="avatar-xl mx-auto mb-3">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle shadow-sm fw-bold fs-36">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
                <h5 class="fw-bold mb-1 fs-18">{{ $user->name }}</h5>
                <p class="text-muted fs-14 mb-0"><i class="ri-mail-line me-1 align-bottom"></i> {{ $user->email }}</p>
            </div>
            <div class="card-body p-4 bg-light-subtle pb-0">
                <h6 class="text-muted text-uppercase fw-semibold mb-3 fs-11">Account Details</h6>
                <ul class="list-unstyled mb-0 pb-4">
                    <li class="d-flex mb-3">
                        <i class="ri-phone-fill fs-18 text-muted me-3 mt-1"></i>
                        <div>
                            <span class="d-block text-muted fs-12 mb-1">Phone Number</span>
                            <span class="fw-medium text-dark">{{ $profile->phone ?? 'Not Provided' }}</span>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="ri-map-pin-fill fs-18 text-muted me-3 mt-1"></i>
                        <div>
                            <span class="d-block text-muted fs-12 mb-1">City</span>
                            <span class="fw-medium text-dark">{{ $profile->city ?? 'Not Provided' }}</span>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="ri-calendar-event-fill fs-18 text-muted me-3 mt-1"></i>
                        <div>
                            <span class="d-block text-muted fs-12 mb-1">Member Since</span>
                            <span class="fw-medium text-dark">{{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-xl-9">
        @if(session('success'))
            <div class="alert alert-success border-0 bg-success text-white shadow-sm mb-4">
                <i class="ri-check-line me-2 align-bottom fs-16"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-bottom p-4">
                <h5 class="card-title fw-bold mb-0">Edit Profile Information</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('traveller.profile.update') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light-subtle shadow-sm border-light" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Email Address</label>
                            <input type="email" class="form-control form-control-lg bg-light text-muted border-light border-dashed shadow-none" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Phone Number</label>
                            <div class="input-group input-group-lg shadow-sm">
                                <span class="input-group-text bg-white border-light text-muted"><i class="ri-phone-line"></i></span>
                                <input type="text" name="phone" class="form-control bg-light-subtle border-light border-start-0 ps-0" value="{{ old('phone', $profile->phone) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Date of Birth</label>
                            <div class="input-group input-group-lg shadow-sm">
                                <span class="input-group-text bg-white border-light text-muted"><i class="ri-calendar-line"></i></span>
                                <input type="date" name="dob" class="form-control bg-light-subtle border-light border-start-0 ps-0" value="{{ old('dob', $profile->dob ? \Carbon\Carbon::parse($profile->dob)->format('Y-m-d') : '') }}">
                            </div>
                        </div>
                        
                        <div class="col-md-12 mt-4 pt-3 border-top border-top-dashed">
                            <h6 class="text-muted text-uppercase fw-semibold mb-3 fs-12">Residential Details</h6>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-medium text-muted">Full Address</label>
                            <textarea name="address" class="form-control shadow-sm bg-light-subtle border-light" rows="3">{{ old('address', $profile->address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">City</label>
                            <input type="text" name="city" class="form-control shadow-sm bg-light-subtle border-light" value="{{ old('city', $profile->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">State</label>
                            <input type="text" name="state" class="form-control shadow-sm bg-light-subtle border-light" value="{{ old('state', $profile->state) }}">
                        </div>
                    </div>

                    <div class="mt-5 text-end border-top border-top-dashed pt-4">
                        <button type="submit" class="btn btn-primary btn-lg shadow rounded-pill px-5">
                            <i class="ri-save-line me-2 align-bottom"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
