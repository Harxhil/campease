<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $organizer = Auth::user();

        // All events created by this organizer
        $events = Event::where('created_by', $organizer->id)
                        ->orderBy('start_date', 'asc')
                        ->get();

        // Dashboard Stats
        $stats = [
            'total_events'      => $events->count(),
            'upcoming_events'   => $events->where('start_date', '>=', now())->count(),
            'participants'      => 0, // optional if you add participant table
            'tasks_pending'     => 0  // optional if you add tasks table
        ];

        return view('organizer.dashboard', compact('events', 'stats', 'organizer'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'          => 'required|string|max:100',
            'name'          => 'required|string|max:255',
            'description'   => 'required|string',
            'start_date'    => 'required|date|after_or_equal:today',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'venue'         => 'required|string|max:255',
            'banner_image'  => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();
        try {

            if ($request->hasFile('banner_image')) {
                $validated['banner_image'] = $request->file('banner_image')
                    ->store('organizer/events', 'public');
            }

            Event::create([
                'college_id'    => Auth::user()->college_id,  // organizer belongs to college
                'created_by'    => Auth::id(),
                'status'        => 'draft',
                ...$validated,
            ]);

            DB::commit();

            return back()->with('success', 'Event created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed: '.$e->getMessage());
        }
    }

    public function show(Event $event)
    {
        // Ensure organizer owns this event
        if ($event->created_by != Auth::id()) {
            abort(403, 'Access denied');
        }

        return view('organizer.event_show', compact('event'));
    }
}
