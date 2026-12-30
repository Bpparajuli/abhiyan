@php
    $navMenu = app(\App\Services\MenuService::class)->getMenu('header');
    $siteLogo = trim((string) content('site.logo', ''));
    $siteName = trim((string) content('site.name', 'Abhiyan')) ?: 'Abhiyan';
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

<nav class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-brand-primary/15 shadow-[0_6px_28px_rgba(0,35,102,0.06)]">
    <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-[72px]">
            {{-- Brand Lockup --}}
            <a href="{{ route('home') }}"
                class="flex items-center gap-2.5 text-brand-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent rounded-lg py-1">
                @if ($siteLogo !== '')
                    <img src="{{ media_url($siteLogo) }}" alt="{{ $siteName }}" class="h-9 w-auto object-contain">
                @else
                    <svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0" aria-hidden="true">
                        <circle cx="18" cy="18" r="17" fill="#002366" />
                        <path d="M8 24.5L15.4 13.5L19.8 19.8L22.9 15.8L28 24.5H8Z" stroke="#F4F1EA" stroke-width="1.6" stroke-linejoin="round" />
                        <path d="M13.2 17L15.4 13.5L17.4 16.4" stroke="#6B9BF0" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="font-serif text-2xl font-semibold tracking-[-0.02em] text-brand-primary">{{ $siteName }}</span>
                @endif
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden lg:flex items-center gap-7">
                @if ($navMenu && $navMenu->items->isNotEmpty())
                    @foreach ($navMenu->items as $item)
                        @php $isCurrent = url()->current() === url($item->url); @endphp
                        <a href="{{ $item->url }}" target="{{ $item->target === '_blank' ? '_blank' : '_self' }}"
                            class="text-sm font-medium transition underline-offset-8 decoration-2 {{ $isCurrent ? 'text-brand-primary font-semibold underline decoration-brand-accent' : 'text-brand-dark/80 hover:text-brand-accent hover:underline decoration-brand-accent/40' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent rounded">
                            {{ $item->label }}
                        </a>
                    @endforeach
                @else
                    @foreach ($defaultLinks as $link)
                        <a href="{{ $link['url'] }}"
                            class="text-sm font-medium transition underline-offset-8 decoration-2 {{ $link['active'] ? 'text-brand-primary font-semibold underline decoration-brand-accent' : 'text-brand-dark/80 hover:text-brand-accent hover:underline decoration-brand-accent/40' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent rounded">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                @endif
            </div>

            {{-- Right Actions --}}
            <div class="hidden lg:flex items-center gap-4">
                <a href="{{ route('booking.checkout') }}"
                    class="relative w-10 h-10 rounded-full border border-brand-primary/15 flex items-center justify-center text-brand-primary hover:bg-brand-beige hover:border-brand-accent/40 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent"
                    aria-label="Booking Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3" />
                    </svg>
                    <span id="cartCount"
                        class="absolute -top-1 -right-1 bg-brand-primary text-white text-[10px] font-bold rounded-full min-w-[20px] h-5 px-1 flex items-center justify-center hidden tabular-nums">0</span>
                </a>
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="flex items-center gap-2 rounded-full border border-brand-primary/15 pl-1 pr-3 py-1 hover:border-brand-accent/40 hover:bg-brand-beige/60 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent">
                            <span class="w-8 h-8 rounded-full bg-brand-primary text-white text-xs flex items-center justify-center font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-sm font-medium text-brand-dark max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-brand-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                            class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl py-1.5 border border-brand-primary/15">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-brand-dark hover:bg-brand-beige hover:text-brand-primary">Admin Panel</a>
                            @elseif (auth()->user()->role === 'customer')
                                <a href="{{ route('portal.dashboard') }}" class="block px-4 py-2 text-sm text-brand-dark hover:bg-brand-beige hover:text-brand-primary">My Trips Portal</a>
                            @else
                                <a href="{{ route('staff.dashboard') }}" class="block px-4 py-2 text-sm text-brand-dark hover:bg-brand-beige hover:text-brand-primary">Staff Panel</a>
                            @endif
                            <hr class="my-1 border-brand-primary/10">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('booking.checkout') }}" class="ab-btn-primary !py-2 !px-5 text-xs">
                        Book a Trip
                    </a>
                @endauth
            </div>

            {{-- Mobile Toggle --}}
            <div class="flex lg:hidden items-center gap-2">
                <a href="{{ route('booking.checkout') }}"
                    class="relative w-10 h-10 rounded-full border border-brand-primary/15 flex items-center justify-center text-brand-primary"
                    aria-label="Booking Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3" />
                    </svg>
                </a>
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                    aria-label="Toggle Menu"
                    :aria-expanded="mobileMenuOpen"
                    class="w-10 h-10 rounded-full border border-brand-primary/15 flex items-center justify-center text-brand-primary hover:bg-brand-beige focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-brand-primary/10 py-4 space-y-1">
            @if ($navMenu && $navMenu->items->isNotEmpty())
                @foreach ($navMenu->items as $item)
                    <a href="{{ $item->url }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-brand-dark hover:bg-brand-beige hover:text-brand-primary">{{ $item->label }}</a>
                @endforeach
            @else
                @foreach ($defaultLinks as $link)
                    <a href="{{ $link['url'] }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ $link['active'] ? 'bg-brand-beige text-brand-primary font-semibold' : 'text-brand-dark hover:bg-brand-beige hover:text-brand-primary' }}">{{ $link['label'] }}</a>
                @endforeach
            @endif
            <div class="pt-3 mt-2 border-t border-brand-primary/10 flex gap-2 px-3">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->role === 'customer' ? route('portal.dashboard') : route('staff.dashboard')) }}"
                        class="ab-btn-outline flex-1 !py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="ab-btn-outline flex-1 !py-2">Login</a>
                    <a href="{{ route('booking.checkout') }}" class="ab-btn-primary flex-1 !py-2">Book a Trip</a>
                @endauth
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
