<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

// Vendor Controllers
use App\Http\Controllers\Vendor\DashboardController as VendorDashboard;
use App\Http\Controllers\Vendor\EventController as VendorEvent;
use App\Http\Controllers\Vendor\ApplicationController as VendorApplication;
use App\Http\Controllers\Vendor\ChatController as VendorChat;

// Organizer Controllers
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboard;
use App\Http\Controllers\Organizer\EventController as OrganizerEvent;
use App\Http\Controllers\Organizer\ApplicationController as OrganizerApplication;

// College Controllers
use App\Http\Controllers\College\DashboardController as CollegeDashboard;
use App\Http\Controllers\College\EventController as CollegeEvent;
use App\Http\Controllers\College\ChatController as CollegeChat;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

/*
|--------------------------------------------------------------------------
| Utility Routes (Storage)
|--------------------------------------------------------------------------
*/

Route::get('/storage-unlink', function () {
    $linkPath = public_path('storage');
    if (File::exists($linkPath)) {
        File::delete($linkPath);
        return 'The public/storage link has been <strong>DELETED</strong>.';
    }
    return 'No link found at public/storage to delete.';
});

Route::get('/storage-link', function () {
    try {
        Artisan::call('storage:link');
        return 'The public/storage link has been <strong>CREATED</strong> successfully.<br>Command output: ' . Artisan::output();
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/fix-storage', function () {
    $linkPath = public_path('storage');
    if (file_exists($linkPath)) {
        unlink($linkPath);
        $message = "Old link deleted. ";
    } else {
        $message = "No old link found. ";
    }
    try {
        Artisan::call('storage:link');
        $message .= "New link created successfully!";
    } catch (\Exception $e) {
        $message .= "Error creating link: " . $e->getMessage();
    }
    return $message;
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. DEFAULT ROUTE: Redirect '/' directly to '/login'
Route::redirect('/', '/login');

// Dashboard for general authenticated users (if applicable)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Guest routes (Login/Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| VENDOR ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [VendorDashboard::class, 'index'])->name('dashboard');

    // Browse Events
    Route::get('/events', [VendorEvent::class, 'browse'])->name('events.browse');
    Route::get('/events/{event}', [VendorEvent::class, 'show'])->name('events.show');
    Route::get('/events/{event}/stall-map', [VendorEvent::class, 'stallMap'])->name('events.stall-map');
    
    // Application Actions
    Route::post('/apply', [VendorDashboard::class, 'applyToEvent'])->name('apply');

    // My Applications
    Route::get('/applications', [VendorApplication::class, 'myApplications'])->name('applications.index');
    Route::post('/applications', [VendorApplication::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}', [VendorApplication::class, 'show'])->name('applications.show');

    // Profile
    Route::get('/profile', [VendorDashboard::class, 'profile'])->name('profile');
    Route::put('/profile', [VendorDashboard::class, 'updateProfile'])->name('profile.update');

    // Payment
    Route::get('/payment/{application}', [VendorApplication::class, 'payment'])->name('payment');
    Route::post('/payment/callback', [VendorApplication::class, 'paymentCallback'])->name('payment.callback');

    // Chats
    Route::get('/chat/messages/{userId}', [VendorChat::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/send', [VendorChat::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/conversations', [VendorChat::class, 'getConversations'])->name('chat.conversations');
    Route::get('/chat/unread-count', [VendorChat::class, 'getUnreadCount'])->name('chat.unread');
});

/*
|--------------------------------------------------------------------------
| ORGANIZER ROUTES
|--------------------------------------------------------------------------
*/
// Consolidated into a single group. 
// NOTE: Ensure your middleware alias is correct. I have used 'role:organizer' & 'auth'.
// If you registered a middleware called 'organizer', simply change ['auth', 'role:organizer'] to 'organizer'.

Route::middleware(['auth', 'role:organizer'])->prefix('organizer')->name('organizer.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [OrganizerDashboard::class, 'index'])->name('dashboard');

    // Events Management
    Route::get('/events', [OrganizerEvent::class, 'index'])->name('events.index'); // Added index for consistency
    Route::post('/events', [OrganizerEvent::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [OrganizerEvent::class, 'show'])->name('events.show');

    // Applications Management
    Route::get('/applications', [OrganizerApplication::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [OrganizerApplication::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/approve', [OrganizerApplication::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/reject', [OrganizerApplication::class, 'reject'])->name('applications.reject');

    // Documents
    Route::get('/applications/{application}/documents/{document}', [OrganizerApplication::class, 'viewDocument'])->name('documents.view');
});

/*
|--------------------------------------------------------------------------
| COLLEGE ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'college.admin'])->prefix('college')->name('college.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [CollegeDashboard::class, 'index'])->name('dashboard');

    // Events
    Route::get('/events', [CollegeEvent::class, 'index'])->name('events.index');
    Route::get('/events/create', [CollegeEvent::class, 'create'])->name('events.create');
    Route::post('/events', [CollegeEvent::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [CollegeEvent::class, 'show'])->name('events.show');
    Route::put('/events/{event}', [CollegeEvent::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [CollegeEvent::class, 'destroy'])->name('events.destroy');

    // Stalls
    Route::post('/events/{event}/stalls', [CollegeEvent::class, 'createStalls'])->name('events.stalls.create');

    // Applications Logic
    Route::post('/applications/{application}/approve', [CollegeDashboard::class, 'approveApplication'])->name('applications.approve');
    Route::post('/applications/{application}/reject', [CollegeDashboard::class, 'rejectApplication'])->name('applications.reject');

    // Organizers Management
    Route::get('/organizers', [CollegeDashboard::class, 'organizers'])->name('organizers.index');
    Route::post('/organizers', [CollegeDashboard::class, 'addOrganizer'])->name('organizers.add');
    Route::delete('/organizers/{organizer}', [CollegeDashboard::class, 'removeOrganizer'])->name('organizers.remove');

    // Settings
    Route::get('/settings', [CollegeDashboard::class, 'settings'])->name('settings');
    Route::put('/settings', [CollegeDashboard::class, 'updateSettings'])->name('settings.update');
    Route::put('/settings/commission', [CollegeDashboard::class, 'updateCommission'])->name('settings.commission');

    // Reports
    Route::get('/reports', [CollegeDashboard::class, 'reports'])->name('reports.index');
    Route::get('/reports/export', [CollegeDashboard::class, 'exportReport'])->name('reports.export');

    // Chats
    Route::get('/chat/messages/{userId}', [CollegeChat::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/send', [CollegeChat::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/conversations', [CollegeChat::class, 'getConversations'])->name('chat.conversations');
    Route::get('/chat/unread-count', [CollegeChat::class, 'getUnreadCount'])->name('chat.unread');
    Route::post('/chat/mark-read/{userId}', [CollegeChat::class, 'markAsRead'])->name('chat.mark-read');
});

require __DIR__.'/auth.php';