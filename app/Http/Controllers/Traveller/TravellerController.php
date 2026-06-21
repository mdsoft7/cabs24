<?php

namespace App\Http\Controllers\Traveller;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Notification;
use App\Models\Review;
use App\Models\Traveller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TravellerController extends Controller
{
    /** Shorthand: get the currently authenticated traveller record */
    private function traveller(): Traveller
    {
        /** @var Traveller $traveller */
        $traveller = Auth::guard('traveller')->user();
        return $traveller;
    }

    /* ============================================================
     *  Dashboard
     * ============================================================ */
    public function dashboard()
    {
        $traveller = $this->traveller();

        $totalBookings     = Booking::where('traveller_id', $traveller->id)->count();
        $activeBookings    = Booking::where('traveller_id', $traveller->id)->whereIn('status', ['pending','confirmed','driver_assigned','started'])->count();
        $completedBookings = Booking::where('traveller_id', $traveller->id)->where('status', 'completed')->count();
        $recentBookings    = Booking::with(['car', 'driver.user'])->where('traveller_id', $traveller->id)->latest()->limit(5)->get();
        $notifications     = collect(); // Notifications can be extended later

        return view('traveller.dashboard', compact('totalBookings', 'activeBookings', 'completedBookings', 'recentBookings', 'notifications'));
    }

    /* ============================================================
     *  Car Search
     * ============================================================ */
    public function searchCars(Request $request)
    {
        $request->validate([
            'pickup_location' => 'nullable|string',
            'drop_location'   => 'nullable|string',
            'pickup_date'     => 'nullable|date|after_or_equal:today',
        ]);

        $cars = Car::with('driver.user')
            ->where('status', 'available')
            ->when($request->car_type, fn($q) => $q->where('car_type', $request->car_type))
            ->when($request->seats, fn($q) => $q->where('seats', '>=', $request->seats))
            ->get();

        return view('traveller.search-results', compact('cars', 'request'));
    }

    /* ============================================================
     *  Booking
     * ============================================================ */
    public function bookingForm($carId, Request $request)
    {
        $car = Car::with('driver.user')->findOrFail($carId);
        return view('traveller.booking-form', compact('car', 'request'));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'car_id'          => 'required|exists:cars,id',
            'pickup_location' => 'required|string',
            'drop_location'   => 'required|string',
            'pickup_datetime' => 'required|date|after_or_equal:now',
            'drop_datetime'   => 'required|date|after_or_equal:pickup_datetime',
            'fare_type'       => 'required|in:per_km,per_day',
            'payment_method'  => 'required|in:online,cash',
            'estimated_fare'  => 'nullable|numeric',
        ]);

        $traveller = $this->traveller();
        $car       = Car::findOrFail($request->car_id);

        $booking = Booking::create([
            'booking_number'  => Booking::generateBookingNumber($traveller->phone ?? ''),
            'traveller_id'    => $traveller->id,
            'car_id'          => $car->id,
            'driver_id'       => $car->driver_id ? $car->driver->id ?? null : null,
            'pickup_location' => $request->pickup_location,
            'pickup_lat'      => $request->pickup_lat,
            'pickup_lng'      => $request->pickup_lng,
            'drop_location'   => $request->drop_location,
            'drop_lat'        => $request->drop_lat,
            'drop_lng'        => $request->drop_lng,
            'pickup_datetime' => $request->pickup_datetime,
            'drop_datetime'   => $request->drop_datetime,
            'estimated_km'    => $request->estimated_km,
            'estimated_fare'  => $request->estimated_fare,
            'final_fare'      => $request->estimated_fare,
            'fare_type'       => $request->fare_type,
            'payment_method'  => $request->payment_method,
            'special_notes'   => $request->special_notes,
            'status'          => 'pending',
        ]);

        return redirect()->route('traveller.booking.confirmation', $booking->id);
    }

    public function bookingConfirmation(Booking $booking)
    {
        if ($booking->traveller_id !== $this->traveller()->id) abort(403);
        $booking->load('car', 'driver.user');
        return view('traveller.booking-confirmation', compact('booking'));
    }

    public function myBookings()
    {
        $traveller = $this->traveller();
        $bookings  = Booking::with(['car', 'driver.user'])
            ->where('traveller_id', $traveller->id)
            ->latest()->paginate(10);
        return view('traveller.my-bookings', compact('bookings'));
    }

    public function bookingDetail(Booking $booking)
    {
        if ($booking->traveller_id !== $this->traveller()->id) abort(403);
        $booking->load('car', 'driver.user', 'review');
        return view('traveller.booking-detail', compact('booking'));
    }

    public function cancelBooking(Request $request, Booking $booking)
    {
        if ($booking->traveller_id !== $this->traveller()->id) abort(403);
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Cannot cancel this booking.');
        }
        $booking->update(['status' => 'cancelled', 'cancellation_reason' => $request->reason ?? 'Cancelled by traveller']);
        return redirect()->route('traveller.bookings')->with('success', 'Booking cancelled successfully!');
    }

    public function submitReview(Request $request, Booking $booking)
    {
        $travellerId = $this->traveller()->id;
        if ($booking->traveller_id !== $travellerId) abort(403);
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'traveller_id' => $travellerId,
                'driver_id'    => $booking->driver_id,
                'rating'       => $request->rating,
                'comment'      => $request->comment,
            ]
        );

        return back()->with('success', 'Review submitted successfully!');
    }

    public function trackDriver(Booking $booking)
    {
        if ($booking->traveller_id !== $this->traveller()->id) abort(403);
        $booking->load('driver.user', 'car');
        return view('traveller.track-driver', compact('booking'));
    }

    public function getDriverLocation(Booking $booking)
    {
        if ($booking->traveller_id !== $this->traveller()->id) abort(403);
        $driver = $booking->driver;
        if (!$driver) return response()->json(['error' => 'No driver assigned']);
        return response()->json([
            'lat'       => $driver->latitude,
            'lng'       => $driver->longitude,
            'name'      => $driver->user->name,
            'is_online' => $driver->is_online,
        ]);
    }

    public function notifications()
    {
        return view('traveller.notifications', ['notifications' => collect()]);
    }

    /* ============================================================
     *  Profile (admin-layout traveller profile — kept for legacy)
     * ============================================================ */
    public function profile()
    {
        $profile = $this->traveller();
        $user    = (object)['name' => $profile->name, 'email' => $profile->email, 'created_at' => $profile->created_at];
        return view('traveller.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $traveller = $this->traveller();
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string',
        ]);

        $traveller->update(array_merge(
            $request->only(['phone', 'address', 'city', 'state', 'dob']),
            ['name' => $request->name]
        ));

        return back()->with('success', 'Profile updated!');
    }

    /* ============================================================
     *  Frontend Profile & My Bookings
     * ============================================================ */
    public function frontendProfile()
    {
        $traveller = $this->traveller();
        $bookings  = Booking::with('car')->where('traveller_id', $traveller->id)->latest()->limit(5)->get();

        // Pass $user and $profile as the same $traveller for view compatibility
        $user    = $traveller;
        $profile = $traveller;
        return view('frontend.profile', compact('user', 'profile', 'bookings'));
    }

    public function frontendUpdateProfile(Request $request)
    {
        $traveller = $this->traveller();
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city'    => 'nullable|string|max:100',
            'state'   => 'nullable|string|max:100',
            'dob'     => 'nullable|date|before:today',
        ]);

        $traveller->update($request->only(['name', 'phone', 'address', 'city', 'state', 'dob']));

        return back()->with('success', 'Profile updated successfully!');
    }

    public function frontendMyBookings(Request $request)
    {
        $traveller = $this->traveller();

        $query = Booking::with('car')->where('traveller_id', $traveller->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhere('pickup_location', 'like', "%{$search}%")
                  ->orWhere('drop_location', 'like', "%{$search}%");
            });
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'     => Booking::where('traveller_id', $traveller->id)->count(),
            'pending'   => Booking::where('traveller_id', $traveller->id)->whereIn('status', ['pending', 'confirmed'])->count(),
            'completed' => Booking::where('traveller_id', $traveller->id)->where('status', 'completed')->count(),
            'cancelled' => Booking::where('traveller_id', $traveller->id)->where('status', 'cancelled')->count(),
        ];

        $user    = $traveller;
        $profile = $traveller;
        return view('frontend.my-bookings', compact('user', 'profile', 'bookings', 'stats'));
    }
}
