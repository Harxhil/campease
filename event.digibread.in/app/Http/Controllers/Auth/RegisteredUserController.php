<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\College;
use App\Models\VendorProfile;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Base Validation (Common fields)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:vendor,organizer,college_admin'],
            'phone' => ['required', 'string', 'max:20'], // Assuming users table has phone column
            'terms' => ['accepted'],
        ]);

        // 2. Role-Specific Validation
        if ($request->role === 'vendor') {
            $request->validate([
                'business_name' => ['required', 'string', 'max:255'],
                'business_type' => ['required', 'string'],
                'address' => ['required', 'string'],
                // GST is optional
            ]);
        } elseif ($request->role === 'college_admin') {
            $request->validate([
                'college_name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'address' => ['required', 'string'],
            ]);
        }

        // 3. Create the User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone, // Ensure 'phone' is in your User model $fillable
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // 4. Create Role-Specific Profiles
        if ($request->role === 'vendor') {
            VendorProfile::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name,
                'business_type' => $request->business_type,
                'gst_number' => $request->gst_number,
                'address' => $request->address,
                // Defaulting city/state as they aren't in the simplified form
                'city' => 'Unknown', 
                'state' => 'Unknown',
            ]);
        } 
        elseif ($request->role === 'college_admin') {
            College::create([
                'admin_user_id' => $user->id,
                'name' => $request->college_name,
                'location' => $request->location,
                'address' => $request->address,
                'contact_email' => $user->email,
                'contact_phone' => $request->phone,
                'status' => 'active', // Default status
            ]);
        }
        // Note: Organizers don't need a profile table entry on registration
        // They are usually assigned to events later.

        event(new Registered($user));

        Auth::login($user);

        // 5. Redirect based on role
        if ($user->role === 'college_admin') {
            return redirect()->route('college.dashboard');
        } elseif ($user->role === 'vendor') {
            return redirect()->route('vendor.dashboard');
        } elseif ($user->role === 'organizer') {
            return redirect()->route('organizer.dashboard');
        }

        return redirect(RouteServiceProvider::HOME);
    }
}