<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\StallCategory;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function browse(Request $request)
    {
        $query = Event::with(['college', 'stallCategories'])
            ->where('status', 'published')
            ->where('application_deadline', '>=', now())
            ->where('start_date', '>=', now());

        // Search filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('college', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Location filter
        if ($request->filled('location')) {
            $query->whereHas('college', function($q) use ($request) {
                $q->where('location', $request->location);
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('stallCategories', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->category . '%');
            });
        }

        $events = $query->paginate(12);

        // Add computed properties
        $events->each(function($event) {
            $event->available_stalls = $event->stalls()->where('status', 'available')->count();
            $event->min_price = $event->stallCategories->min('price') ?? 0;
        });

        return view('vendor.events.browse', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load(['college', 'stallCategories', 'stalls']);
        
        $availableStalls = $event->stalls()->where('status', 'available')->count();
        $categories = $event->stallCategories;

        return view('vendor.events.show', compact('event', 'availableStalls', 'categories'));
    }

    public function stallMap(Event $event)
    {
        $event->load(['stallCategories']);
        
        $stalls = $event->stalls()->with('category')->get()->map(function($stall) {
            return [
                'id' => $stall->id,
                'position' => $stall->position,
                'row' => $stall->row,
                'column' => $stall->column,
                'status' => $stall->status,
                'category' => $stall->category->name ?? 'General',
                'category_name' => $stall->category->name ?? 'General',
                'price' => $stall->category->price ?? 0,
            ];
        });

        $categories = $event->stallCategories;
        $gridCols = $event->stalls->max('column') ?? 10;

        return view('vendor.events.stall-map', compact('event', 'stalls', 'categories', 'gridCols'));
    }
}