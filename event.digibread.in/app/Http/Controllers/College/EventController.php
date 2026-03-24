<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\Event;
use App\Models\StallCategory;
use App\Models\Stall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function create()
    {
        return view('college.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'venue' => 'required|string|max:255',
            'application_deadline' => 'required|date|before:start_date',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        $college = College::where('admin_user_id', Auth::id())->firstOrFail();

        DB::beginTransaction();
        try {
            if ($request->hasFile('banner_image')) {
                $validated['banner_image'] = $request->file('banner_image')
                    ->store('events/banners', 'public');
            }

            $event = Event::create([
                'college_id' => $college->id,
                'created_by' => Auth::id(),
                ...$validated,
            ]);

            DB::commit();

            return redirect()->route('college.events.show', $event)
                ->with('success', 'Event created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }

    public function show(Event $event)
    {
        $event->load(['college', 'stallCategories', 'stalls', 'applications']);
        
        return view('college.events.show', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'status' => 'required|in:draft,published,ongoing,completed,cancelled',
        ]);

        $event->update($validated);

        return back()->with('success', 'Event updated successfully!');
    }
}