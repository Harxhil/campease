<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->name }} - CampEase</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: #1f2937;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        .glass-sidebar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.4);
        }
        /* Status Badges */
        .badge-published { background: #d1fae5; color: #065f46; border: 1px solid #34d399; }
        .badge-draft { background: #f3f4f6; color: #374151; border: 1px solid #9ca3af; }
        .badge-completed { background: #e0e7ff; color: #3730a3; border: 1px solid #818cf8; }
    </style>
</head>
<body x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden relative">

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-20 bg-black bg-opacity-60 lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="glass-sidebar fixed inset-y-0 left-0 z-30 w-64 transition-transform duration-300 lg:translate-x-0 lg:static flex flex-col h-full shadow-2xl">
            <div class="h-44 flex flex-col items-center justify-center border-b border-gray-200/30 pt-6">
                <div class="h-20 w-20 bg-indigo-100 rounded-full flex items-center justify-center text-3xl mb-3 shadow-lg">🎓</div>
                <h2 class="text-xl font-bold text-gray-800 tracking-wider">CAMPEASE</h2>
                <p class="text-[10px] text-indigo-600 font-bold uppercase tracking-[0.2em]">Admin Panel</p>
            </div>

            <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
                <a href="{{ route('college.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl text-gray-600 hover:bg-white/50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>
                <a href="{{ route('college.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl bg-indigo-50 text-indigo-700 shadow-inner transition">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="font-medium text-sm">Events</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 relative scroll-smooth">
            
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="text-white lg:hidden"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                    <div>
                        <a href="{{ route('college.dashboard') }}" class="text-indigo-200 text-xs font-bold uppercase hover:text-white transition mb-1 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Dashboard
                        </a>
                        <h1 class="text-3xl font-bold text-white drop-shadow-md">{{ $event->name }}</h1>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button class="glass-panel text-red-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-white transition">Delete</button>
                    <button class="bg-indigo-600 text-white px-5 py-2 rounded-xl text-sm font-bold shadow-lg hover:bg-indigo-700 transition">Edit Event</button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="glass-panel rounded-2xl overflow-hidden p-1">
                        <div class="relative h-48 bg-gray-200 rounded-t-xl overflow-hidden">
                            @if($event->banner_image)
                                <img src="{{ asset('storage/' . $event->banner_image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-r from-purple-400 to-indigo-500 flex items-center justify-center text-white text-4xl">
                                    📅
                                </div>
                            @endif
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase shadow-sm badge-{{ $event->status }}">
                                    {{ $event->status }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">About the Event</h2>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                {{ $event->description }}
                            </p>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-200/50">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Start Date</p>
                                    <p class="font-semibold text-gray-800">{{ $event->start_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">End Date</p>
                                    <p class="font-semibold text-gray-800">{{ $event->end_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Venue</p>
                                    <p class="font-semibold text-gray-800">{{ $event->venue }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Deadline</p>
                                    <p class="font-semibold text-red-500">{{ $event->application_deadline->format('M d') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-data="{ tab: 'stalls' }" class="glass-panel rounded-2xl overflow-hidden min-h-[400px]">
                        <div class="flex border-b border-gray-200/50 bg-white/40">
                            <button @click="tab = 'stalls'" :class="tab === 'stalls' ? 'border-indigo-600 text-indigo-700 bg-white/50' : 'border-transparent text-gray-500 hover:text-gray-700'" class="flex-1 py-4 text-sm font-bold border-b-2 transition">
                                Manage Stalls
                            </button>
                            <button @click="tab = 'applications'" :class="tab === 'applications' ? 'border-indigo-600 text-indigo-700 bg-white/50' : 'border-transparent text-gray-500 hover:text-gray-700'" class="flex-1 py-4 text-sm font-bold border-b-2 transition">
                                Applications <span class="bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full text-[10px] ml-1">{{ $event->applications->count() }}</span>
                            </button>
                        </div>

                        <div x-show="tab === 'stalls'" class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="font-bold text-gray-800">Available Stalls</h3>
                                <button class="text-xs bg-indigo-600 text-white px-3 py-1.5 rounded-lg shadow hover:bg-indigo-700">+ Add Category</button>
                            </div>
                            
                            @if($event->stalls->count() > 0)
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                    @foreach($event->stalls as $stall)
                                        <div class="bg-white/50 border border-gray-200 rounded-xl p-4 text-center">
                                            <div class="text-lg font-bold text-gray-800">{{ $stall->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $stall->category ?? 'Standard' }}</div>
                                            <div class="mt-2 text-xs font-bold {{ $stall->status === 'available' ? 'text-green-600' : 'text-red-500' }}">
                                                {{ ucfirst($stall->status) }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-10 text-gray-500 text-sm border-2 border-dashed border-gray-300 rounded-xl">
                                    No stalls configured yet.
                                </div>
                            @endif
                        </div>

                        <div x-show="tab === 'applications'" class="p-0" x-cloak>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200/50">
                                    <thead class="bg-white/40">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Vendor</th>
                                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Amount</th>
                                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200/50 bg-white/20">
                                        @forelse($event->applications as $app)
                                        <tr>
                                            <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                                {{ $app->vendor->name ?? 'Unknown Vendor' }}
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">{{ $app->status }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                ₹{{ number_format($app->total_amount) }}
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <button class="text-indigo-600 font-bold text-xs hover:underline">View</button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                                No applications received yet.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-green-500">
                        <p class="text-gray-500 text-sm font-bold">Total Stalls</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $event->total_stalls ?? 0 }}</p>
                    </div>
                    
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-blue-500">
                        <p class="text-gray-500 text-sm font-bold">Confirmed Bookings</p>
                        <p class="text-3xl font-bold text-gray-800">
                            {{ $event->stalls->where('status', 'booked')->count() }}
                        </p>
                    </div>

                    <div class="glass-panel p-6 rounded-2xl">
                        <h3 class="font-bold text-gray-800 mb-4">Event Organizers</h3>
                        <div class="space-y-3">
                            @forelse($event->organizers as $organizer)
                                <div class="flex items-center">
                                    <div class="h-8 w-8 bg-purple-200 rounded-full flex items-center justify-center text-purple-700 text-xs font-bold mr-3">
                                        {{ substr($organizer->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ $organizer->name }}</span>
                                </div>
                            @empty
                                <p class="text-xs text-gray-500">No organizers assigned.</p>
                            @endforelse
                            <button class="w-full mt-2 text-center text-xs text-indigo-600 font-bold border border-indigo-200 rounded py-2 hover:bg-indigo-50">Assign Organizer</button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>