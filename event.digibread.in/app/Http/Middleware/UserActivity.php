<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserActivity
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // This is the exact line that updates the database
            // We use 'where' update to bypass model events/timestamps for speed
            User::where('id', Auth::id())->update(['last_seen_at' => now()]);
        }

        return $next($request);
    }
}