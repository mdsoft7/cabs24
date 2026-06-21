<?php

namespace App\Http\Controllers\Traveller;

use App\Http\Controllers\Controller;
use App\Models\Traveller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class TravellerAuthController extends Controller
{
    /* ============================================================
     *  Register
     * ============================================================ */

    public function showRegister()
    {
        if (Auth::guard('traveller')->check()) {
            return redirect()->route('frontend.profile');
        }
        return view('frontend.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:travellers,email',
            'phone'    => 'required|string|max:20',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $traveller = Traveller::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'status'   => 'active',
        ]);

        Auth::guard('traveller')->login($traveller, true);

        return redirect()->route('frontend.profile')
            ->with('success', 'Welcome to Cabs24, ' . $traveller->name . '!');
    }

    /* ============================================================
     *  Login
     * ============================================================ */

    public function showLogin()
    {
        if (Auth::guard('traveller')->check()) {
            return redirect()->route('frontend.profile');
        }
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::guard('traveller')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('frontend.profile'))
                ->with('success', 'Welcome back, ' . Auth::guard('traveller')->user()->name . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'These credentials do not match our records.']);
    }

    /* ============================================================
     *  Logout
     * ============================================================ */

    public function logout(Request $request)
    {
        Auth::guard('traveller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('traveller.login')
            ->with('success', 'You have been logged out safely.');
    }
}
