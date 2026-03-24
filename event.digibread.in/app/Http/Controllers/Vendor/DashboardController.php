<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorApplication;
use App\Models\Event;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $vendorId = $user->id;

        // ==========================================
        // 1. DASHBOARD STATISTICS & APPLICATIONS
        // ==========================================
        $applications = VendorApplication::where('vendor_id', $vendorId)
            ->with(['event.college', 'stall', 'category'])
            ->latest()
            ->get();

        $activeApplications = $applications->whereIn('status', ['pending', 'approved'])->count();
        $approvedCount = $applications->where('status', 'approved')->count();
        $pendingCount = $applications->where('status', 'pending')->count();
        $totalSpent = $applications->where('payment_status', 'success')->sum('total_amount');

        // ==========================================
        // 2. EVENTS MARKETPLACE
        // ==========================================
        $availableEvents = Event::where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->get();

        // ==========================================
        // 3. CHART DATA (Spending Analysis)
        // ==========================================
        $months = collect([]);
        $spendingData = collect([]);

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months->push($date->format('M'));

            // Calculate actual spending for that month
            $monthlySpend = VendorApplication::where('vendor_id', $vendorId)
                ->where('payment_status', 'success')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
            
            $spendingData->push($monthlySpend); 
        }

        // ==========================================
        // 4. CHAT LOGIC: College Admin Online Status
        // ==========================================
        
        // A. Find Colleges where this Vendor has Approved Applications
        $approvedApps = VendorApplication::where('vendor_id', $vendorId)
            ->where('status', 'approved')
            ->with(['event.college']) // Eager load to get the college admin ID
            ->get();

        // B. Extract Unique College Admins
        $collegeAdmins = $approvedApps->map(function($app) {
            if($app->event && $app->event->college) {
                
                $adminId = $app->event->college->admin_user_id;
                $adminUser = User::find($adminId); 

                // --- ONLINE STATUS CHECK (45 Seconds Threshold) ---
                $isOnline = false;
                if ($adminUser && $adminUser->last_seen_at) {
                    $isOnline = Carbon::parse($adminUser->last_seen_at)->diffInSeconds(now()) < 45;
                }
                // --------------------------------------------------

                return [
                    'id' => $adminId,
                    'name' => $app->event->college->name . ' Admin', // Display College Name as User Name
                    'business' => 'College Admin',
                    'is_online' => $isOnline
                ];
            }
            return null;
        })->filter()->unique('id');

        // C. Attach Messages & Format for Frontend
        $chatConversations = $collegeAdmins->map(function($admin) use ($vendorId) {
            
            // Get Last Message
            $lastMessage = ChatMessage::where(function($q) use ($vendorId, $admin) {
                $q->where('sender_id', $vendorId)->where('receiver_id', $admin['id']);
            })->orWhere(function($q) use ($vendorId, $admin) {
                $q->where('sender_id', $admin['id'])->where('receiver_id', $vendorId);
            })->latest()->first();

            // Get Unread Count
            $unreadCount = ChatMessage::where('sender_id', $admin['id'])
                ->where('receiver_id', $vendorId)
                ->where('is_read', false)
                ->count();

            // Structure exactly how AlpineJS expects it
            return (object) [
                'user' => (object) $admin,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount
            ];
        })->sortByDesc(function($conv) {
            return $conv->last_message ? $conv->last_message->created_at : '0000-00-00';
        })->values();

        // ==========================================
        // 5. PROFILE COMPLETION
        // ==========================================
        $profileCompletion = $this->calculateProfileCompletion($user);

        return view('vendor.dashboard', compact(
            'applications', 
            'activeApplications', 
            'approvedCount', 
            'pendingCount', 
            'totalSpent', 
            'availableEvents', 
            'profileCompletion', 
            'months', 
            'spendingData',
            'chatConversations' // <--- Passed to View for immediate load
        ));
    }

    public function applyToEvent(Request $request)
    {
        // 1. Validate inputs
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'category_id' => 'required',
        ]);

        $user = Auth::user();

        // 2. Check if already applied
        $exists = VendorApplication::where('vendor_id', $user->id)
            ->where('event_id', $request->event_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already applied for this event.');
        }

        // 3. Create the Application
        VendorApplication::create([
            'vendor_id' => $user->id,
            'event_id' => $request->event_id,
            'category_id' => $request->category_id,
            'stall_id' => null, // Will be assigned by College later
            'status' => 'pending',
            'application_fee' => 0,      
            'commission_amount' => 0,    
            'total_amount' => 5000, // This should ideally come from the Category or Event model logic
            'payment_status' => 'pending',
        ]);

        return back()->with('success', 'Application submitted successfully!');
    }

    private function calculateProfileCompletion($user)
    {
        $fields = ['name', 'email', 'phone_number']; // Make sure column names match DB
        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($user->$field)) {
                $filled++;
            }
        }
        // Add vendor profile check if you have a separate profile table
        if($user->vendorProfile) $filled++; 

        $totalFields = count($fields) + 1; // +1 for profile relation
        return round(($filled / $totalFields) * 100);
    }
}