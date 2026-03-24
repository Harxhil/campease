<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>CampEase - Organizer Panel</title>
  <!-- Fonts + CDN -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    [x-cloak]{display:none!important;}
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg,#8E2DE2 0%,#4A00E0 100%);
      min-height:100vh;
      color:#1f2937;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      overflow-x:hidden;
    }

    /* Glass system (match student UI) */
    .glass-panel {
      background: rgba(255,255,255,0.78);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255,255,255,0.6);
      box-shadow: 0 8px 32px rgba(31,38,135,0.12);
    }
    .glass-sidebar {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(255, 255, 255, 0.4);
    }
    .glass-input {
      background: rgba(255,255,255,0.6);
      border: 1px solid rgba(255,255,255,0.5);
    }
    /* ============================
   FIX SIDEBAR COLORS + ICONS
=============================== */
.sidebar {
    background: linear-gradient(180deg, #9b2cff, #6a00ff);
    color: #ffffff;
}

.sidebar a {
    color: rgba(255,255,255,0.85);
    font-weight: 500;
}

.sidebar a:hover {
    color: #ffffff;
}

.sidebar a.active {
    background: rgba(255,255,255,0.35);
    color: #1f1f1f;
    border-radius: 14px;
    font-weight: 600;
}

.sidebar svg {
    stroke: currentColor !important;
    color: inherit !important;
}

/* Fix icon visibility */
.sidebar a:not(.active) svg {
    color: rgba(255,255,255,0.85);
}

/* Fix active icon */
.sidebar a.active svg {
    color: #4f46e5 !important;
}

    }
    .logo-initial { font-weight:700;color:#6b21a8;font-size:20px;letter-spacing:1px; }

    /* KPI card icon wrapper (to match student cards) */
    .kpi-icon {
      width:56px;height:56px;border-radius:12px;display:flex;align-items:center;justify-content:center;
      background: rgba(255,255,255,0.6);
    }

    /* Tasks widget sizing (compact for laptop) */
    .tasks-widget {
      min-height: 120px;
      max-height: 220px;
      overflow:auto;
    }

    /* Days left badge style */
    .days-badge {
      display:inline-flex;align-items:center;justify-content:center;padding:6px 10px;border-radius:999px;font-weight:700;
    }

    /* Calendar grid like student UI */
    .calendar-grid {
      display:grid;
      grid-template-columns:repeat(7,1fr);
      gap:12px;
    }
    .calendar-day {
      min-height:80px;
      background: rgba(255,255,255,0.6);
      border-radius:8px;
      padding:10px;
      transition: all .12s;
      border:1px solid rgba(255,255,255,0.4);
    }
    .calendar-day:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
    .calendar-day.today { outline: 2px solid rgba(99,102,241,0.14); }

    /* smaller screens adjust */
    @media (max-width: 1024px) {
      .logo-circle { width:64px;height:64px; }
    }
  </style>
</head>
<body x-data="organizerApp()" x-init="initOrganizer()">
  <!-- top-right small flash -->
  <div class="fixed top-4 right-4 z-50 w-full max-w-md px-4 pointer-events-none">
    <div x-show="flash" x-transition class="pointer-events-auto glass-panel rounded-lg p-3 shadow-xl border-l-4 border-green-500">
      <div class="flex items-center justify-between gap-3">
        <div>
          <div class="text-sm font-bold text-gray-800">Saved</div>
          <div class="text-xs text-gray-600">Frontend demo — changes are local</div>
        </div>
        <button @click="flash=false" class="text-gray-400 hover:text-gray-600">✕</button>
      </div>
    </div>
  </div>

  <div class="flex h-screen overflow-hidden">
    <!-- mobile overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen=false" x-transition.opacity class="fixed inset-0 z-20 bg-black/60 lg:hidden"></div>

    <!-- SIDEBAR (student style) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
      class="glass-sidebar fixed inset-y-0 left-0 z-30 w-64 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static flex flex-col sidebar-brand">
      <div class="h-44 flex flex-col items-center justify-center border-b border-gray-200/30 pt-6">
        <div class="logo-circle">
          <!-- student-style avatar -->
          <svg width="44" height="44" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden>
            <circle cx="60" cy="60" r="58" fill="#fff"/>
            <rect x="36" y="56" width="48" height="36" rx="18" fill="#6366f1"/>
            <circle cx="60" cy="36" r="24" fill="#111827"/>
            <circle cx="60" cy="36" r="18" fill="#ffdfc9"/>
          </svg>
        </div>
        <h2 class="text-2xl font-bold text-[#1f2340] tracking-wide mt-4">CAMPEASE</h2>
        <p class="text-[11px] font-semibold text-[#6b21a8] uppercase tracking-[0.18em]">Organizer</p>
      </div>

      <nav class="flex-1 overflow-y-auto py-6">
        <ul class="space-y-2 px-4">
          <template x-for="item in navItems" :key="item.id">
            <li>
              <button @click="switchTab(item.id)"
                :class="currentTab===item.id ? 'bg-indigo-50 text-indigo-700 shadow-inner' : 'text-gray-600 hover:bg-white/50 hover:text-indigo-600'"
                class="flex items-center w-full px-4 py-3 rounded-xl transition-all duration-200">
                <span class="w-5 h-5" x-html="item.icon"></span>
                <span class="ml-3 font-medium text-sm" x-text="item.label"></span>
              </button>
            </li>
          </template>
        </ul>
      </nav>

      <div class="p-4 border-t border-gray-200/30">
        <button @click="logout()" class="flex items-center w-full px-4 py-3 rounded-xl text-red-600 hover:bg-red-50">
          <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
          <span class="font-medium text-sm">Exit</span>
        </button>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 overflow-y-auto p-6 lg:p-10">
      <!-- top bar -->
      <div class="mb-6 flex items-center justify-between sticky top-0 z-20 bg-transparent">
        <div class="flex items-center">
          <button @click="sidebarOpen=true" class="mr-4 text-white lg:hidden p-2 rounded-lg hover:bg-white/20">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <div>
            <h1 class="text-3xl font-bold text-white drop-shadow-md">Organizer Panel</h1>
            <p class="text-indigo-100 mt-1" x-text="pageTitle"></p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <button @click="openEventModal()" class="glass-panel text-indigo-700 font-bold px-4 py-3 rounded-xl hover:bg-white">➕ Create Event</button>
        </div>
      </div>

      <!-- PAGES -->
      <section x-show="currentTab==='dashboard'" x-transition>
        <!-- KPI row (student look) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
          <!-- Total Events -->
          <div class="glass-panel p-6 rounded-2xl border-l-4 border-blue-500 flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500 font-medium mb-1">Total Events</p>
              <p class="text-3xl font-bold text-gray-800" x-text="stats.events"></p>
              <p class="text-xs text-blue-600 font-semibold mt-1"><span class="w-2 h-2 bg-blue-500 rounded-full inline-block mr-1"></span> <span x-text="stats.active + ' Active'"></span></p>
            </div>
            <div class="kpi-icon">
              <!-- calendar icon (rounded square bg) -->
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </div>
          </div>

          <!-- Applications (keeps same style as student) -->
          <div class="glass-panel p-6 rounded-2xl border-l-4 border-yellow-500 flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500 font-medium mb-1">Applications</p>
              <p class="text-3xl font-bold text-gray-800" x-text="stats.applications"></p>
              <p class="text-xs text-yellow-600 font-semibold mt-1" x-text="stats.pending + ' Pending Approval'"></p>
            </div>
            <div class="kpi-icon">
              <!-- applications icon -->
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M16 3v4M8 3v4"/></svg>
            </div>
          </div>

          <!-- Pending Tasks (replace icon per request: clipboard + clock) -->
          <div class="glass-panel p-6 rounded-2xl border-l-4 border-purple-500 flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500 font-medium mb-1">Pending Tasks</p>
              <p class="text-3xl font-bold text-gray-800" x-text="stats.tasks"></p>
              <p class="text-xs text-purple-600 font-semibold mt-1">Action required</p>
            </div>
            <div class="kpi-icon">
              <!-- clipboard + clock icon (requested) -->
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <rect x="8" y="2" width="8" height="4" rx="1" />
                <rect x="3" y="6" width="18" height="14" rx="2" />
                <path d="M12 11v4l3 2"/>
              </svg>
            </div>
          </div>

          <!-- Participants (replace icon per request: group) -->
          <div class="glass-panel p-6 rounded-2xl border-l-4 border-green-500 flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500 font-medium mb-1">Participants</p>
              <p class="text-3xl font-bold text-gray-800" x-text="stats.participants"></p>
              <p class="text-xs text-green-600 font-semibold mt-1">Engaged</p>
            </div>
            <div class="kpi-icon">
              <!-- group icon (requested) -->
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 11a4 4 0 10-8 0" />
                <path d="M2 20a6 6 0 0116 0" />
              </svg>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- -- left: events + chart (span 2) -->
          <div class="lg:col-span-2 space-y-6">
            <div class="glass-panel rounded-2xl overflow-hidden">
              <div class="px-6 py-4 border-b border-gray-200/40 flex items-center justify-between bg-white/30">
                <h2 class="text-lg font-bold text-gray-800">Upcoming Events</h2>
                <button @click="switchTab('myevents')" class="text-xs font-bold uppercase text-indigo-700 hover:underline tracking-wider">View All →</button>
              </div>
              <div class="divide-y divide-gray-200/50 bg-white/20">
                <template x-for="ev in events" :key="ev.id">
                  <div class="p-5 hover:bg-white/60 transition duration-150">
                    <div class="flex items-start justify-between">
                      <div>
                        <h3 class="text-base font-bold text-gray-900" x-text="ev.name"></h3>
                        <div class="mt-1 text-xs text-gray-600" x-text="formatDate(ev.start_date) + (ev.end_date ? (' — ' + formatDate(ev.end_date)) : '')"></div>
                        <div class="mt-2 text-xs font-bold px-2 py-1 inline-block bg-indigo-100 text-indigo-700 rounded" x-text="ev.status"></div>
                      </div>
                      <div class="flex items-center gap-2">
                        <button @click="viewEvent(ev)" class="text-xs font-bold text-indigo-700 px-3 py-1.5 rounded-lg bg-white/50 hover:bg-indigo-600 hover:text-white">Manage</button>
                      </div>
                    </div>
                  </div>
                </template>
                <div x-show="events.length===0" class="p-8 text-center text-gray-500">No upcoming events. <button @click="openEventModal()" class="text-indigo-600 underline">Create one</button></div>
              </div>
            </div>

            <div class="glass-panel p-6 rounded-2xl">
              <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">Revenue (sample)</h2>
              </div>
              <div class="h-52 bg-white/30 rounded-xl p-2 relative border border-white/40">
                <canvas id="revenueChart"></canvas>
              </div>
            </div>
          </div>

          <!-- -- right: My Tasks widget (compact & corner Open button) -->
          <div class="glass-panel rounded-2xl p-5 relative">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-bold text-gray-800">My Tasks</h3>
              <!-- corner button to open full My Tasks page -->
              <button @click="switchTab('tasks')" class="text-xs bg-indigo-600 text-white px-3 py-1 rounded-lg">Open</button>
            </div>

            <!-- Compact table that fits laptop screens -->
            <div class="tasks-widget space-y-3">
              <template x-for="task in tasks.slice(0,4)" :key="task.id">
                <div class="flex items-center justify-between gap-3 bg-white/40 rounded-xl p-3">
                  <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-900 truncate" x-text="task.title"></div>
                    <div class="text-xs text-gray-600 truncate" x-text="task.note"></div>
                    <div class="text-[11px] text-gray-500 mt-1">Due: <span x-text="shortDate(task.deadline)"></span></div>
                  </div>
                  <div class="flex flex-col items-end gap-2">
                    <div>
                      <span :class="daysLeftClass(task.deadline)" class="days-badge" x-text="daysLeft(task.deadline) + ' d'"></span>
                    </div>
                    <div>
                      <button @click="markDone(task.id)" class="text-xs px-3 py-1 rounded-lg bg-indigo-700 text-white">Done</button>
                    </div>
                  </div>
                </div>
              </template>
              <div x-show="tasks.length===0" class="text-center text-gray-500 py-6">No tasks — add one.</div>
            </div>

            <div class="mt-4 border-t pt-4 flex gap-3">
              <button @click="openAddTask()" class="w-1/2 px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold">Add Task</button>
              <button @click="markAllDone()" class="w-1/2 px-4 py-2 rounded-xl border border-white/40">Mark all done</button>
            </div>
          </div>
        </div>
      </section>

      <!-- MY EVENTS -->
      <section x-show="currentTab==='myevents'" x-transition>
        <div class="mb-6 flex items-center justify-between">
          <h2 class="text-2xl font-bold text-white">My Events</h2>
          <button @click="openEventModal()" class="glass-panel text-indigo-700 font-bold px-4 py-2 rounded-xl">Create New</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <template x-for="ev in events" :key="ev.id">
            <div class="glass-panel p-5 rounded-2xl">
              <h3 class="font-bold text-gray-900" x-text="ev.name"></h3>
              <p class="text-xs text-gray-600 mt-1" x-text="formatDate(ev.start_date)"></p>
              <div class="mt-3 flex items-center justify-between">
                <span class="text-xs text-indigo-700 font-bold" x-text="ev.status"></span>
                <button @click="viewEvent(ev)" class="px-3 py-1 bg-indigo-600 text-white rounded-lg text-xs">Manage</button>
              </div>
            </div>
          </template>
        </div>
      </section>

      <!-- TASKS FULL PAGE -->
      <section x-show="currentTab==='tasks'" x-transition>
        <div class="mb-6 flex items-center justify-between">
          <h2 class="text-2xl font-bold text-white">My Tasks</h2>
          <div class="flex gap-3">
            <button @click="openAddTask()" class="bg-indigo-600 text-white px-4 py-2 rounded-xl">Add Task</button>
            <button @click="markAllDone()" class="bg-white/20 text-white px-4 py-2 rounded-xl">Mark all done</button>
          </div>
        </div>

        <div class="glass-panel p-6 rounded-2xl overflow-auto">
          <div class="flex items-center justify-between mb-4">
            <div class="text-sm text-gray-600">Track & finish on time</div>
            <div class="text-xs text-gray-500">Tip: click Done to mark task complete</div>
          </div>

          <div class="w-full overflow-auto">
            <table class="min-w-full table-auto">
              <thead class="text-xs uppercase text-gray-500">
                <tr>
                  <th class="text-left py-2">Task</th>
                  <th class="py-2">Assigned</th>
                  <th class="py-2">Deadline</th>
                  <th class="py-2">Days Left</th>
                  <th class="py-2">Actions</th>
                </tr>
              </thead>
              <tbody>
                <template x-for="task in tasks" :key="task.id">
                  <tr class="border-t">
                    <td class="py-3">
                      <div class="font-semibold" x-text="task.title"></div>
                      <div class="text-xs text-gray-500" x-text="task.note"></div>
                    </td>
                    <td class="py-3 text-center text-sm text-gray-600" x-text="task.assigned || 'You'"></td>
                    <td class="py-3 text-center text-sm text-gray-600" x-text="shortDate(task.deadline)"></td>
                    <td class="py-3 text-center">
                      <span :class="daysLeftClass(task.deadline)" class="days-badge" x-text="daysLeft(task.deadline) + 'd'"></span>
                    </td>
                    <td class="py-3 text-center">
                      <button @click="markDone(task.id)" class="px-3 py-1 rounded-lg bg-indigo-700 text-white text-sm">Mark Done</button>
                    </td>
                  </tr>
                </template>
                <tr x-show="tasks.length===0">
                  <td colspan="5" class="py-6 text-center text-gray-500">No tasks yet — add one using the button above.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- CALENDAR (match student style) -->
      <section x-show="currentTab==='calendar'" x-transition>
        <div class="mb-6 flex items-center justify-between">
          <div>
            <h2 class="text-2xl font-bold text-white">Event Calendar</h2>
            <p class="text-sm text-indigo-100 mt-1" x-text="calendarMonth + ' ' + calendarYear"></p>
          </div>
          <div class="flex gap-2">
            <button @click="changeMonth(-1)" class="p-2 bg-white/50 rounded-lg hover:bg-white">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button @click="changeMonth(1)" class="p-2 bg-white/50 rounded-lg hover:bg-white">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>

        <div class="glass-panel rounded-2xl p-6">
          <div class="grid grid-cols-7 gap-2 mb-4 text-center">
            <template x-for="day in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']">
              <div class="text-xs font-bold text-gray-500" x-text="day"></div>
            </template>
          </div>

          <div class="calendar-grid">
            <template x-for="blank in calendarBlanks">
              <div class="calendar-day bg-transparent border-none"></div>
            </template>

            <template x-for="date in calendarDays">
              <div class="calendar-day relative flex flex-col p-2" :class="isToday(date) ? 'today' : ''">
                <span class="text-sm font-semibold text-gray-700" x-text="date"></span>
                <div class="mt-2 space-y-2 overflow-y-auto max-h-36">
                  <template x-for="evt in getEventsForDate(date)">
                    <div class="text-[11px] bg-indigo-100 text-indigo-700 rounded px-2 py-1 truncate border-l-2 border-indigo-500" x-text="evt.title"></div>
                  </template>
                </div>
              </div>
            </template>
          </div>
        </div>
      </section>

      <!-- CHAT -->
      <section x-show="currentTab==='chat'" x-transition>
        <div class="glass-panel p-6 rounded-2xl">
          <h2 class="text-lg font-bold text-gray-800 mb-4">Chat (placeholder)</h2>
          <div class="h-64 flex items-center justify-center text-gray-500">Integrate chat (Pusher/Firebase) here.</div>
        </div>
      </section>

      <!-- PROFILE -->
      <section x-show="currentTab==='profile'" x-transition>
        <div class="glass-panel p-8 rounded-2xl max-w-xl">
          <h2 class="text-2xl font-bold text-gray-800 mb-4">My Profile</h2>
          <div class="space-y-4">
            <div><p class="text-sm text-gray-600">Name</p><p class="font-semibold" x-text="organizer.name"></p></div>
            <div><p class="text-sm text-gray-600">Email</p><p class="font-semibold" x-text="organizer.email"></p></div>
            <div><p class="text-sm text-gray-600">Department</p><p class="font-semibold" x-text="organizer.department"></p></div>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- Event modal (frontend-only) -->
  <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-black/60" @click="closeEventModal()"></div>
    <div class="glass-panel w-full max-w-2xl rounded-3xl p-6 z-50">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-xl font-bold">Create Event (demo)</h3>
        <button @click="closeEventModal()" class="text-gray-500">✕</button>
      </div>
      <form @submit.prevent="publishEvent()">
        <div class="grid grid-cols-1 gap-3">
          <input x-model="newEvent.name" required placeholder="Event name" class="w-full rounded-xl px-4 py-3 border border-gray-300">
          <div class="grid grid-cols-2 gap-3">
            <input x-model="newEvent.start_date" type="date" required class="rounded-xl px-4 py-3 border border-gray-300">
            <input x-model="newEvent.end_date" type="date" class="rounded-xl px-4 py-3 border border-gray-300">
          </div>
          <input x-model="newEvent.venue" placeholder="Venue" class="w-full rounded-xl px-4 py-3 border border-gray-300">
          <textarea x-model="newEvent.description" rows="3" placeholder="Description" class="w-full rounded-xl px-4 py-3 border border-gray-300"></textarea>
        </div>
        <div class="mt-4 flex justify-end gap-3">
          <button type="button" @click="closeEventModal()" class="px-4 py-2 rounded-xl border">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white">Publish Event</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Add Task modal -->
  <div x-show="isAddTaskOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-black/60" @click="closeAddTask()"></div>
    <div class="glass-panel w-full max-w-md rounded-3xl p-6 z-50">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-xl font-bold">Add Task</h3>
        <button @click="closeAddTask()" class="text-gray-500">✕</button>
      </div>
      <form @submit.prevent="createTask()">
        <div class="space-y-3">
          <input x-model="taskForm.title" required placeholder="Task title" class="w-full rounded-xl px-4 py-3 border border-gray-300">
          <input x-model="taskForm.assigned" placeholder="Assigned to" class="w-full rounded-xl px-4 py-3 border border-gray-300">
          <input x-model="taskForm.deadline" type="date" required class="w-full rounded-xl px-4 py-3 border border-gray-300">
          <textarea x-model="taskForm.note" placeholder="Note (optional)" class="w-full rounded-xl px-4 py-3 border border-gray-300"></textarea>
        </div>
        <div class="mt-4 flex justify-end gap-3">
          <button type="button" @click="closeAddTask()" class="px-4 py-2 rounded-xl border">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white">Save Task</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function organizerApp(){
      return {
        sidebarOpen:false,
        currentTab:'dashboard',
        pageTitle:'Organizer Dashboard',
        isModalOpen:false,
        isAddTaskOpen:false,
        flash:false,
        // demo stats & data (replace with server values)
        stats: { events:3, upcoming:2, tasks:3, participants:420, active: 2, applications: 0, pending: 0 },
        events: [
          { id:1, name:'Code Fiesta', start_date:'2025-12-08', end_date:'2025-12-09', status:'Draft' },
          { id:2, name:'Art Carnival', start_date:'2026-01-15', end_date:'2026-01-15', status:'Published' },
          { id:3, name:'Inter-College Cricket', start_date:'2026-02-20', end_date:'2026-02-22', status:'Published' }
        ],
        tasks: [
          { id:101, title:'Book auditorium', note:'Reserve main auditorium and arrange chairs', assigned:'You', deadline:'2025-11-30', done:false },
          { id:102, title:'Confirm judges', note:'Contact industry judges for hackathon', assigned:'You', deadline:'2025-12-05', done:false },
          { id:103, title:'Security briefing', note:'Coordinate campus security', assigned:'You', deadline:'2025-12-08', done:false },
        ],
        organizer: { name:'Alex Organizer', email:'alex.organizer@example.com', department:'Computer Science' },
        newEvent:{name:'',start_date:'',end_date:'',venue:'',description:''},
        taskForm:{title:'',assigned:'You',deadline:'',note:''},
        navItems:[
          {id:'dashboard',label:'Dashboard',icon:'<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>'},
          {id:'myevents',label:'My Events',icon:'<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'},
          {id:'tasks',label:'My Tasks',icon:'<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7 20h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v11a2 2 0 002 2z"/></svg>'},
          {id:'calendar',label:'Calendar',icon:'<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'},
          {id:'chat',label:'Chat',icon:'<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2V6a2 2 0 012-2h8z"/></svg>'},
          {id:'profile',label:'Profile',icon:'<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 1118.88 6.197M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'},
        ],
        
        

        // calendar state
        calendarDate: new Date(), calendarDays:[], calendarBlanks:[], months:['January','February','March','April','May','June','July','August','September','October','November','December'],

        initOrganizer(){
          this.renderCalendar();
          this.initChart();
        },
        switchTab(tab){
          this.currentTab = tab;
          const titles = { dashboard:'Organizer Dashboard', myevents:'My Events', tasks:'My Tasks', calendar:'Event Calendar', chat:'Chat', profile:'My Profile' };
          this.pageTitle = titles[tab] || '';
          this.sidebarOpen=false;
          if(tab==='dashboard'){ setTimeout(()=> this.initChart(),100); }
        },

        // events
        openEventModal(){ this.isModalOpen=true; },
        closeEventModal(){ this.isModalOpen=false; },
        publishEvent(){
          const id = Date.now();
          this.events.push({ id, name:this.newEvent.name, start_date:this.newEvent.start_date, end_date:this.newEvent.end_date, status:'Published' });
          this.stats.events++;
          this.stats.upcoming = this.events.length;
          this.newEvent = {name:'',start_date:'',end_date:'',venue:'',description:''};
          this.closeEventModal();
          this.flash=true; setTimeout(()=> this.flash=false,2000);
        },

        // tasks
        openAddTask(){ this.isAddTaskOpen=true; },
        closeAddTask(){ this.isAddTaskOpen=false; this.taskForm = {title:'',assigned:'You',deadline:'',note:''}; },
        createTask(){
          const id = Date.now();
          this.tasks.push({ id, title:this.taskForm.title, note:this.taskForm.note, assigned:this.taskForm.assigned || 'You', deadline:this.taskForm.deadline, done:false });
          this.stats.tasks = this.tasks.filter(t=>!t.done).length;
          this.closeAddTask();
        },
        markDone(id){
          const t = this.tasks.find(x => x.id===id);
          if(t){ t.done = true; this.stats.tasks = this.tasks.filter(x=>!x.done).length; }
        },
        markAllDone(){
          this.tasks.forEach(t=> t.done = true);
          this.stats.tasks = 0;
        },

        // small actions
        viewEvent(ev){ alert('Open manage view for: ' + ev.name + ' (frontend demo)'); },
        logout(){ window.location.href = '/logout'; },

        // calendar helpers (match student look)
        renderCalendar(){
          const year = this.calendarDate.getFullYear();
          const month = this.calendarDate.getMonth();
          this.calendarMonth = this.months[month];
          this.calendarYear = year;
          const firstDay = new Date(year, month, 1).getDay();
          const daysInMonth = new Date(year, month+1, 0).getDate();
          this.calendarBlanks = Array.from({length:firstDay},(_,i)=>i);
          this.calendarDays = Array.from({length:daysInMonth},(_,i)=>i+1);
        },
        changeMonth(offset){ this.calendarDate = new Date(this.calendarDate.setMonth(this.calendarDate.getMonth() + offset)); this.renderCalendar(); },
        isToday(day){
          const today = new Date();
          return day === today.getDate() && this.calendarDate.getMonth() === today.getMonth() && this.calendarDate.getFullYear() === today.getFullYear();
        },
        getEventsForDate(day){
          return this.events.filter(e => {
            if(!e.start_date) return false;
            const d = new Date(e.start_date);
            return d.getDate()===day && d.getMonth()===this.calendarDate.getMonth() && d.getFullYear()===this.calendarDate.getFullYear();
          }).map(e => ({ title: e.name }));
        },

        // task date helpers
        daysLeft(deadline){
          if(!deadline) return '-';
          const now = new Date(); const dd = new Date(deadline + 'T23:59:59');
          const diff = Math.ceil((dd - now) / (1000*60*60*24));
          return diff >= 0 ? diff : Math.abs(diff);
        },
        shortDate(d){
          if(!d) return '';
          const dt = new Date(d);
          const opts = { month:'short', day:'numeric' };
          return dt.toLocaleDateString(undefined, opts);
        },
        formatDate(d){
          if(!d) return '';
          const dt = new Date(d);
          const opts = { month:'short', day:'numeric', year:'numeric' };
          return dt.toLocaleDateString(undefined, opts);
        },
        daysLeftClass(deadline){
          if(!deadline) return 'bg-gray-200 text-gray-800';
          const now = new Date(); const dd = new Date(deadline + 'T23:59:59');
          const diff = Math.ceil((dd - now) / (1000*60*60*24));
          if(diff < 0) return 'bg-red-200 text-red-700';
          if(diff <= 3) return 'bg-yellow-100 text-yellow-800';
          if(diff <= 10) return 'bg-green-100 text-green-800';
          return 'bg-indigo-100 text-indigo-800';
        },

        // chart demo
        initChart(){
          const el = document.getElementById('revenueChart');
          if(!el) return;
          const ctx = el.getContext('2d');
          if(window._revenueChart) window._revenueChart.destroy();
          window._revenueChart = new Chart(ctx, {
            type:'line',
            data:{ labels:['Jun','Jul','Aug','Sep','Oct','Nov'], datasets:[{ label:'Revenue', data:[0,0,0,0,0,0], borderColor:'#6366f1', backgroundColor:'rgba(99,102,241,0.12)', borderWidth:2, tension:0.4, fill:true }]},
            options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true}, x:{ grid:{display:false}}}}
          });
        }
      }
    }
  </script>
</body>
</html>
