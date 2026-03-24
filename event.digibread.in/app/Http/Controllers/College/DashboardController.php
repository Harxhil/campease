<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\Event;
use App\Models\VendorApplication;
use App\Models\ActivityLog;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // 1. Fetch College
        $college = College::where('admin_user_id', $user->id)->first();

        if (!$college) {
            abort(403, "User is not linked to a college.");
        }

        // 2. Statistics
        $totalEvents = Event::where('college_id', $college->id)->count();
        
        $activeEvents = Event::where('college_id', $college->id)
            ->whereIn('status', ['published', 'ongoing'])
            ->count();
        
        // Calculate Revenue from SUCCESSFUL payments in vendor_applications
        $totalRevenue = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->where('payment_status', 'success') // Matches your table image column
            ->sum('total_amount');

        $totalApplications = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->count();

        $pendingApplications = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->where('status', 'pending')
            ->count();

        // 3. Upcoming Events
        $upcomingEvents = Event::where('college_id', $college->id)
            ->where('start_date', '>=', now())
            ->latest('start_date')
            ->limit(5)
            ->get();

        // 4. Recent Activity
        $recentActivities = ActivityLog::where('user_id', $user->id)->latest()->limit(10)->get();

        // 5. Chart Data (Revenue over last 6 months)
        $chartLabels = collect(range(5, 0))->map(function($i) {
            return now()->subMonths($i)->format('M Y');
        });

        $chartData = $chartLabels->map(function($label) use ($college) {
            $month = \Carbon\Carbon::parse($label);
            return VendorApplication::whereHas('event', function($q) use ($college) {
                    $q->where('college_id', $college->id);
                })
                ->where('payment_status', 'success')
                ->whereYear('created_at', $month->year) // Using created_at as proxy for payment date if paid_at is null
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
        });

 // ... existing code ...

        // 6. Chat Logic (Initial Population)
        $approvedAppsChat = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->where('status', 'approved')
            ->with('vendor')
            ->get();



$chatUsers = $approvedAppsChat->map(function($app) {
    if(!$app->vendor) return null;
    
    $isOnline = false;
    if ($app->vendor->last_seen_at) {
        // CHANGED: Check seconds
        $isOnline = \Carbon\Carbon::parse($app->vendor->last_seen_at)->diffInSeconds(now()) < 45;
    }

    return [
        'id' => $app->vendor->id,
        'name' => $app->vendor->name,
        'business' => $app->vendor->vendorProfile->business_name ?? 'Vendor',
        'is_online' => $isOnline
    ];
})->filter()->unique('id');

        $chatConversations = $chatUsers->map(function($vendor) use ($user) {
            $lastMsg = ChatMessage::where(function($q) use ($user, $vendor) {
                $q->where('sender_id', $user->id)->where('receiver_id', $vendor['id']);
            })->orWhere(function($q) use ($user, $vendor) {
                $q->where('sender_id', $vendor['id'])->where('receiver_id', $user->id);
            })->latest()->first();

            $unread = ChatMessage::where('sender_id', $vendor['id'])
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->count();
            
            return (object)[
                'user' => (object)$vendor,
                'last_message' => $lastMsg,
                'unread_count' => $unread
            ];
        })->sortByDesc(function($conv) {
            return $conv->last_message ? $conv->last_message->created_at : '0000-00-00';
        })->values();

        // ... return view ...

        // 7. Calculate Total Organizers
        $totalOrganizers = 0; // Placeholder logic, requires Organizer model connection

        // 8. Event Types (Static for Modal)
        $eventTypes = [
            ['name' => 'Expo', 'icon' => '🏢'],
            ['name' => 'Job Fair', 'icon' => '💼'],
            ['name' => 'Festival', 'icon' => '🎪'],
            ['name' => 'Seminar', 'icon' => '🎤'],
        ];

        // ==========================================================
        // 9. FETCH VENDORS DATA (Matches your Uploaded Images)
        // ==========================================================
        // This joins vendor_applications with users and vendor_profiles
        $vendors = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->with(['vendor', 'vendor.vendorProfile']) // Ensure User model has 'vendorProfile' relation
            ->latest()
            ->get()
            ->map(function($app) {
                // We map your specific DB columns here
                return (object) [
                    'id' => $app->vendor_id, // User ID for Chat
                    'application_id' => $app->id, // Application ID for Approve/Reject
                    'name' => $app->vendor->name ?? 'Unknown User',
                    'email' => $app->vendor->email ?? 'No Email',
                    
                    // From vendor_profiles table (Image 1)
                    'business_name' => $app->vendor->vendorProfile->business_name ?? 'N/A',
                    'service_type' => $app->vendor->vendorProfile->business_type ?? 'General',
                    'city' => $app->vendor->vendorProfile->city ?? 'Unknown',
                    
                    // From vendor_applications table (Image 2)
                    'status' => $app->status, 
                    'payment_status' => $app->payment_status,
                ];
            });

        return view('college.dashboard', compact(
            'college',
            'totalEvents',
            'activeEvents',
            'totalRevenue',
            'totalApplications',
            'pendingApplications',
            'vendors', // <--- This is the new variable for the table
            'totalOrganizers',
            'upcomingEvents',
            'recentActivities',
            'chartLabels',
            'chartData',
            'chatConversations',
            'eventTypes'
        ));
    }

    // ... Keep your approveApplication and rejectApplication methods ...
    public function approveApplication(VendorApplication $application)
    {
        $application->update(['status' => 'approved']);
        return back()->with('success', 'Vendor approved successfully');
    }

    public function rejectApplication(VendorApplication $application)
    {
        $application->update(['status' => 'rejected']);
        return back()->with('success', 'Vendor application rejected');
    }
}