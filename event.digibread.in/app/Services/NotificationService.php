<?php

namespace App\Services;

use App\Models\VendorApplication;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Send application submitted notification
     */
    public function sendApplicationSubmitted(VendorApplication $application): void
    {
        $vendor = $application->vendor;

        // Create in-app notification
        \App\Models\Notification::create([
            'user_id' => $vendor->id,
            'type' => 'application_submitted',
            'title' => 'Application Submitted',
            'message' => "Your application for {$application->event->name} has been submitted successfully.",
            'data' => [
                'application_id' => $application->id,
                'event_id' => $application->event_id,
            ],
        ]);

        // Send email
        // Mail::to($vendor->email)->send(new ApplicationSubmittedMail($application));
    }

    /**
     * Send application approved notification
     */
    public function sendApplicationApproved(VendorApplication $application): void
    {
        $vendor = $application->vendor;

        \App\Models\Notification::create([
            'user_id' => $vendor->id,
            'type' => 'application_approved',
            'title' => 'Application Approved! ✅',
            'message' => "Congratulations! Your application for {$application->event->name} has been approved.",
            'data' => [
                'application_id' => $application->id,
                'event_id' => $application->event_id,
                'stall_position' => $application->stall->position ?? null,
            ],
        ]);

        // Mail::to($vendor->email)->send(new ApplicationApprovedMail($application));
    }

    /**
     * Send application rejected notification
     */
    public function sendApplicationRejected(VendorApplication $application): void
    {
        $vendor = $application->vendor;

        \App\Models\Notification::create([
            'user_id' => $vendor->id,
            'type' => 'application_rejected',
            'title' => 'Application Rejected',
            'message' => "Your application for {$application->event->name} has been rejected. Reason: {$application->rejection_reason}",
            'data' => [
                'application_id' => $application->id,
                'event_id' => $application->event_id,
                'reason' => $application->rejection_reason,
            ],
        ]);

        // Mail::to($vendor->email)->send(new ApplicationRejectedMail($application));
    }

    /**
     * Send payment success notification
     */
    public function sendPaymentSuccess(VendorApplication $application): void
    {
        $vendor = $application->vendor;

        \App\Models\Notification::create([
            'user_id' => $vendor->id,
            'type' => 'payment_success',
            'title' => 'Payment Successful',
            'message' => "Payment of ₹{$application->total_amount} received for {$application->event->name}.",
            'data' => [
                'application_id' => $application->id,
                'amount' => $application->total_amount,
            ],
        ]);
    }

    /**
     * Notify organizers of new application
     */
    public function notifyOrganizersNewApplication(VendorApplication $application): void
    {
        $event = $application->event;
        $organizers = $event->organizers;

        foreach ($organizers as $organizer) {
            \App\Models\Notification::create([
                'user_id' => $organizer->id,
                'type' => 'new_application',
                'title' => 'New Vendor Application',
                'message' => "New application received from {$application->vendor->vendorProfile->business_name} for {$event->name}.",
                'data' => [
                    'application_id' => $application->id,
                    'event_id' => $event->id,
                ],
            ]);
        }
    }

    /**
     * Send event reminder
     */
    public function sendEventReminder(VendorApplication $application, int $daysBefore): void
    {
        $vendor = $application->vendor;
        $event = $application->event;

        \App\Models\Notification::create([
            'user_id' => $vendor->id,
            'type' => 'event_reminder',
            'title' => 'Event Reminder',
            'message' => "{$event->name} is coming up in {$daysBefore} days! Location: {$event->venue}",
            'data' => [
                'application_id' => $application->id,
                'event_id' => $event->id,
                'days_before' => $daysBefore,
            ],
        ]);
    }
}