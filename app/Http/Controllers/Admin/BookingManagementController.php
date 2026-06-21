<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Notification;
use Illuminate\Http\Request;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['traveller', 'car', 'driver.user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('booking_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('traveller', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $bookings = $query->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['traveller', 'car', 'driver.user', 'review']);
        $availableDrivers = Driver::with('user')->where('status', 'approved')->get();
        return view('admin.bookings.show', compact('booking', 'availableDrivers'));
    }

    public function confirm(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        Notification::create([
            'user_id' => $booking->traveller_id,
            'title'   => 'Booking Confirmed!',
            'message' => 'Your booking #' . $booking->booking_number . ' has been confirmed.',
            'type'    => 'booking',
        ]);
        return back()->with('success', 'Booking confirmed!');
    }

    public function assignDriver(Request $request, Booking $booking)
    {
        $request->validate(['driver_id' => 'required|exists:drivers,id']);
        $driver = Driver::findOrFail($request->driver_id);

        $booking->update(['driver_id' => $driver->id, 'status' => 'driver_assigned']);

        // Notify driver
        Notification::create([
            'user_id' => $driver->user_id,
            'title'   => 'New Booking Assigned!',
            'message' => 'You have a new ride: ' . $booking->pickup_location . ' → ' . $booking->drop_location . ' on ' . $booking->pickup_datetime->format('d M Y H:i'),
            'type'    => 'booking',
        ]);

        // Notify traveller
        Notification::create([
            'user_id' => $booking->traveller_id,
            'title'   => 'Driver Assigned!',
            'message' => 'Driver ' . $driver->user->name . ' has been assigned to your booking #' . $booking->booking_number,
            'type'    => 'booking',
        ]);

        return back()->with('success', 'Driver assigned and notified!');
    }

    public function cancel(Request $request, Booking $booking)
    {
        $request->validate(['cancellation_reason' => 'required|string']);
        $booking->update(['status' => 'cancelled', 'cancellation_reason' => $request->cancellation_reason]);

        Notification::create([
            'user_id' => $booking->traveller_id,
            'title'   => 'Booking Cancelled',
            'message' => 'Your booking #' . $booking->booking_number . ' has been cancelled. Reason: ' . $request->cancellation_reason,
            'type'    => 'booking',
        ]);

        return back()->with('success', 'Booking cancelled!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted!');
    }
}
