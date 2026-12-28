@php
    $navMenu = app(\App\Services\MenuService::class)->getMenu('header');
    $siteLogo = trim((string) content('site.logo', ''));
    $defaultLinks = [
        ['label' => 'Packages', 'url' => route('packages.index'), 'active' => request()->routeIs('packages.*')],
        ['label' => 'Destinations', 'url' => route('destinations.index'), 'active' => request()->routeIs('destinations.*')],
        ['label' => 'Hotels', 'url' => route('hotels.index'), 'active' => request()->routeIs('hotels.*')],
        ['label' => 'Rentals', 'url' => route('rentals.index'), 'active' => request()->routeIs('rentals.*')],
        ['label' => 'Guides', 'url' => route('guides.index'), 'active' => request()->routeIs('guides.*')],
        ['label' => 'Blog', 'url' => route('blog.index'), 'active' => request()->routeIs('blog.*')],
        ['label' => 'Contact', 'url' => route('contact.index'), 'active' => request()->routeIs('contact.*')],
    ];
@endphp

<nav class="bg-white shadow-md fixed w-full z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-bold text-indigo-600">
                @if ($siteLogo !== '')
                    <img src="{{ media_url($siteLogo) }}" alt="{{ content('site.name') }}" class="h-9 w-auto object-contain">
                @else
                    {{ content('site.name') }}<span class="text-gray-800">Travel</span>
                @endif
            </a>

            <!-- Desktop Menu (CMS Menu Manager driven with default fallback) -->
            <div class="hidden md:flex space-x-8">
                @if ($navMenu && $navMenu->items->isNotEmpty())
                    @foreach ($navMenu->items as $item)
                        <a href="{{ $item->url }}" target="{{ $item->target === '_blank' ? '_blank' : '_self' }}"
                            class="text-gray-700 hover:text-indigo-600 transition">{{ $item->label }}</a>
                    @endforeach
                @else
                    @foreach ($defaultLinks as $link)
                        <a href="{{ $link['url'] }}"
                            class="{{ $link['active'] ? 'text-indigo-600 font-semibold' : 'text-gray-700' }} hover:text-indigo-600 transition">{{ $link['label'] }}</a>
                    @endforeach
                @endif
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('booking.checkout') }}" class="relative" aria-label="Booking Cart">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3" />
                    </svg>
                    <span id="cartCount"
                        class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                </a>
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="flex items-center space-x-2">
                            <span class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-gray-700">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 border">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Admin Panel</a>
                            @elseif (auth()->user()->role === 'customer')
                                <a href="{{ route('portal.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Trips Portal</a>
                            @else
                                <a href="{{ route('staff.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Staff Panel</a>
                            @endif
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>

            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak class="md:hidden pb-4">
            <div class="flex flex-col space-y-3">
                @if ($navMenu && $navMenu->items->isNotEmpty())
                    @foreach ($navMenu->items as $item)
                        <a href="{{ $item->url }}" class="text-gray-700 hover:text-indigo-600">{{ $item->label }}</a>
                    @endforeach
                @else
                    @foreach ($defaultLinks as $link)
                        <a href="{{ $link['url'] }}" class="text-gray-700 hover:text-indigo-600">{{ $link['label'] }}</a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</nav>

<script>
    fetch('/api/cart/count')
        .then(r => r.ok ? r.json() : { count: 0 })
        .then(data => {
            const badge = document.getElementById('cartCount');
            if (!badge) return;
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }).catch(() => {});
</script>
