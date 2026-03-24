<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorApplication;
use App\Models\Event;
use App\Models\Stall;
use App\Models\Document;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'stall_id' => 'required|exists:stalls,id',
            'category_id' => 'required|exists:stall_categories,id',
            'documents.gst' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'documents.license' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'documents.id' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'accept_terms' => 'required|accepted',
        ]);

        // Check if stall is still available
        $stall = Stall::findOrFail($validated['stall_id']);
        if ($stall->status !== 'available') {
            return back()->with('error', 'This stall is no longer available.');
        }

        DB::beginTransaction();
        try {
            // Get pricing
            $event = Event::with('college')->findOrFail($validated['event_id']);
            $category = $event->stallCategories()->findOrFail($validated['category_id']);
            
            $applicationFee = $category->price;
            $commissionPercentage = $event->college->commission_percentage;
            $commissionAmount = ($applicationFee * $commissionPercentage) / 100;
            $totalAmount = $applicationFee + $commissionAmount;

            // Create application
            $application = VendorApplication::create([
                'event_id' => $validated['event_id'],
                'vendor_id' => Auth::id(),
                'category_id' => $validated['category_id'],
                'stall_id' => $validated['stall_id'],
                'status' => 'pending',
                'application_fee' => $applicationFee,
                'commission_amount' => $commissionAmount,
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
            ]);

            // Upload documents
            foreach ($request->file('documents') as $type => $file) {
                $path = $file->store('documents/' . $application->id, 'private');
                
                Document::create([
                    'application_id' => $application->id,
                    'document_type' => $type,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                ]);
            }

            // Mark stall as temporarily held
            $stall->update(['status' => 'booked']);

            // Create Razorpay order
            $order = $this->paymentService->createOrder($application);

            DB::commit();

            return view('vendor.payment', compact('application', 'order'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit application: ' . $e->getMessage());
        }
    }

    public function show(VendorApplication $application)
    {
        // Ensure vendor can only view their own applications
        if ($application->vendor_id !== Auth::id()) {
            abort(403);
        }

        $application->load(['event.college', 'stall', 'category', 'documents', 'payment']);

        return view('vendor.applications.show', compact('application'));
    }

    public function myApplications()
    {
        $applications = VendorApplication::where('vendor_id', Auth::id())
            ->with(['event.college', 'stall', 'category'])
            ->latest()
            ->paginate(10);

        return view('vendor.applications.index', compact('applications'));
    }
}