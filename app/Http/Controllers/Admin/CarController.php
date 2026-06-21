<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('driver.user')->latest()->paginate(15);
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        $drivers = Driver::with('user')->where('status', 'approved')->get();
        return view('admin.cars.create', compact('drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'car_number'    => 'required|string|unique:cars',
            'car_type'      => 'required|in:sedan,suv,hatchback,minivan,luxury,electric',
            'seats'         => 'required|integer|min:1|max:20',
            'price_per_km'  => 'required|numeric|min:0',
            'price_per_day' => 'required|numeric|min:0',
            'color'         => 'nullable|string',
            'fuel_type'     => 'nullable|string',
            'transmission'  => 'nullable|string',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|max:2048',
            'images.*'      => 'nullable|image|max:2048',
            'status'        => 'nullable|in:available,booked,maintenance,inactive',
            'driver_id'     => 'nullable|exists:drivers,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('cars', 'public');
            }
            $validated['images'] = $paths;
        }

        $validated['status'] = $validated['status'] ?? 'available';

        Car::create($validated);

        return redirect()->route('admin.cars.index')->with('success', 'Car added successfully!');
    }

    public function show(Car $car)
    {
        $car->load('driver.user', 'bookings.traveller');
        return view('admin.cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $drivers = Driver::with('user')->where('status', 'approved')->get();
        return view('admin.cars.edit', compact('car', 'drivers'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'car_number'    => 'required|string|unique:cars,car_number,' . $car->id,
            'car_type'      => 'required|in:sedan,suv,hatchback,minivan,luxury,electric',
            'seats'         => 'required|integer|min:1|max:20',
            'price_per_km'  => 'required|numeric|min:0',
            'price_per_day' => 'required|numeric|min:0',
            'color'         => 'nullable|string',
            'fuel_type'     => 'nullable|string',
            'transmission'  => 'nullable|string',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|max:2048',
            'images.*'      => 'nullable|image|max:2048',
            'status'        => 'required|in:available,booked,maintenance,inactive',
            'driver_id'     => 'nullable|exists:drivers,id',
        ]);

        if ($request->hasFile('image')) {
            if ($car->image) Storage::disk('public')->delete($car->image);
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('cars', 'public');
            }
            $validated['images'] = $paths;
        }

        $car->update($validated);

        return redirect()->route('admin.cars.index')->with('success', 'Car updated successfully!');
    }

    public function destroy(Car $car)
    {
        if ($car->image) Storage::disk('public')->delete($car->image);
        $car->delete();
        return redirect()->route('admin.cars.index')->with('success', 'Car deleted successfully!');
    }

    public function assignDriver(Request $request, Car $car)
    {
        $request->validate(['driver_id' => 'required|exists:drivers,id']);
        $car->update(['driver_id' => $request->driver_id]);
        return back()->with('success', 'Driver assigned successfully!');
    }
}
