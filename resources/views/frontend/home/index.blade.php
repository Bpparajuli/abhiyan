@extends('layouts.frontend')

@section('content')
    <!-- Floating Navigation -->
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[95%] max-w-[1500px]">
        <div class="glass-light rounded-full px-8 py-4 flex items-center justify-between shadow-xl">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-[var(--primary)] font-bold text-xl tracking-tight">
                @if (trim((string) content('site.logo', '')) !== '')
                    <img src="{{ media_url(content('site.logo')) }}" alt="{{ content('site.name') }}" class="h-8 w-auto object-contain">
                @else
                    <span class="w-8 h-8 bg-[var(--primary)] rounded-full flex items-center justify-center text-white text-xs">{{ strtoupper(substr(content('site.name', 'A'), 0, 1)) }}</span>
                    {{ content('site.name') }}
                @endif
            </a>
            <ul class="hidden xl:flex items-center gap-6 text-sm font-medium text-gray-700">
                @if (isset($headerMenu) && $headerMenu && $headerMenu->items->isNotEmpty())
                    @foreach ($headerMenu->items as $item)
                        <li><a href="{{ $item->url }}" target="{{ $item->target === '_blank' ? '_blank' : '_self' }}" class="hover:text-[var(--accent)] transition">{{ $item->label }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Packages</a></li>
                    <li><a href="{{ route('destinations.index') }}" class="{{ request()->routeIs('destinations.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Destinations</a></li>
                    <li><a href="{{ route('hotels.index') }}" class="{{ request()->routeIs('hotels.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Hotels</a></li>
                    <li><a href="{{ route('rentals.index') }}" class="{{ request()->routeIs('rentals.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Rentals</a></li>
                    <li><a href="{{ route('guides.index') }}" class="{{ request()->routeIs('guides.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Guides</a></li>
                    <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Blog</a></li>
                    <li><a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.*') ? 'text-[var(--accent)] font-semibold' : '' }} hover:text-[var(--accent)] transition">Contact</a></li>
                @endif
            </ul>
            <div class="flex items-center gap-3">
                @auth
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-sm font-medium text-gray-700">
                            <span class="w-8 h-8 rounded-full bg-[var(--primary)] text-white flex items-center justify-center font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('staff.dashboard') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
                <a href="{{ content('home.hero.button_link', route('booking.checkout')) }}" class="bg-[var(--primary)] text-white px-6 py-2.5 rounded-full text-sm font-semibold ripple-btn hidden sm:inline-block">{{ content('home.hero.button_text') }}</a>
            </div>
        </div>
    </nav>

    <!-- Hero: Cinematic Parallax -->
    <header data-cms-section="hero" class="relative h-[120vh] overflow-hidden">
        <div id="heroBg" class="hero-bg absolute inset-0 w-full h-[140%] -top-[20%]">
            <img src="{{ media_url(content('home.hero.image')) }}" class="w-full h-full object-cover" alt="{{ content('home.hero.title') }}">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-[var(--dark)]"></div>
        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-[90%] max-w-5xl text-center text-white">
            <p class="text-sm tracking-[0.3em] uppercase mb-6 opacity-80 reveal-text">{{ content('home.hero.eyebrow') }}</p>
            <h1 class="display-text reveal-text" style="animation-delay: 0.2s;">
                {{ content('home.hero.title') }}<br><span class="italic-accent">{{ content('home.hero.title_accent') }}</span>
            </h1>
            <p class="mt-8 text-lg max-w-2xl mx-auto opacity-90 font-light reveal-text" style="animation-delay: 0.4s;">
                {{ content('home.hero.description') }}
            </p>
        </div>

        <div class="absolute bottom-32 left-0 right-0 z-20 px-10 hidden md:flex justify-between items-end text-white max-w-[1400px] mx-auto">
            <div data-cms-section="stats" class="flex gap-12">
                <div>
                    <h3 class="text-4xl font-bold counter" data-target="{{ $counterTravelers }}">0</h3>
                    <p class="text-sm opacity-70 uppercase tracking-wider">{{ content('home.stats.travelers_label', 'Travelers') }}</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold counter" data-target="{{ $counterDestinations }}">0</h3>
                    <p class="text-sm opacity-70 uppercase tracking-wider">{{ content('home.stats.destinations_label', 'Destinations') }}</p>
                </div>
            </div>
            <div class="animate-float text-center">
                <i class="fas fa-chevron-down text-2xl opacity-50"></i>
                <p class="text-xs uppercase tracking-widest mt-2 opacity-50">Scroll to Discover</p>
            </div>
        </div>
    </header>

    <!-- Smart Booking Widget -->
    <div class="relative z-30 max-w-6xl mx-auto -mt-24 px-6">
        <div class="bg-white rounded-[2rem] p-6 shadow-2xl border border-gray-100">
            <div class="flex gap-2 border-b border-gray-200 pb-4 mb-6 overflow-x-auto no-scrollbar">
                <a href="{{ route('packages.index') }}" class="px-5 py-2 bg-[var(--primary)] text-white rounded-full text-sm font-medium whitespace-nowrap transition">Packages</a>
                <a href="{{ route('hotels.index') }}" class="px-5 py-2 text-gray-600 hover:bg-gray-100 rounded-full text-sm font-medium whitespace-nowrap transition">Hotels</a>
                <a href="{{ route('transports.index') }}" class="px-5 py-2 text-gray-600 hover:bg-gray-100 rounded-full text-sm font-medium whitespace-nowrap transition">Transport</a>
                <a href="{{ route('rentals.index') }}" class="px-5 py-2 text-gray-600 hover:bg-gray-100 rounded-full text-sm font-medium whitespace-nowrap transition">Gear Rental</a>
                <a href="{{ route('guides.index') }}" class="px-5 py-2 text-gray-600 hover:bg-gray-100 rounded-full text-sm font-medium whitespace-nowrap transition">Guides</a>
            </div>
            <form method="GET" action="{{ route('packages.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Destination</label>
                    <select name="destination" class="w-full mt-2 p-3 bg-gray-50 rounded-xl border border-gray-200 outline-none focus:border-[var(--accent)] text-[var(--primary)]">
                        <option value="">Any destination</option>
                        @foreach ($homeDestinations as $destination)
                            <option value="{{ $destination['slug'] }}" @selected(request('destination') === $destination['slug'])>
                                {{ str_repeat('— ', $destination['depth']) }}{{ $destination['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Duration</label>
                    <select name="duration" class="w-full mt-2 p-3 bg-gray-50 rounded-xl border border-gray-200 outline-none focus:border-[var(--accent)] text-[var(--primary)]">
                        <option value="">Any length</option>
                        @foreach ([3 => 'Up to 3 days', 7 => 'Up to 7 days', 14 => 'Up to 14 days', 30 => 'Up to 30 days'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) request('duration') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Guests</label>
                    <select name="travelers" class="w-full mt-2 p-3 bg-gray-50 rounded-xl border border-gray-200 outline-none focus:border-[var(--accent)] text-[var(--primary)]">
                        <option value="">Any group</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" @selected((string) request('travelers') === (string) $i)>{{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Travel Style</label>
                    @if ($homeCategories->isNotEmpty())
                        <select name="category" class="w-full mt-2 p-3 bg-gray-50 rounded-xl border border-gray-200 outline-none focus:border-[var(--accent)] text-[var(--primary)]">
                            <option value="">Any style</option>
                            @foreach ($homeCategories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    @else
                        <select name="difficulty" class="w-full mt-2 p-3 bg-gray-50 rounded-xl border border-gray-200 outline-none focus:border-[var(--accent)] text-[var(--primary)]">
                            <option value="">Any style</option>
                            @foreach (['easy' => 'Easy', 'moderate' => 'Moderate', 'difficult' => 'Difficult', 'expert' => 'Expert'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('difficulty') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <button type="submit" class="bg-[var(--secondary)] text-white p-3 rounded-xl font-bold w-full hover:bg-[#204129] transition duration-300 ripple-btn flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i> Find Your Adventure
                </button>
            </form>
        </div>
    </div>

    @if (content_bool('home.about.enabled', true))
    <!-- The Ecosystem: Enhanced Dark Bento Grid -->
    <section id="about" data-cms-section="about" class="bg-[var(--dark)] text-white py-40 px-6 diagonal-top mt-20 relative overflow-hidden">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-[var(--accent)] rounded-full filter blur-[150px] opacity-10"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[var(--secondary)] rounded-full filter blur-[150px] opacity-10"></div>

        <div class="max-w-[1400px] mx-auto relative z-10">
            <div class="grid lg:grid-cols-3 gap-6 mb-20 items-end">
                <div class="lg:col-span-2">
                    <span class="text-[var(--accent)] text-sm font-semibold uppercase tracking-widest">{{ content('home.about.eyebrow') }}</span>
                    <h2 class="text-5xl md:text-6xl mt-4 leading-none">{{ content('home.about.title') }} <span class="italic-accent">{{ content('home.about.title_accent') }}</span></h2>
                </div>
                <p class="text-gray-400 text-lg">{{ content('home.about.description') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-6 grid-rows-3 gap-6 auto-rows-[300px]">
                <div class="bento-card glass md:col-span-4 md:row-span-2 rounded-3xl p-10 flex flex-col justify-between relative overflow-hidden group">
                    <img src="{{ asset('storage/images/ai-planning.jpg') }}" class="bg-img-cover opacity-20 group-hover:opacity-30 group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[var(--dark)] via-[var(--dark)]/80 to-transparent"></div>
                    <div class="relative z-10">
                        <span class="text-xs bg-[var(--accent)]/20 text-[var(--accent)] px-3 py-1 rounded-full font-semibold uppercase tracking-wider inline-block mb-4">
                            <i class="fas fa-brain mr-1"></i> AI Powered
                        </span>
                        <h3 class="text-4xl mb-3 max-w-md">{{ content('home.about.card1.title', 'Plan Your Perfect Himalayan Journey in Seconds') }}</h3>
                    </div>
                    <div class="relative z-10 flex items-end justify-between">
                        <div>
                            <p class="text-gray-300 mb-6 max-w-sm">{{ content('home.about.card1.description', 'Tell us your style, let our AI craft the perfect itinerary, routes, and budgets instantly.') }}</p>
                            <a href="{{ content('home.about.card1.button_link', route('calculator.index')) }}" class="inline-flex bg-white text-[var(--dark)] px-6 py-3 rounded-full text-sm font-bold ripple-btn items-center gap-2">
                                <i class="fas fa-wand-magic-sparkles"></i> {{ content('home.about.card1.button_text', 'Plan with AI') }}
                            </a>
                        </div>
                        <div class="hidden lg:block glass-light rounded-2xl p-4 shadow-2xl w-72 transform translate-y-10 group-hover:translate-y-0 transition duration-500 ease-out">
                            <div class="flex items-center gap-2 mb-3 border-b border-gray-200 pb-2">
                                <i class="fas fa-robot text-[var(--accent)]"></i>
                                <span class="text-xs font-bold text-[var(--primary)]">AI ITINERARY PLANNER</span>
                            </div>
                            <p class="text-xs text-gray-600 mb-2 bg-gray-100 p-2 rounded-lg inline-block">I want to trek Everest in 10 days, luxury budget.</p>
                            <div class="bg-[var(--primary)] text-white p-2 rounded-lg text-xs w-fit ml-auto mt-2">
                                Perfect. I've mapped flights, 5-star lodges, and guides.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bento-card glass md:col-span-2 rounded-3xl p-8 flex flex-col justify-between relative overflow-hidden group">
                    <img src="{{ asset('storage/images/currency-money.jpg') }}" class="bg-img-cover opacity-10 group-hover:opacity-20 transition duration-700">
                    <div class="absolute inset-0 bg-[var(--dark)]/60"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-calculator text-3xl text-green-400"></i>
                        <span class="text-xs bg-white/10 px-3 py-1 rounded-full">Live</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-2">{{ content('home.about.card2.title', 'Travel Cost Calculator') }}</h3>
                        <p class="text-gray-400 text-sm mb-4">{{ content('home.about.card2.description', 'Real-time budget estimation.') }}</p>
                        <div class="w-full bg-white/10 h-2 rounded-full overflow-hidden">
                            <div class="bg-green-500 h-full w-3/4 rounded-full"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-xs text-gray-400">
                            <span>Stays & Transport</span>
                            <span>$1,250</span>
                        </div>
                    </div>
                </div>

                <div class="bento-card glass md:col-span-2 rounded-3xl p-8 flex flex-col justify-between relative overflow-hidden group">
                    <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="bg-img-cover opacity-20 group-hover:opacity-40 transition duration-700">
                    <div class="absolute inset-0 bg-[var(--dark)]/60"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-hiking text-3xl text-white"></i>
                        <span class="text-xs bg-green-500/20 text-green-400 px-3 py-1 rounded-full">Premium</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-2">{{ content('home.about.card3.title', 'Trekking Gear Rental') }}</h3>
                        <p class="text-gray-400 text-sm mb-4">{{ content('home.about.card3.description', 'Professional equipment delivered to your hotel.') }}</p>
                        <div class="flex gap-3 text-[var(--accent)] text-xl">
                            <i class="fas fa-suitcase" title="Backpacks"></i>
                            <i class="fas fa-mitten" title="Jackets"></i>
                            <i class="fas fa-tent" title="Camping"></i>
                            <i class="fas fa-shoe-prints" title="Boots"></i>
                        </div>
                    </div>
                </div>

                <div class="bento-card glass md:col-span-2 rounded-3xl p-8 flex flex-col justify-between relative overflow-hidden group">
                    <img src="{{ asset('storage/images/transport-car.jpg') }}" class="bg-img-cover opacity-20 group-hover:opacity-40 transition duration-700">
                    <div class="absolute inset-0 bg-[var(--dark)]/60"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-car-side text-3xl text-white"></i>
                        <span class="text-xs bg-white/10 px-3 py-1 rounded-full">Uber Style</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-2">{{ content('home.about.card4.title', 'Premium Transport') }}</h3>
                        <p class="text-gray-400 text-sm">{{ content('home.about.card4.description', 'EVs, SUVs, Helicopters & Buses.') }}</p>
                    </div>
                </div>

                <div class="bento-card glass md:col-span-2 rounded-3xl p-8 flex flex-col justify-between relative overflow-hidden group">
                    <img src="{{ asset('storage/images/hiking-guide.jpg') }}" class="bg-img-cover opacity-20 group-hover:opacity-40 transition duration-700">
                    <div class="absolute inset-0 bg-[var(--dark)]/60"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-user-tie text-3xl text-white"></i>
                        <span class="text-xs bg-white/10 px-3 py-1 rounded-full">Verified</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-2">{{ content('home.about.card5.title', 'Local Guides & Porters') }}</h3>
                        <p class="text-gray-400 text-sm">{{ content('home.about.card5.description', 'Connect with certified Himalayan experts.') }}</p>
                    </div>
                </div>

                <div class="bento-card glass md:col-span-2 rounded-3xl p-8 flex flex-col justify-between relative overflow-hidden group">
                    <img src="{{ asset('storage/images/hero-everest.jpg') }}" class="bg-img-cover opacity-20 group-hover:opacity-40 transition duration-700">
                    <div class="absolute inset-0 bg-[var(--dark)]/60"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <i class="fas fa-shield-halved text-3xl text-red-400"></i>
                        <span class="text-xs bg-red-500/20 text-red-400 px-3 py-1 rounded-full">24/7</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl mb-2">{{ content('home.about.card6.title', 'Safety & SOS Support') }}</h3>
                        <p class="text-gray-400 text-sm">{{ content('home.about.card6.description', 'Real-time tracking and emergency assistance.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.destinations.enabled', true))
    <!-- Featured Destinations: Horizontal Cinematic Carousel -->
    <section id="destinations" data-cms-section="destinations" class="bg-[var(--beige)] py-32 overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-6 mb-16 flex justify-between items-end">
            <div>
                <span class="text-[var(--secondary)] text-sm font-semibold uppercase tracking-widest">{{ content('home.destinations.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 text-[var(--primary)]">{{ content('home.destinations.title') }} <span class="italic-accent">{{ content('home.destinations.title_accent') }}</span></h2>
            </div>
            <div class="flex gap-4">
                <button id="destPrev" class="w-14 h-14 border border-[var(--primary)] rounded-full flex items-center justify-center hover:bg-[var(--primary)] hover:text-white transition"><i class="fas fa-arrow-left"></i></button>
                <button id="destNext" class="w-14 h-14 border border-[var(--primary)] rounded-full flex items-center justify-center hover:bg-[var(--primary)] hover:text-white transition"><i class="fas fa-arrow-right"></i></button>
            </div>
        </div>
        <div id="destCarousel" class="flex gap-8 overflow-x-auto no-scrollbar scroll-smooth pl-6 pb-6"></div>
    </section>
    @endif

    @if (content_bool('home.packages.enabled', true))
    <!-- Nepal Packages: Magazine Split Layout -->
    <section id="packages" data-cms-section="packages" class="bg-white py-32 px-6">
        <div class="max-w-[1400px] mx-auto grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative h-[800px] rounded-[2rem] overflow-hidden group">
                @if($featuredPackages->isNotEmpty())
                    <img src="{{ $featuredPackages->first()->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $featuredPackages->first()->name }}">
                    <div class="absolute bottom-10 left-10 right-10 glass-light p-6 rounded-2xl flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-widest">Next Departure</p>
                            <h4 class="text-2xl text-[var(--primary)]">{{ $featuredPackages->first()->name }}</h4>
                        </div>
                        <a href="{{ route('packages.show', $featuredPackages->first()->slug) }}" class="bg-[var(--secondary)] text-white px-6 py-3 rounded-full text-sm font-bold ripple-btn">View Details</a>
                    </div>
                @else
                    <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="Annapurna">
                    <div class="absolute bottom-10 left-10 right-10 glass-light p-6 rounded-2xl flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-widest">Next Departure</p>
                            <h4 class="text-2xl text-[var(--primary)]">Annapurna Circuit</h4>
                        </div>
                        <button class="bg-[var(--secondary)] text-white px-6 py-3 rounded-full text-sm font-bold ripple-btn">View Details</button>
                    </div>
                @endif
            </div>
            <div class="lg:pl-10">
                <span class="text-[var(--accent)] text-sm font-semibold uppercase tracking-widest">{{ content('home.packages.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 mb-10 leading-none text-[var(--primary)]">{{ content('home.packages.title') }} <br><span class="italic-accent">{{ content('home.packages.title_accent') }}</span></h2>
                <div class="space-y-12">
                    @forelse($packages->take(3) as $package)
                        <a href="{{ route('packages.show', $package->slug) }}" class="group border-b border-gray-200 pb-8 flex justify-between items-start gap-8 cursor-pointer" style="{{ $loop->last ? 'border: none;' : '' }}">
                            <div class="flex gap-6 items-center">
                                <img src="{{ $package->featured_image_url }}" class="w-24 h-24 rounded-2xl object-cover hidden md:block" alt="{{ $package->name }}">
                                <div>
                                    <h3 class="text-3xl text-[var(--primary)] group-hover:text-[var(--accent)] transition mb-2">{{ $package->name }}</h3>
                                    <p class="text-gray-500 max-w-md">{{ $package->short_description }}</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-3xl font-bold text-[var(--primary)]">${{ number_format($package->final_price) }}</p>
                                <p class="text-xs text-gray-400 uppercase">{{ $package->duration_days }} Days / {{ $package->duration_nights }} Nights</p>
                            </div>
                        </a>
                    @empty
                        <div class="group border-b border-gray-200 pb-8 flex justify-between items-start gap-8 cursor-pointer">
                            <div class="flex gap-6 items-center">
                                <img src="{{ asset('storage/images/hero-everest.jpg') }}" class="w-24 h-24 rounded-2xl object-cover hidden md:block">
                                <div>
                                    <h3 class="text-3xl text-[var(--primary)] group-hover:text-[var(--accent)] transition mb-2">Everest Base Camp Trek</h3>
                                    <p class="text-gray-500 max-w-md">Walk in the footsteps of legends. 14 days of ultimate Himalayan immersion.</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-3xl font-bold text-[var(--primary)]">$1,299</p>
                                <p class="text-xs text-gray-400 uppercase">14 Days / 13 Nights</p>
                            </div>
                        </div>
                        <div class="group border-b border-gray-200 pb-8 flex justify-between items-start gap-8 cursor-pointer">
                            <div class="flex gap-6 items-center">
                                <img src="{{ asset('storage/images/mustang-desert.jpg') }}" class="w-24 h-24 rounded-2xl object-cover hidden md:block">
                                <div>
                                    <h3 class="text-3xl text-[var(--primary)] group-hover:text-[var(--accent)] transition mb-2">Mustang Forbidden Kingdom</h3>
                                    <p class="text-gray-500 max-w-md">Explore the arid, mystical landscapes of Upper Mustang.</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-3xl font-bold text-[var(--primary)]">$1,899</p>
                                <p class="text-xs text-gray-400 uppercase">10 Days / 9 Nights</p>
                            </div>
                        </div>
                        <div class="group flex justify-between items-start gap-8 cursor-pointer">
                            <div class="flex gap-6 items-center">
                                <img src="{{ asset('storage/images/pokhara-lake.jpg') }}" class="w-24 h-24 rounded-2xl object-cover hidden md:block">
                                <div>
                                    <h3 class="text-3xl text-[var(--primary)] group-hover:text-[var(--accent)] transition mb-2">Rara Lake Wilderness</h3>
                                    <p class="text-gray-500 max-w-md">Discover Nepal's largest lake, untouched and ethereal.</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-3xl font-bold text-[var(--primary)]">$1,150</p>
                                <p class="text-xs text-gray-400 uppercase">8 Days / 7 Nights</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    @endif

    @if (content_bool('home.outbound.enabled', true))
    <!-- Outbound Tours: Luxury Magazine Grid -->
    <section id="outbound" data-cms-section="outbound" class="bg-[var(--dark)] text-white py-32 px-6 diagonal-bottom">
        <div class="max-w-[1400px] mx-auto">
            <div class="text-center mb-20">
                <span class="text-[var(--accent)] text-sm font-semibold uppercase tracking-widest">{{ content('home.outbound.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4">{{ content('home.outbound.title') }} <span class="italic-accent">{{ content('home.outbound.title_accent') }}</span></h2>
                <p class="text-gray-400 mt-4 max-w-xl mx-auto">{{ content('home.outbound.description') }}</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @forelse($outboundDestinations as $dest)
                    <div class="group relative h-96 rounded-2xl overflow-hidden cursor-pointer {{ $loop->first ? 'lg:row-span-2' : '' }}">
                        <img src="{{ $dest->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $dest->name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-6">
                            <h3 class="{{ $loop->first ? 'text-3xl' : 'text-xl' }} mb-2">{{ $dest->destination ?? $dest->name }}</h3>
                            <p class="text-sm text-gray-300 mb-4">{{ $dest->duration_days }} Days</p>
                            <span class="text-[var(--accent)] font-bold text-lg">From ${{ number_format($dest->final_price) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="group relative h-96 rounded-2xl overflow-hidden cursor-pointer lg:row-span-2">
                        <img src="{{ asset('storage/images/dubai-city.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-6">
                            <h3 class="text-3xl mb-2">Dubai</h3>
                            <p class="text-sm text-gray-300 mb-4">5 Days &bull; Luxury & Adventure</p>
                            <span class="text-[var(--accent)] font-bold text-lg">From $1,200</span>
                        </div>
                    </div>
                    <div class="group relative h-64 rounded-2xl overflow-hidden cursor-pointer">
                        <img src="{{ asset('storage/images/thailand-beach.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-4">
                            <h3 class="text-xl">Thailand</h3>
                            <span class="text-sm text-[var(--accent)] font-bold">From $900</span>
                        </div>
                    </div>
                    <div class="group relative h-64 rounded-2xl overflow-hidden cursor-pointer">
                        <img src="{{ asset('storage/images/bali-temple.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-4">
                            <h3 class="text-xl">Bali</h3>
                            <span class="text-sm text-[var(--accent)] font-bold">From $1,100</span>
                        </div>
                    </div>
                    <div class="group relative h-64 rounded-2xl overflow-hidden cursor-pointer">
                        <img src="{{ asset('storage/images/japan-mountain.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-4">
                            <h3 class="text-xl">Japan</h3>
                            <span class="text-sm text-[var(--accent)] font-bold">From $2,500</span>
                        </div>
                    </div>
                    <div class="group relative h-64 rounded-2xl overflow-hidden cursor-pointer">
                        <img src="{{ asset('storage/images/bhutan-monastery.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-4">
                            <h3 class="text-xl">Bhutan</h3>
                            <span class="text-sm text-[var(--accent)] font-bold">From $1,800</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @endif

    @if (content_bool('home.stays.enabled', true))
    <!-- Stays: Airbnb Inspired Overlap -->
    <section id="stay" data-cms-section="stays" class="relative py-32 bg-[var(--beige)] overflow-hidden">
        <div class="absolute inset-0 opacity-30">
            <img src="{{ asset('storage/images/pokhara-lake.jpg') }}" class="w-full h-full object-cover blur-3xl" alt="bg">
        </div>
        <div class="relative max-w-[1400px] mx-auto px-6">
            <div class="text-center mb-20">
                <span class="text-[var(--secondary)] text-sm font-semibold uppercase tracking-widest">{{ content('home.stays.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 text-[var(--primary)]">{{ content('home.stays.title') }} <span class="italic-accent">{{ content('home.stays.title_accent') }}</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($featuredHotels as $hotel)
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-lg transition duration-500 hover:shadow-2xl hover:-translate-y-3 {{ $loop->iteration === 2 ? 'z-10 scale-105 shadow-2xl' : 'mt-12' }}">
                        <div class="relative {{ $loop->iteration === 2 ? 'h-72' : 'h-64' }} overflow-hidden">
                            <img src="{{ $hotel->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $hotel->name }}">
                            <div class="absolute top-4 right-4 {{ $loop->iteration === 2 ? 'bg-[var(--secondary)] text-white' : 'bg-white/90' }} px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1"><i class="fas fa-star {{ $loop->iteration === 2 ? 'text-yellow-300' : 'text-yellow-400' }} text-xs"></i> {{ $hotel->star_rating }}.0</div>
                            @if($loop->iteration === 2)
                                <div class="absolute top-4 left-4 bg-[var(--primary)] text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Featured</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="{{ $loop->iteration === 2 ? 'text-2xl' : 'text-xl' }} text-[var(--primary)]">{{ $hotel->name }}</h3>
                                <p class="text-sm font-bold text-[var(--primary)]">${{ number_format($hotel->base_price_per_night) }} <span class="text-xs font-normal text-gray-400">/night</span></p>
                            </div>
                            <p class="text-gray-500 text-sm mb-4 flex items-center gap-2"><i class="fas fa-map-marker-alt text-[var(--accent)]"></i> {{ $hotel->city }}, {{ $hotel->country }}</p>
                            <div class="flex gap-3 text-[var(--accent)] text-lg">
                                @if(is_array($hotel->amenities))
                                    @foreach(array_slice($hotel->amenities, 0, 3) as $amenity)
                                        <i class="fas fa-{{ $amenity === 'wifi' ? 'wifi' : ($amenity === 'pool' ? 'swimming-pool' : 'utensils') }}"></i>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-lg transition duration-500 hover:shadow-2xl hover:-translate-y-3 mt-12">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ asset('storage/images/hotel-luxury.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute top-4 right-4 bg-white/90 px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1"><i class="fas fa-star text-yellow-400 text-xs"></i> 4.9</div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-xl text-[var(--primary)]">Yak & Yeti Hotel</h3>
                                <p class="text-sm font-bold text-[var(--primary)]">$120 <span class="text-xs font-normal text-gray-400">/night</span></p>
                            </div>
                            <p class="text-gray-500 text-sm mb-4 flex items-center gap-2"><i class="fas fa-map-marker-alt text-[var(--accent)]"></i> Durbar Marg, Kathmandu</p>
                            <div class="flex gap-3 text-[var(--accent)] text-lg"><i class="fas fa-wifi"></i><i class="fas fa-swimming-pool"></i><i class="fas fa-utensils"></i></div>
                        </div>
                    </div>
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-2xl transition duration-500 hover:shadow-2xl hover:-translate-y-3 z-10 scale-105">
                        <div class="relative h-72 overflow-hidden">
                            <img src="{{ asset('storage/images/hotel-resort.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute top-4 right-4 bg-[var(--secondary)] text-white px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1"><i class="fas fa-star text-yellow-300 text-xs"></i> 5.0</div>
                            <div class="absolute top-4 left-4 bg-[var(--primary)] text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Featured</div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-2xl text-[var(--primary)]">Hotel Everest View</h3>
                                <p class="text-sm font-bold text-[var(--primary)]">$250 <span class="text-xs font-normal text-gray-400">/night</span></p>
                            </div>
                            <p class="text-gray-500 text-sm mb-4 flex items-center gap-2"><i class="fas fa-map-marker-alt text-[var(--accent)]"></i> Namche, Solukhumbhu</p>
                            <div class="flex gap-3 text-[var(--accent)] text-lg"><i class="fas fa-wifi"></i><i class="fas fa-mountain"></i><i class="fas fa-coffee"></i></div>
                        </div>
                    </div>
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-lg transition duration-500 hover:shadow-2xl hover:-translate-y-3 mt-12">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ asset('storage/images/hotel-boutique.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute top-4 right-4 bg-white/90 px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1"><i class="fas fa-star text-yellow-400 text-xs"></i> 4.7</div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-xl text-[var(--primary)]">Boutique Heritage</h3>
                                <p class="text-sm font-bold text-[var(--primary)]">$80 <span class="text-xs font-normal text-gray-400">/night</span></p>
                            </div>
                            <p class="text-gray-500 text-sm mb-4 flex items-center gap-2"><i class="fas fa-map-marker-alt text-[var(--accent)]"></i> Bhaktapur</p>
                            <div class="flex gap-3 text-[var(--accent)] text-lg"><i class="fas fa-wifi"></i><i class="fas fa-paw"></i><i class="fas fa-car"></i></div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.transport_gear.enabled', true))
    <!-- Transport & Gear: Apple Store Split -->
    <section data-cms-section="transport_gear" class="bg-white py-32 px-6">
        <div class="max-w-[1400px] mx-auto grid lg:grid-cols-2 gap-12">
            <div class="bg-[var(--dark)] rounded-[2rem] p-10 text-white relative overflow-hidden h-[600px] flex flex-col justify-between group">
                <img src="{{ asset('storage/images/transport-car.jpg') }}" class="bg-img-cover opacity-20 group-hover:opacity-30 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-[var(--dark)] to-[var(--dark)]/80"></div>
                <div class="relative z-10">
                    <h3 class="text-4xl mb-4">{{ content('home.transport.title', 'Premium') }} <span class="italic-accent">{{ content('home.transport.title_accent', 'Transport') }}</span></h3>
                    <p class="text-gray-400 mb-8">{{ content('home.transport.description', 'From EVs to Helicopters. Book in seconds.') }}</p>
                    <div class="space-y-4">
                        @forelse(($featuredTransports ?? $transports)->take(3) as $transport)
                            <div class="glass p-4 rounded-2xl flex items-center justify-between cursor-pointer hover:bg-white/10 transition">
                                <div class="flex items-center gap-4">
                                    <i class="fas fa-{{ $transport->type === 'car' ? 'car-side' : ($transport->type === 'helicopter' ? 'helicopter' : 'bus') }} text-2xl text-[var(--accent)]"></i>
                                    <div><h4>{{ $transport->name }}</h4><p class="text-xs text-gray-400">{{ $transport->company_name ?? $transport->type }}</p></div>
                                </div>
                                <span class="font-bold">${{ number_format($transport->price_per_person) }}/trip</span>
                            </div>
                        @empty
                            <div class="glass p-4 rounded-2xl flex items-center justify-between cursor-pointer hover:bg-white/10 transition">
                                <div class="flex items-center gap-4">
                                    <i class="fas fa-car-side text-2xl text-[var(--accent)]"></i>
                                    <div><h4>Luxury SUV</h4><p class="text-xs text-gray-400">Tesla / Land Rover</p></div>
                                </div>
                                <span class="font-bold">$120/day</span>
                            </div>
                            <div class="glass p-4 rounded-2xl flex items-center justify-between cursor-pointer hover:bg-white/10 transition">
                                <div class="flex items-center gap-4">
                                    <i class="fas fa-helicopter text-2xl text-[var(--accent)]"></i>
                                    <div><h4>Helicopter Tour</h4><p class="text-xs text-gray-400">Everest Heli Drop</p></div>
                                </div>
                                <span class="font-bold">$2,500/trip</span>
                            </div>
                            <div class="glass p-4 rounded-2xl flex items-center justify-between cursor-pointer hover:bg-white/10 transition">
                                <div class="flex items-center gap-4">
                                    <i class="fas fa-bus text-2xl text-[var(--accent)]"></i>
                                    <div><h4>Tourist Bus</h4><p class="text-xs text-gray-400">AC / Luxury</p></div>
                                </div>
                                <span class="font-bold">$25/trip</span>
                            </div>
                        @endforelse
                    </div>
                </div>
                <a href="{{ route('transports.index') }}" class="self-start bg-white text-[var(--dark)] px-8 py-3 rounded-full font-bold text-sm ripple-btn relative z-10">Book Transport</a>
            </div>
            <div class="bg-[var(--beige)] rounded-[2rem] p-10 relative overflow-hidden h-[600px] flex flex-col justify-between group border border-gray-200">
                <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="bg-img-cover opacity-10 group-hover:opacity-20 transition duration-700">
                <div class="absolute inset-0 bg-[var(--beige)]/80"></div>
                <div class="relative z-10">
                    <h3 class="text-4xl mb-4 text-[var(--primary)]">{{ content('home.gear.title', 'Pro') }} <span class="italic-accent">{{ content('home.gear.title_accent', 'Gear Rental') }}</span></h3>
                    <p class="text-gray-500 mb-8">{{ content('home.gear.description', 'Professional equipment. Delivered to your door.') }}</p>
                    <div class="grid grid-cols-2 gap-6">
                        @forelse(($featuredRentals ?? $rentals)->take(2) as $rental)
                            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition duration-300 group cursor-pointer">
                                <div class="h-32 bg-gray-100 rounded-xl mb-4 flex items-center justify-center overflow-hidden">
                                    @if($rental->images && count($rental->images) > 0)
                                        <img src="{{ asset('storage/' . $rental->images[0]) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="{{ $rental->name }}">
                                    @else
                                        <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    @endif
                                </div>
                                <h4 class="font-bold text-[var(--primary)]">{{ $rental->display_name }}</h4>
                                <p class="text-sm text-gray-500">${{ number_format($rental->price_per_day) }}/day</p>
                            </div>
                        @empty
                            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition duration-300 group cursor-pointer">
                                <div class="h-32 bg-gray-100 rounded-xl mb-4 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <h4 class="font-bold text-[var(--primary)]">Down Jacket</h4>
                                <p class="text-sm text-gray-500">-20&deg;C Rated &bull; $5/day</p>
                            </div>
                            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition duration-300 group cursor-pointer">
                                <div class="h-32 bg-gray-100 rounded-xl mb-4 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('storage/images/gear-equipment.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <h4 class="font-bold text-[var(--primary)]">Trekking Boots</h4>
                                <p class="text-sm text-gray-500">Waterproof &bull; $4/day</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                <a href="{{ route('rentals.index') }}" class="self-start bg-[var(--primary)] text-white px-8 py-3 rounded-full font-bold text-sm ripple-btn relative z-10">Rent Gear</a>
            </div>
        </div>
    </section>

    @endif

    @if (content_bool('home.guides.enabled', true))
    <!-- Guides: LinkedIn Profile Style -->
    <section data-cms-section="guides" class="bg-[var(--beige)] py-32 px-6 overflow-hidden">
        <div class="max-w-[1400px] mx-auto">
            <div class="text-center mb-20">
                <span class="text-[var(--secondary)] text-sm font-semibold uppercase tracking-widest">{{ content('home.guides.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 text-[var(--primary)]">{{ content('home.guides.title') }} <span class="italic-accent">{{ content('home.guides.title_accent') }}</span></h2>
            </div>
            <div class="flex gap-8 overflow-x-auto no-scrollbar pb-6">
                @forelse($guides->take(6) as $guide)
                    <div class="flex-shrink-0 w-80 bg-white rounded-3xl overflow-hidden shadow-lg group hover:shadow-2xl transition duration-500">
                        <div class="h-32 bg-[var(--primary)] relative">
                            @if($guide->portfolio_images && count($guide->portfolio_images) > 0)
                                <img src="{{ asset('storage/' . $guide->portfolio_images[0]) }}" class="w-full h-full object-cover opacity-60">
                            @else
                                @php $colors = ['var(--primary)', 'var(--secondary)', 'var(--accent)']; @endphp
                                <div class="w-full h-full" style="background: {{ $colors[$loop->index % 3] }}"></div>
                            @endif
                            <img src="{{ $guide->profile_image_url }}" class="w-24 h-24 rounded-full border-4 border-white absolute bottom-0 left-6 translate-y-1/2 object-cover" alt="{{ $guide->name }}">
                        </div>
                        <div class="p-6 pt-12">
                            <div class="flex justify-between items-start mb-2">
                                <div><h3 class="text-xl text-[var(--primary)]">{{ $guide->name }}</h3><p class="text-sm text-[var(--accent)] font-medium">{{ $guide->specializations_list }}</p></div>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-semibold">Available</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-6 border-t border-b py-3 mt-3">
                                <span><i class="fas fa-language mr-1"></i> {{ $guide->languages_list }}</span>
                                <span><i class="fas fa-clock mr-1"></i> {{ $guide->years_experience }} Yrs Exp</span>
                                <span><i class="fas fa-star text-yellow-400 mr-1"></i> {{ number_format($guide->average_rating, 1) }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-6">{{ $guide->bio }}</p>
                            <a href="{{ route('guides.show', $guide->slug) }}" class="w-full block text-center border border-[var(--primary)] text-[var(--primary)] py-2 rounded-full text-sm font-bold hover:bg-[var(--primary)] hover:text-white transition">Hire Guide</a>
                        </div>
                    </div>
                @empty
                    <div class="flex-shrink-0 w-80 bg-white rounded-3xl overflow-hidden shadow-lg group hover:shadow-2xl transition duration-500">
                        <div class="h-32 bg-[var(--primary)] relative">
                            <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full h-full object-cover opacity-60">
                            <img src="{{ asset('storage/images/hiking-guide.jpg') }}" class="w-24 h-24 rounded-full border-4 border-white absolute bottom-0 left-6 translate-y-1/2 object-cover" alt="Guide">
                        </div>
                        <div class="p-6 pt-12">
                            <div class="flex justify-between items-start mb-2">
                                <div><h3 class="text-xl text-[var(--primary)]">Pemba Sherpa</h3><p class="text-sm text-[var(--accent)] font-medium">Mountain Guide</p></div>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-semibold">Available</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-6 border-t border-b py-3 mt-3">
                                <span><i class="fas fa-language mr-1"></i> EN / NP</span>
                                <span><i class="fas fa-mountain mr-1"></i> 15 Yrs Exp</span>
                                <span><i class="fas fa-star text-yellow-400 mr-1"></i> 4.9</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-6">Everest summiteer. Specializes in high-altitude acclimatization and safety.</p>
                            <button class="w-full border border-[var(--primary)] text-[var(--primary)] py-2 rounded-full text-sm font-bold hover:bg-[var(--primary)] hover:text-white transition">Hire Guide</button>
                        </div>
                    </div>
                    <div class="flex-shrink-0 w-80 bg-white rounded-3xl overflow-hidden shadow-lg group hover:shadow-2xl transition duration-500">
                        <div class="h-32 bg-[var(--secondary)] relative">
                            <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full h-full object-cover opacity-60">
                            <img src="{{ asset('storage/images/hiking-guide.jpg') }}" class="w-24 h-24 rounded-full border-4 border-white absolute bottom-0 left-6 translate-y-1/2 object-cover" alt="Guide">
                        </div>
                        <div class="p-6 pt-12">
                            <div class="flex justify-between items-start mb-2">
                                <div><h3 class="text-xl text-[var(--primary)]">Sita Gurung</h3><p class="text-sm text-[var(--accent)] font-medium">Cultural Tour Guide</p></div>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-semibold">Available</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-6 border-t border-b py-3 mt-3">
                                <span><i class="fas fa-language mr-1"></i> EN / FR</span>
                                <span><i class="fas fa-map-marker-alt mr-1"></i> 8 Yrs Exp</span>
                                <span><i class="fas fa-star text-yellow-400 mr-1"></i> 4.8</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-6">Expert in Kathmandu Valley heritage and Buddhist philosophy.</p>
                            <button class="w-full border border-[var(--primary)] text-[var(--primary)] py-2 rounded-full text-sm font-bold hover:bg-[var(--primary)] hover:text-white transition">Hire Guide</button>
                        </div>
                    </div>
                    <div class="flex-shrink-0 w-80 bg-white rounded-3xl overflow-hidden shadow-lg group hover:shadow-2xl transition duration-500">
                        <div class="h-32 bg-[var(--accent)] relative">
                            <img src="{{ asset('storage/images/mustang-desert.jpg') }}" class="w-full h-full object-cover opacity-60">
                            <img src="{{ asset('storage/images/hiking-guide.jpg') }}" class="w-24 h-24 rounded-full border-4 border-white absolute bottom-0 left-6 translate-y-1/2 object-cover" alt="Guide">
                        </div>
                        <div class="p-6 pt-12">
                            <div class="flex justify-between items-start mb-2">
                                <div><h3 class="text-xl text-[var(--primary)]">Rajesh Tamang</h3><p class="text-sm text-[var(--accent)] font-medium">Trekking Porter</p></div>
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full font-semibold">On Trip</span>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-6 border-t border-b py-3 mt-3">
                                <span><i class="fas fa-language mr-1"></i> NP</span>
                                <span><i class="fas fa-hiking mr-1"></i> 12 Yrs Exp</span>
                                <span><i class="fas fa-star text-yellow-400 mr-1"></i> 5.0</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-6">Known for unmatched strength and deep knowledge of flora.</p>
                            <button class="w-full border border-[var(--primary)] text-[var(--primary)] py-2 rounded-full text-sm font-bold hover:bg-[var(--primary)] hover:text-white transition">Hire Porter</button>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @endif

    @if (content_bool('home.photos.enabled', true))
    <!-- Photography Marketplace: Pinterest Masonry -->
    <section id="marketplace" data-cms-section="photos" class="bg-[var(--dark)] text-white py-32 px-6">
        <div class="max-w-[1400px] mx-auto">
            <div class="flex justify-between items-end mb-16">
                <div>
                <span class="text-[var(--accent)] text-sm font-semibold uppercase tracking-widest">{{ content('home.photos.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4">{{ content('home.photos.title', 'Through Local') }} <span class="italic-accent">{{ content('home.photos.title_accent') }}</span></h2>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('photos.index') }}" class="text-sm glass px-4 py-2 rounded-full hover:bg-white/20">Buy Photos</a>
                    <button class="text-sm glass px-4 py-2 rounded-full hover:bg-white/20">Hire Photographer</button>
                </div>
            </div>
            <div class="columns-1 md:columns-3 lg:columns-4 gap-4 space-y-4">
                @forelse($featuredPhotos as $photo)
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ $photo->image_url }}" class="w-full transition duration-700 group-hover:scale-110" alt="{{ $photo->title }}">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">{{ $photo->category }}</p>
                            <h4 class="text-xl">{{ $photo->title }}</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">${{ number_format($photo->price ?? 45) }}</button>
                        </div>
                    </div>
                @empty
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/hero-everest.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Mountains</p>
                            <h4 class="text-xl">Everest Sunrise</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$45</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Culture</p>
                            <h4 class="text-xl">Living Goddess</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$35</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/mustang-desert.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Wildlife</p>
                            <h4 class="text-xl">Rhino of Chitwan</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$40</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Landscapes</p>
                            <h4 class="text-xl">Annapurna Range</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$55</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/pokhara-lake.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Festivals</p>
                            <h4 class="text-xl">Prayer Flags</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$30</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/wildlife-safari.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Adventure</p>
                            <h4 class="text-xl">Jungle Safari</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$50</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/pokhara-lake.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Temples</p>
                            <h4 class="text-xl">Boudhanath Stupa</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$45</button>
                        </div>
                    </div>
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden group cursor-pointer mb-4">
                        <img src="{{ asset('storage/images/pokhara-lake.jpg') }}" class="w-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <p class="text-xs uppercase tracking-widest text-gray-300">Lakes</p>
                            <h4 class="text-xl">Phewa Lake Reflection</h4>
                            <button class="mt-4 self-start bg-white text-black px-4 py-1 rounded-full text-xs font-bold">$35</button>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @endif

    @if (content_bool('home.tools.enabled', true))
    <!-- Travel Tools: SaaS Dashboard Widgets -->
    <section id="tools" data-cms-section="tools" class="bg-[var(--off-white)] py-32 px-6">
        <div class="max-w-[1400px] mx-auto">
            <div class="text-center mb-20">
                <span class="text-[var(--secondary)] text-sm font-semibold uppercase tracking-widest">{{ content('home.tools.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 text-[var(--primary)]">{{ content('home.tools.title') }} <span class="italic-accent">{{ content('home.tools.title_accent') }}</span></h2>
                <p class="text-gray-500 mt-4 max-w-xl mx-auto">{{ content('home.tools.description', 'Everything you need to plan, budget, and prepare for your journey.') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 group relative h-64">
                    <img src="{{ asset('storage/images/weather-clouds.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:opacity-30 transition">
                    <div class="absolute inset-0 bg-white/50"></div>
                    <div class="relative p-6 h-full flex flex-col justify-between">
                        <div class="flex justify-between items-center">
                            <i class="fas fa-cloud-sun text-3xl text-[var(--accent)] group-hover:scale-110 transition"></i>
                            <span class="text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full font-semibold">Live</span>
                        </div>
                        <div>
                            <h4 class="text-sm text-gray-600 uppercase tracking-wider mb-2">{{ content('home.tools.card1.label', 'Weather Forecast') }}</h4>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-[var(--primary)]">{{ content('home.tools.card1.value', '-5°') }}</span>
                                <span class="text-sm text-gray-500 mb-1">{{ content('home.tools.card1.sub', 'Everest') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 group relative h-64">
                    <img src="{{ asset('storage/images/currency-money.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:opacity-30 transition">
                    <div class="absolute inset-0 bg-white/50"></div>
                    <div class="relative p-6 h-full flex flex-col justify-between">
                        <div class="flex justify-between items-center">
                            <i class="fas fa-coins text-3xl text-[var(--accent)] group-hover:scale-110 transition"></i>
                            <span class="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full font-semibold">FX</span>
                        </div>
                        <div>
                            <h4 class="text-sm text-gray-600 uppercase tracking-wider mb-2">{{ content('home.tools.card2.label', 'Currency Converter') }}</h4>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-[var(--primary)]">{{ content('home.tools.card2.value', '134') }}</span>
                                <span class="text-sm text-gray-500 mb-1">{{ content('home.tools.card2.sub', 'NPR / USD') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 group relative h-64">
                    <img src="{{ asset('storage/images/passport-visa.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:opacity-30 transition">
                    <div class="absolute inset-0 bg-white/50"></div>
                    <div class="relative p-6 h-full flex flex-col justify-between">
                        <div class="flex justify-between items-center">
                            <i class="fas fa-passport text-3xl text-[var(--accent)] group-hover:scale-110 transition"></i>
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full font-semibold">{{ content('home.tools.card3.sub', 'On Arrival') }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm text-gray-600 uppercase tracking-wider mb-2">{{ content('home.tools.card3.label', 'Visa Guide') }}</h4>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-[var(--primary)]">{{ content('home.tools.card3.value', '30 Days') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 group relative h-64">
                    <img src="{{ asset('storage/images/pokhara-lake.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:opacity-30 transition">
                    <div class="absolute inset-0 bg-white/50"></div>
                    <div class="relative p-6 h-full flex flex-col justify-between">
                        <div class="flex justify-between items-center">
                            <i class="fas fa-pray text-3xl text-[var(--accent)] group-hover:scale-110 transition"></i>
                            <span class="text-xs bg-purple-100 text-purple-600 px-3 py-1 rounded-full font-semibold">{{ content('home.tools.card4.sub', 'Upcoming') }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm text-gray-600 uppercase tracking-wider mb-2">{{ content('home.tools.card4.label', 'Festival Calendar') }}</h4>
                            <div class="flex items-end gap-2">
                                <span class="text-2xl font-bold text-[var(--primary)]">{{ content('home.tools.card4.value', 'Dashain') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if (content_bool('home.blogs.enabled', true))
    <!-- Blogs: Editorial Magazine Layout -->
    <section id="blogs" data-cms-section="blogs" class="bg-white py-32 px-6">
        <div class="max-w-[1400px] mx-auto">
            <div class="flex justify-between items-end mb-16">
                <div>
                <span class="text-[var(--accent)] text-sm font-semibold uppercase tracking-widest">{{ content('home.blogs.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 text-[var(--primary)]">{{ content('home.blogs.title') }} <span class="italic-accent">{{ content('home.blogs.title_accent') }}</span></h2>
                </div>
                <a href="{{ route('blog.index') }}" class="hidden md:flex items-center gap-2 text-[var(--primary)] font-semibold hover:text-[var(--accent)] transition">View All Articles <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="grid lg:grid-cols-3 gap-8">
                @if($recentBlogs->isNotEmpty())
                    @php $featuredBlog = $recentBlogs->shift(); @endphp
                    <div class="lg:col-span-2 group cursor-pointer">
                        <a href="{{ route('blog.show', $featuredBlog->slug) }}">
                            <div class="relative h-[500px] rounded-[2rem] overflow-hidden">
                                <img src="{{ $featuredBlog->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $featuredBlog->title }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            </div>
                            <div class="mt-6">
                                <div class="flex gap-4 text-xs text-gray-500 uppercase tracking-wider mb-3">
                                    <span>{{ $featuredBlog->category }}</span> <span>&bull;</span> <span>5 Min Read</span>
                                </div>
                                <h3 class="text-4xl text-[var(--primary)] group-hover:text-[var(--accent)] transition mb-3 leading-tight">{{ $featuredBlog->title }}</h3>
                                <p class="text-gray-500 max-w-2xl">{{ $featuredBlog->excerpt }}</p>
                            </div>
                        </a>
                    </div>
                    <div class="flex flex-col gap-8">
                        @foreach($recentBlogs->take(3) as $blog)
                            <a href="{{ route('blog.show', $blog->slug) }}" class="group cursor-pointer flex gap-4">
                                <div class="flex-shrink-0 w-32 h-32 rounded-2xl overflow-hidden">
                                    <img src="{{ $blog->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="{{ $blog->title }}">
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">{{ $blog->category }}</div>
                                    <h4 class="text-xl text-[var(--primary)] group-hover:text-[var(--accent)] transition leading-tight">{{ $blog->title }}</h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="lg:col-span-2 group cursor-pointer">
                        <div class="relative h-[500px] rounded-[2rem] overflow-hidden">
                            <img src="{{ asset('storage/images/blog-placeholder.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        </div>
                        <div class="mt-6">
                            <div class="flex gap-4 text-xs text-gray-500 uppercase tracking-wider mb-3">
                                <span>Trekking</span> <span>&bull;</span> <span>5 Min Read</span>
                            </div>
                            <h3 class="text-4xl text-[var(--primary)] group-hover:text-[var(--accent)] transition mb-3 leading-tight">The Ultimate Guide to Everest Base Camp</h3>
                            <p class="text-gray-500 max-w-2xl">Discover the hidden challenges and breathtaking moments of the world's most famous trek.</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-8">
                        <div class="group cursor-pointer flex gap-4">
                            <div class="flex-shrink-0 w-32 h-32 rounded-2xl overflow-hidden">
                                <img src="{{ asset('storage/images/annapurna.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Culture</div>
                                <h4 class="text-xl text-[var(--primary)] group-hover:text-[var(--accent)] transition leading-tight">Understanding the Sherpa Way of Life</h4>
                            </div>
                        </div>
                        <div class="group cursor-pointer flex gap-4">
                            <div class="flex-shrink-0 w-32 h-32 rounded-2xl overflow-hidden">
                                <img src="{{ asset('storage/images/mustang-desert.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Food</div>
                                <h4 class="text-xl text-[var(--primary)] group-hover:text-[var(--accent)] transition leading-tight">5 Traditional Dishes You Must Try in Nepal</h4>
                            </div>
                        </div>
                        <div class="group cursor-pointer flex gap-4">
                            <div class="flex-shrink-0 w-32 h-32 rounded-2xl overflow-hidden">
                                <img src="{{ asset('storage/images/wildlife-safari.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Wildlife</div>
                                <h4 class="text-xl text-[var(--primary)] group-hover:text-[var(--accent)] transition leading-tight">Chitwan Safari: A Complete Guide</h4>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @endif

    @if (content_bool('home.testimonials.enabled', true))
    <!-- Testimonials: Auto-scrolling Glass Cards -->
    <section data-cms-section="testimonials" class="bg-[var(--beige)] py-32 overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-6 text-center mb-16">
                <span class="text-[var(--secondary)] text-sm font-semibold uppercase tracking-widest">{{ content('home.testimonials.eyebrow') }}</span>
                <h2 class="text-5xl md:text-6xl mt-4 text-[var(--primary)]">{{ content('home.testimonials.title') }} <span class="italic-accent">{{ content('home.testimonials.title_accent') }}</span></h2>
        </div>
        <div class="flex gap-6 marquee-track">
            @forelse($testimonials as $testimonial)
                <div class="flex-shrink-0 w-96 bg-white rounded-3xl p-8 shadow-sm">
                    <div class="flex text-yellow-400 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 text-lg">"{{ $testimonial->testimonial }}"</p>
                    <div class="flex items-center gap-4">
                        @if($testimonial->customer_photo_url)
                            <img src="{{ $testimonial->customer_photo_url }}" class="w-12 h-12 rounded-full" alt="{{ $testimonial->customer_name }}">
                        @else
                            <div class="w-12 h-12 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-bold">{{ substr($testimonial->customer_name, 0, 1) }}</div>
                        @endif
                        <div><h4 class="font-bold text-[var(--primary)]">{{ $testimonial->customer_name }}</h4><p class="text-sm text-gray-400">{{ $testimonial->location ?? 'Traveler' }}</p></div>
                    </div>
                </div>
                @if($loop->last && $testimonials->count() < 6)
                    @for($i = 0; $i < 6 - $testimonials->count(); $i++)
                        <div class="flex-shrink-0 w-96 bg-white rounded-3xl p-8 shadow-sm">
                            <div class="flex text-yellow-400 mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="text-gray-600 mb-6 text-lg">"The AI trip planner perfectly organized my 14-day Everest trek. Every detail was flawless!"</p>
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('images/testimonial-placeholder.jpg') }}" class="w-12 h-12 rounded-full">
                                <div><h4 class="font-bold text-[var(--primary)]">John Doe</h4><p class="text-sm text-gray-400">Adventure Traveler</p></div>
                            </div>
                        </div>
                    @endfor
                @endif
            @empty
                <div class="flex-shrink-0 w-96 bg-white rounded-3xl p-8 shadow-sm">
                    <div class="flex text-yellow-400 mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-600 mb-6 text-lg">"The AI trip planner perfectly organized my 14-day Everest trek. Every detail was flawless!"</p>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/testimonial-placeholder.jpg') }}" class="w-12 h-12 rounded-full">
                        <div><h4 class="font-bold text-[var(--primary)]">John Doe</h4><p class="text-sm text-gray-400">Adventure Traveler</p></div>
                    </div>
                </div>
                <div class="flex-shrink-0 w-96 bg-white rounded-3xl p-8 shadow-sm">
                    <div class="flex text-yellow-400 mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-600 mb-6 text-lg">"Booking transport and gear rental was so easy. The quality of equipment was top-notch."</p>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/testimonial-placeholder.jpg') }}" class="w-12 h-12 rounded-full">
                        <div><h4 class="font-bold text-[var(--primary)]">Sarah Smith</h4><p class="text-sm text-gray-400">Solo Trekker</p></div>
                    </div>
                </div>
                <div class="flex-shrink-0 w-96 bg-white rounded-3xl p-8 shadow-sm">
                    <div class="flex text-yellow-400 mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-600 mb-6 text-lg">"Our guide was incredibly knowledgeable. Abhiyan Global made Nepal feel like home."</p>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/testimonial-placeholder.jpg') }}" class="w-12 h-12 rounded-full">
                        <div><h4 class="font-bold text-[var(--primary)]">Mike Brown</h4><p class="text-sm text-gray-400">Family Traveler</p></div>
                    </div>
                </div>
            @endforelse
            @if($testimonials->count() > 0)
                @for($i = 0; $i < 3; $i++)
                    <div class="flex-shrink-0 w-96 bg-white rounded-3xl p-8 shadow-sm">
                        <div class="flex text-yellow-400 mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-600 mb-6 text-lg">"{{ $testimonials[$i % $testimonials->count()]->testimonial }}"</p>
                        <div class="flex items-center gap-4">
                            @if($testimonials[$i % $testimonials->count()]->customer_photo_url)
                                <img src="{{ $testimonials[$i % $testimonials->count()]->customer_photo_url }}" class="w-12 h-12 rounded-full">
                            @else
                                <div class="w-12 h-12 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-bold">{{ substr($testimonials[$i % $testimonials->count()]->customer_name, 0, 1) }}</div>
                            @endif
                            <div><h4 class="font-bold text-[var(--primary)]">{{ $testimonials[$i % $testimonials->count()]->customer_name }}</h4><p class="text-sm text-gray-400">{{ $testimonials[$i % $testimonials->count()]->location ?? 'Traveler' }}</p></div>
                        </div>
                    </div>
                @endfor
            @endif
        </div>
    </section>

    @endif

    @if (content_bool('home.partners.enabled', true))
    <!-- Partners: Minimal Logo Marquee -->
    <section data-cms-section="partners" class="bg-[var(--dark)] py-20 overflow-hidden relative">
        <img src="{{ asset('storage/images/weather-clouds.jpg') }}" class="bg-img-cover opacity-10">
        <div class="relative z-10 text-center mb-12 text-white/50 uppercase tracking-widest text-sm">{{ content('home.partners.title', 'Our Trusted Partners') }}</div>
        <div class="relative z-10 flex gap-16 marquee-track opacity-60 text-white">
            <i class="fab fa-airbnb text-5xl"></i>
            <i class="fab fa-cc-visa text-5xl"></i>
            <i class="fab fa-paypal text-5xl"></i>
            <i class="fab fa-stripe text-5xl"></i>
            <i class="fab fa-tripadvisor text-5xl"></i>
            <i class="fab fa-expeditedssl text-5xl"></i>
            <i class="fas fa-plane text-5xl"></i>
            <i class="fab fa-airbnb text-5xl"></i>
            <i class="fab fa-cc-visa text-5xl"></i>
            <i class="fab fa-paypal text-5xl"></i>
            <i class="fab fa-stripe text-5xl"></i>
            <i class="fab fa-tripadvisor text-5xl"></i>
            <i class="fab fa-expeditedssl text-5xl"></i>
            <i class="fas fa-plane text-5xl"></i>
        </div>
    </section>

    @endif

    <!-- Final CTA: Parallax Fixed -->
    <section data-cms-section="cta" class="relative h-[80vh] flex items-center justify-center text-center bg-fixed bg-cover bg-center" style="background-image: url('{{ media_url(content('home.cta.image')) }}');">
        <div class="absolute inset-0 bg-black/60"></div>
        <div class="relative z-10 text-white max-w-3xl mx-auto px-6">
            <h2 class="text-5xl md:text-7xl mb-6 leading-none">{{ content('home.cta.title') }} <br><span class="italic-accent">{{ content('home.cta.title_accent') }}</span> {{ content('home.cta.title_suffix') }}</h2>
            <p class="text-xl opacity-80 mb-10 max-w-xl mx-auto">{{ content('home.cta.description') }}</p>
            <a href="{{ content('home.cta.button_link', route('packages.index')) }}" class="inline-block bg-white text-[var(--primary)] px-10 py-4 rounded-full font-bold text-lg hover:bg-[var(--accent)] hover:text-white transition duration-300 ripple-btn">{{ content('home.cta.button_text') }}</a>
        </div>
    </section>

    <!-- Footer (Unified Single Source of Truth from Branding, Footer & Contact) -->
    @include('frontend.partials.footer', ['seamlessTop' => true])
@endsection

@push('scripts')
<script>
    // Destinations Carousel (database-driven)
    const destinations = @json($carouselDestinations);

    const carousel = document.getElementById('destCarousel');
    if (carousel) {
        destinations.forEach(dest => {
            const card = document.createElement('div');
            card.className = 'flex-shrink-0 w-[80vw] md:w-[600px] h-[400px] md:h-[500px] rounded-[2rem] overflow-hidden relative group cursor-pointer';
            card.style.scrollSnapAlign = 'center';
            if (dest.url) {
                card.addEventListener('click', () => window.location.href = dest.url);
            }
            card.innerHTML = `
                <img src="${dest.img}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="${dest.name}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-10 left-10 text-white">
                    <p class="text-sm uppercase tracking-widest opacity-70 mb-2">Destination</p>
                    <h3 class="text-5xl mb-2">${dest.name}</h3>
                    <p class="text-lg opacity-80">${dest.desc}</p>
                </div>
            `;
            carousel.appendChild(card);
        });
    }

    const destNext = document.getElementById('destNext');
    const destPrev = document.getElementById('destPrev');
    if (destNext) destNext.addEventListener('click', () => carousel.scrollBy({ left: 632, behavior: 'smooth' }));
    if (destPrev) destPrev.addEventListener('click', () => carousel.scrollBy({ left: -632, behavior: 'smooth' }));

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
                    target.style.outline = '4px solid #4f46e5';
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
