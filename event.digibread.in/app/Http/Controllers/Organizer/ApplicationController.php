<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\VendorApplication;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function show(VendorApplication $application)
    {
        $application->load([
            'vendor.vendorProfile',
            'event',
            'stall',
            'category',
            'documents',
            'payment'
        ]);

        return view('organizer.applications.show', compact('application'));
    }

    public function approve(VendorApplication $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Application has already been reviewed.');
        }

        if ($application->payment_status !== 'success') {
            return back()->with('error', 'Payment must be completed before approval.');
        }

        $application->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Send notification to vendor
        $this->notificationService->sendApplicationApproved($application);

        return back()->with('success', 'Application approved successfully!');
    }

    public function reject(Request $request, VendorApplication $application)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($application->status !== 'pending') {
            return back()->with('error', 'Application has already been reviewed.');
        }

        $application->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Free up the stall
        if ($application->stall) {
            $application->stall->update(['status' => 'available']);
        }

        // Process refund if payment was made
        if ($application->payment_status === 'success') {
            // Initiate refund process
            // $this->paymentService->initiateRefund($application);
        }

        // Send notification to vendor
        $this->notificationService->sendApplicationRejected($application);

        return back()->with('success', 'Application rejected.');
    }
}