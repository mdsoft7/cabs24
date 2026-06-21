<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings   = Booking::count();
        $activeRides     = Booking::whereIn('status', ['started', 'driver_assigned'])->count();
        $totalDrivers    = Driver::where('status', 'approved')->count();
        $totalCars       = Car::where('status', '!=', 'inactive')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalRevenue    = Booking::where('payment_status', 'paid')->sum('final_fare');
        $totalTravellers = User::whereHas('roles', fn($q) => $q->where('name', 'traveller'))->count();

        $recentBookings = Booking::with(['traveller', 'car', 'driver.user'])
            ->latest()
            ->limit(10)
            ->get();

        $bookingsByStatus = Booking::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $monthlyRevenue = Booking::where('payment_status', 'paid')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(final_fare) as total'))
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->get()
            ->pluck('total', 'month');

        $availableCars = Car::where('status', 'available')->count();

        return view('admin.dashboard', compact(
            'totalBookings', 'activeRides', 'totalDrivers', 'totalCars',
            'pendingBookings', 'totalRevenue', 'totalTravellers',
            'recentBookings', 'bookingsByStatus', 'monthlyRevenue', 'availableCars'
        ));
    }
}
