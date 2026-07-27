<div :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-gray-900 text-white transition-all duration-300 flex flex-col">
    <div class="p-4 border-b border-gray-800">
        <h1 class="text-xl font-bold text-center" :class="sidebarOpen ? 'block' : 'hidden'">Staff Portal</h1>
        <h1 class="text-xl font-bold text-center" :class="sidebarOpen ? 'hidden' : 'block'">S</h1>
    </div>

    <nav class="flex-1 overflow-y-auto py-4">
        <a href="{{ route('staff.dashboard') }}" class="flex items-center px-4 py-3 bg-gray-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Dashboard</span>
        </a>

        <a href="{{ route('staff.tasks.index') }}" class="flex items-center px-4 py-3 hover:bg-gray-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">All Tasks</span>
        </a>

        <a href="{{ route('staff.calendar') }}" class="flex items-center px-4 py-3 hover:bg-gray-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Calendar</span>
        </a>

        <!-- REMOVED: Analytics/Task Dashboard link - now merged into main dashboard -->
    </nav>

    <div class="p-4 border-t border-gray-800">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">
                <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400">Staff</p>
            </div>
        </div>
    </div>
</div>
