<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // ---------------------------------------------------------
        // CUSTOM REDIRECT LOGIC BASED ON USER ROLE
        // ---------------------------------------------------------

        // 1. Check if user is a College Admin
        if ($user->role === 'college_admin' || $user->role === 'admin') {
            return redirect()->route('college.dashboard');
        }

        // 2. Check if user is a Vendor
        if ($user->role === 'vendor') {
            return redirect()->route('vendor.dashboard');
        }

        // 3. Check if user is an Organizer
        if ($user->role === 'organizer') {
            return redirect()->route('organizer.dashboard');
        }

        // ---------------------------------------------------------

        // Default fallback
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}