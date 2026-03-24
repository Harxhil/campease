<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>CampEase - Vendor Portal</title>
    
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
        /* --- GLASSMORPHISM --- */
        .glass-panel {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        .glass-sidebar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.4);
        }
        .glass-input {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(4px);
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #6366f1;
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        /* --- AVATAR ART --- */
        .avatar-mini { transform: scale(0.45); transform-origin: top center; margin-bottom: -80px; }
        .avatar-circle { width: 160px; height: 160px; background: white; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .avatar-image { width: 90px; height: 90px; position: relative; }
        .avatar-head { width: 70px; height: 70px; background: #1a1a1a; border-radius: 50%; position: relative; margin: 0 auto 5px; }
        .avatar-hair { position: absolute; top: -8px; left: 50%; transform: translateX(-50%); width: 68px; height: 50px; background: #000; border-radius: 50% 50% 0 0; }
        .avatar-face { position: absolute; top: 40%; left: 50%; transform: translateX(-50%); width: 50px; height: 42px; background: #ffdfc9; border-radius: 50%; }
        .avatar-body { width: 64px; height: 38px; background: #6366f1; border-radius: 30px 30px 0 0; margin: 3px auto 0; }
        /* --- SCROLLBAR --- */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.4); border-radius: 10px; }
    </style>
</head>
<body x-data="vendorApp()" x-init="initApp()">

    <div class="fixed top-4 right-4 z-[100] flex flex-col gap-3 w-full max-w-md pointer-events-none px-4 md:px-0">
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="pointer-events-auto glass-panel border-l-4 border-green-500 p-4 flex items-center gap-3">
            <span class="text-green-600 font-bold">âœ“</span>
            <p class="text-sm text-gray-800">{{ session('success') }}</p>
        </div>
        @endif
    </div>

    <div class="flex h-screen overflow-hidden relative">

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-20 bg-black bg-opacity-60 backdrop-blur-sm lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="glass-sidebar fixed inset-y-0 left-0 z-30 w-64 transition-transform duration-300 lg:translate-x-0 lg:static flex flex-col h-full shadow-2xl">
            <div class="h-44 flex flex-col items-center justify-center border-b border-gray-200/30 pt-6">
                <div class="avatar-mini">
                    <div class="avatar-circle">
                        <div class="avatar-image">
                            <div class="avatar-head">
                                <div class="avatar-hair"></div>
                                <div class="avatar-face"></div>
                            </div>
                            <div class="avatar-body" style="background: #10B981;"></div> </div>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-wider mt-5">CAMPEASE</h2>
                <p class="text-[10px] text-green-600 font-bold uppercase tracking-[0.2em]">Vendor Portal</p>
            </div>

            <nav class="flex-1 overflow-y-auto py-6">
                <ul class="space-y-2 px-4">
                    <template x-for="item in navItems" :key="item.id">
                        <li>
                            <a href="#" @click.prevent="switchTab(item.id)" 
                               :class="currentTab === item.id ? 'bg-indigo-50 text-indigo-700 shadow-inner' : 'text-gray-600 hover:bg-white/50 hover:text-indigo-600'"
                               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group">
                                <span x-html="item.icon" :class="currentTab === item.id ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5 mr-3"></span>
                                <span class="font-medium text-sm" x-text="item.label"></span>
                            </a>
                        </li>
                    </template>
                </ul>
            </nav>

            <div class="p-4 border-t border-gray-200/30">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="font-medium text-sm">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 relative scroll-smooth">
            
            <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-0 z-10 py-2 -mx-4 px-4 md:-mx-8 md:px-8">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="mr-4 text-white lg:hidden hover:bg-white/20 p-2 rounded-lg transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white drop-shadow-md">Welcome back, {{ Auth::user()->name }}!</h1>
                        <div class="flex items-center text-indigo-100 mt-1 space-x-2">
                            <span class="opacity-75">Vendor Portal</span>
                            <span>/</span>
                            <span class="font-medium text-white" x-text="pageTitle"></span>
                        </div>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <button @click="switchTab('events')" class="glass-panel text-indigo-700 font-bold text-sm px-5 py-3 rounded-xl hover:bg-white transition flex items-center shadow-lg transform hover:-translate-y-1">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        Find Events
                    </button>
                </div>
            </div>

            <div x-show="currentTab === 'dashboard'" x-transition:enter="transition ease-out duration-300">
                
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-blue-500 hover:bg-white/80 transition duration-300 group">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-1">Active Applications</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $activeApplications }}</p>
                            </div>
                            <div class="bg-blue-100/50 rounded-2xl p-3 text-blue-600">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-green-500 hover:bg-white/80 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-1">Stalls Approved</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $approvedCount }}</p>
                            </div>
                            <div class="bg-green-100/50 rounded-2xl p-3 text-green-600">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-yellow-500 hover:bg-white/80 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-1">Pending Review</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $pendingCount }}</p>
                            </div>
                            <div class="bg-yellow-100/50 rounded-2xl p-3 text-yellow-600">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel p-6 rounded-2xl border-l-4 border-purple-500 hover:bg-white/80 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-1">Total Spent</p>
                                <p class="text-3xl font-bold text-gray-800">â‚¹{{ number_format($totalSpent) }}</p>
                            </div>
                            <div class="bg-purple-100/50 rounded-2xl p-3 text-purple-600">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 glass-panel rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200/50 flex items-center justify-between bg-white/40">
                            <h2 class="text-lg font-bold text-gray-800">My Applications</h2>
                            <button @click="switchTab('applications')" class="text-xs font-bold uppercase text-indigo-700 hover:underline tracking-wider">View All â†’</button>
                        </div>
                        <div class="divide-y divide-gray-200/50 bg-white/30">
                            @forelse($applications->take(5) as $app)
                            <div class="p-5 hover:bg-white/60 transition duration-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="h-12 w-12 bg-indigo-100 rounded-xl flex items-center justify-center text-xl">ðŸŽ‰</div>
                                        <div>
                                            <h3 class="text-sm font-bold text-gray-800">{{ $app->event->name ?? 'Event' }}</h3>
                                            <p class="text-xs text-gray-600">{{ $app->category->name ?? 'Stall' }} â€¢ â‚¹{{ $app->total_amount }}</p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase 
                                        {{ $app->status == 'approved' ? 'bg-green-100 text-green-700' : 
                                          ($app->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                        {{ $app->status }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="p-8 text-center text-gray-500">
                                No applications yet. <button @click="switchTab('events')" class="text-indigo-600 font-bold hover:underline">Find an event!</button>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="glass-panel p-6 rounded-2xl">
                             <div class="flex items-center justify-between mb-4">
                                <h2 class="text-lg font-bold text-gray-800">Spending Analysis</h2>
                            </div>
                            <div class="h-48 bg-white/30 rounded-xl p-2 relative border border-white/40">
                                <canvas id="spendingChart"></canvas>
                            </div>
                        </div>

                        <div class="glass-panel p-6 rounded-2xl bg-gradient-to-br from-yellow-50/50 to-orange-50/50 border border-yellow-200/60">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 text-yellow-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <h3 class="text-sm font-bold text-gray-800">Profile Status</h3>
                                    <div class="mt-2">
                                        <div class="flex justify-between text-xs mb-1">
                                            <span class="font-medium text-yellow-700">Completion</span>
                                            <span class="font-bold text-yellow-800">{{ $profileCompletion }}%</span>
                                        </div>
                                        <div class="bg-yellow-200 rounded-full h-2">
                                            <div class="bg-yellow-500 h-2 rounded-full transition-all duration-1000" style="width: {{ $profileCompletion }}%"></div>
                                        </div>
                                    </div>
                                    @if($profileCompletion < 100)
                                    <a href="#" class="block mt-3 text-xs text-yellow-700 font-bold hover:underline">Complete now â†’</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="currentTab === 'events'" x-transition:enter="transition ease-out duration-300" x-cloak>
                <div class="glass-panel rounded-2xl p-6 min-h-[600px]">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Available Events</h2>
                            <p class="text-sm text-gray-600">Browse and apply for stalls at upcoming fests.</p>
                        </div>
                        
                        <div class="flex gap-2 w-full md:w-auto">
                            <input type="text" placeholder="Search events..." class="glass-input w-full md:w-64 rounded-xl px-4 py-2">
                            <button class="bg-indigo-600 text-white px-4 py-2 rounded-xl hover:bg-indigo-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($availableEvents as $event)
                        <div class="glass-panel rounded-xl overflow-hidden hover:shadow-xl transition duration-300 group flex flex-col h-full bg-white/40">
                            <div class="h-32 bg-gradient-to-r from-indigo-400 to-purple-500 relative">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition"></div>
                                <div class="absolute bottom-3 left-4 text-white">
                                    <h3 class="font-bold text-lg shadow-black drop-shadow-md">{{ $event->name }}</h3>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex-1 space-y-2">
                                    <p class="text-xs text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $event->venue ?? 'Campus Ground' }}
                                    </p>
                                    <p class="text-xs text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                                    </p>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-200/50 flex items-center justify-between">
                                    <span class="text-xs font-bold text-gray-500">From â‚¹{{ rand(1000, 5000) }}</span>
                                    <button @click="openApplyModal('{{ $event->id }}', '{{ $event->name }}')" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                                        Apply Now
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-12 text-center text-gray-500">
                            No events currently available. Check back later!
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <div x-show="currentTab === 'chat'" x-transition.opacity x-cloak class="h-[calc(100vh-140px)]">
                <div class="glass-panel rounded-2xl overflow-hidden h-full flex flex-col md:flex-row relative">
                    
                    <div class="w-full md:w-1/3 border-b md:border-r border-gray-200/50 bg-white/30 flex flex-col h-full"
                         :class="selectedChatUser ? 'hidden md:flex' : 'flex'">
                        
                        <div class="p-4 border-b border-gray-200/50 bg-white/40 backdrop-blur-md sticky top-0 z-10">
                            <h3 class="text-lg font-bold text-gray-800">Inbox</h3>
                            <p class="text-xs text-gray-600">Approved College Admins</p>
                        </div>
                        
                        <div class="flex-1 overflow-y-auto custom-scrollbar">
                            <template x-for="conversation in chatConversations" :key="conversation.user.id">
                                <div @click="openChat(conversation.user.id, conversation.user.name, conversation.user.is_online)" 
                                     class="p-4 flex items-center cursor-pointer border-b border-gray-100/30 transition hover:bg-white/60 relative group"
                                     :class="selectedChatUser && selectedChatUser.id === conversation.user.id ? 'bg-indigo-50/80 border-l-4 border-l-indigo-600' : 'border-l-4 border-l-transparent'">
                                    
                                    <div class="relative mr-3">
                                        <div class="h-12 w-12 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-sm flex-shrink-0 bg-gradient-to-br from-purple-500 to-indigo-600">
                                            <span x-text="conversation.user.name.substring(0, 2).toUpperCase()"></span>
                                        </div>
                                        <div class="absolute bottom-0 right-0 w-3 h-3 rounded-full border-2 border-white"
                                             :class="conversation.user.is_online ? 'bg-green-500' : 'bg-gray-400'"></div>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between items-center mb-1">
                                            <h4 class="text-sm font-bold text-gray-800 truncate" x-text="conversation.user.name"></h4>
                                            <span class="text-[10px] text-gray-500 font-medium" 
                                                  x-show="conversation.last_message" 
                                                  x-text="conversation.last_message ? new Date(conversation.last_message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : ''"></span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <p class="text-xs text-gray-600 truncate w-3/4" 
                                               :class="conversation.unread_count > 0 ? 'font-bold text-gray-900' : ''">
                                                <span x-show="conversation.last_message && conversation.last_message.attachment">📷 Image</span>
                                                <span x-show="conversation.last_message && !conversation.last_message.attachment" x-text="conversation.last_message ? conversation.last_message.message : 'Start chat'"></span>
                                            </p>
                                            <template x-if="conversation.unread_count > 0">
                                                <span class="h-5 min-w-[20px] px-1.5 flex items-center justify-center bg-red-500 text-white text-[10px] font-bold rounded-full shadow-sm" x-text="conversation.unread_count"></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex-1 flex flex-col bg-white/40 h-full relative backdrop-blur-sm" 
                         :class="!selectedChatUser ? 'hidden md:flex' : 'flex absolute inset-0 md:static z-20 bg-white md:bg-transparent'">
                        
                        <template x-if="!selectedChatUser">
                            <div class="flex flex-col items-center justify-center h-full text-gray-500 p-6 bg-white/40">
                                <div class="bg-white p-6 rounded-full mb-4 shadow-lg">
                                    <svg class="w-16 h-16 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800">Select a Conversation</h3>
                            </div>
                        </template>

                        <template x-if="selectedChatUser">
                            <div class="flex flex-col h-full bg-white/50">
                                <div class="px-6 py-4 bg-white/80 border-b border-gray-200/50 flex items-center justify-between backdrop-blur-md shadow-sm z-10">
                                    <div class="flex items-center">
                                        <button @click="selectedChatUser = null" class="md:hidden mr-3 p-2 hover:bg-gray-100 rounded-full transition">
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <div class="h-10 w-10 bg-gradient-to-tr from-purple-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold mr-3 shadow-md">
                                            <span x-text="selectedChatUser.name.substring(0, 2).toUpperCase()"></span>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-800 leading-tight" x-text="selectedChatUser.name"></h3>
                                            <p class="text-xs flex items-center font-medium" :class="selectedChatUser.is_online ? 'text-green-600' : 'text-gray-500'">
                                                <span class="w-1.5 h-1.5 rounded-full mr-1" :class="selectedChatUser.is_online ? 'bg-green-500' : 'bg-gray-400'"></span>
                                                <span x-text="selectedChatUser.is_online ? 'Online' : 'Offline'"></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50/50 scroll-smooth" id="vendorChatContainer">
                                    <template x-for="msg in chatMessages" :key="msg.id">
                                        <div class="flex w-full" :class="msg.sender_id == currentUserId ? 'justify-end' : 'justify-start'">
                                            <div class="max-w-[75%] px-4 py-2 rounded-2xl shadow-sm text-sm break-words relative group"
                                                 :class="msg.sender_id == currentUserId ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white text-gray-800 rounded-bl-none border border-gray-100'">
                                                
                                                <template x-if="msg.attachment">
                                                    <div class="mb-2 mt-1">
                                                        <img :src="'/storage/' + msg.attachment" class="rounded-lg max-w-full h-auto max-h-48 border border-white/20">
                                                    </div>
                                                </template>

                                                <p x-show="msg.message" x-text="msg.message"></p>
                                                
                                                <div class="flex items-center justify-end gap-1 mt-1 opacity-70">
                                                    <span class="text-[10px]" x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                                    <template x-if="msg.sender_id == currentUserId">
                                                        <span>
                                                            <svg x-show="msg.is_read == 0" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                            <svg x-show="msg.is_read == 1" class="w-3 h-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7M5 13l4 4L19 7 m-5-5l-4 4"/></svg>
                                                        </span>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="p-4 bg-white/80 border-t border-gray-200/50 backdrop-blur-md">
                                    
                                    <div x-show="imagePreview" class="mb-2 relative inline-block">
                                        <img :src="imagePreview" class="h-20 w-20 object-cover rounded-lg border border-gray-300">
                                        <button @click="clearImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-md hover:bg-red-600">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>

                                    <form @submit.prevent="sendMessage()" class="flex items-end gap-3 max-w-4xl mx-auto">
                                        
                                        <label class="cursor-pointer p-3 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <input type="file" class="hidden" @change="handleImageSelect" accept="image/*">
                                        </label>

                                        <input type="text" x-model="newMessage" placeholder="Type message..." 
                                               class="flex-1 pl-5 pr-12 py-3.5 bg-gray-100 border-transparent focus:bg-white border focus:border-indigo-300 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none text-sm">
                                        
                                        <button type="submit" :disabled="!newMessage.trim() && !imageFile" 
                                                class="p-3.5 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 hover:scale-105 active:scale-95 transition-all duration-200 disabled:opacity-50">
                                            <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            <div x-show="currentTab === 'applications'" x-cloak>
                 <div class="glass-panel p-8 rounded-2xl">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Application History</h2>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-500 border-b border-gray-200/50">
                                <th class="pb-3 text-sm font-semibold">Event</th>
                                <th class="pb-3 text-sm font-semibold">Stall Type</th>
                                <th class="pb-3 text-sm font-semibold">Date Applied</th>
                                <th class="pb-3 text-sm font-semibold">Amount</th>
                                <th class="pb-3 text-sm font-semibold">Status</th>
                                <!-- NEW COLUMN -->
                                <th class="pb-3 text-sm font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                            <tr class="hover:bg-white/40 transition">
                                <td class="py-3 text-sm font-medium text-gray-800">{{ $app->event->name ?? 'Unknown' }}</td>
                                <td class="py-3 text-sm text-gray-600">{{ $app->category->name ?? 'Standard' }}</td>
                                <td class="py-3 text-sm text-gray-600">{{ $app->created_at->format('M d, Y') }}</td>
                                <td class="py-3 text-sm font-bold text-gray-800">₹{{ $app->total_amount }}</td>
                                <td class="py-3">
                                    <span class="text-xs font-bold uppercase px-2 py-1 rounded {{ $app->status == 'approved' ? 'bg-green-100 text-green-700' : ($app->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <!-- NEW CHAT BUTTON LOGIC -->
                                <td class="py-3 text-right">
                                    @if($app->status === 'approved' && $app->event && $app->event->college)
                                        <button @click="startDirectChat({{ $app->event->college->admin_user_id }}, '{{ addslashes($app->event->college->name) }} Admin')" 
                                                class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-100 transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                            Chat
                                        </button>
                                    @else
                                        <span class="text-gray-300 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <div x-show="isApplyModalOpen" class="fixed inset-0 z-[100] overflow-y-auto" style="display: none;">
        <div x-show="isApplyModalOpen" @click="closeApplyModal()" class="fixed inset-0 bg-gray-900 bg-opacity-70 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="isApplyModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" class="relative bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden z-50 p-6">
                
                <h3 class="text-xl font-bold text-gray-900 mb-1">Apply to Event</h3>
                <p class="text-sm text-indigo-600 font-medium mb-4" x-text="'Selected: ' + selectedEventName"></p>

                <form method="POST" action="{{ route('vendor.apply') }}">
                    @csrf
                    <input type="hidden" name="event_id" x-model="selectedEventId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Stall Category</label>
                        <select name="category_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50">
                            <option value="1">Food Stall</option>
                            <option value="2">Merchandise</option>
                            <option value="3">Game Zone</option>
                            <option value="4">Promotional</option>
                        </select>
                    </div>

                    <div class="mb-6 bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <p class="text-xs text-blue-700"><strong>Note:</strong> Applying does not guarantee a spot. You will be notified once the college approves your application.</p>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="closeApplyModal()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-gray-500 hover:bg-gray-100 transition">Cancel</button>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 font-bold text-sm">Confirm Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('vendorApp', () => ({
            sidebarOpen: false,
            currentTab: localStorage.getItem('vendor_active_tab') || 'dashboard',
            pageTitle: 'Vendor Portal',
            
            // --- STATE ---
            chatConversations: [], 
            selectedChatUser: null,
            chatMessages: [],
            newMessage: '',
            imageFile: null,
            imagePreview: null,
            currentUserId: {{ Auth::id() }},

            // Charts & Nav
            chartLabels: @json($months ?? []),
            chartData: @json($spendingData ?? []),
            navItems: [
                { id: 'dashboard', label: 'Dashboard', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>' },
                { id: 'events', label: 'Find Events', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>' },
                { id: 'applications', label: 'My Applications', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>' },
                { id: 'chat', label: 'Messages', icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>' },
            ],

            // Modal Logic
            isApplyModalOpen: false, selectedEventId: '', selectedEventName: '',
            openApplyModal(id, name) { this.selectedEventId = id; this.selectedEventName = name; this.isApplyModalOpen = true; },
            closeApplyModal() { this.isApplyModalOpen = false; },

            initApp() {
                this.initChart();
                this.refreshConversations(); 
                setInterval(() => {
                    if(this.selectedChatUser) this.loadMessages(this.selectedChatUser.id, true);
                    this.refreshConversations();
                }, 4000);
            },

            switchTab(tabId) {
                this.currentTab = tabId;
                this.sidebarOpen = false;
                localStorage.setItem('vendor_active_tab', tabId);
                const titles = { dashboard: 'Dashboard', events: 'Marketplace', applications: 'History', chat: 'Messages' };
                this.pageTitle = titles[tabId];
                if(tabId === 'dashboard') setTimeout(() => this.initChart(), 100);
                if(tabId === 'chat') this.refreshConversations();
            },

            // --- CHAT LOGIC ---
            handleImageSelect(e) {
                const file = e.target.files[0];
                if (file) {
                    this.imageFile = file;
                    this.imagePreview = URL.createObjectURL(file);
                }
            },
            clearImage() {
                this.imageFile = null;
                this.imagePreview = null;
                // Reset file input value
                const input = document.querySelector('input[type="file"]');
                if (input) input.value = '';
            },

            startDirectChat(userId, userName) {
                if(!userId) return alert("Error: ID missing");
                this.switchTab('chat');
                this.selectedChatUser = null;
                setTimeout(() => {
                    this.openChat(userId, userName, true);
                }, 100);
            },

            openChat(userId, userName, isOnline = false) {
                this.selectedChatUser = { id: userId, name: userName, is_online: isOnline };
                this.chatMessages = [];
                this.loadMessages(userId);
                
                // Mark locally as read
                let conv = this.chatConversations.find(c => c.user.id === userId);
                if(conv) conv.unread_count = 0;
            },

            async refreshConversations() {
                try {
                    const res = await fetch('/vendor/chat/conversations');
                    const data = await res.json();
                    if(data.success) {
                        this.chatConversations = data.conversations;
                    }
                } catch(e) {}
            },

            async loadMessages(userId, silent = false) {
                try {
                    const res = await fetch(`/vendor/chat/messages/${userId}`);
                    const data = await res.json();
                    if(data.success) {
                        const prevLen = this.chatMessages.length;
                        this.chatMessages = data.messages;
                        // Auto scroll if new message arrived
                        if(!silent || this.chatMessages.length > prevLen) {
                            this.$nextTick(() => this.scrollToBottom());
                        }
                    }
                } catch(e) {}
            },

            async sendMessage() {
                // Prevent sending if empty text AND no image
                if((!this.newMessage.trim() && !this.imageFile) || !this.selectedChatUser) return;

                // --- FIX: Prepare Request Options Correctly ---
                let options = {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                };

                if (this.imageFile) {
                    // CASE 1: SENDING IMAGE (Use FormData)
                    let formData = new FormData();
                    formData.append('receiver_id', this.selectedChatUser.id);
                    // Send message or empty string (null causes issues sometimes)
                    formData.append('message', this.newMessage || ''); 
                    formData.append('image', this.imageFile);
                    options.body = formData;
                    // Note: Do NOT set Content-Type header for FormData, browser does it.
                } else {
                    // CASE 2: SENDING TEXT ONLY (Use JSON)
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify({
                        receiver_id: this.selectedChatUser.id,
                        message: this.newMessage
                    });
                }

                // Optimistic UI Update
                this.chatMessages.push({
                    id: Date.now(),
                    sender_id: this.currentUserId,
                    message: this.newMessage,
                    attachment: this.imagePreview ? 'preview' : null,
                    is_read: 0,
                    created_at: new Date().toISOString()
                });

                // Clear inputs immediately
                this.newMessage = '';
                this.clearImage();
                this.$nextTick(() => this.scrollToBottom());

                try {
                    const res = await fetch('/vendor/chat/send', options);
                    const data = await res.json();
                    if(data.success) {
                        this.refreshConversations();
                        // Reload to get the real server image path
                        this.loadMessages(this.selectedChatUser.id, true);
                    } else {
                        console.error('Server Error:', data);
                    }
                } catch(e) { console.error('Network Error:', e); }
            },

            scrollToBottom() {
                const container = document.getElementById('vendorChatContainer');
                if(container) container.scrollTop = container.scrollHeight;
            },

            // --- CHART ---
            initChart() {
                const canvas = document.getElementById('spendingChart');
                if(!canvas) return;
                if(Chart.getChart(canvas)) Chart.getChart(canvas).destroy();
                new Chart(canvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: this.chartLabels,
                        datasets: [{ label: 'Spending (₹)', data: this.chartData, borderColor: '#8B5CF6', backgroundColor: 'rgba(139, 92, 246, 0.1)', borderWidth: 3, fill: true }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
                });
            }
        }));
    });
</script>
</body>
</html>