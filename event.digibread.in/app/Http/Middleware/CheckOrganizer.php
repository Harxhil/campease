<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckOrganizer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !in_array($request->user()->role, ['organizer', 'college_admin'])) {
            abort(403, 'Access denied. Organizers only.');
        }

        return $next($request);
    }
}