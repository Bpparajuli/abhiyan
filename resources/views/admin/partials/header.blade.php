<header class="bg-white shadow-sm">
    <div class="px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="hidden md:block">
                <div class="relative">
                    <input type="text" placeholder="Search..."
                        class="w-64 pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:border-indigo-500">
                    <div class="absolute left-3 top-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-4">
            <!-- Notifications -->
            <div class="relative" x-data="{ notificationsOpen: false }">
                <button @click="notificationsOpen = !notificationsOpen"
                    class="relative text-gray-600 hover:text-gray-900 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span id="notificationBadge"
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center hidden">0</span>
                </button>
                <div x-show="notificationsOpen" @click.away="notificationsOpen = false" x-cloak
                    class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg z-50">
                    <div class="p-3 border-b">
                        <h3 class="font-semibold">Notifications</h3>
                    </div>
                    <div id="notificationList" class="max-h-96 overflow-y-auto">
                        <div class="p-4 text-center text-gray-500">Loading...</div>
                    </div>
                </div>
            </div>

            <!-- User Menu -->

            <div class="relative" x-data="{ userMenuOpen: false }">
                <button @click="userMenuOpen = !userMenuOpen"
                    class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                    <div
                        class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="userMenuOpen" @click.away="userMenuOpen = false" x-cloak
                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50">
                    <a href="{{ route('admin.users.show', auth()->user()) }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Profile</a>
                    <a href="{{ route('admin.users.edit', auth()->user()) }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile Settings</a>
                    <hr class="my-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    // Fetch notifications
    function fetchNotifications() {
        fetch('/api/notifications/recent')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('notificationList');
                const badge = document.getElementById('notificationBadge');

                if (data.notifications && data.notifications.length > 0) {
                    const unreadCount = data.notifications.filter(n => !n.is_read).length;
                    if (unreadCount > 0) {
                        badge.textContent = unreadCount;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }

                    container.innerHTML = data.notifications.map(n => `
                    <div class="p-3 border-b hover:bg-gray-50 ${!n.is_read ? 'bg-blue-50' : ''}" data-id="${n.id}">
                        <div class="flex justify-between">
                            <p class="text-sm font-medium">${n.notification.title}</p>
                            <button onclick="markNotificationRead(${n.id})" class="text-xs text-indigo-600">Mark read</button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">${n.notification.message}</p>
                        <p class="text-xs text-gray-400 mt-1">${new Date(n.created_at).toLocaleString()}</p>
                    </div>
                `).join('');
                } else {
                    container.innerHTML = '<div class="p-4 text-center text-gray-500">No notifications</div>';
                }
            });
    }

    function markNotificationRead(id) {
        fetch(`/api/notifications/${id}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(() => fetchNotifications());
    }

    setInterval(fetchNotifications, 30000);
    fetchNotifications();
</script>
