@extends('layouts.app')

@section('title', 'Module Access Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Module Permissions</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Module Access</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0">
            <div class="card-header border-0 bg-soft-info py-3">
                <div class="d-flex align-items-center">
                    <h5 class="card-title mb-0 flex-grow-1 text-info fw-bold">
                        <i class="ri-shield-keyhole-line me-2"></i>User Access Management
                    </h5>
                    <div class="flex-shrink-0">
                        <span class="badge badge-soft-dark border">AJAX Sync Active</span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="accordion accordion-flush" id="userAccessAccordion">
                    @foreach($users as $user)
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="heading{{ $user->id }}">
                            <button class="accordion-button collapsed py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $user->id }}" aria-expanded="false" aria-controls="collapse{{ $user->id }}">
                                <div class="d-flex align-items-center w-100">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-xs">
                                            <span class="avatar-title rounded bg-soft-primary text-primary fs-12 uppercase fw-bold">
                                                {{ substr($user->name, 0, 1) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center">
                                            <h6 class="fs-14 mb-0 fw-semibold text-dark">{{ $user->name }}</h6>
                                            <span class="mx-2 text-muted opacity-50">|</span>
                                            <span class="badge badge-soft-{{ $user->user_type == 'admin' || $user->hasRole('admin') ? 'danger' : 'success' }} fs-11">
                                                {{ ucfirst($user->user_type ?? ($user->hasRole('admin') ? 'Admin' : 'Staff')) }}
                                            </span>
                                        </div>
                                        <div class="text-muted fs-12 mt-1">{{ $user->email }}</div>
                                    </div>
                                    <div class="flex-shrink-0 me-3 d-none d-md-block">
                                        <div class="text-muted fs-12">
                                            <i class="ri-checkbox-circle-line align-bottom text-success me-1"></i>
                                            {{ $user->modules->count() }} Modules Enabled
                                        </div>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="collapse{{ $user->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $user->id }}" data-bs-parent="#userAccessAccordion">
                            <div class="accordion-body bg-light bg-opacity-25 px-4">
                                <div class="row g-3">
                                    @php
                                        $userModuleIds = $user->modules->pluck('id')->toArray();
                                        $isAdmin = $user->hasRole('admin');
                                    @endphp
                                    
                                    @if($isAdmin)
                                    <div class="col-12">
                                        <div class="alert alert-soft-warning mb-2 py-2 fs-13 border-0">
                                            <i class="ri-error-warning-line me-2 align-middle fs-16"></i>
                                            Administrators have permanent access to all system modules.
                                        </div>
                                    </div>
                                    @endif

                                    @foreach($modules as $category => $categoryModules)
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="card shadow-none border mb-0 h-100">
                                            <div class="card-header bg-soft-secondary py-2 border-0">
                                                <h6 class="fs-12 text-uppercase fw-bold mb-0 text-muted">{{ $category ?: 'General' }}</h6>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="vstack gap-2">
                                                    @foreach($categoryModules as $module)
                                                    <div class="form-check form-check-info mb-0">
                                                        <input class="form-check-input module-toggle cursor-pointer" type="checkbox" 
                                                            id="mod_{{ $user->id }}_{{ $module->id }}"
                                                            data-user-id="{{ $user->id }}" 
                                                            data-module-id="{{ $module->id }}"
                                                            @if($isAdmin || in_array($module->id, $userModuleIds)) checked @endif
                                                            @if($isAdmin) disabled @endif>
                                                        <label class="form-check-label fs-13 cursor-pointer" for="mod_{{ $user->id }}_{{ $module->id }}">
                                                            <i class="{{ $module->icon }} text-muted me-1 small"></i> {{ $module->name }}
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .accordion-button:not(.collapsed) { background-color: rgba(64, 81, 137, 0.05); color: var(--vz-dark); box-shadow: none; }
    .accordion-button::after { background-size: 1rem; }
    .module-toggle:disabled { opacity: 0.8; cursor: not-allowed; }
    .cursor-pointer { cursor: pointer; }
    /* Ensure card doesn't overflow container */
    #userAccessAccordion { border-radius: 0.25rem; overflow: hidden; }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        $('.module-toggle').on('change', function() {
            const checkbox = $(this);
            const userId = checkbox.data('user-id');
            const moduleId = checkbox.data('module-id');
            const hasAccess = checkbox.is(':checked') ? 1 : 0;

            const parent = checkbox.parent();
            parent.addClass('opacity-50');

            $.ajax({
                url: "{{ route('admin.module-access.update') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: userId,
                    module_id: moduleId,
                    access: hasAccess
                },
                success: function(response) {
                    parent.removeClass('opacity-50');
                },
                error: function() {
                    parent.removeClass('opacity-50');
                    checkbox.prop('checked', !hasAccess);
                    alert('Error updating permission. Please try again.');
                }
            });
        });
    });
</script>
@endpush
