@extends('layouts.frontend')

@section('content')
    @php
        $siteName = trim((string) content('site.name', 'Abhiyan')) ?: 'Abhiyan';
        $siteLogo = trim((string) content('site.logo', ''));
        $rawPlanLink = trim((string) content('home.hero.button_link', route('calculator.index')));
        $rawPlanText = trim((string) content('home.hero.button_text', 'Plan My Journey')) ?: 'Plan My Journey';
        $isCheckoutLink = $rawPlanLink === '/booking/checkout' || rtrim($rawPlanLink, '/') === rtrim(route('booking.checkout'), '/');
        $planJourneyUrl = ($rawPlanLink === '' || $rawPlanLink === '#' || ($isCheckoutLink && empty(session('booking_cart', []))))
            ? route('calculator.index')
            : $rawPlanLink;
        $fallbackNav = [
            ['label' => 'Packages', 'url' => route('packages.index'), 'active' => request()->routeIs('packages.*')],
            ['label' => 'Destinations', 'url' => route('destinations.index'), 'active' => request()->routeIs('destinations.*')],
            ['label' => 'Hotels', 'url' => route('hotels.index'), 'active' => request()->routeIs('hotels.*')],
            ['label' => 'Rentals', 'url' => route('rentals.index'), 'active' => request()->routeIs('rentals.*')],
            ['label' => 'Guides', 'url' => route('guides.index'), 'active' => request()->routeIs('guides.*')],
            ['label' => 'Blog', 'url' => route('blog.index'), 'active' => request()->routeIs('blog.*')],
            ['label' => 'Contact', 'url' => route('contact.index'), 'active' => request()->routeIs('contact.*')],
        ];
    @endphp

    <!-- Floating Brand Navigation -->
    @if (session('success') || session('error'))
        <div x-data="{ show: true }" x-show="show" x-cloak
            class="fixed top-24 left-1/2 -translate-x-1/2 z-[60] w-[92%] max-w-lg rounded-2xl border px-4 py-3 shadow-xl flex items-center justify-between gap-3 text-sm font-medium {{ session('error') ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-900' }}"
            role="status">
            <span>{{ session('error') ?? session('success') }}</span>
            <button type="button" @click="show = false" aria-label="Dismiss message"
                class="shrink-0 w-7 h-7 rounded-full hover:bg-black/5 flex items-center justify-center text-current font-bold">&times;</button>
        </div>
    @endif
    <nav x-data="{ mobileNav: false }" class="fixed top-4 sm:top-6 left-1/2 -translate-x-1/2 z-50 w-[94%] max-w-[1440px]">
        <div class="glass-light rounded-full px-5 sm:px-8 py-3 flex items-center justify-between shadow-[0_12px_40px_rgba(0,35,102,0.14)]">
            <a href="{{ route('home') }}"
                class="flex items-center gap-2.5 text-brand-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent rounded-full">
                @if ($siteLogo !== '')
                    <img src="{{ media_url($siteLogo) }}" alt="{{ $siteName }}" class="h-8 w-auto object-contain">
                @else
                    <svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0" aria-hidden="true">
                        <circle cx="18" cy="18" r="17" fill="#002366" />
                        <path d="M8 24.5L15.4 13.5L19.8 19.8L22.9 15.8L28 24.5H8Z" stroke="#F4F1EA" stroke-width="1.6" stroke-linejoin="round" />
                        <path d="M13.2 17L15.4 13.5L17.4 16.4" stroke="#6B9BF0" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="font-serif text-xl sm:text-2xl font-semibold tracking-[-0.02em] text-brand-primary">{{ $siteName }}</span>
                @endif
            </a>

            <ul class="hidden xl:flex items-center gap-7 text-sm font-medium text-brand-dark/85">
                @if (isset($headerMenu) && $headerMenu && $headerMenu->items->isNotEmpty())
                    @foreach ($headerMenu->items as $item)
                        <li>
                            <a href="{{ $item->url }}" target="{{ $item->target === '_blank' ? '_blank' : '_self' }}"
                                class="hover:text-brand-accent transition underline-offset-8 hover:underline decoration-brand-accent/50">{{ $item->label }}</a>
                        </li>
                    @endforeach
                @else
                    @foreach ($fallbackNav as $link)
                        <li>
                            <a href="{{ $link['url'] }}"
                                class="{{ $link['active'] ? 'text-brand-primary font-semibold underline decoration-brand-accent' : '' }} hover:text-brand-accent transition underline-offset-8 hover:underline decoration-brand-accent/50">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                @endif
            </ul>

            <div class="flex items-center gap-2.5 sm:gap-3">
                @auth
                    <div class="relative hidden sm:block" x-data="{ userOpen: false }">
                        <button type="button" @click="userOpen = !userOpen"
                            class="flex items-center gap-2 text-sm font-medium text-brand-dark rounded-full pl-1 pr-2.5 py-1 border border-brand-primary/15 hover:bg-brand-beige/70 transition">
                            <span class="w-8 h-8 rounded-full bg-brand-primary text-white text-xs flex items-center justify-center font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden md:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-brand-muted"></i>
                        </button>
                        <div x-show="userOpen" @click.away="userOpen = false" x-cloak
                            class="absolute right-0 top-full mt-2 w-52 bg-white rounded-xl shadow-xl py-1.5 border border-brand-primary/15 z-50">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->role === 'customer' ? route('portal.dashboard') : route('staff.dashboard')) }}"
                                class="block px-4 py-2 text-sm text-brand-dark hover:bg-brand-beige hover:text-brand-primary">Dashboard</a>
                            <hr class="my-1 border-brand-primary/10">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
                <a href="{{ $planJourneyUrl }}"
                    class="ab-btn-primary !py-2.5 !px-5 text-xs sm:text-sm ripple-btn hidden sm:inline-flex">
                    {{ $rawPlanText }}
                </a>
                <button type="button" @click="mobileNav = !mobileNav"
                    aria-label="Toggle Menu"
                    :aria-expanded="mobileNav"
                    class="xl:hidden w-10 h-10 rounded-full border border-brand-primary/20 bg-white/80 text-brand-primary flex items-center justify-center">
                    <i x-show="!mobileNav" class="fas fa-bars"></i>
                    <i x-show="mobileNav" x-cloak class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileNav" x-cloak @click.away="mobileNav = false"
            class="xl:hidden mt-2 bg-white/95 backdrop-blur-lg rounded-2xl border border-brand-primary/15 shadow-2xl p-4 space-y-1">
            @if (isset($headerMenu) && $headerMenu && $headerMenu->items->isNotEmpty())
                @foreach ($headerMenu->items as $item)
                    <a href="{{ $item->url }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-brand-dark hover:bg-brand-beige hover:text-brand-primary">{{ $item->label }}</a>
                @endforeach
            @else
                @foreach ($fallbackNav as $link)
                    <a href="{{ $link['url'] }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-brand-dark hover:bg-brand-beige hover:text-brand-primary">{{ $link['label'] }}</a>
                @endforeach
            @endif
            <div class="pt-3 mt-2 border-t border-brand-primary/10 flex flex-wrap gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->role === 'customer' ? route('portal.dashboard') : route('staff.dashboard')) }}"
                        class="ab-btn-outline flex-1 !py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="ab-btn-outline flex-1 !py-2">Login</a>
                @endauth
                <a href="{{ $planJourneyUrl }}" class="ab-btn-primary flex-1 !py-2">{{ $rawPlanText }}</a>
            </div>
        </div>
    </nav>

    <!-- Hero: Cinematic Parallax with High-Contrast Alpine Scrim -->
    <header data-cms-section="hero" class="surface-dark relative h-[96vh] min-h-[680px] max-h-[980px] overflow-hidden bg-brand-dark">
        <div id="heroBg" class="hero-bg absolute inset-0 w-full h-[130%] -top-[15%]">
            <img src="{{ media_url(content('home.hero.image')) }}" class="w-full h-full object-cover" alt="{{ content('home.hero.title') }}">
        </div>
        <div class="absolute inset-0 ab-scrim-hero"></div>

        <div class="absolute top-[46%] left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-[92%] max-w-4xl text-center text-brand-ivory px-2">
            <p class="text-xs sm:text-sm font-semibold tracking-[0.26em] uppercase mb-5 text-brand-ivory/90 ab-text-shadow reveal-text">
                {{ content('home.hero.eyebrow') }}
            </p>
            <h1 class="display-text font-serif text-white ab-text-shadow reveal-text" style="animation-delay: 0.12s;">
                {{ content('home.hero.title') }}<br><span class="italic-accent">{{ content('home.hero.title_accent') }}</span>
            </h1>
            <p class="mt-6 text-base sm:text-lg max-w-2xl mx-auto text-brand-ivory/95 leading-relaxed font-normal ab-text-shadow reveal-text" style="animation-delay: 0.24s;">
                {{ content('home.hero.description') }}
            </p>
        </div>

        <div class="absolute bottom-28 sm:bottom-32 left-0 right-0 z-20 px-6 sm:px-10 hidden md:flex justify-between items-end text-white max-w-[1380px] mx-auto">
            <div data-cms-section="stats" class="flex gap-12">
                <div>
                    <h3 class="text-4xl font-bold font-serif tabular-nums ab-text-shadow counter" data-target="{{ $counterTravelers }}">0</h3>
                    <p class="text-xs text-brand-ivory/85 uppercase tracking-[0.16em] mt-1 ab-text-shadow">{{ content('home.stats.travelers_label', 'Travelers') }}</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold font-serif tabular-nums ab-text-shadow counter" data-target="{{ $counterDestinations }}">0</h3>
                    <p class="text-xs text-brand-ivory/85 uppercase tracking-[0.16em] mt-1 ab-text-shadow">{{ content('home.stats.destinations_label', 'Destinations') }}</p>
                </div>
            </div>
            <div class="animate-float text-center text-brand-ivory/80">
                <i class="fas fa-chevron-down text-xl ab-text-shadow"></i>
                <p class="text-[11px] uppercase tracking-[0.2em] mt-2 ab-text-shadow">Scroll to Discover</p>
            </div>
        </div>
    </header>

    <!-- Smart Booking Widget -->
    <div class="relative z-30 max-w-6xl mx-auto -mt-20 px-4 sm:px-6">
        <div class="bg-white rounded-[1.75rem] p-5 sm:p-6 shadow-[0_24px_60px_rgba(0,35,102,0.14)] border border-brand-primary/15">
            <div class="flex gap-2 border-b border-brand-primary/10 pb-4 mb-5 overflow-x-auto no-scrollbar">
                <a href="{{ route('packages.index') }}" class="px-5 py-2 bg-brand-primary text-white rounded-full text-sm font-semibold whitespace-nowrap transition">Packages</a>
                <a href="{{ route('hotels.index') }}" class="px-5 py-2 text-brand-muted hover:bg-brand-beige hover:text-brand-primary rounded-full text-sm font-medium whitespace-nowrap transition">Hotels</a>
                <a href="{{ route('transports.index') }}" class="px-5 py-2 text-brand-muted hover:bg-brand-beige hover:text-brand-primary rounded-full text-sm font-medium whitespace-nowrap transition">Transport</a>
                <a href="{{ route('rentals.index') }}" class="px-5 py-2 text-brand-muted hover:bg-brand-beige hover:text-brand-primary rounded-full text-sm font-medium whitespace-nowrap transition">Gear Rental</a>
                <a href="{{ route('guides.index') }}" class="px-5 py-2 text-brand-muted hover:bg-brand-beige hover:text-brand-primary rounded-full text-sm font-medium whitespace-nowrap transition">Guides</a>
            </div>
            <form method="GET" action="{{ route('packages.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="text-[11px] font-bold text-brand-muted uppercase tracking-[0.12em]">Destination</label>
                    <select name="destination" class="w-full mt-1.5 p-3 bg-brand-offwhite rounded-xl border border-brand-primary/15 text-sm font-medium text-brand-primary">
                        <option value="">Any destination</option>
                        @foreach ($homeDestinations as $destination)
                            <option value="{{ $destination['slug'] }}" @selected(request('destination') === $destination['slug'])>
                                {{ str_repeat('— ', $destination['depth']) }}{{ $destination['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-bold text-brand-muted uppercase tracking-[0.12em]">Duration</label>
                    <select name="duration" class="w-full mt-1.5 p-3 bg-brand-offwhite rounded-xl border border-brand-primary/15 text-sm font-medium text-brand-primary">
                        <option value="">Any length</option>
                        @foreach ([3 => 'Up to 3 days', 7 => 'Up to 7 days', 14 => 'Up to 14 days', 30 => 'Up to 30 days'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) request('duration') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-bold text-brand-muted uppercase tracking-[0.12em]">Guests</label>
                    <select name="travelers" class="w-full mt-1.5 p-3 bg-brand-offwhite rounded-xl border border-brand-primary/15 text-sm font-medium text-brand-primary">
                        <option value="">Any group</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" @selected((string) request('travelers') === (string) $i)>{{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-bold text-brand-muted uppercase tracking-[0.12em]">Travel Style</label>
                    @if ($homeCategories->isNotEmpty())
                        <select name="category" class="w-full mt-1.5 p-3 bg-brand-offwhite rounded-xl border border-brand-primary/15 text-sm font-medium text-brand-primary">
                            <option value="">Any style</option>
                            @foreach ($homeCategories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    @else
                        <select name="difficulty" class="w-full mt-1.5 p-3 bg-brand-offwhite rounded-xl border border-brand-primary/15 text-sm font-medium text-brand-primary">
                            <option value="">Any style</option>
                            @foreach (['easy' => 'Easy', 'moderate' => 'Moderate', 'difficult' => 'Difficult', 'expert' => 'Expert'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('difficulty') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <button type="submit" class="ab-btn-secondary !rounded-xl !py-3.5 w-full ripple-btn">
                    <i class="fas fa-search text-xs"></i> Find Your Adventure
                </button>
            </form>
        </div>
    </div>

    @if (content_bool('home.about.enabled', true))
    <!-- The Ecosystem: Dark Bento Grid with Accessible Brand Contrast -->
    <section id="about" data-cms-section="about" class="surface-dark bg-brand-dark text-brand-ivory pt-28 sm:pt-36 pb-28 px-4 sm:px-6 diagonal-top mt-16 relative overflow-hidden">
        <div class="max-w-[1380px] mx-auto relative z-10">
            <div class="grid lg:grid-cols-3 gap-6 mb-14 items-end">
                <div class="lg:col-span-2">
                    <p class="text-brand-accent-light text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.about.eyebrow') }}</p>
                    <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 leading-[1.02] text-white">{{ content('home.about.title') }} <span class="italic-accent">{{ content('home.about.title_accent') }}</span></h2>
                </div>
                <p class="text-brand-muted-dark text-base sm:text-lg leading-relaxed">{{ content('home.about.description') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-6 gap-5 auto-rows-[270px]">
                <div class="bento-card md:col-span-4 md:row-span-2 rounded-3xl p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden group border border-brand-accent-light/30 bg-brand-night">
                    <img src="{{ asset('storage/images/ai-planning.jpg') }}" class="bg-img-cover opacity-35 group-hover:scale-105 transition duration-700" alt="">
                    <div class="absolute inset-0 ab-scrim-card-dark"></div>
                    <div class="relative z-10">
                        <span class="text-xs bg-brand-accent/35 border border-brand-accent-light/40 text-brand-ivory px-3 py-1 rounded-full font-semibold uppercase tracking-wider inline-block mb-4">
                            <i class="fas fa-brain mr-1 text-brand-accent-light"></i> AI Powered
                        </span>
                        <h3 class="text-3xl sm:text-4xl mb-3 max-w-lg text-white ab-text-shadow">{{ content('home.about.card1.title', 'Plan Your Perfect Himalayan Journey in Seconds') }}</h3>
                    </div>
                    <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-end justify-between gap-6">
                        <div>
                            <p class="text-brand-muted-dark mb-6 max-w-md leading-relaxed">{{ content('home.about.card1.description', 'Tell us your style, let our AI craft the perfect itinerary, routes, and budgets instantly.') }}</p>
                            <a href="{{ content('home.about.card1.button_link', route('calculator.index')) }}" class="ab-btn-light ripple-btn">
                                <i class="fas fa-wand-magic-sparkles text-brand-primary"></i> {{ content('home.about.card1.button_text', 'Plan with AI') }}
                            </a>
                        </div>
                        <div class="hidden lg:block bg-white/95 rounded-2xl p-4 shadow-2xl w-72 border border-brand-primary/15">
                            <div class="flex items-center gap-2 mb-3 border-b border-brand-primary/10 pb-2">
                                <i class="fas fa-robot text-brand-accent"></i>
                                <span class="text-xs font-bold text-brand-primary">AI ITINERARY PLANNER</span>
                            </div>
                            <p class="text-xs text-brand-dark mb-2 bg-brand-beige p-2.5 rounded-lg">I want to trek Everest in 10 days, luxury budget.</p>
                            <div class="bg-brand-primary text-white p-2.5 rounded-lg text-xs w-fit ml-auto">
                                Mapped flights, mountain lodges, and certified guides.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bento-card md:col-span-2 rounded-3xl p-7 flex flex-col justify-between relative overflow-hidden group border border-brand-accent-light/25 bg-brand-night">
                    <img src="{{ asset('storage/images/currency-money.jpg') }}" class="bg-img-cover opacity-25 group-hover:opacity-35 transition duration-700" alt="">
                    <div class="absolute inset-0 ab-scrim-card-dark"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-calculator text-2xl text-emerald-300"></i>
                        <span class="text-[11px] font-semibold bg-white/15 text-brand-ivory px-2.5 py-1 rounded-full">Live</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-1.5 text-white">{{ content('home.about.card2.title', 'Travel Cost Calculator') }}</h3>
                        <p class="text-brand-muted-dark text-sm mb-3">{{ content('home.about.card2.description', 'Real-time budget estimation.') }}</p>
                        <div class="w-full bg-white/15 h-2 rounded-full overflow-hidden">
                            <div class="bg-emerald-400 h-full w-3/4 rounded-full"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-xs text-brand-muted-dark tabular-nums">
                            <span>Stays &amp; Transport</span>
                            <span>$1,250</span>
                        </div>
                    </div>
                </div>

                <div class="bento-card md:col-span-2 rounded-3xl p-7 flex flex-col justify-between relative overflow-hidden group border border-brand-accent-light/25 bg-brand-night">
                    <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="bg-img-cover opacity-30 group-hover:opacity-40 transition duration-700" alt="">
                    <div class="absolute inset-0 ab-scrim-card-dark"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-hiking text-2xl text-brand-ivory"></i>
                        <span class="text-[11px] font-semibold bg-emerald-500/25 text-emerald-200 px-2.5 py-1 rounded-full">Premium</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-1.5 text-white">{{ content('home.about.card3.title', 'Trekking Gear Rental') }}</h3>
                        <p class="text-brand-muted-dark text-sm mb-3">{{ content('home.about.card3.description', 'Professional equipment delivered to your hotel.') }}</p>
                        <div class="flex gap-3.5 text-brand-accent-light text-lg">
                            <i class="fas fa-suitcase" title="Backpacks"></i>
                            <i class="fas fa-mitten" title="Jackets"></i>
                            <i class="fas fa-tent" title="Camping"></i>
                            <i class="fas fa-shoe-prints" title="Boots"></i>
                        </div>
                    </div>
                </div>

                <div class="bento-card md:col-span-2 rounded-3xl p-7 flex flex-col justify-between relative overflow-hidden group border border-brand-accent-light/25 bg-brand-night">
                    <img src="{{ asset('storage/images/transport-car.jpg') }}" class="bg-img-cover opacity-30 group-hover:opacity-40 transition duration-700" alt="">
                    <div class="absolute inset-0 ab-scrim-card-dark"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-car-side text-2xl text-brand-ivory"></i>
                        <span class="text-[11px] font-semibold bg-white/15 text-brand-ivory px-2.5 py-1 rounded-full">On Demand</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-1.5 text-white">{{ content('home.about.card4.title', 'Premium Transport') }}</h3>
                        <p class="text-brand-muted-dark text-sm">{{ content('home.about.card4.description', 'EVs, SUVs, Helicopters & Buses.') }}</p>
                    </div>
                </div>

                <div class="bento-card md:col-span-2 rounded-3xl p-7 flex flex-col justify-between relative overflow-hidden group border border-brand-accent-light/25 bg-brand-night">
                    <img src="{{ asset('storage/images/hiking-guide.jpg') }}" class="bg-img-cover opacity-30 group-hover:opacity-40 transition duration-700" alt="">
                    <div class="absolute inset-0 ab-scrim-card-dark"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-user-tie text-2xl text-brand-ivory"></i>
                        <span class="text-[11px] font-semibold bg-white/15 text-brand-ivory px-2.5 py-1 rounded-full">Verified</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-1.5 text-white">{{ content('home.about.card5.title', 'Local Guides & Porters') }}</h3>
                        <p class="text-brand-muted-dark text-sm">{{ content('home.about.card5.description', 'Connect with certified Himalayan experts.') }}</p>
                    </div>
                </div>

                <div class="bento-card md:col-span-2 rounded-3xl p-7 flex flex-col justify-between relative overflow-hidden group border border-brand-accent-light/25 bg-brand-night">
                    <img src="{{ asset('storage/images/hero-everest.jpg') }}" class="bg-img-cover opacity-30 group-hover:opacity-40 transition duration-700" alt="">
                    <div class="absolute inset-0 ab-scrim-card-dark"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-shield-halved text-2xl text-rose-300"></i>
                        <span class="text-[11px] font-semibold bg-rose-500/25 text-rose-200 px-2.5 py-1 rounded-full">24/7</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-1.5 text-white">{{ content('home.about.card6.title', 'Safety & SOS Support') }}</h3>
                        <p class="text-brand-muted-dark text-sm">{{ content('home.about.card6.description', 'Real-time tracking and emergency assistance.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.destinations.enabled', true))
    <!-- Featured Destinations: Brand-Outlined Carousel -->
    <section id="destinations" data-cms-section="destinations" class="bg-brand-beige py-24 sm:py-28 overflow-hidden" x-data="abCarousel()">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 mb-12 flex flex-wrap justify-between items-end gap-6">
            <div>
                <p class="text-brand-secondary text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.destinations.eyebrow') }}</p>
                <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-brand-primary">{{ content('home.destinations.title') }} <span class="italic-accent">{{ content('home.destinations.title_accent') }}</span></h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('destinations.index') }}" class="hidden sm:inline-flex text-sm font-semibold text-brand-primary hover:text-brand-accent transition mr-2">All Destinations →</a>
                <button id="destPrev" type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous destination" class="ab-carousel-btn-light"><i class="fas fa-arrow-left text-sm"></i></button>
                <button id="destNext" type="button" @click="next()" :disabled="!canNext" aria-label="Next destination" class="ab-carousel-btn-light"><i class="fas fa-arrow-right text-sm"></i></button>
            </div>
        </div>
        <div id="destCarousel" x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 px-4 sm:px-6 lg:pl-[max(1.5rem,calc((100vw-1380px)/2+1.5rem))] pb-4"></div>
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 mt-6 flex items-center justify-center gap-2" x-show="pageCount > 1" x-cloak>
            <template x-for="i in pageCount" :key="i">
                <button type="button" @click="goTo(i - 1)" :aria-label="'Go to slide ' + i"
                    class="ab-dot-light" :class="current === i - 1 ? 'is-active' : 'w-2'"></button>
            </template>
        </div>
    </section>
    @endif

    @if (content_bool('home.packages.enabled', true))
    <!-- Nepal Packages: Magazine Split + Brand-Outlined Packages Carousel -->
    <section id="packages" data-cms-section="packages" class="bg-white py-24 sm:py-28 px-4 sm:px-6" x-data="abCarousel({ stepRatio: 0.9 })">
        <div class="max-w-[1380px] mx-auto">
            <!-- Header + Featured Magazine Split -->
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center mb-14">
                <div class="lg:col-span-6">
                    @php $leadPackage = $featuredPackages->first() ?? $packages->first(); @endphp
                    <div class="relative h-[460px] sm:h-[540px] rounded-[2rem] overflow-hidden group border-2 border-brand-primary/20 shadow-xl">
                        @if ($leadPackage)
                            <img src="{{ $leadPackage->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $leadPackage->name }}">
                            <div class="absolute inset-0 ab-scrim-bottom"></div>
                            <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                                <div>
                                    <span class="inline-block bg-brand-secondary text-white text-[11px] font-bold uppercase tracking-[0.14em] px-3 py-1 rounded-full mb-3">Featured Departure</span>
                                    <h3 class="font-serif text-3xl sm:text-4xl text-white ab-text-shadow">{{ $leadPackage->name }}</h3>
                                    <p class="text-sm text-brand-ivory/90 mt-1 tabular-nums">{{ $leadPackage->duration_days }} Days / {{ $leadPackage->duration_nights }} Nights &bull; From ${{ number_format($leadPackage->final_price) }}</p>
                                </div>
                                <a href="{{ route('packages.show', $leadPackage->slug) }}" class="ab-btn-light shrink-0">View Details</a>
                            </div>
                        @else
                            <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="Annapurna">
                            <div class="absolute inset-0 ab-scrim-bottom"></div>
                            <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                                <div>
                                    <span class="inline-block bg-brand-secondary text-white text-[11px] font-bold uppercase tracking-[0.14em] px-3 py-1 rounded-full mb-3">Next Departure</span>
                                    <h3 class="font-serif text-3xl sm:text-4xl text-white ab-text-shadow">Annapurna Circuit</h3>
                                </div>
                                <a href="{{ route('packages.index') }}" class="ab-btn-light shrink-0">Explore Trips</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-6 lg:pl-6">
                    <p class="text-brand-accent text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.packages.eyebrow') }}</p>
                    <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 mb-6 leading-[1.02] text-brand-primary">{{ content('home.packages.title') }} <br><span class="italic-accent">{{ content('home.packages.title_accent') }}</span></h2>
                    <p class="text-brand-muted text-base sm:text-lg leading-relaxed max-w-[52ch] mb-8">
                        Carefully paced Himalayan treks, heritage journeys, and private departures backed by verified local guides and transparent pricing.
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('packages.index') }}" class="ab-btn-primary">Browse All Packages</a>
                        <a href="{{ route('calculator.index') }}" class="ab-btn-outline">Estimate Trip Cost</a>
                    </div>
                </div>
            </div>

            <!-- Brand-Outlined Packages Carousel Controls -->
            <div class="flex items-center justify-between gap-4 mb-6">
                <h3 class="font-serif text-2xl sm:text-3xl text-brand-primary">Signature Journeys</h3>
                <div class="flex items-center gap-2.5">
                    <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous packages" class="ab-carousel-btn-light"><i class="fas fa-arrow-left text-sm"></i></button>
                    <button type="button" @click="next()" :disabled="!canNext" aria-label="Next packages" class="ab-carousel-btn-light"><i class="fas fa-arrow-right text-sm"></i></button>
                </div>
            </div>

            <!-- Brand-Outlined Packages Carousel Track -->
            <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-4">
                @forelse ($packages as $package)
                    <article class="ab-carousel-card-light flex-shrink-0 w-[86vw] sm:w-[340px] lg:w-[390px] overflow-hidden flex flex-col snap-start group">
                        <a href="{{ route('packages.show', $package->slug) }}" class="relative h-56 overflow-hidden block">
                            <img src="{{ $package->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $package->name }}" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/70 via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 bg-white/95 text-brand-primary text-[11px] font-bold px-3 py-1 rounded-full shadow-sm tabular-nums">
                                {{ $package->duration_days }}D / {{ $package->duration_nights }}N
                            </span>
                            @if ($package->category)
                                <span class="absolute bottom-3 left-4 text-xs font-semibold text-brand-ivory ab-text-shadow uppercase tracking-wider">{{ $package->category }}</span>
                            @endif
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div>
                                <h4 class="font-serif text-2xl text-brand-primary group-hover:text-brand-accent transition leading-snug">
                                    <a href="{{ route('packages.show', $package->slug) }}">{{ $package->name }}</a>
                                </h4>
                                <p class="text-sm text-brand-muted mt-2 line-clamp-2 leading-relaxed">{{ $package->short_description }}</p>
                            </div>
                            <div class="pt-4 border-t border-brand-primary/10 flex items-center justify-between gap-3">
                                <div class="tabular-nums">
                                    <span class="block text-[11px] uppercase tracking-wider text-brand-muted">From</span>
                                    <span class="text-2xl font-bold text-brand-primary">${{ number_format($package->final_price) }}</span>
                                </div>
                                <a href="{{ route('packages.show', $package->slug) }}" class="ab-btn-primary !py-2 !px-4 text-xs">View Details</a>
                            </div>
                        </div>
                    </article>
                @empty
                    @foreach ([
                        ['title' => 'Everest Base Camp Trek', 'desc' => 'Walk in the footsteps of legends. 14 days of ultimate Himalayan immersion.', 'price' => '$1,299', 'dur' => '14D / 13N', 'img' => 'storage/images/hero-everest.jpg'],
                        ['title' => 'Mustang Forbidden Kingdom', 'desc' => 'Explore the arid, mystical landscapes of Upper Mustang.', 'price' => '$1,899', 'dur' => '10D / 9N', 'img' => 'storage/images/mustang-desert.jpg'],
                        ['title' => 'Rara Lake Wilderness', 'desc' => 'Discover Nepal\'s largest lake, untouched and ethereal.', 'price' => '$1,150', 'dur' => '8D / 7N', 'img' => 'storage/images/pokhara-lake.jpg'],
                    ] as $demo)
                        <article class="ab-carousel-card-light flex-shrink-0 w-[86vw] sm:w-[340px] lg:w-[390px] overflow-hidden flex flex-col snap-start group">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ asset($demo['img']) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $demo['title'] }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/65 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-white/95 text-brand-primary text-[11px] font-bold px-3 py-1 rounded-full shadow-sm">{{ $demo['dur'] }}</span>
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                                <div>
                                    <h4 class="font-serif text-2xl text-brand-primary">{{ $demo['title'] }}</h4>
                                    <p class="text-sm text-brand-muted mt-2">{{ $demo['desc'] }}</p>
                                </div>
                                <div class="pt-4 border-t border-brand-primary/10 flex items-center justify-between gap-3">
                                    <div class="tabular-nums">
                                        <span class="block text-[11px] uppercase tracking-wider text-brand-muted">From</span>
                                        <span class="text-2xl font-bold text-brand-primary">{{ $demo['price'] }}</span>
                                    </div>
                                    <a href="{{ route('packages.index') }}" class="ab-btn-primary !py-2 !px-4 text-xs">Explore</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>

            <div class="mt-6 flex items-center justify-center gap-2" x-show="pageCount > 1" x-cloak>
                <template x-for="i in pageCount" :key="i">
                    <button type="button" @click="goTo(i - 1)" :aria-label="'Go to package slide ' + i"
                        class="ab-dot-light" :class="current === i - 1 ? 'is-active' : 'w-2'"></button>
                </template>
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.outbound.enabled', true))
    <!-- Outbound Tours: Dark Brand-Outlined Carousel -->
    <section id="outbound" data-cms-section="outbound" class="surface-dark bg-brand-dark text-brand-ivory py-24 sm:py-28 px-4 sm:px-6 diagonal-bottom" x-data="abCarousel({ stepRatio: 0.85 })">
        <div class="max-w-[1380px] mx-auto">
            <div class="flex flex-wrap justify-between items-end gap-6 mb-12">
                <div>
                    <p class="text-brand-accent-light text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.outbound.eyebrow') }}</p>
                    <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-white">{{ content('home.outbound.title') }} <span class="italic-accent">{{ content('home.outbound.title_accent') }}</span></h2>
                    <p class="text-brand-muted-dark mt-3 max-w-xl">{{ content('home.outbound.description') }}</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous international tour" class="ab-carousel-btn-dark"><i class="fas fa-arrow-left text-sm"></i></button>
                    <button type="button" @click="next()" :disabled="!canNext" aria-label="Next international tour" class="ab-carousel-btn-dark"><i class="fas fa-arrow-right text-sm"></i></button>
                </div>
            </div>

            <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-4">
                @forelse ($outboundDestinations as $dest)
                    <a href="{{ route('packages.show', $dest->slug) }}"
                        class="ab-carousel-card-dark flex-shrink-0 w-[82vw] sm:w-[300px] lg:w-[320px] h-[400px] relative overflow-hidden group snap-start block">
                        <img src="{{ $dest->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $dest->name }}" loading="lazy">
                        <div class="absolute inset-0 ab-scrim-bottom flex flex-col justify-end p-6">
                            <span class="text-xs font-semibold text-brand-accent-light uppercase tracking-[0.14em] mb-1.5">{{ $dest->duration_days }} Days</span>
                            <h3 class="font-serif text-3xl text-white ab-text-shadow mb-2">{{ $dest->destination ?? $dest->name }}</h3>
                            <div class="flex items-center justify-between pt-3 border-t border-white/15">
                                <span class="text-brand-ivory font-bold text-lg tabular-nums">From ${{ number_format($dest->final_price) }}</span>
                                <span class="text-brand-accent-light text-sm font-semibold group-hover:translate-x-1 transition">Explore →</span>
                            </div>
                        </div>
                    </a>
                @empty
                    @foreach ([
                        ['name' => 'Dubai', 'days' => '5 Days', 'price' => '$1,200', 'img' => 'storage/images/dubai-city.jpg'],
                        ['name' => 'Thailand', 'days' => '6 Days', 'price' => '$900', 'img' => 'storage/images/thailand-beach.jpg'],
                        ['name' => 'Bali', 'days' => '7 Days', 'price' => '$1,100', 'img' => 'storage/images/bali-temple.jpg'],
                        ['name' => 'Japan', 'days' => '10 Days', 'price' => '$2,500', 'img' => 'storage/images/japan-mountain.jpg'],
                        ['name' => 'Bhutan', 'days' => '6 Days', 'price' => '$1,800', 'img' => 'storage/images/bhutan-monastery.jpg'],
                    ] as $demo)
                        <a href="{{ route('packages.index') }}"
                            class="ab-carousel-card-dark flex-shrink-0 w-[82vw] sm:w-[300px] lg:w-[320px] h-[400px] relative overflow-hidden group snap-start block">
                            <img src="{{ asset($demo['img']) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $demo['name'] }}">
                            <div class="absolute inset-0 ab-scrim-bottom flex flex-col justify-end p-6">
                                <span class="text-xs font-semibold text-brand-accent-light uppercase tracking-[0.14em] mb-1.5">{{ $demo['days'] }}</span>
                                <h3 class="font-serif text-3xl text-white ab-text-shadow mb-2">{{ $demo['name'] }}</h3>
                                <div class="flex items-center justify-between pt-3 border-t border-white/15">
                                    <span class="text-brand-ivory font-bold text-lg tabular-nums">From {{ $demo['price'] }}</span>
                                    <span class="text-brand-accent-light text-sm font-semibold">Explore →</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endforelse
            </div>

            <div class="mt-6 flex items-center justify-center gap-2" x-show="pageCount > 1" x-cloak>
                <template x-for="i in pageCount" :key="i">
                    <button type="button" @click="goTo(i - 1)" :aria-label="'Go to outbound slide ' + i"
                        class="ab-dot-dark" :class="current === i - 1 ? 'is-active' : 'w-2'"></button>
                </template>
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.stays.enabled', true))
    <!-- Stays: Brand-Outlined Editorial Cards -->
    <section id="stay" data-cms-section="stays" class="relative py-24 sm:py-28 bg-brand-beige overflow-hidden">
        <div class="relative max-w-[1380px] mx-auto px-4 sm:px-6">
            <div class="text-center mb-14">
                <p class="text-brand-secondary text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.stays.eyebrow') }}</p>
                <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-brand-primary">{{ content('home.stays.title') }} <span class="italic-accent">{{ content('home.stays.title_accent') }}</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7 items-stretch">
                @forelse ($featuredHotels as $hotel)
                    <a href="{{ route('hotels.show', $hotel->slug) }}"
                        class="group ab-card overflow-hidden flex flex-col {{ $loop->iteration === 2 ? 'md:-translate-y-3 border-brand-primary/35 shadow-lg' : '' }}">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $hotel->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $hotel->name }}" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/50 via-transparent to-transparent"></div>
                            <div class="absolute top-4 right-4 {{ $loop->iteration === 2 ? 'bg-brand-secondary text-white' : 'bg-white/95 text-brand-primary' }} px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1 shadow-sm tabular-nums">
                                <i class="fas fa-star {{ $loop->iteration === 2 ? 'text-amber-300' : 'text-amber-500' }} text-[10px]"></i> {{ $hotel->star_rating }}.0
                            </div>
                            @if ($loop->iteration === 2)
                                <div class="absolute top-4 left-4 bg-brand-primary text-white px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">Featured</div>
                            @endif
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start gap-3 mb-2">
                                    <h3 class="font-serif text-2xl text-brand-primary group-hover:text-brand-accent transition">{{ $hotel->name }}</h3>
                                    <p class="text-sm font-bold text-brand-primary tabular-nums shrink-0">${{ number_format($hotel->base_price_per_night) }}<span class="text-xs font-normal text-brand-muted">/nt</span></p>
                                </div>
                                <p class="text-brand-muted text-sm mb-4 flex items-center gap-2"><i class="fas fa-map-marker-alt text-brand-accent"></i> {{ $hotel->city }}, {{ $hotel->country }}</p>
                            </div>
                            <div class="flex gap-3 text-brand-accent text-base pt-3 border-t border-brand-primary/10">
                                @if (is_array($hotel->amenities))
                                    @foreach (array_slice($hotel->amenities, 0, 3) as $amenity)
                                        <i class="fas fa-{{ $amenity === 'wifi' ? 'wifi' : ($amenity === 'pool' ? 'swimming-pool' : 'utensils') }}"></i>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    @foreach ([
                        ['name' => 'Yak & Yeti Hotel', 'price' => '$120', 'loc' => 'Durbar Marg, Kathmandu', 'rating' => '4.9', 'img' => 'storage/images/hotel-luxury.jpg', 'feat' => false],
                        ['name' => 'Hotel Everest View', 'price' => '$250', 'loc' => 'Namche, Solukhumbu', 'rating' => '5.0', 'img' => 'storage/images/hotel-resort.jpg', 'feat' => true],
                        ['name' => 'Boutique Heritage', 'price' => '$80', 'loc' => 'Bhaktapur', 'rating' => '4.7', 'img' => 'storage/images/hotel-boutique.jpg', 'feat' => false],
                    ] as $demo)
                        <a href="{{ route('hotels.index') }}" class="group ab-card overflow-hidden flex flex-col {{ $demo['feat'] ? 'md:-translate-y-3 border-brand-primary/35 shadow-lg' : '' }}">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset($demo['img']) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $demo['name'] }}">
                                <div class="absolute top-4 right-4 {{ $demo['feat'] ? 'bg-brand-secondary text-white' : 'bg-white/95 text-brand-primary' }} px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1 shadow-sm">
                                    <i class="fas fa-star text-amber-400 text-[10px]"></i> {{ $demo['rating'] }}
                                </div>
                                @if ($demo['feat'])
                                    <div class="absolute top-4 left-4 bg-brand-primary text-white px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">Featured</div>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start gap-3 mb-2">
                                    <h3 class="font-serif text-2xl text-brand-primary">{{ $demo['name'] }}</h3>
                                    <p class="text-sm font-bold text-brand-primary tabular-nums">{{ $demo['price'] }}<span class="text-xs font-normal text-brand-muted">/nt</span></p>
                                </div>
                                <p class="text-brand-muted text-sm flex items-center gap-2"><i class="fas fa-map-marker-alt text-brand-accent"></i> {{ $demo['loc'] }}</p>
                            </div>
                        </a>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.transport_gear.enabled', true))
    <!-- Transport & Gear Split -->
    <section data-cms-section="transport_gear" class="bg-white py-24 sm:py-28 px-4 sm:px-6">
        <div class="max-w-[1380px] mx-auto grid lg:grid-cols-2 gap-8">
            <div class="surface-dark bg-brand-dark rounded-[2rem] p-8 sm:p-10 text-brand-ivory relative overflow-hidden min-h-[540px] flex flex-col justify-between group border border-brand-accent-light/30">
                <img src="{{ asset('storage/images/transport-car.jpg') }}" class="bg-img-cover opacity-30 group-hover:scale-105 transition duration-700" alt="">
                <div class="absolute inset-0 ab-scrim-card-dark"></div>
                <div class="relative z-10">
                    <h3 class="font-serif text-3xl sm:text-4xl mb-2 text-white">{{ content('home.transport.title', 'Premium') }} <span class="italic-accent">{{ content('home.transport.title_accent', 'Transport') }}</span></h3>
                    <p class="text-brand-muted-dark mb-7">{{ content('home.transport.description', 'From EVs to Helicopters. Book in seconds.') }}</p>
                    <div class="space-y-3">
                        @forelse (($featuredTransports ?? $transports)->take(3) as $transport)
                            <div class="bg-white/10 border border-brand-accent-light/25 p-4 rounded-2xl flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <i class="fas fa-{{ $transport->type === 'car' ? 'car-side' : ($transport->type === 'helicopter' ? 'helicopter' : 'bus') }} text-xl text-brand-accent-light"></i>
                                    <div class="min-w-0">
                                        <h4 class="font-semibold text-white truncate">{{ $transport->name }}</h4>
                                        <p class="text-xs text-brand-muted-dark truncate">{{ $transport->company_name ?? ucfirst($transport->type) }}</p>
                                    </div>
                                </div>
                                <span class="font-bold text-brand-ivory tabular-nums shrink-0">${{ number_format($transport->price_per_person) }}</span>
                            </div>
                        @empty
                            <div class="bg-white/10 border border-brand-accent-light/25 p-4 rounded-2xl flex items-center justify-between">
                                <div class="flex items-center gap-3.5"><i class="fas fa-car-side text-xl text-brand-accent-light"></i><div><h4 class="font-semibold text-white">Luxury SUV</h4><p class="text-xs text-brand-muted-dark">EV / Land Rover</p></div></div>
                                <span class="font-bold tabular-nums">$120/day</span>
                            </div>
                            <div class="bg-white/10 border border-brand-accent-light/25 p-4 rounded-2xl flex items-center justify-between">
                                <div class="flex items-center gap-3.5"><i class="fas fa-helicopter text-xl text-brand-accent-light"></i><div><h4 class="font-semibold text-white">Helicopter Tour</h4><p class="text-xs text-brand-muted-dark">Everest Heli Drop</p></div></div>
                                <span class="font-bold tabular-nums">$2,500/trip</span>
                            </div>
                            <div class="bg-white/10 border border-brand-accent-light/25 p-4 rounded-2xl flex items-center justify-between">
                                <div class="flex items-center gap-3.5"><i class="fas fa-bus text-xl text-brand-accent-light"></i><div><h4 class="font-semibold text-white">Tourist Bus</h4><p class="text-xs text-brand-muted-dark">AC / Luxury</p></div></div>
                                <span class="font-bold tabular-nums">$25/trip</span>
                            </div>
                        @endforelse
                    </div>
                </div>
                <a href="{{ route('transports.index') }}" class="self-start ab-btn-light mt-8 relative z-10">Book Transport</a>
            </div>

            <div class="bg-brand-beige rounded-[2rem] p-8 sm:p-10 relative overflow-hidden min-h-[540px] flex flex-col justify-between group border-2 border-brand-primary/15">
                <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="bg-img-cover opacity-15 group-hover:scale-105 transition duration-700" alt="">
                <div class="absolute inset-0 bg-brand-beige/90"></div>
                <div class="relative z-10">
                    <h3 class="font-serif text-3xl sm:text-4xl mb-2 text-brand-primary">{{ content('home.gear.title', 'Pro') }} <span class="italic-accent">{{ content('home.gear.title_accent', 'Gear Rental') }}</span></h3>
                    <p class="text-brand-muted mb-7">{{ content('home.gear.description', 'Professional equipment. Delivered to your door.') }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @forelse (($featuredRentals ?? $rentals)->take(2) as $rental)
                            <div class="ab-card p-5">
                                <div class="h-32 bg-brand-offwhite rounded-xl mb-4 overflow-hidden">
                                    <img src="{{ ($rental->images && count($rental->images) > 0) ? asset('storage/' . $rental->images[0]) : asset('storage/images/gear-equipment.jpg') }}"
                                        class="w-full h-full object-cover" alt="{{ $rental->name }}" loading="lazy">
                                </div>
                                <h4 class="font-bold text-brand-primary">{{ $rental->display_name }}</h4>
                                <p class="text-sm text-brand-muted tabular-nums">${{ number_format($rental->price_per_day) }}/day</p>
                            </div>
                        @empty
                            <div class="ab-card p-5">
                                <div class="h-32 bg-brand-offwhite rounded-xl mb-4 overflow-hidden">
                                    <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="w-full h-full object-cover" alt="Down Jacket">
                                </div>
                                <h4 class="font-bold text-brand-primary">Down Jacket</h4>
                                <p class="text-sm text-brand-muted">-20&deg;C Rated &bull; $5/day</p>
                            </div>
                            <div class="ab-card p-5">
                                <div class="h-32 bg-brand-offwhite rounded-xl mb-4 overflow-hidden">
                                    <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="w-full h-full object-cover" alt="Trekking Boots">
                                </div>
                                <h4 class="font-bold text-brand-primary">Trekking Boots</h4>
                                <p class="text-sm text-brand-muted">Waterproof &bull; $4/day</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                <a href="{{ route('rentals.index') }}" class="self-start ab-btn-primary mt-8 relative z-10">Rent Gear</a>
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.guides.enabled', true))
    <!-- Guides: Brand-Outlined Carousel -->
    <section data-cms-section="guides" class="bg-brand-beige py-24 sm:py-28 px-4 sm:px-6 overflow-hidden" x-data="abCarousel({ stepRatio: 0.85 })">
        <div class="max-w-[1380px] mx-auto">
            <div class="flex flex-wrap justify-between items-end gap-6 mb-12">
                <div>
                    <p class="text-brand-secondary text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.guides.eyebrow') }}</p>
                    <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-brand-primary">{{ content('home.guides.title') }} <span class="italic-accent">{{ content('home.guides.title_accent') }}</span></h2>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous guides" class="ab-carousel-btn-light"><i class="fas fa-arrow-left text-sm"></i></button>
                    <button type="button" @click="next()" :disabled="!canNext" aria-label="Next guides" class="ab-carousel-btn-light"><i class="fas fa-arrow-right text-sm"></i></button>
                </div>
            </div>
            <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-4">
                @forelse ($guides->take(8) as $guide)
                    <article class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-80 overflow-hidden flex flex-col snap-start">
                        <div class="h-28 bg-brand-primary relative">
                            @if ($guide->portfolio_images && count($guide->portfolio_images) > 0)
                                <img src="{{ asset('storage/' . $guide->portfolio_images[0]) }}" class="w-full h-full object-cover opacity-50" alt="">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-primary/80 to-transparent"></div>
                            <img src="{{ $guide->profile_image_url }}" class="w-20 h-20 rounded-full border-4 border-white absolute bottom-0 left-6 translate-y-1/2 object-cover shadow-md" alt="{{ $guide->name }}" loading="lazy">
                        </div>
                        <div class="p-6 pt-12 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start gap-2 mb-2">
                                    <div>
                                        <h3 class="font-serif text-xl text-brand-primary">{{ $guide->name }}</h3>
                                        <p class="text-xs text-brand-accent font-semibold">{{ $guide->specializations_list }}</p>
                                    </div>
                                    <span class="text-[11px] bg-emerald-100 text-brand-secondary-dark px-2.5 py-0.5 rounded-full font-semibold shrink-0">Available</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-xs text-brand-muted border-y border-brand-primary/10 py-2.5 my-3 tabular-nums">
                                    <span><i class="fas fa-language mr-1 text-brand-accent"></i>{{ $guide->languages_list }}</span>
                                    <span><i class="fas fa-clock mr-1 text-brand-accent"></i>{{ $guide->years_experience }} yrs</span>
                                    <span><i class="fas fa-star text-amber-500 mr-1"></i>{{ number_format($guide->average_rating, 1) }}</span>
                                </div>
                                <p class="text-sm text-brand-muted line-clamp-3 mb-5">{{ $guide->bio }}</p>
                            </div>
                            <a href="{{ route('guides.show', $guide->slug) }}" class="ab-btn-outline w-full !py-2">Hire Guide</a>
                        </div>
                    </article>
                @empty
                    @foreach ([
                        ['name' => 'Pemba Sherpa', 'role' => 'Mountain Guide', 'status' => 'Available', 'meta' => 'EN / NP • 15 yrs • 4.9', 'bio' => 'Everest summiteer specializing in high-altitude acclimatization and safety.'],
                        ['name' => 'Sita Gurung', 'role' => 'Cultural Tour Guide', 'status' => 'Available', 'meta' => 'EN / FR • 8 yrs • 4.8', 'bio' => 'Expert in Kathmandu Valley heritage and Buddhist philosophy.'],
                        ['name' => 'Rajesh Tamang', 'role' => 'Trekking Porter', 'status' => 'On Trip', 'meta' => 'NP • 12 yrs • 5.0', 'bio' => 'Known for unmatched strength and deep knowledge of mountain flora.'],
                    ] as $demo)
                        <article class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-80 overflow-hidden flex flex-col snap-start">
                            <div class="h-28 bg-brand-primary relative">
                                <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full h-full object-cover opacity-45" alt="">
                                <img src="{{ asset('storage/images/hiking-guide.jpg') }}" class="w-20 h-20 rounded-full border-4 border-white absolute bottom-0 left-6 translate-y-1/2 object-cover shadow-md" alt="{{ $demo['name'] }}">
                            </div>
                            <div class="p-6 pt-12 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start gap-2 mb-2">
                                        <div>
                                            <h3 class="font-serif text-xl text-brand-primary">{{ $demo['name'] }}</h3>
                                            <p class="text-xs text-brand-accent font-semibold">{{ $demo['role'] }}</p>
                                        </div>
                                        <span class="text-[11px] bg-emerald-100 text-brand-secondary-dark px-2.5 py-0.5 rounded-full font-semibold">{{ $demo['status'] }}</span>
                                    </div>
                                    <p class="text-xs text-brand-muted border-y border-brand-primary/10 py-2.5 my-3">{{ $demo['meta'] }}</p>
                                    <p class="text-sm text-brand-muted mb-5">{{ $demo['bio'] }}</p>
                                </div>
                                <a href="{{ route('guides.index') }}" class="ab-btn-outline w-full !py-2">View Guides</a>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.photos.enabled', true))
    <!-- Photography Marketplace: Dark Masonry with Always-Readable Bottom Scrims -->
    <section id="marketplace" data-cms-section="photos" class="surface-dark bg-brand-dark text-brand-ivory py-24 sm:py-28 px-4 sm:px-6">
        <div class="max-w-[1380px] mx-auto">
            <div class="flex flex-wrap justify-between items-end gap-6 mb-12">
                <div>
                    <p class="text-brand-accent-light text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.photos.eyebrow') }}</p>
                    <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-white">{{ content('home.photos.title', 'Through Local') }} <span class="italic-accent">{{ content('home.photos.title_accent') }}</span></h2>
                </div>
                <div class="flex gap-2.5">
                    <a href="{{ route('photos.index') }}" class="ab-btn-light !py-2 !px-5 text-xs">Buy Photos</a>
                    <a href="{{ route('contact.index') }}" class="ab-btn-outline-light !py-2 !px-5 text-xs">Hire Photographer</a>
                </div>
            </div>
            <div class="columns-1 sm:columns-2 lg:columns-4 gap-4 space-y-4">
                @forelse ($featuredPhotos as $photo)
                    <a href="{{ route('photos.show', $photo->id) }}"
                        class="block break-inside-avoid relative rounded-2xl overflow-hidden group border border-brand-accent-light/20 hover:border-brand-accent-light transition mb-4">
                        <img src="{{ $photo->image_url }}" class="w-full transition duration-700 group-hover:scale-105" alt="{{ $photo->title }}" loading="lazy">
                        <div class="absolute inset-0 ab-scrim-bottom flex flex-col justify-end p-5">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-brand-accent-light font-semibold">{{ $photo->category }}</p>
                            <h4 class="font-serif text-xl text-white ab-text-shadow">{{ $photo->title }}</h4>
                            <span class="mt-2 self-start bg-brand-ivory text-brand-dark px-3 py-0.5 rounded-full text-xs font-bold tabular-nums">${{ number_format($photo->price ?? 45) }}</span>
                        </div>
                    </a>
                @empty
                    @foreach ([
                        ['cat' => 'Mountains', 'title' => 'Everest Sunrise', 'price' => '$45', 'img' => 'storage/images/hero-everest.jpg'],
                        ['cat' => 'Culture', 'title' => 'Living Goddess', 'price' => '$35', 'img' => 'storage/images/annapurna.jpg'],
                        ['cat' => 'Wildlife', 'title' => 'Rhino of Chitwan', 'price' => '$40', 'img' => 'storage/images/mustang-desert.jpg'],
                        ['cat' => 'Landscapes', 'title' => 'Annapurna Range', 'price' => '$55', 'img' => 'storage/images/pokhara-lake.jpg'],
                    ] as $demo)
                        <a href="{{ route('photos.index') }}" class="block break-inside-avoid relative rounded-2xl overflow-hidden group border border-brand-accent-light/20 hover:border-brand-accent-light transition mb-4">
                            <img src="{{ asset($demo['img']) }}" class="w-full transition duration-700 group-hover:scale-105" alt="{{ $demo['title'] }}">
                            <div class="absolute inset-0 ab-scrim-bottom flex flex-col justify-end p-5">
                                <p class="text-[11px] uppercase tracking-[0.14em] text-brand-accent-light font-semibold">{{ $demo['cat'] }}</p>
                                <h4 class="font-serif text-xl text-white ab-text-shadow">{{ $demo['title'] }}</h4>
                                <span class="mt-2 self-start bg-brand-ivory text-brand-dark px-3 py-0.5 rounded-full text-xs font-bold">{{ $demo['price'] }}</span>
                            </div>
                        </a>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.tools.enabled', true))
    <!-- Travel Tools: Crisp Light Readability Scrims -->
    <section id="tools" data-cms-section="tools" class="bg-brand-offwhite py-24 sm:py-28 px-4 sm:px-6">
        <div class="max-w-[1380px] mx-auto">
            <div class="text-center mb-14">
                <p class="text-brand-secondary text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.tools.eyebrow') }}</p>
                <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-brand-primary">{{ content('home.tools.title') }} <span class="italic-accent">{{ content('home.tools.title_accent') }}</span></h2>
                <p class="text-brand-muted mt-3 max-w-xl mx-auto">{{ content('home.tools.description', 'Everything you need to plan, budget, and prepare for your journey.') }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'fa-cloud-sun', 'badge' => 'Live', 'badgeClass' => 'bg-blue-50 text-brand-accent', 'img' => 'storage/images/weather-clouds.jpg', 'label' => content('home.tools.card1.label', 'Weather Forecast'), 'value' => content('home.tools.card1.value', '-5°'), 'sub' => content('home.tools.card1.sub', 'Everest')],
                    ['icon' => 'fa-coins', 'badge' => 'FX', 'badgeClass' => 'bg-emerald-50 text-brand-secondary', 'img' => 'storage/images/currency-money.jpg', 'label' => content('home.tools.card2.label', 'Currency Converter'), 'value' => content('home.tools.card2.value', '134'), 'sub' => content('home.tools.card2.sub', 'NPR / USD')],
                    ['icon' => 'fa-passport', 'badge' => content('home.tools.card3.sub', 'On Arrival'), 'badgeClass' => 'bg-amber-50 text-amber-800', 'img' => 'storage/images/passport-visa.jpg', 'label' => content('home.tools.card3.label', 'Visa Guide'), 'value' => content('home.tools.card3.value', '30 Days'), 'sub' => ''],
                    ['icon' => 'fa-calendar-days', 'badge' => content('home.tools.card4.sub', 'Upcoming'), 'badgeClass' => 'bg-brand-beige text-brand-primary', 'img' => 'storage/images/pokhara-lake.jpg', 'label' => content('home.tools.card4.label', 'Festival Calendar'), 'value' => content('home.tools.card4.value', 'Dashain'), 'sub' => ''],
                ] as $tool)
                    <div class="ab-card overflow-hidden relative h-56 group">
                        <img src="{{ asset($tool['img']) }}" class="absolute inset-0 w-full h-full object-cover opacity-15 group-hover:opacity-25 transition" alt="">
                        <div class="absolute inset-0 ab-scrim-card-light"></div>
                        <div class="relative p-6 h-full flex flex-col justify-between">
                            <div class="flex justify-between items-center">
                                <i class="fas {{ $tool['icon'] }} text-2xl text-brand-accent"></i>
                                <span class="text-[11px] px-2.5 py-1 rounded-full font-semibold {{ $tool['badgeClass'] }}">{{ $tool['badge'] }}</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-brand-muted uppercase tracking-[0.12em] mb-1.5">{{ $tool['label'] }}</h4>
                                <div class="flex items-baseline gap-2">
                                    <span class="font-serif text-3xl sm:text-4xl font-bold text-brand-primary tabular-nums">{{ $tool['value'] }}</span>
                                    @if ($tool['sub'])
                                        <span class="text-xs font-medium text-brand-muted">{{ $tool['sub'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.blogs.enabled', true))
    <!-- Blogs: Editorial Layout -->
    <section id="blogs" data-cms-section="blogs" class="bg-white py-24 sm:py-28 px-4 sm:px-6">
        <div class="max-w-[1380px] mx-auto">
            <div class="flex justify-between items-end mb-12 gap-4">
                <div>
                    <p class="text-brand-accent text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.blogs.eyebrow') }}</p>
                    <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-brand-primary">{{ content('home.blogs.title') }} <span class="italic-accent">{{ content('home.blogs.title_accent') }}</span></h2>
                </div>
                <a href="{{ route('blog.index') }}" class="hidden sm:inline-flex ab-btn-outline !py-2">View All Articles →</a>
            </div>
            <div class="grid lg:grid-cols-3 gap-8">
                @if ($recentBlogs->isNotEmpty())
                    @php $featuredBlog = $recentBlogs->shift(); @endphp
                    <a href="{{ route('blog.show', $featuredBlog->slug) }}" class="lg:col-span-2 group block">
                        <div class="relative h-[420px] sm:h-[480px] rounded-[2rem] overflow-hidden border border-brand-primary/15">
                            <img src="{{ $featuredBlog->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $featuredBlog->title }}" loading="lazy">
                            <div class="absolute inset-0 ab-scrim-bottom"></div>
                            <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9">
                                <div class="text-xs text-brand-accent-light font-semibold uppercase tracking-[0.14em] mb-2">{{ $featuredBlog->category }}</div>
                                <h3 class="font-serif text-3xl sm:text-4xl text-white ab-text-shadow leading-tight">{{ $featuredBlog->title }}</h3>
                            </div>
                        </div>
                        <p class="text-brand-muted mt-4 max-w-2xl leading-relaxed">{{ $featuredBlog->excerpt }}</p>
                    </a>
                    <div class="flex flex-col gap-6">
                        @foreach ($recentBlogs->take(3) as $blog)
                            <a href="{{ route('blog.show', $blog->slug) }}" class="group flex gap-4 items-center ab-card p-3">
                                <div class="flex-shrink-0 w-24 h-24 rounded-xl overflow-hidden">
                                    <img src="{{ $blog->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $blog->title }}" loading="lazy">
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-semibold text-brand-accent uppercase tracking-[0.12em] mb-1">{{ $blog->category }}</div>
                                    <h4 class="font-serif text-lg text-brand-primary group-hover:text-brand-accent transition leading-snug line-clamp-2">{{ $blog->title }}</h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <a href="{{ route('blog.index') }}" class="lg:col-span-2 group block">
                        <div class="relative h-[420px] rounded-[2rem] overflow-hidden border border-brand-primary/15">
                            <img src="{{ asset('images/blog-placeholder.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="Everest guide">
                            <div class="absolute inset-0 ab-scrim-bottom"></div>
                            <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9">
                                <div class="text-xs text-brand-accent-light font-semibold uppercase tracking-[0.14em] mb-2">Trekking &bull; 5 Min Read</div>
                                <h3 class="font-serif text-3xl sm:text-4xl text-white ab-text-shadow leading-tight">The Ultimate Guide to Everest Base Camp</h3>
                            </div>
                        </div>
                    </a>
                    <div class="flex flex-col gap-6">
                        @foreach ([
                            ['cat' => 'Culture', 'title' => 'Understanding the Sherpa Way of Life', 'img' => 'storage/images/annapurna.jpg'],
                            ['cat' => 'Food', 'title' => '5 Traditional Dishes You Must Try in Nepal', 'img' => 'storage/images/mustang-desert.jpg'],
                            ['cat' => 'Wildlife', 'title' => 'Chitwan Safari: A Complete Guide', 'img' => 'storage/images/wildlife-safari.jpg'],
                        ] as $demo)
                            <a href="{{ route('blog.index') }}" class="group flex gap-4 items-center ab-card p-3">
                                <div class="flex-shrink-0 w-24 h-24 rounded-xl overflow-hidden">
                                    <img src="{{ asset($demo['img']) }}" class="w-full h-full object-cover" alt="{{ $demo['title'] }}">
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-brand-accent uppercase tracking-[0.12em] mb-1">{{ $demo['cat'] }}</div>
                                    <h4 class="font-serif text-lg text-brand-primary leading-snug">{{ $demo['title'] }}</h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.testimonials.enabled', true))
    <!-- Testimonials -->
    <section data-cms-section="testimonials" class="bg-brand-beige py-24 sm:py-28 overflow-hidden">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 text-center mb-14">
            <p class="text-brand-secondary text-xs font-semibold uppercase tracking-[0.18em]">{{ content('home.testimonials.eyebrow') }}</p>
            <h2 class="text-4xl sm:text-5xl md:text-6xl mt-3 text-brand-primary">{{ content('home.testimonials.title') }} <span class="italic-accent">{{ content('home.testimonials.title_accent') }}</span></h2>
        </div>
        <div class="flex gap-6 marquee-track">
            @php
                $renderTestimonials = $testimonials->isNotEmpty() ? $testimonials : collect([
                    (object) ['testimonial' => 'Every stage of our 14-day Everest trek was thoughtfully paced and effortless.', 'customer_name' => 'John Doe', 'location' => 'Adventure Traveler', 'customer_photo_url' => null, 'rating' => 5],
                    (object) ['testimonial' => 'Booking transport and gear rental together saved us days of planning.', 'customer_name' => 'Sarah Smith', 'location' => 'Solo Trekker', 'customer_photo_url' => null, 'rating' => 5],
                    (object) ['testimonial' => 'Our guide knew every valley and village — Nepal felt like home.', 'customer_name' => 'Mike Brown', 'location' => 'Family Traveler', 'customer_photo_url' => null, 'rating' => 5],
                ]);
                $loopSet = $renderTestimonials->concat($renderTestimonials);
            @endphp
            @foreach ($loopSet as $testimonial)
                <div class="flex-shrink-0 w-[340px] sm:w-96 ab-card p-7">
                    <div class="flex text-amber-500 text-sm mb-4 gap-0.5">
                        @for ($i = 0; $i < max(1, min(5, (int) ($testimonial->rating ?? 5))); $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <p class="text-brand-dark/90 mb-6 text-base leading-relaxed">"{{ $testimonial->testimonial }}"</p>
                    <div class="flex items-center gap-3.5">
                        @if (!empty($testimonial->customer_photo_url))
                            <img src="{{ $testimonial->customer_photo_url }}" class="w-11 h-11 rounded-full object-cover border border-brand-primary/15" alt="{{ $testimonial->customer_name }}">
                        @else
                            <div class="w-11 h-11 rounded-full bg-brand-primary flex items-center justify-center text-white font-bold text-sm">{{ strtoupper(substr($testimonial->customer_name, 0, 1)) }}</div>
                        @endif
                        <div>
                            <h4 class="font-bold text-brand-primary text-sm">{{ $testimonial->customer_name }}</h4>
                            <p class="text-xs text-brand-muted">{{ $testimonial->location ?? 'Traveler' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @if (content_bool('home.partners.enabled', true))
    <!-- Partners Strip -->
    <section data-cms-section="partners" class="surface-dark bg-brand-dark py-16 overflow-hidden relative border-t border-white/10">
        <div class="relative z-10 text-center mb-10 text-brand-muted-dark uppercase tracking-[0.2em] text-xs font-semibold">{{ content('home.partners.title', 'Our Trusted Partners') }}</div>
        <div class="relative z-10 flex gap-16 marquee-track opacity-75 text-brand-ivory">
            @for ($pass = 0; $pass < 2; $pass++)
                <i class="fab fa-airbnb text-4xl sm:text-5xl"></i>
                <i class="fab fa-cc-visa text-4xl sm:text-5xl"></i>
                <i class="fab fa-paypal text-4xl sm:text-5xl"></i>
                <i class="fab fa-stripe text-4xl sm:text-5xl"></i>
                <i class="fab fa-tripadvisor text-4xl sm:text-5xl"></i>
                <i class="fab fa-expeditedssl text-4xl sm:text-5xl"></i>
                <i class="fas fa-plane text-4xl sm:text-5xl"></i>
            @endfor
        </div>
    </section>
    @endif

    <!-- Final CTA with Balanced Dark Alpine Scrim -->
    <section data-cms-section="cta" class="surface-dark relative min-h-[68vh] py-24 flex items-center justify-center text-center bg-cover bg-center" style="background-image: url('{{ media_url(content('home.cta.image')) }}');">
        <div class="absolute inset-0 ab-scrim-hero"></div>
        <div class="relative z-10 text-white max-w-3xl mx-auto px-6">
            <h2 class="text-4xl sm:text-5xl md:text-7xl mb-6 leading-[1.0] ab-text-shadow">
                {{ content('home.cta.title') }} <br><span class="italic-accent">{{ content('home.cta.title_accent') }}</span> {{ content('home.cta.title_suffix') }}
            </h2>
            <p class="text-lg sm:text-xl text-brand-ivory/90 mb-10 max-w-xl mx-auto leading-relaxed ab-text-shadow">{{ content('home.cta.description') }}</p>
            <a href="{{ content('home.cta.button_link', route('packages.index')) }}" class="ab-btn-light !px-10 !py-4 text-base ripple-btn">{{ content('home.cta.button_text') }}</a>
        </div>
    </section>

    <!-- Footer (Unified Single Source of Truth from Branding, Footer & Contact) -->
    @include('frontend.partials.footer', ['seamlessTop' => true])
@endsection

@push('scripts')
<script>
    // Destinations Carousel (database-driven, XSS-safe, brand-outlined)
    const destinations = @json($carouselDestinations);
    const carousel = document.getElementById('destCarousel');
    if (carousel) {
        destinations.forEach(dest => {
            const card = document.createElement('a');
            card.href = dest.url || '#destinations';
            card.className = 'ab-carousel-card-light flex-shrink-0 w-[85vw] sm:w-[440px] lg:w-[540px] h-[360px] sm:h-[430px] overflow-hidden relative group block snap-start';

            const img = document.createElement('img');
            img.src = dest.img || '';
            img.alt = dest.name || 'Destination';
            img.loading = 'lazy';
            img.className = 'w-full h-full object-cover group-hover:scale-105 transition duration-700';

            const scrim = document.createElement('div');
            scrim.className = 'absolute inset-0 ab-scrim-bottom';

            const body = document.createElement('div');
            body.className = 'absolute inset-x-0 bottom-0 p-7 sm:p-9 text-white';

            const label = document.createElement('p');
            label.className = 'text-xs uppercase tracking-[0.18em] text-brand-accent-light font-semibold mb-2';
            label.textContent = 'Destination';

            const heading = document.createElement('h3');
            heading.className = 'font-serif text-3xl sm:text-4xl mb-2 ab-text-shadow';
            heading.textContent = dest.name || '';

            const desc = document.createElement('p');
            desc.className = 'text-sm sm:text-base text-brand-ivory/90 line-clamp-2';
            desc.textContent = dest.desc || '';

            body.appendChild(label);
            body.appendChild(heading);
            body.appendChild(desc);
            card.appendChild(img);
            card.appendChild(scrim);
            card.appendChild(body);
            carousel.appendChild(card);
        });
        window.dispatchEvent(new Event('resize'));
    }

    @if (!empty($isAdminPreview))
        // Live Preview Bridge: highlight sections from Site Editor & allow clicking to edit.
        window.addEventListener('message', (event) => {
            if (event.origin !== window.location.origin) return;
            if (event.data?.type === 'cms:highlight' && event.data.section) {
                document.querySelectorAll('[data-cms-section]').forEach(el => {
                    el.style.outline = '';
                    el.style.outlineOffset = '';
                });
                const target = document.querySelector(`[data-cms-section="${event.data.section}"]`);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    target.style.outline = '4px solid #6B9BF0';
                    target.style.outlineOffset = '-4px';
                }
            }
        });
        document.querySelectorAll('[data-cms-section]').forEach(el => {
            el.addEventListener('click', (e) => {
                if (e.target.closest('a, button, input, select, form')) return;
                window.parent?.postMessage({ type: 'cms:select', section: el.dataset.cmsSection }, window.location.origin);
            });
        });
    @endif
</script>
@endpush
