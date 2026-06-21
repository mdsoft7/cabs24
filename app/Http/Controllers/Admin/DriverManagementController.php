<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use App\Models\Role;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DriverManagementController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('user', 'car')->latest()->paginate(15);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|min:8',
            'phone'          => 'required|string',
            'license_number' => 'nullable|string',
            'address'        => 'nullable|string',
            'status'         => 'nullable|in:pending,approved,rejected,inactive',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status'   => 1,
        ]);

        $driverRole = Role::where('name', 'driver')->first();
        if ($driverRole) $user->roles()->attach($driverRole);

        $driver = Driver::create([
            'user_id'        => $user->id,
            'phone'          => $request->phone,
            'license_number' => $request->license_number,
            'address'        => $request->address,
            'city'           => $request->city,
            'state'          => $request->state,
            'status'         => $request->status ?? 'pending',
        ]);

        if ($request->hasFile('license_image')) {
            $driver->update(['license_image' => $request->file('license_image')->store('drivers/licenses', 'public')]);
        }

        return redirect()->route('admin.drivers.index')->with('success', 'Driver added successfully!');
    }

    public function show(Driver $driver)
    {
        $driver->load('user', 'car', 'bookings.traveller');
        return view('admin.drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string',
            'license_number' => 'nullable|string',
            'address'        => 'nullable|string',
            'status'         => 'required|in:pending,approved,rejected,inactive',
        ]);

        $driver->user->update(['name' => $request->name]);
        $driver->update($request->only(['phone', 'license_number', 'address', 'city', 'state', 'status', 'bio']));

        if ($request->hasFile('license_image')) {
            if ($driver->license_image) Storage::disk('public')->delete($driver->license_image);
            $driver->update(['license_image' => $request->file('license_image')->store('drivers/licenses', 'public')]);
        }

        return redirect()->route('admin.drivers.index')->with('success', 'Driver updated successfully!');
    }

    public function destroy(Driver $driver)
    {
        $driver->user->delete();
        $driver->delete();
        return redirect()->route('admin.drivers.index')->with('success', 'Driver removed successfully!');
    }

    public function approve(Driver $driver)
    {
        $driver->update(['status' => 'approved']);
        Notification::create([
            'user_id' => $driver->user_id,
            'title'   => 'Account Approved!',
            'message' => 'Your driver account has been approved. You can now start accepting rides.',
            'type'    => 'approval',
        ]);
        return back()->with('success', 'Driver approved!');
    }

    public function reject(Driver $driver)
    {
        $driver->update(['status' => 'rejected']);
        Notification::create([
            'user_id' => $driver->user_id,
            'title'   => 'Account Rejected',
            'message' => 'Your driver account application has been rejected. Please contact support.',
            'type'    => 'rejection',
        ]);
        return back()->with('success', 'Driver rejected!');
    }
}
