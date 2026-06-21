@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0 fw-bold">Booking Reference: <span class="text-primary">#{{ $booking->booking_number }}</span></h4>
            <div class="page-title-right d-flex gap-2">
                @if(in_array($booking->status, ['driver_assigned', 'started']))
                <a href="{{ route('traveller.booking.track', $booking->id) }}" class="btn btn-success shadow-sm rounded-pill px-4 bg-gradient">
                    <i class="ri-map-pin-user-fill align-bottom me-1"></i> Track Driver
                </a>
                @endif
                <a href="{{ route('traveller.bookings') }}" class="btn btn-soft-secondary rounded-pill px-3">
                    <i class="ri-arrow-left-line align-bottom me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-transparent py-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold mb-0">Ride Details</h5>
                {!! $booking->status_badge !!}
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-success text-white shadow-sm mb-4">
                        <i class="ri-checkbox-circle-line me-2"></i> {{ session('success') }}
                    </div>
                @endif
                
                <ul class="timeline-with-icons d-flex flex-column gap-4 ms-2 list-unstyled relative">
                    <style>
                        .timeline-item { position: relative; padding-left: 2.5rem; }
                        .timeline-item::before { content: ''; position: absolute; left: 1rem; top: 1.5rem; bottom: -2rem; width: 2px; background: #eef0f3; z-index: 1; }
                        .timeline-item:last-child::before { display: none; }
                        .timeline-icon { position: absolute; left: 0; top: 0; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2; margin-left: 0; font-size: 1rem; }
                    </style>
                    <li class="timeline-item">
                        <div class="timeline-icon bg-success-subtle text-success border border-white border-4 shadow-sm">
                            <i class="ri-map-pin-line"></i>
                        </div>
                        <h6 class="fw-bold fs-15 mb-1">{{ $booking->pickup_location }}</h6>
                        <p class="text-muted mb-0 fs-13"><i class="ri-time-line align-middle me-1"></i> {{ $booking->pickup_datetime->format('l, d M Y - h:i A') }}</p>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-icon bg-danger-subtle text-danger border border-white border-4 shadow-sm">
                            <i class="ri-map-pin-fill"></i>
                        </div>
                        <h6 class="fw-bold fs-15 mb-1">{{ $booking->drop_location }}</h6>
                        <p class="text-muted mb-0 fs-13"><i class="ri-time-line align-middle me-1"></i> {{ $booking->drop_datetime->format('l, d M Y - h:i A') }}</p>
                    </li>
                </ul>

                <hr class="border-dashed my-4">

                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="text-muted text-uppercase fw-semibold mb-3 fs-11">Payment Information</h6>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Payment Method</span>
                                <span class="fw-medium text-dark">{{ ucfirst($booking->payment_method) }}</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Estimated Fare</span>
                                <span class="fw-medium text-dark">₹{{ $booking->estimated_fare }}</span>
                            </li>
                            @if($booking->status == 'completed')
                            <li class="d-flex justify-content-between border-top border-top-dashed pt-2 mt-1">
                                <span class="text-muted fw-bold">Final Total</span>
                                <span class="text-primary fw-bold fs-16">₹{{ $booking->final_fare }}</span>
                            </li>
                            @endif
                        </ul>
                    </div>
                    <div class="col-sm-6 border-start border-start-dashed ps-sm-4 mt-4 mt-sm-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-3 fs-11">Special Requirements</h6>
                        <p class="text-dark mb-0 fs-13 bg-light-subtle p-3 rounded border border-light">{{ $booking->special_notes ?? 'No special requests provided.' }}</p>
                    </div>
                </div>

                @if(in_array($booking->status, ['pending', 'confirmed']))
                <div class="mt-5 text-end border-top border-top-dashed pt-4">
                    <button type="button" class="btn btn-outline-danger shadow-none rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        Cancelar Ride / Request
                    </button>
                    <div class="fw-medium fs-12 text-muted mt-2"><i class="ri-error-warning-line align-bottom text-warning me-1"></i> Cancellation policies apply after confirmation.</div>
                </div>
                @endif
                
                @if($booking->status == 'completed' && !$booking->review)
                <div class="mt-5 border-top border-top-dashed pt-4">
                    <h5 class="fw-bold mb-3">Rate Your Ride Experience</h5>
                    <form action="{{ route('traveller.booking.review', $booking->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="star-rating d-inline-flex gap-2 flex-row-reverse">
                                <input type="radio" id="star5" name="rating" value="5" class="d-none" required /><label for="star5" title="5 stars" class="fs-24 cursor-pointer text-muted"><i class="ri-star-fill"></i></label>
                                <input type="radio" id="star4" name="rating" value="4" class="d-none" /><label for="star4" title="4 stars" class="fs-24 cursor-pointer text-muted"><i class="ri-star-fill"></i></label>
                                <input type="radio" id="star3" name="rating" value="3" class="d-none" /><label for="star3" title="3 stars" class="fs-24 cursor-pointer text-muted"><i class="ri-star-fill"></i></label>
                                <input type="radio" id="star2" name="rating" value="2" class="d-none" /><label for="star2" title="2 stars" class="fs-24 cursor-pointer text-muted"><i class="ri-star-fill"></i></label>
                                <input type="radio" id="star1" name="rating" value="1" class="d-none" /><label for="star1" title="1 star" class="fs-24 cursor-pointer text-muted"><i class="ri-star-fill"></i></label>
                            </div>
                            <style>
                                .star-rating input:checked ~ label, 
                                .star-rating label:hover, 
                                .star-rating label:hover ~ label { color: #ffb800 !important; }
                            </style>
                        </div>
                        <div class="mb-3">
                            <textarea name="comment" class="form-control bg-light border-0" rows="3" placeholder="Tell us about the driver, the car, and your journey..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary bg-gradient shadow rounded-pill px-4">Submit Feedback</button>
                    </form>
                </div>
                @endif
                
                @if($booking->status == 'completed' && $booking->review)
                <div class="mt-5 border-top border-top-dashed pt-4">
                    <h5 class="fw-bold mb-3">Your Feedback</h5>
                    <div class="p-4 bg-light rounded-3 border border-dashed">
                        <div class="text-warning fs-18 mb-2">
                            @for($i=1; $i<=5; $i++)
                                <i class="ri-star-{{ $i <= $booking->review->rating ? 'fill' : 'line' }}"></i>
                            @endfor
                        </div>
                        <p class="text-muted fst-italic mb-0">"{{ $booking->review->comment ?? 'No comment provided.' }}"</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Sidebar (Car & Driver Details) -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <!-- Driver Info -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-primary py-3">
                <h6 class="card-title text-white mb-0 fw-semibold"><i class="ri-steering-2-line align-bottom me-2 text-white"></i>Driver Information</h6>
            </div>
            <div class="card-body p-4 text-center">
                @if($booking->driver)
                    <div class="avatar-xl mx-auto mb-3 position-relative mt-2">
                        @if($booking->driver->profile_photo)
                            <img src="{{ asset('storage/' . $booking->driver->profile_photo) }}" alt="" class="rounded-circle img-thumbnail shadow-sm object-cover" style="width: 100px; height: 100px;">
                        @else
                            <div class="rounded-circle bg-light d-flex justify-content-center align-items-center shadow-sm" style="width: 100px; height: 100px;">
                                <span class="fs-32 text-primary fw-bold">{{ strtoupper(substr($booking->driver->user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <span class="position-absolute bottom-0 end-0 translate-middle p-1 bg-success border border-light rounded-circle shadow" style="padding: .4rem!important;"><span class="visually-hidden">Online</span></span>
                    </div>
                    
                    <h5 class="fw-bold fs-16 mb-1">{{ $booking->driver->user->name }}</h5>
                    <div class="d-flex justify-content-center gap-1 text-warning fs-12 mb-3">
                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-half-fill"></i>
                        <span class="text-muted ms-1">(4.8)</span>
                    </div>
                    
                    <div class="d-flex justify-content-center gap-3 w-100">
                        <a href="tel:{{ $booking->driver->phone }}" class="btn btn-outline-success btn-icon rounded-circle shadow-sm" data-bs-toggle="tooltip" title="Call Driver">
                            <i class="ri-phone-fill fs-18"></i>
                        </a>
                        <a href="https://wa.me/91{{ $booking->driver->phone }}" target="_blank" class="btn btn-outline-success btn-icon rounded-circle shadow-sm" data-bs-toggle="tooltip" title="WhatsApp">
                            <i class="ri-whatsapp-line fs-18"></i>
                        </a>
                        @if(in_array($booking->status, ['driver_assigned', 'started']))
                        <a href="{{ route('traveller.booking.track', $booking->id) }}" class="btn btn-primary shadow-sm bg-gradient px-4 rounded-pill d-flex align-items-center justify-content-center flex-grow-1" style="max-width: 140px;">
                            Track Me
                        </a>
                        @endif
                    </div>
                @else
                    <div class="py-4">
                        <div class="avatar-lg mx-auto mb-3 text-warning opacity-75">
                            <i class="ri-time-line" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="fw-bold">Assigning You a Driver</h6>
                        <p class="text-muted fs-13 mb-0 px-2 mt-2">We've received your request and are locating the perfect driver-partner for you.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Car Info -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-dark py-3">
                <h6 class="card-title text-white mb-0 fw-semibold"><i class="ri-car-line align-bottom me-2 text-white"></i>Vehicle Selected</h6>
            </div>
            <div class="card-body p-0">
                <img src="{{ $booking->car->main_image }}" class="img-fluid w-100 object-cover" style="height: 180px;" alt="{{ $booking->car->name }}">
                <div class="p-4 bg-light-subtle">
                    <h5 class="fw-bold mb-1">{{ $booking->car->brand }} {{ $booking->car->name }}</h5>
                    <p class="text-muted fs-13">{{ $booking->car->car_type }} • {{ $booking->car->seats }} Seater • {{ ucfirst($booking->car->transmission) }}</p>
                    
                    @if($booking->driver)
                    <div class="mt-3 text-center border p-3 rounded" style="background: repeating-linear-gradient(45deg, #f8f9fa, #f8f9fa 10px, #fff 10px, #fff 20px);">
                        <span class="fs-12 text-muted fw-bold text-uppercase d-block mb-1">Registration No.</span>
                        <h4 class="fw-bold fs-20 text-dark mb-0 font-monospace">{{ mb_strtoupper($booking->car->car_number) }}</h4>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 16px; overflow: hidden;">
            <form action="{{ route('traveller.booking.cancel', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger-subtle p-4 border-0">
                    <h5 class="modal-title fw-bold text-danger">Cancel This Ride?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <div class="bg-light-subtle border border-light rounded p-3 mb-4">
                        <i class="ri-information-line text-warning align-bottom me-2 fs-18"></i> 
                        <span class="fs-13 text-muted">Are you sure you want to cancel? If the driver is already on their way, cancellation fees may apply based on our policy.</span>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark fs-14">Reason for cancellation <span class="text-danger">*</span></label>
                        <select name="reason_preset" class="form-select bg-light border-0 shadow-none mb-3" required onchange="if(this.value=='Other') { document.getElementById('custom_reason').classList.remove('d-none'); document.getElementById('custom_reason').focus(); } else { document.getElementById('custom_reason').classList.add('d-none'); document.getElementById('custom_reason').value=this.value; }">
                            <option value="">Select a reason...</option>
                            <option value="Change in plans">Change in plans</option>
                            <option value="Found another ride">Found another alternative</option>
                            <option value="Driver taking too long">Driver taking too long to assign</option>
                            <option value="Selected wrong details">Selected wrong dates or location</option>
                            <option value="Other">Other reason (Type below)</option>
                        </select>
                        <textarea id="custom_reason" name="reason" class="form-control bg-light border-0 d-none" rows="3" placeholder="Please elaborate..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 bg-white d-flex">
                    <button type="button" class="btn btn-light rounded-pill px-4 flex-grow-1" data-bs-dismiss="modal">Keep My Ride</button>
                    <button type="submit" class="btn btn-danger shadow px-4 flex-grow-1" style="border-radius: 8px;">Yes, Cancel Ride</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
