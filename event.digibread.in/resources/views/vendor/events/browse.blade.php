@extends('layouts.vendor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ view: 'grid' }">
    <!-- Header with Search & Filters -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Browse Events</h1>
        <p class="text-sm text-gray-600">Find and apply for stalls at upcoming college events</p>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('vendor.events.browse') }}">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" 
                               placeholder="Search events or colleges..." 
                               value="{{ request('search') }}"
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Category Filter -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" id="category" 
                            class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">All Categories</option>
                        <option value="food" {{ request('category') === 'food' ? 'selected' : '' }}>Food & Beverages</option>
                        <option value="merchandise" {{ request('category') === 'merchandise' ? 'selected' : '' }}>Merchandise</option>
                        <option value="photography" {{ request('category') === 'photography' ? 'selected' : '' }}>Photography</option>
                        <option value="decoration" {{ request('category') === 'decoration' ? 'selected' : '' }}>Decoration</option>
                        <option value="printing" {{ request('category') === 'printing' ? 'selected' : '' }}>Printing</option>
                    </select>
                </div>

                <!-- Location Filter -->
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <select name="location" id="location" 
                            class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">All Locations</option>
                        <option value="vadodara" {{ request('location') === 'vadodara' ? 'selected' : '' }}>Vadodara</option>
                        <option value="ahmedabad" {{ request('location') === 'ahmedabad' ? 'selected' : '' }}>Ahmedabad</option>
                        <option value="surat" {{ request('location') === 'surat' ? 'selected' : '' }}>Surat</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between">
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Apply Filters
                </button>
                <a href="{{ route('vendor.events.browse') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    <!-- View Toggle -->
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-600">{{ $events->total() }} events found</p>
        <div class="flex space-x-2">
            <button @click="view = 'grid'" 
                    :class="view === 'grid' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium border border-gray-300">
                Grid
            </button>
            <button @click="view = 'list'" 
                    :class="view === 'list' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium border border-gray-300">
                List
            </button>
        </div>
    </div>

    <!-- Events Grid View -->
    <div x-show="view === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($events as $event)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
            <!-- Event Banner -->
            <div class="h-48 bg-gradient-to-br from-indigo-400 to-purple-500 relative">
                @if($event->banner_image)
                    <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full">
                        <span class="text-6xl">🎪</span>
                    </div>
                @endif
                <!-- Deadline Badge -->
                <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                    {{ $event->application_deadline->diffForHumans() }}
                </div>
            </div>

            <!-- Event Details -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $event->name }}</h3>
                <p class="text-sm text-gray-600 mb-4">
                    <svg class="inline h-4 w-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    {{ $event->college->name }}
                </p>

                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $event->start_date->format('M d') }} - {{ $event->end_date->format('M d, Y') }}
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $event->venue }}
                    </div>
                </div>

                <!-- Available Stalls -->
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
                    <span class="text-sm text-gray-600">Available Stalls</span>
                    <span class="text-lg font-semibold text-green-600">{{ $event->available_stalls }}/{{ $event->total_stalls }}</span>
                </div>

                <!-- Price Range -->
                <div class="mb-4">
                    <span class="text-sm text-gray-600">Starting from</span>
                    <span class="text-2xl font-bold text-indigo-600">₹{{ number_format($event->min_price) }}</span>
                </div>

                <!-- Apply Button -->
                <a href="{{ route('vendor.events.show', $event->id) }}" 
                   class="block w-full text-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    View Details & Apply
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Events List View -->
    <div x-show="view === 'list'" class="space-y-4">
        @foreach($events as $event)
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-24 w-24 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-lg flex items-center justify-center text-4xl">
                                @if($event->banner_image)
                                    <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->name }}" class="h-full w-full object-cover rounded-lg">
                                @else
                                    🎪
                                @endif
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900">{{ $event->name }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $event->college->name }} • {{ $event->college->location }}</p>
                            
                            <div class="mt-3 flex flex-wrap gap-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="h-5 w-5 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $event->start_date->format('M d') }} - {{ $event->end_date->format('M d, Y') }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="h-5 w-5 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Deadline: {{ $event->application_deadline->format('M d, Y') }}
                                </div>
                                <div class="flex items-center text-sm text-green-600 font-semibold">
                                    {{ $event->available_stalls }}/{{ $event->total_stalls }} stalls available
                                </div>
                            </div>

                            <p class="mt-3 text-sm text-gray-700 line-clamp-2">{{ $event->description }}</p>
                        </div>
                    </div>
                </div>
                <div class="ml-6 flex flex-col items-end">
                    <div class="text-right mb-4">
                        <p class="text-sm text-gray-600">Starting from</p>
                        <p class="text-2xl font-bold text-indigo-600">₹{{ number_format($event->min_price) }}</p>
                    </div>
                    <a href="{{ route('vendor.events.show', $event->id) }}" 
                       class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $events->links() }}
    </div>
</div>
@endsection

