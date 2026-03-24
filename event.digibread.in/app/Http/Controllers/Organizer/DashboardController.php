<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\VendorApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get events assigned to this organizer
        $assignedEvents = $user->role === 'college_admin'
            ? Event::where('created_by', $user->id)->pluck('id')
            : $user->assignedEvents()->pluck('event_id');

        // Get applications for assigned events
        $applications = VendorApplication::whereIn('event_id', $assignedEvents)
            ->with(['vendor.vendorProfile', 'event', 'stall', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        // Statistics
        $totalApplications = VendorApplication::whereIn('event_id', $assignedEvents)->count();
        $pendingApplications = VendorApplication::whereIn('event_id', $assignedEvents)
            ->where('status', 'pending')
            ->count();
        $approvedApplications = VendorApplication::whereIn('event_id', $assignedEvents)
            ->where('status', 'approved')
            ->count();
        $totalRevenue = VendorApplication::whereIn('event_id', $assignedEvents)
            ->where('payment_status', 'success')
            ->sum('total_amount');

        return view('organizer.dashboard', compact(
            'applications',
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'totalRevenue'
        ));
    }
}