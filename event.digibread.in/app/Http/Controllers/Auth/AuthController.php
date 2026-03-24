<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:vendor,organizer,college_admin',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            
            // Check if user has the correct role
            if ($user->role !== $request->role && $user->role !== 'super_admin') {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => 'Invalid credentials for this user type.',
                ]);
            }

            $request->session()->regenerate();

            // Redirect based on role
            return match($user->role) {
                'vendor' => redirect()->route('vendor.dashboard'),
                'organizer' => redirect()->route('organizer.dashboard'),
                'college_admin' => redirect()->route('college.dashboard'),
                'super_admin' => redirect()->route('admin.dashboard'),
                default => redirect()->route('home'),
            };
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|in:food,merchandise,photography,decoration,printing,other',
            'address' => 'required|string',
            'gst_number' => 'nullable|string|max:255',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'role' => 'vendor',
        ]);

        // Create vendor profile
        VendorProfile::create([
            'user_id' => $user->id,
            'business_name' => $validated['business_name'],
            'business_type' => $validated['business_type'],
            'address' => $validated['address'],
            'gst_number' => $validated['gst_number'] ?? null,
            'city' => '', // Extract from address or add field
            'state' => '', // Extract from address or add field
        ]);

        Auth::login($user);

        return redirect()->route('vendor.dashboard')
            ->with('success', 'Registration successful!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}