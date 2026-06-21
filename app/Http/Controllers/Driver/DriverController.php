<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $driver = Driver::with('car')->where('user_id', $user->id)->first();

        $completedBookings = $driver ? Booking::where('driver_id', $driver->id)->where('status', 'completed')->count() : 0;
        $activeBookings    = $driver ? Booking::where('driver_id', $driver->id)->whereIn('status', ['confirmed', 'driver_assigned', 'started'])->count() : 0;
        
        // Earnings
        $totalEarnings = $driver ? Booking::where('driver_id', $driver->id)->where('status', 'completed')->sum('final_fare') : 0;
        $todayEarnings = $driver ? Booking::where('driver_id', $driver->id)->where('status', 'completed')->whereDate('created_at', now())->sum('final_fare') : 0;

        $recentBookings = $driver ? Booking::with('traveller')->where('driver_id', $driver->id)->latest()->limit(5)->get() : collect();
        $notifications  = Notification::where('user_id', $user->id)->where('is_read', false)->latest()->limit(5)->get();

        return view('driver.dashboard', compact(
            'driver', 
            'completedBookings', 
            'activeBookings', 
            'totalEarnings', 
            'todayEarnings', 
            'recentBookings', 
            'notifications'
        ));
    }

    public function myBookings()
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        $bookings = Booking::with('traveller')
            ->where('driver_id', $driver->id)
            ->latest()
            ->paginate(10);
        return view('driver.my-bookings', compact('bookings', 'driver'));
    }

    public function bookingDetail(Booking $booking)
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        if ($booking->driver_id !== $driver->id) abort(403);
        $booking->load('traveller', 'car', 'review');
        return view('driver.booking-detail', compact('booking', 'driver'));
    }

    public function acceptBooking(Booking $booking)
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        if ($booking->driver_id !== $driver->id) abort(403);
        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Booking accepted!');
    }

    public function rejectBooking(Request $request, Booking $booking)
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        if ($booking->driver_id !== $driver->id) abort(403);
        $booking->update(['status' => 'cancelled', 'cancellation_reason' => $request->reason ?? 'Rejected by driver']);

        return back()->with('success', 'Booking rejected!');
    }

    public function startTrip(Booking $booking)
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        if ($booking->driver_id !== $driver->id) abort(403);
        $booking->update(['status' => 'started', 'trip_started_at' => now()]);

        return back()->with('success', 'Trip started!');
    }

    public function endTrip(Request $request, Booking $booking)
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        if ($booking->driver_id !== $driver->id) abort(403);

        $booking->update([
            'status'       => 'completed',
            'trip_ended_at' => now(),
            'actual_km'    => $request->actual_km,
            'final_fare'   => $request->final_fare ?? $booking->estimated_fare,
        ]);

        $driver->increment('total_trips');

        return back()->with('success', 'Trip ended successfully!');
    }

    public function profile()
    {
        $user = auth()->user();
        $profile = Driver::where('user_id', $user->id)->first() ?? new Driver(['user_id' => $user->id]);
        return view('driver.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string',
            'license_number' => 'required|string',
            'bio'            => 'nullable|string',
        ]);

        $user->update(['name' => $request->name]);

        $data = $request->only(['phone', 'license_number', 'address', 'city', 'state', 'bio', 'aadhar_number']);
        if ($request->has('date_of_birth')) {
            $data['dob'] = $request->date_of_birth;
        }

        $profile = Driver::updateOrCreate(['user_id' => $user->id], $data);

        if ($request->hasFile('license_image')) {
            if ($profile->license_image) Storage::disk('public')->delete($profile->license_image);
            $profile->update(['license_image' => $request->file('license_image')->store('drivers/licenses', 'public')]);
        }
        if ($request->hasFile('aadhar_image')) {
            if ($profile->aadhar_image) Storage::disk('public')->delete($profile->aadhar_image);
            $profile->update(['aadhar_image' => $request->file('aadhar_image')->store('drivers/aadhar', 'public')]);
        }
        if ($request->hasFile('profile_photo')) {
            if ($profile->profile_photo) Storage::disk('public')->delete($profile->profile_photo);
            $profile->update(['profile_photo' => $request->file('profile_photo')->store('drivers/photos', 'public')]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updateLocation(Request $request)
    {
        $request->validate(['lat' => 'required|numeric', 'lng' => 'required|numeric']);
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        $driver->update(['latitude' => $request->lat, 'longitude' => $request->lng, 'is_online' => true]);
        return response()->json(['success' => true]);
    }

    public function goOffline()
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        $driver->update(['is_online' => false]);
        return response()->json(['success' => true]);
    }

    public function tripHistory()
    {
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();
        $bookings = Booking::with('traveller', 'car')
            ->where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->latest()
            ->paginate(10);
        return view('driver.trip-history', compact('bookings', 'driver'));
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())->latest()->paginate(20);
        Notification::where('user_id', auth()->id())->update(['is_read' => true]);
        return view('driver.notifications', compact('notifications'));
    }
}
