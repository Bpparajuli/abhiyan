<nav class="bg-white shadow-md fixed w-full z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                Abhiyan<span class="text-gray-800">Travel</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('packages.index') }}"
                    class="{{ request()->routeIs('packages.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Packages</a>
                <a href="{{ route('destinations.index') }}"
                    class="{{ request()->routeIs('destinations.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Destinations</a>
                <a href="{{ route('hotels.index') }}"
                    class="{{ request()->routeIs('hotels.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Hotels</a>
                <a href="{{ route('rentals.index') }}"
                    class="{{ request()->routeIs('rentals.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Rentals</a>
                <a href="{{ route('guides.index') }}"
                    class="{{ request()->routeIs('guides.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Guides</a>
                <a href="{{ route('blog.index') }}"
                    class="{{ request()->routeIs('blog.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Blog</a>
                <a href="{{ route('contact.index') }}"
                    class="{{ request()->routeIs('contact.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">Contact</a>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('booking.checkout') }}" class="relative">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3" />
                    </svg>
                    <span id="cartCount"
                        class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                </a>
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2">
                            <span
                                class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-gray-700">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Admin Panel</a>
                            @else
                                <a href="{{ route('staff.dashboard') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Staff Panel</a>
                            @endif
                            <hr>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden pb-4">
            <div class="flex flex-col space-y-3">
                <a href="{{ route('packages.index') }}" class="text-gray-700 hover:text-indigo-600">Packages</a>
                <a href="{{ route('destinations.index') }}" class="text-gray-700 hover:text-indigo-600">Destinations</a>
                <a href="{{ route('hotels.index') }}" class="text-gray-700 hover:text-indigo-600">Hotels</a>
                <a href="{{ route('rentals.index') }}" class="text-gray-700 hover:text-indigo-600">Rentals</a>
                <a href="{{ route('guides.index') }}" class="text-gray-700 hover:text-indigo-600">Guides</a>
                <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-indigo-600">Blog</a>
                <a href="{{ route('contact.index') }}" class="text-gray-700 hover:text-indigo-600">Contact</a>
                <hr>
                @auth
                    <div class="flex items-center space-x-2">
                        <span
                            class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="text-gray-700">{{ auth()->user()->name }}</span>
                    </div>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-indigo-600">Admin Panel</a>
                    @else
                        <a href="{{ route('staff.dashboard') }}" class="text-indigo-600">Staff Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    function updateCartCount() {
        fetch('/api/cart/count')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('cartCount');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            });
    }
    updateCartCount();
</script>
