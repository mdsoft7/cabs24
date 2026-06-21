<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FrontendController extends Controller
{
    /**
     * Get available cars for the landing page.
     * Can be filtered by type.
     */
    public function getCars(Request $request)
    {
        $cars = Car::where('status', 'available')
            ->when($request->type, function ($query) use ($request) {
                return $query->where('car_type', $request->type);
            })
            ->latest()
            ->get()
            ->map(function ($car) {
                return [
                    'id' => $car->id,
                    'name' => $car->name,
                    'model' => $car->model,
                    'brand' => $car->brand,
                    'car_type' => $car->car_type,
                    'image' => $car->main_image,
                    'price_per_km' => $car->price_per_km,
                    'seats' => $car->seats,
                    'description' => $car->description,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $cars
        ]);
    }

    /**
     * Get unique cab types and their base rates for the Quick Booking dropdown.
     */
    public function getCabTypes()
    {
        // Get unique car types and their minimum price
        $cabTypes = \App\Models\Car::select('car_type', \DB::raw('MIN(price_per_km) as price'))
            ->where('status', 'available')
            ->groupBy('car_type')
            ->get()
            ->map(function ($car) {
                return [
                    'type' => $car->car_type,
                    'label' => ucfirst($car->car_type),
                    'price' => $car->price
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $cabTypes
        ]);
    }

    /**
     * Handle quick booking via API.
     * Smart flow:
     *   1. If traveller guard authenticated → book directly
     *   2. If phone exists in DB but not logged in → return needs_login
     *   3. If new phone → auto-create traveller (password = phone), auto-login, book
     */
    public function quickBook(Request $request)
    {
        $request->validate([
            'name'      => 'required|string',
            'email'     => 'required|email',
            'phone'     => 'required|string',
            'pickup'    => 'required|string',
            'drop'      => 'required|string',
            'date'      => 'required|date',
            'time'      => 'required',
            'cab_type'  => 'required_without:car_id|string',
            'car_id'    => 'required_without:cab_type|exists:cars,id',
            'pickup_lat'=> 'nullable',
            'pickup_lng'=> 'nullable',
            'drop_lat'  => 'nullable',
            'drop_lng'  => 'nullable',
            'distance'  => 'nullable',
            'fare'      => 'nullable',
        ]);

        // ── Step 1: Find available car ─────────────────────
        $car = $request->car_id
            ? Car::where('id', $request->car_id)->where('status', 'available')->first()
            : Car::where('car_type', $request->cab_type)->where('status', 'available')->first();

        if (!$car) {
            return response()->json(['success' => false, 'message' => 'No available car of that type right now.'], 422);
        }

        // ── Step 2: Resolve the traveller ──────────────────
        $guard = \Illuminate\Support\Facades\Auth::guard('traveller');

        if ($guard->check()) {
            // Already logged in — use session traveller directly
            $traveller = $guard->user();
        } else {
            // Look up by phone number (canonical identifier)
            $existing = \App\Models\Traveller::where('phone', $request->phone)->first();

            if ($existing && $existing->password) {
                // Phone exists AND has a password → must login first
                return response()->json([
                    'success'     => false,
                    'needs_login' => true,
                    'email'       => $existing->email,
                    'message'     => 'This phone number is already registered. Please login to continue.',
                ]);
            }

            if ($existing) {
                // Phone exists but no password (old guest) → set password and auto-login
                $existing->update([
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'password' => \Hash::make($request->phone),
                ]);
                $traveller = $existing;
            } else {
                // Brand new → create account with phone as default password
                $traveller = \App\Models\Traveller::create([
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'phone'    => $request->phone,
                    'password' => \Hash::make($request->phone),
                    'status'   => 'active',
                ]);
            }

            // Auto-login the traveller
            $guard->login($traveller, true);
            $request->session()->regenerate();
        }

        // ── Step 3: Create the booking ─────────────────────
        try {
            $booking = \App\Models\Booking::create([
                'booking_number'  => \App\Models\Booking::generateBookingNumber($traveller->phone ?? $request->phone),
                'traveller_id'    => $traveller->id,
                'car_id'          => $car->id,
                'pickup_location' => $request->pickup,
                'pickup_lat'      => $request->pickup_lat,
                'pickup_lng'      => $request->pickup_lng,
                'drop_location'   => $request->drop,
                'drop_lat'        => $request->drop_lat,
                'drop_lng'        => $request->drop_lng,
                'pickup_datetime' => $request->date . ' ' . $request->time,
                'drop_datetime'   => $request->date . ' ' . $request->time,
                'estimated_km'    => (float) str_replace([' km', ','], '', $request->distance ?? '0'),
                'estimated_fare'  => (float) str_replace(['₹', ','], '', $request->fare ?? '0'),
                'fare_type'       => 'per_km',
                'status'          => 'pending',
                'payment_method'  => 'cash',
                'payment_status'  => 'pending',
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Booking confirmed!',
                'booking_id'   => $booking->booking_number,
                'redirect_url' => route('frontend.my-bookings'),
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Booking failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * AJAX login endpoint for the traveller login modal.
     */
    public function travellerLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $guard = \Illuminate\Support\Facades\Auth::guard('traveller');

        if ($guard->attempt(['email' => $request->email, 'password' => $request->password], true)) {
            $request->session()->regenerate();
            return response()->json(['success' => true, 'message' => 'Logged in successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Incorrect email or password.'], 401);
    }


    /**
     * Calculate distance and duration using OpenRouteService.
     */
    public function calculateRoute(Request $request)
    {
        $request->validate([
            'pickup_lng' => 'required',
            'pickup_lat' => 'required',
            'drop_lng' => 'required',
            'drop_lat' => 'required',
        ]);

        try {
            $apiKey = env('ORS_API_KEY');
            
            if (!$apiKey || $apiKey === 'your_open_route_service_api_key_here') {
                return response()->json([
                    'success' => false,
                    'message' => 'OpenRouteService API key not configured.'
                ], 500);
            }

            $response = Http::withHeaders([
                'Authorization' => $apiKey,
            ])->post('https://api.openrouteservice.org/v2/directions/driving-car', [
                'coordinates' => [
                    [(float)$request->pickup_lng, (float)$request->pickup_lat],
                    [(float)$request->drop_lng, (float)$request->drop_lat]
                ]
            ]);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to calculate route from OpenRouteService.',
                    'error' => $response->body()
                ], 422);
            }

            $data = $response->json();
            
            if (isset($data['routes'][0])) {
                $route = $data['routes'][0]['summary'];
                $distanceMeters = $route['distance']; // meters
                $durationSeconds = $route['duration']; // seconds
                
                $distanceKm = round($distanceMeters / 1000, 2);
                $durationMin = round($durationSeconds / 60, 0);

                return response()->json([
                    'success' => true,
                    'distance' => $distanceKm,
                    'distance_text' => $distanceKm . ' km',
                    'duration' => $durationMin,
                    'duration_text' => $durationMin . ' mins',
                    'raw_data' => $data
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No route found between these points.'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Geocode an address using OpenRouteService.
     */
    public function geocode(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:3',
        ]);

        try {
            $apiKey = env('ORS_API_KEY');
            
            if (!$apiKey || $apiKey === 'your_open_route_service_api_key_here') {
                return response()->json([
                    'success' => false,
                    'message' => 'OpenRouteService API key not configured.'
                ], 500);
            }

            $response = Http::withHeaders([
                'Authorization' => $apiKey,
            ])->get('https://api.openrouteservice.org/geocode/autocomplete', [
                'text' => $request->text,
                'boundary.country' => 'IN', // Limit to India for better results if applicable
                'size' => 5
            ]);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch suggestions.',
                    'error' => $response->body()
                ], 422);
            }

            $data = $response->json();
            $suggestions = [];

            if (isset($data['features'])) {
                foreach ($data['features'] as $feature) {
                    $suggestions[] = [
                        'label' => $feature['properties']['label'],
                        'lng' => $feature['geometry']['coordinates'][0],
                        'lat' => $feature['geometry']['coordinates'][1],
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $suggestions
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit contact message from frontend
     */
    public function submitContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            \App\Models\ContactMessage::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully! We will get back to you soon.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message. Please try again later.'
            ], 500);
        }
    }
}
