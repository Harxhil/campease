<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>CampEase - {{ $college->name ?? 'Admin Panel' }}</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: #1f2937;
            overflow-x: hidden;
        }

        /* Glassmorphism */
        .glass-panel { background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.6); box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15); }
        .glass-sidebar { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-right: 1px solid rgba(255, 255, 255, 0.4); }
        .glass-input { background: rgba(255, 255, 255, 0.6); border: 1px solid rgba(255, 255, 255, 0.5); backdrop-filter: blur(4px); transition: all 0.3s ease; }
        .glass-input:focus { background: rgba(255, 255, 255, 0.95); border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2); }

        /* Calendar Grid */
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; }
        .calendar-day { min-height: 100px; background: rgba(255,255,255,0.4); border-radius: 8px; padding: 6px; transition: all 0.2s; border: 1px solid transparent; }
        .calendar-day:hover { background: rgba(255,255,255,0.7); border-color: rgba(99, 102, 241, 0.3); }
        .calendar-day.today { background: rgba(99, 102, 241, 0.1); border: 1px solid #6366f1; }

        /* Avatar */
        .avatar-mini { transform: scale(0.45); transform-origin: top center; margin-bottom: -80px; }
        .avatar-circle { width: 160px; height: 160px; background: white; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .avatar-image { width: 90px; height: 90px; position: relative; }
        .avatar-head { width: 70px; height: 70px; background: #1a1a1a; border-radius: 50%; position: relative; margin: 0 auto 5px; }
        .avatar-hair { position: absolute; top: -8px; left: 50%; transform: translateX(-50%); width: 68px; height: 50px; background: #000; border-radius: 50% 50% 0 0; }
        .avatar-face { position: absolute; top: 40%; left: 50%; transform: translateX(-50%); width: 50px; height: 42px; background: #ffdfc9; border-radius: 50%; }
        .avatar-eyes { position: absolute; top: 12px; width: 100%; display: flex; justify-content: center; gap: 12px; }
        .eye { width: 6px; height: 6px; background: #1a1a1a; border-radius: 50%; }
        .avatar-body { width: 64px; height: 38px; background: #6366f1; border-radius: 30px 30px 0 0; margin: 3px auto 0; }

        /* Utilities */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.4); border-radius: 10px; }
    </style>
</head>
<body x-data="collegeApp()" x-init="initApp()">

    <div class="fixed top-4 right-4 z-[100] flex flex-col gap-3 w-full max-w-md pointer-events-none px-4 md:px-0">
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="pointer-events-auto bg-white border-l-4 border-green-500 shadow-2xl rounded-lg p-4 flex items-start gap-3">
            <div class="text-green-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
            <div class="flex-1"><h3 class="text-sm font-bold text-gray-900">Success</h3><p class="text-xs text-gray-600 mt-1">{{ session('success') }}</p></div>
        </div>
        @endif
    </div>

    <div class="flex h-screen overflow-hidden relative">

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-20 bg-black bg-opacity-60 backdrop-blur-sm lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="glass-sidebar fixed inset-y-0 left-0 z-30 w-64 transition-transform duration-300 lg:translate-x-0 lg:static flex flex-col h-full shadow-2xl">
            <div class="h-44 flex flex-col items-center justify-center border-b border-gray-200/30 pt-6">
                <div class="avatar-mini"><div class="avatar-circle"><div class="avatar-image"><div class="avatar-head"><div class="avatar-hair"></div><div class="avatar-face"><div class="avatar-eyes"><div class="eye"></div><div class="eye"></div></div></div></div><div class="avatar-body"></div></div></div></div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-wider mt-5">CAMPEASE</h2>
                <p class="text-[10px] text-indigo-600 font-bold uppercase tracking-[0.2em]">Administration</p>
            </div>
            <nav class="flex-1 overflow-y-auto py-6">
                <ul class="space-y-2 px-4">
                    <template x-for="item in navItems" :key="item.id">
                        <li>
                            <a href="#" @click.prevent="switchTab(item.id)" :class="currentTab === item.id ? 'bg-indigo-50 text-indigo-700 shadow-inner' : 'text-gray-600 hover:bg-white/50 hover:text-indigo-600'" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group">
                                <span x-html="item.icon" :class="currentTab === item.id ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5 mr-3"></span>
                                <span class="font-medium text-sm" x-text="item.label"></span>
                            </a>
                        </li>
                    </template>
                </ul>
            </nav>
            <div class="p-4 border-t border-gray-200/30">
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex items-center w-full px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition"><svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg><span class="font-medium text-sm">Logout</span></button></form>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 relative scroll-smooth">
            <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-0 z-10 py-2 -mx-4 px-4 md:-mx-8 md:px-8">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="mr-4 text-white lg:hidden p-2 rounded-lg"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                    <div><h1 class="text-2xl md:text-3xl font-bold text-white drop-shadow-md">{{ $college->name ?? 'College' }}</h1><div class="flex items-center text-indigo-100 mt-1 space-x-2"><span class="opacity-75">Dashboard</span><span>/</span><span class="font-medium text-white" x-text="pageTitle"></span></div></div>
                </div>
                <button @click="openCreateModal()" class="glass-panel text-indigo-700 font-bold text-sm px-5 py-3 rounded-xl hover:bg-white transition flex items-center shadow-lg transform hover:-translate-y-1"><svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg> Create Event</button>
            </div>
            
            <div x-show="currentTab === 'dashboard'" x-transition:enter="transition ease-out duration-300">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-blue-500 hover:bg-white/80 transition duration-300 relative overflow-hidden group">
                        <div class="flex items-center justify-between relative z-10"><div><p class="text-sm text-gray-500 font-medium mb-1">Total Events</p><p class="text-3xl font-bold text-gray-800">{{ $totalEvents }}</p><p class="text-xs text-blue-600 font-semibold mt-1">{{ $activeEvents }} Active</p></div><div class="bg-blue-100/50 rounded-2xl p-3 text-blue-600"><svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></div></div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-yellow-500 hover:bg-white/80 transition duration-300">
                        <div class="flex items-center justify-between"><div><p class="text-sm text-gray-500 font-medium mb-1">Applications</p><p class="text-3xl font-bold text-gray-800">{{ $totalApplications }}</p><p class="text-xs text-yellow-600 font-semibold mt-1">{{ $pendingApplications }} Pending</p></div><div class="bg-yellow-100/50 rounded-2xl p-3 text-yellow-600"><svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg></div></div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-green-500 hover:bg-white/80 transition duration-300">
                        <div class="flex items-center justify-between"><div><p class="text-sm text-gray-500 font-medium mb-1">Total Revenue</p><p class="text-3xl font-bold text-gray-800">₹{{ number_format($totalRevenue/1000, 1) }}k</p></div><div class="bg-green-100/50 rounded-2xl p-3 text-green-600"><svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div></div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-purple-500 hover:bg-white/80 transition duration-300">
                        <div class="flex items-center justify-between"><div><p class="text-sm text-gray-500 font-medium mb-1">Organizers</p><p class="text-3xl font-bold text-gray-800">{{ $totalOrganizers }}</p></div><div class="bg-purple-100/50 rounded-2xl p-3 text-purple-600"><svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-8">
                        <div class="glass-panel rounded-2xl overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-200/50 flex items-center justify-between bg-white/40">
                                <h2 class="text-lg font-bold text-gray-800">Upcoming Events</h2>
                                <button @click="switchTab('events')" class="text-xs font-bold uppercase text-indigo-700 hover:underline">View Calendar →</button>
                            </div>
                            <div class="divide-y divide-gray-200/50 bg-white/30">
                                @forelse($upcomingEvents as $event)
                                <div class="p-5 hover:bg-white/60 transition duration-200">
                                    <div class="flex items-start justify-between">
                                        <div class="flex flex-1">
                                            <div class="h-14 w-14 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl shadow-sm border border-indigo-200">📅</div>
                                            <div class="ml-4">
                                                <h3 class="text-base font-bold text-gray-800">{{ $event->name }}</h3>
                                                <div class="mt-1 flex items-center space-x-3 text-xs text-gray-600">
                                                    <span class="bg-white/50 px-2 py-1 rounded-md border border-gray-200">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}</span>
                                                    <span class="text-[10px] font-bold uppercase bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $event->status }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('college.events.show', $event->id) }}" class="text-xs font-bold text-indigo-700 border border-indigo-200 bg-white/50 rounded-lg px-3 py-1.5 hover:bg-indigo-600 hover:text-white transition">Manage</a>
                                    </div>
                                </div>
                                @empty <div class="p-8 text-center text-gray-500">No upcoming events.</div>
                                @endforelse
                            </div>
                        </div>
                        <div class="glass-panel p-6 rounded-2xl"><div class="h-64"><canvas id="revenueChart"></canvas></div></div>
                    </div>

                    <div class="glass-panel rounded-2xl overflow-hidden p-5">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Activity Feed</h3>
                        <ul class="space-y-4 relative">
                            <div class="absolute left-3.5 top-2 bottom-2 w-0.5 bg-gray-300/50 rounded"></div>
                            @forelse($recentActivities as $activity)
                            <li class="relative flex items-center space-x-4">
                                <div class="relative z-10 w-7 h-7 rounded-full bg-blue-500 border-2 border-white flex items-center justify-center shadow-sm">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                </div>
                                <div><p class="text-xs font-bold text-gray-800">{{ $activity->description }}</p><p class="text-[10px] text-gray-500">{{ $activity->created_at->diffForHumans() }}</p></div>
                            </li>
                            @empty <li class="text-center text-xs text-gray-500 pl-4">No recent activity</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
            
            <div x-show="currentTab === 'events'" x-transition.opacity x-cloak>
                <div class="glass-panel rounded-2xl overflow-hidden p-6 h-full flex flex-col">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Event Calendar</h2>
                            <p class="text-sm text-gray-600" x-text="calendarMonth + ' ' + calendarYear"></p>
                        </div>
                        <div class="flex gap-2">
                             <button @click="changeMonth(-1)" class="p-2 bg-white/50 rounded-lg hover:bg-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                             <button @click="changeMonth(1)" class="p-2 bg-white/50 rounded-lg hover:bg-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                        </div>
                    </div>

                    <div class="grid grid-cols-7 gap-2 mb-2 text-center">
                        <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']"><div class="text-xs font-bold text-gray-500 uppercase tracking-wide" x-text="day"></div></template>
                    </div>

                    <div class="calendar-grid flex-1">
                        <template x-for="blank in calendarBlanks"><div class="calendar-day bg-transparent border-none"></div></template>
                        <template x-for="date in calendarDays">
                            <div class="calendar-day relative flex flex-col" :class="isToday(date) ? 'today' : ''">
                                <span class="text-sm font-semibold text-gray-700 ml-1 mt-1" x-text="date"></span>
                                <div class="mt-1 space-y-1 overflow-y-auto max-h-[80px]">
                                    <template x-for="evt in getEventsForDate(date)">
                                        <div class="text-[10px] bg-indigo-100 text-indigo-700 rounded px-1.5 py-0.5 truncate border-l-2 border-indigo-500 cursor-pointer hover:bg-indigo-200" x-text="evt.title"></div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div x-show="currentTab === 'vendors'" x-transition.opacity x-cloak>
                 <div class="glass-panel p-6 md:p-8 rounded-2xl">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Vendor Applications</h2>
                            <p class="text-sm text-gray-600">Manage incoming applications for your events.</p>
                        </div>
                        <div class="relative w-full md:w-auto">
                            <input type="text" placeholder="Search vendors..." class="glass-input pl-10 pr-4 py-2.5 rounded-xl w-full text-sm">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>

                    <div class="overflow-x-auto bg-white/40 rounded-xl border border-white/60">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-xs text-gray-500 border-b border-gray-200/50 uppercase tracking-wider">
                                    <th class="p-4 font-semibold">Business Detail</th>
                                    <th class="p-4 font-semibold">Service Type</th>
                                    <th class="p-4 font-semibold">City</th>
                                    <th class="p-4 font-semibold">Status</th>
                                    <th class="p-4 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100/50">
                                @forelse($vendors as $vendor)
                                <tr class="hover:bg-white/60 transition group">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold shrink-0">
                                                {{ substr($vendor->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">{{ $vendor->business_name }}</p>
                                                <p class="text-xs text-gray-500">{{ $vendor->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 text-gray-600"><span class="bg-gray-100 text-gray-600 py-1 px-2 rounded text-xs border border-gray-200">{{ ucfirst($vendor->service_type) }}</span></td>
                                    <td class="p-4 text-gray-600">{{ $vendor->city }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold uppercase tracking-wide {{ $vendor->status === 'approved' ? 'bg-green-100 text-green-700' : ($vendor->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">{{ $vendor->status }}</span>
                                    </td>
                                    <td class="p-4 text-right flex justify-end gap-2">
                                        @if($vendor->status === 'pending')
                                            <form action="{{ route('college.applications.approve', $vendor->application_id) }}" method="POST">@csrf<button type="submit" class="p-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100" title="Approve"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></button></form>
                                            <form action="{{ route('college.applications.reject', $vendor->application_id) }}" method="POST">@csrf<button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100" title="Reject"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
                                        @endif
                                        <button @click="startDirectChat({{ $vendor->id }}, '{{ addslashes($vendor->name) }}')" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition shadow-sm" title="Chat with {{ $vendor->name }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        </button>
                                    </td>
                                </tr>
                                @empty <tr><td colspan="5" class="p-8 text-center text-gray-500">No vendor applications found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            
            <div x-show="currentTab === 'chat'" x-transition.opacity x-cloak class="h-[calc(100vh-140px)]">
                <div class="glass-panel rounded-2xl overflow-hidden h-full flex flex-col md:flex-row relative">
                    <div class="w-full md:w-1/3 border-b md:border-r border-gray-200/50 bg-white/30 flex flex-col h-full" :class="selectedChatUser ? 'hidden md:flex' : 'flex'">
                        <div class="p-4 border-b border-gray-200/50 bg-white/40 backdrop-blur-md sticky top-0 z-10 flex justify-between items-center">
                            <div><h3 class="text-lg font-bold text-gray-800">Messages</h3><p class="text-xs text-gray-600">Approved Vendors</p></div>
                            <button @click="currentTab = 'vendors'" class="p-2 bg-indigo-100 text-indigo-600 rounded-lg hover:bg-indigo-200"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                        </div>
                        <div class="flex-1 overflow-y-auto custom-scrollbar">
                            <template x-for="conversation in chatConversations" :key="conversation.user.id">
                                <div @click="openChat(conversation.user.id, conversation.user.name, conversation.user.is_online)" class="p-4 flex items-center cursor-pointer border-b border-gray-100/30 transition hover:bg-white/60 relative" :class="selectedChatUser && selectedChatUser.id === conversation.user.id ? 'bg-indigo-50/80 border-l-4 border-l-indigo-600' : 'border-l-4 border-l-transparent'">
                                    <div class="relative mr-3">
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold"><span x-text="conversation.user.name.substring(0,2).toUpperCase()"></span></div>
                                        <div class="absolute bottom-0 right-0 w-3 h-3 rounded-full border-2 border-white" :class="conversation.user.is_online ? 'bg-green-500' : 'bg-gray-400'"></div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between items-center"><h4 class="text-sm font-bold text-gray-800 truncate" x-text="conversation.user.name"></h4><span class="text-[10px] text-gray-500" x-text="conversation.last_message ? new Date(conversation.last_message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : ''"></span></div>
                                        <div class="flex justify-between items-center">
                                            <p class="text-xs text-gray-600 truncate w-3/4" :class="conversation.unread_count > 0 ? 'font-bold' : ''">
                                                <span x-show="conversation.last_message && conversation.last_message.attachment">📷 Image</span>
                                                <span x-show="!conversation.last_message || !conversation.last_message.attachment" x-text="conversation.last_message ? conversation.last_message.message : 'Start chat'"></span>
                                            </p>
                                            <template x-if="conversation.unread_count > 0"><span class="h-5 min-w-[20px] px-1.5 flex items-center justify-center bg-red-500 text-white text-[10px] font-bold rounded-full shadow-sm" x-text="conversation.unread_count"></span></template>
                                        </div>
                                        <p class="text-[10px] text-indigo-500 mt-1" x-text="conversation.user.business"></p>
                                    </div>
                                </div>
                            </template>
                            <div x-show="chatConversations.length === 0" class="p-8 text-center text-gray-500 text-sm">No approved vendors found.</div>
                        </div>
                    </div>
                    <div class="flex-1 flex flex-col bg-white/40 h-full relative backdrop-blur-sm" :class="!selectedChatUser ? 'hidden md:flex' : 'flex absolute inset-0 md:static z-20 bg-white md:bg-transparent'">
                        <template x-if="!selectedChatUser">
                            <div class="flex flex-col items-center justify-center h-full text-gray-500"><h3 class="text-xl font-bold">Select a Conversation</h3></div>
                        </template>
                        <template x-if="selectedChatUser">
                            <div class="flex flex-col h-full bg-white/50">
                                <div class="px-6 py-4 bg-white/80 border-b border-gray-200/50 flex items-center justify-between backdrop-blur-md shadow-sm z-10">
                                    <div class="flex items-center">
                                        <button @click="selectedChatUser = null" class="md:hidden mr-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                                        <div class="h-10 w-10 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold mr-3"><span x-text="selectedChatUser.name.substring(0, 2).toUpperCase()"></span></div>
                                        <div>
                                            <h3 class="font-bold text-gray-800" x-text="selectedChatUser.name"></h3>
                                            <p class="text-xs flex items-center font-medium" :class="selectedChatUser.is_online ? 'text-green-600' : 'text-gray-500'"><span class="w-1.5 h-1.5 rounded-full mr-1" :class="selectedChatUser.is_online ? 'bg-green-500' : 'bg-gray-400'"></span><span x-text="selectedChatUser.is_online ? 'Online' : 'Offline'"></span></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50/50 scroll-smooth" id="collegeChatMessages">
                                    <template x-for="msg in chatMessages" :key="msg.id">
                                        <div class="flex w-full" :class="msg.sender_id == currentUserId ? 'justify-end' : 'justify-start'">
                                            <div class="max-w-[75%] px-4 py-2 rounded-2xl shadow-sm text-sm break-words relative" :class="msg.sender_id == currentUserId ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white text-gray-800 rounded-bl-none border border-gray-100'">
                                                <template x-if="msg.attachment"><div class="mb-2 mt-1"><img :src="'/storage/' + msg.attachment" class="rounded-lg max-w-full h-auto max-h-48 border border-white/20"></div></template>
                                                <p x-show="msg.message" x-text="msg.message"></p>
                                                <div class="flex items-center justify-end gap-1 mt-1 opacity-70">
                                                    <span class="text-[10px]" x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                                    <template x-if="msg.sender_id == currentUserId"><span><svg x-show="msg.is_read == 0" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><svg x-show="msg.is_read == 1" class="w-3 h-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7M5 13l4 4L19 7 m-5-5l-4 4"/></svg></span></template>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div class="p-4 bg-white/80 border-t border-gray-200/50 backdrop-blur-md">
                                    <div x-show="imagePreview" class="mb-2 relative inline-block"><img :src="imagePreview" class="h-20 w-20 object-cover rounded-lg border border-gray-300"><button @click="clearImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
                                    <form @submit.prevent="sendMessage()" class="flex items-end gap-3 max-w-4xl mx-auto">
                                        <label class="cursor-pointer p-3 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><input type="file" class="hidden" @change="handleImageSelect" accept="image/*"></label>
                                        <input type="text" x-model="newMessage" placeholder="Type message..." class="flex-1 pl-5 pr-12 py-3.5 bg-gray-100 border-transparent focus:bg-white border focus:border-indigo-300 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none text-sm">
                                        <button type="submit" :disabled="!newMessage.trim() && !imageFile" class="p-3.5 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 disabled:opacity-50"><svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg></button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div x-show="currentTab === 'organizers'" x-transition.opacity x-cloak>
                 <div class="glass-panel p-8 rounded-2xl text-center flex flex-col items-center justify-center min-h-[400px]">
                    <div class="w-20 h-20 bg-purple-50 rounded-full flex items-center justify-center mb-6"><svg class="w-10 h-10 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Student Organizers</h2>
                    <p class="text-gray-600 max-w-md mx-auto mb-8">Manage student permissions, assign roles for upcoming events, and track organizer performance.</p>
                    <a href="{{ route('college.organizers.index') }}" class="px-6 py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition shadow-lg shadow-purple-200 hover:shadow-xl transform hover:-translate-y-1">Manage Organizers</a>
                </div>
            </div>
            
            <div x-show="isModalOpen" class="fixed inset-0 z-[100] overflow-y-auto" style="display: none;">
        <div x-show="isModalOpen" @click="closeModal()" class="fixed inset-0 bg-gray-900 bg-opacity-70 backdrop-blur-sm"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="isModalOpen" class="relative bg-white rounded-3xl shadow-2xl max-w-2xl w-full overflow-hidden z-50">
                <form action="{{ route('college.events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" x-model="newEvent.type">
                    <div x-show="modalStep === 1" class="p-8">
                        <div class="text-center mb-8"><h3 class="text-2xl font-bold text-gray-900">Choose Event Category</h3><p class="text-gray-500 mt-2 text-sm">Select the type of event you want to organize</p></div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($eventTypes as $type)
                            <button type="button" @click="selectEventType('{{ $type['name'] }}')" class="flex flex-col items-center justify-center p-5 border-2 border-gray-100 rounded-2xl hover:border-indigo-500 hover:bg-indigo-50 transition group duration-200">
                                <span class="text-3xl mb-3">{{ $type['icon'] }}</span>
                                <span class="text-xs font-bold text-gray-600 group-hover:text-indigo-700 uppercase tracking-wide">{{ $type['name'] }}</span>
                            </button>
                            @endforeach
                        </div>
                    </div>
                    <div x-show="modalStep === 2" class="p-8">
                        <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4"><h3 class="text-xl font-bold text-gray-900">Event Details</h3><span class="text-xs font-bold uppercase tracking-wider bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full" x-text="newEvent.type"></span></div>
                        <div class="space-y-5">
                            <div><label class="block text-sm font-bold text-gray-700 mb-1">Event Title</label><input type="text" name="name" required class="block w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none"></div>
                            <div class="grid grid-cols-2 gap-4"><div><label class="block text-sm font-bold text-gray-700 mb-1">Start Date</label><input type="date" name="start_date" required class="block w-full border border-gray-300 rounded-xl px-4 py-3"></div><div><label class="block text-sm font-bold text-gray-700 mb-1">End Date</label><input type="date" name="end_date" required class="block w-full border border-gray-300 rounded-xl px-4 py-3"></div></div>
                             <div><label class="block text-sm font-bold text-gray-700 mb-1">Venue</label><input type="text" name="venue" required class="block w-full border border-gray-300 rounded-xl px-4 py-3"></div>
                             <div><label class="block text-sm font-bold text-gray-700 mb-1">Application Deadline</label><input type="date" name="application_deadline" required class="block w-full border border-gray-300 rounded-xl px-4 py-3"></div>
                            <div><label class="block text-sm font-bold text-gray-700 mb-1">Description</label><textarea name="description" rows="3" required class="block w-full border border-gray-300 rounded-xl px-4 py-3"></textarea></div>
                             <div><label class="block text-sm font-bold text-gray-700 mb-1">Banner Image</label><input type="file" name="banner_image" class="block w-full border border-gray-300 rounded-xl px-4 py-3 text-sm"></div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-8 py-5 flex justify-between items-center">
                        <button type="button" @click="closeModal()" class="text-sm font-bold text-gray-500 hover:text-gray-800">Cancel</button>
                        <div x-show="modalStep === 2" class="flex gap-3"><button type="button" @click="modalStep = 1" class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-bold text-gray-700 hover:bg-white transition">Back</button><button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 font-bold text-sm">Publish Event</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    </main>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('collegeApp', () => ({
                sidebarOpen: false,
                currentTab: localStorage.getItem('college_active_tab') || 'dashboard',
                pageTitle: 'Admin Panel',
                
                // Chat State
                chatConversations: @json($chatConversations ?? []),
                selectedChatUser: null,
                chatMessages: [],
                newMessage: '',
                imageFile: null,
                imagePreview: null,
                currentUserId: {{ Auth::id() }},

                // Data & Nav
                events: @json($upcomingEvents),
                chartLabels: @json($chartLabels),
                chartData: @json($chartData),
                navItems: [
                    { id: 'dashboard', label: 'Dashboard', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>' },
                    { id: 'events', label: 'Events', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                    { id: 'vendors', label: 'Vendors', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>' },
                    { id: 'chat', label: 'Chat', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>' },
                ],

                // Init
                initApp() {
                    this.initChart();
                    this.initCalendar();
                    this.refreshConversations();
                    setInterval(() => {
                        if(this.selectedChatUser) this.loadChatMessages(this.selectedChatUser.id, true);
                        this.refreshConversations();
                    }, 4000);
                },

                // Nav
                switchTab(tabId) {
                    this.currentTab = tabId;
                    this.sidebarOpen = false;
                    localStorage.setItem('college_active_tab', tabId);
                    if(tabId === 'dashboard') setTimeout(() => this.initChart(), 100);
                    if(tabId === 'chat') this.refreshConversations();
                },

                // Chat Logic
                handleImageSelect(e) { const file = e.target.files[0]; if(file) { this.imageFile = file; this.imagePreview = URL.createObjectURL(file); } },
                clearImage() { this.imageFile = null; this.imagePreview = null; document.querySelector('input[type="file"]').value = ''; },
                startDirectChat(userId, userName) {
                    this.switchTab('chat');
                    this.selectedChatUser = null;
                    setTimeout(() => {
                        if (!this.chatConversations.find(c => c.user.id === userId)) {
                            this.chatConversations.unshift({ user: { id: userId, name: userName, is_online: true }, last_message: null, unread_count: 0 });
                        }
                        this.openChat(userId, userName, true);
                    }, 100);
                },
                openChat(userId, userName, isOnline = false) {
                    this.selectedChatUser = { id: userId, name: userName, is_online: isOnline };
                    this.chatMessages = [];
                    this.loadChatMessages(userId);
                    let conv = this.chatConversations.find(c => c.user.id === userId);
                    if(conv) conv.unread_count = 0;
                },
                async refreshConversations() { try { const res = await fetch('/college/chat/conversations'); const data = await res.json(); if(data.success) this.chatConversations = data.conversations; } catch(e) {} },
                async loadChatMessages(userId, silent = false) {
                    try { const res = await fetch(`/college/chat/messages/${userId}`); const data = await res.json();
                        if(data.success) { const prevLen = this.chatMessages.length; this.chatMessages = data.messages; if(!silent || this.chatMessages.length > prevLen) this.$nextTick(() => this.scrollToBottom()); }
                    } catch(e) {}
                },
                sendMessage() { this.sendCollegeMessage(); }, // Alias for form submit
                async sendCollegeMessage() {
                    if((!this.newMessage.trim() && !this.imageFile) || !this.selectedChatUser) return;
                    let formData = new FormData();
                    formData.append('receiver_id', this.selectedChatUser.id);
                    formData.append('message', this.newMessage || '');
                    if(this.imageFile) formData.append('image', this.imageFile);
                    this.chatMessages.push({ id: Date.now(), sender_id: this.currentUserId, message: this.newMessage, attachment: this.imagePreview ? 'preview' : null, is_read: 0, created_at: new Date().toISOString() });
                    this.newMessage = ''; this.clearImage(); this.$nextTick(() => this.scrollToBottom());
                    try { await fetch('/college/chat/send', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: formData }); this.refreshConversations(); this.loadChatMessages(this.selectedChatUser.id, true); } catch(e) {}
                },
                scrollToBottom() { const c = document.getElementById('collegeChatMessages'); if(c) c.scrollTop = c.scrollHeight; },

                // Chart & Modal
                isModalOpen: false, modalStep: 1, newEvent: {type:''},
                openCreateModal() { this.isModalOpen = true; }, closeModal() { this.isModalOpen = false; },
                selectEventType(type) { this.newEvent.type = type; this.modalStep = 2; },
                initChart() {
                    const canvas = document.getElementById('revenueChart'); if(!canvas) return;
                    if(Chart.getChart(canvas)) Chart.getChart(canvas).destroy();
                    new Chart(canvas.getContext('2d'), { type: 'line', data: { labels: this.chartLabels, datasets: [{ label: 'Revenue', data: this.chartData, borderColor: '#6366f1', borderWidth: 3 }] } });
                },

                // Calendar Logic
                calendarMonth: '', calendarYear: '', calendarDays: [], calendarBlanks: [],
                currentDate: new Date(),
                initCalendar() { this.renderCalendar(); },
                renderCalendar() {
                    const date = this.currentDate;
                    const month = date.getMonth();
                    const year = date.getFullYear();
                    this.calendarMonth = date.toLocaleString('default', { month: 'long' });
                    this.calendarYear = year;
                    const firstDay = new Date(year, month, 1).getDay();
                    const daysInMonth = new Date(year, month + 1, 0).getDate();
                    this.calendarBlanks = Array(firstDay).fill(null);
                    this.calendarDays = Array.from({length: daysInMonth}, (_, i) => i + 1);
                },
                changeMonth(val) { this.currentDate.setMonth(this.currentDate.getMonth() + val); this.renderCalendar(); },
                isToday(date) { const today = new Date(); return date === today.getDate() && this.currentDate.getMonth() === today.getMonth() && this.currentDate.getFullYear() === today.getFullYear(); },
                getEventsForDate(day) {
                    // Simple check against upcomingEvents passed from PHP
                    const checkDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), day).toISOString().split('T')[0];
                    return this.events.filter(e => e.start_date.startsWith(checkDate)).map(e => ({ title: e.name }));
                }
            }));
        });
    </script>
</body>
</html>