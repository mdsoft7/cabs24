@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
            <h4 class="mb-sm-0 fw-bold"><i class="ri-notification-3-line text-primary me-2 align-bottom"></i>My Notifications</h4>
            <div class="page-title-right">
                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fs-13"><i class="ri-checkbox-circle-line pb-1 me-1"></i> All Caught Up</span>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-0">
                <ul class="list-group list-group-flush" style="border-radius: 12px; overflow: hidden;">
                    @forelse($notifications as $notification)
                    <li class="list-group-item px-4 py-3 {{ $notification->is_read ? 'bg-transparent' : 'bg-light-subtle border-start border-3 border-primary' }}">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 avatar-sm me-3 mt-1">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle shadow-sm fs-20">
                                    <i class="ri-information-line"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 text-dark fw-bold fs-15">{{ $notification->title }}</h6>
                                <p class="text-muted mb-2 fs-14">{{ $notification->message }}</p>
                                <div class="d-flex gap-2">
                                    <span class="badge bg-light text-muted fw-medium fs-11"><i class="ri-time-line align-bottom me-1"></i> {{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item bg-transparent text-center py-5">
                        <div class="avatar-xl mx-auto mb-3">
                            <div class="avatar-title bg-light text-muted rounded-circle fs-36 shadow-sm">
                                <i class="ri-notification-off-fill"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-1">No Notifications Yet</h5>
                        <p class="text-muted fs-14 mb-0">We will notify you when there's an update on your rides or profile.</p>
                    </li>
                    @endforelse
                </ul>
            </div>
            @if($notifications->hasPages())
            <div class="card-footer bg-transparent border-top p-4 d-flex justify-content-center">
                {{ $notifications->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
