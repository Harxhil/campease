<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckVendor;
use App\Http\Middleware\CheckOrganizer;
use App\Http\Middleware\CheckCollegeAdmin;
use App\Http\Middleware\UserActivity; // <--- 1. IMPORT THIS

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        
        // 2. Register Role Aliases
        $middleware->alias([
            'role' => CheckRole::class,
            'vendor' => CheckVendor::class,
            'organizer' => CheckOrganizer::class,
            'college.admin' => CheckCollegeAdmin::class,
        ]);

        // 3. REGISTER THE ONLINE TRACKER HERE
        // This ensures it runs on every page load and AJAX request
        $middleware->web(append: [
            UserActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();