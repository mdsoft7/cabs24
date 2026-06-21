@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
            <h4 class="mb-sm-0 fw-bold"><i class="ri-notification-badge-line text-primary me-2 align-bottom"></i>Alerts & Notifications</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
            <ul class="list-group list-group-flush">
                @forelse($notifications as $notification)
                <li class="list-group-item p-4 {{ $notification->is_read ? 'bg-transparent' : 'bg-light-subtle border-start border-3 border-primary' }}">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 mt-1 me-3">
                            @if(str_contains(strtolower($notification->title), 'booking') || str_contains(strtolower($notification->title), 'ride'))
                                <div class="avatar-title bg-success-subtle text-success rounded-circle shadow-sm" style="width: 48px; height: 48px;"><i class="ri-car-line fs-20"></i></div>
                            @elseif(str_contains(strtolower($notification->title), 'payment') || str_contains(strtolower($notification->title), 'earn'))
                                <div class="avatar-title bg-warning-subtle text-warning rounded-circle shadow-sm" style="width: 48px; height: 48px;"><i class="ri-money-rupee-circle-line fs-20"></i></div>
                            @else
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle shadow-sm" style="width: 48px; height: 48px;"><i class="ri-information-line fs-20"></i></div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 fw-bold fs-15 text-dark">{{ $notification->title }}</h6>
                                <span class="badge bg-light border text-muted px-2 fs-11"><i class="ri-time-line me-1 align-bottom"></i> {{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-muted mb-0 fs-14 lh-base">{{ $notification->message }}</p>
                        </div>
                    </div>
                </li>
                @empty
                <li class="list-group-item bg-transparent text-center py-5 border-0">
                    <i class="ri-check-double-line text-success fs-36 d-block mb-3"></i>
                    <h5 class="fw-bold fs-16 mb-1 text-dark">You're All Caught Up!</h5>
                    <p class="text-muted fs-14 mb-0">No new alerts at this time.</p>
                </li>
                @endforelse
            </ul>
            
            @if($notifications->hasPages())
            <div class="card-footer bg-light-subtle border-top border-dashed p-3 d-flex justify-content-center">
                {{ $notifications->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
