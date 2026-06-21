@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Driver Profile</h4>
            <div class="page-title-right">
                <span class="badge {{ $profile->status == 'approved' ? 'bg-success' : ($profile->status == 'rejected' ? 'bg-danger' : 'bg-warning') }} shadow-sm px-3 py-2 fs-13">Status: {{ ucfirst($profile->status) }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        @if(session('success'))
            <div class="alert alert-success border-0 bg-success text-white shadow-sm mb-4">
                <i class="ri-check-line me-2 align-bottom fs-16"></i> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger border-0 bg-danger text-white shadow-sm mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('driver.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-dark text-white p-4">
                    <h5 class="card-title text-white mb-0 fw-semibold"><i class="ri-user-settings-line align-bottom me-2 text-white"></i>Personal Details</h5>
                </div>
                <div class="card-body p-4 bg-light-subtle">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg bg-white shadow-sm border-light" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Email Address (Cannot change)</label>
                            <input type="email" class="form-control form-control-lg bg-light text-muted border-light border-dashed shadow-none" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-muted">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control shadow-sm bg-white border-light" value="{{ old('phone', $profile->phone) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-muted">Aadhar / ID Number</label>
                            <input type="text" name="aadhar_number" class="form-control shadow-sm bg-white border-light" value="{{ old('aadhar_number', $profile->aadhar_number) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-muted">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control shadow-sm bg-white border-light" value="{{ old('date_of_birth', $profile->dob ? $profile->dob->format('Y-m-d') : '') }}">
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-medium text-muted">Full Address</label>
                            <textarea name="address" class="form-control shadow-sm bg-white border-light" rows="2">{{ old('address', $profile->address) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-muted">City</label>
                            <input type="text" name="city" class="form-control shadow-sm bg-white border-light" value="{{ old('city', $profile->city) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-muted">State</label>
                            <input type="text" name="state" class="form-control shadow-sm bg-white border-light" value="{{ old('state', $profile->state) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4 border-top border-4" style="border-radius: 12px; border-color: var(--vz-primary)!important;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom border-bottom-dashed pb-3"><i class="ri-file-user-line text-primary me-2"></i> Documents & Bio</h5>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Driving License Number <span class="text-danger">*</span></label>
                            <input type="text" name="license_number" class="form-control bg-white shadow-sm border-light" value="{{ old('license_number', $profile->license_number) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Short Bio / About Me</label>
                            <textarea name="bio" class="form-control bg-white shadow-sm border-light" rows="1" placeholder="Describe yourself to the passengers">{{ old('bio', $profile->bio) }}</textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted mb-3 d-block">Profile Photo</label>
                            <div class="d-flex align-items-center mb-3 bg-light-subtle p-3 rounded shadow-sm border border-dashed text-center d-flex flex-column" style="width: 150px; height: 150px; justify-content: center;">
                                @if($profile->profile_photo)
                                    <img src="{{ asset('storage/' . $profile->profile_photo) }}" alt="Profile Photo" class="img-fluid rounded border border-light shadow-sm bg-white object-cover" style="max-height: 100px;">
                                @else
                                    <i class="ri-image-add-line fs-36 text-muted mb-2"></i>
                                    <span class="fs-11 text-muted">No Photo</span>
                                @endif
                            </div>
                            <input type="file" name="profile_photo" class="form-control shadow-sm border-light" accept="image/*">
                            <div class="form-text mt-2"><i class="ri-information-line"></i> Square image recommended.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted mb-3 d-block">Driving License Document Image</label>
                            <div class="d-flex align-items-center mb-3 bg-light-subtle p-3 rounded shadow-sm border border-dashed text-center d-flex flex-column" style="width: 100%; height: 150px; justify-content: center;">
                                @if($profile->license_image)
                                    <img src="{{ asset('storage/' . $profile->license_image) }}" alt="License Document" class="img-fluid rounded border border-light shadow-sm bg-white object-cover" style="max-height: 100%;">
                                @else
                                    <i class="ri-file-search-line fs-36 text-muted mb-2"></i>
                                    <span class="fs-12 text-muted">No Document Uploaded</span>
                                @endif
                            </div>
                            <input type="file" name="license_image" class="form-control shadow-sm border-light" accept="image/*">
                            <div class="form-text mt-2"><i class="ri-shield-check-line text-success"></i> Keep documents up-to-date for smooth verification.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mb-5 pb-3">
                <button type="submit" class="btn btn-primary btn-lg shadow fs-16 px-5" style="border-radius: 8px;">
                    <i class="ri-save-line me-2 align-bottom"></i> Save Updates
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
