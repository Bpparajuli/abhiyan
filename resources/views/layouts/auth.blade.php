@php
    $siteName = trim((string) content('site.name', config('app.name', 'Abhiyan'))) ?: 'Abhiyan';
    $siteLogo = trim((string) content('site.logo', ''));
    $hasAmaDablam = \Illuminate\Support\Facades\Storage::disk('public')->exists('media/ama-dablam.jpg');
    $authImageUrl = $hasAmaDablam
        ? asset('storage/media/ama-dablam.jpg')
        : media_url(content('home.hero.image'));
    $authImageCaption = $hasAmaDablam ? 'Ama Dablam · Khumbu Region, Nepal' : 'Himalayan Journeys · Nepal';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In') — {{ $siteName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    @include('partials.assets')
    <style>
        @keyframes authHeroSettle {
            from { transform: scale(1.05); opacity: 0.82; }
            to { transform: scale(1); opacity: 1; }
        }
        .auth-hero-img {
            animation: authHeroSettle 1.1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .auth-scrim {
            background:
                linear-gradient(180deg, rgba(5, 10, 20, 0.52) 0%, rgba(5, 10, 20, 0.16) 40%, rgba(0, 25, 72, 0.90) 100%);
        }
        @media (prefers-reduced-motion: reduce) {
            .auth-hero-img { animation: none !important; opacity: 1 !important; transform: none !important; }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-brand-offwhite text-brand-dark font-sans antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[1.15fr_1fr]">
        {{-- Left Visual Showcase Panel --}}
        <aside class="relative overflow-hidden bg-brand-dark flex flex-col justify-between p-6 sm:p-10 lg:p-12 min-h-[210px] sm:min-h-[260px] lg:min-h-screen">
            <img src="{{ $authImageUrl }}" alt="{{ $authImageCaption }}"
                class="auth-hero-img absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 auth-scrim" aria-hidden="true"></div>

            {{-- Brand Lockup --}}
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2.5 text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent-light rounded-lg py-1">
                    @if ($siteLogo !== '')
                        <img src="{{ media_url($siteLogo) }}" alt="{{ $siteName }}" class="h-9 w-auto object-contain brightness-0 invert">
                    @else
                        <svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0" aria-hidden="true">
                            <circle cx="18" cy="18" r="17" fill="#002366" stroke="rgba(244,241,234,0.35)" stroke-width="1" />
                            <path d="M8 24.5L15.4 13.5L19.8 19.8L22.9 15.8L28 24.5H8Z" stroke="#F4F1EA" stroke-width="1.6" stroke-linejoin="round" />
                            <path d="M13.2 17L15.4 13.5L17.4 16.4" stroke="#6B9BF0" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="font-serif text-2xl font-semibold tracking-[-0.02em] text-brand-ivory">{{ $siteName }}</span>
                    @endif
                </a>
                <a href="{{ route('home') }}"
                    class="lg:hidden inline-flex items-center gap-1.5 text-xs font-semibold text-brand-ivory/90 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Website
                </a>
            </div>

            {{-- Editorial Statement --}}
            <div class="relative z-10 max-w-lg mt-auto pt-12 lg:pt-0">
                <h2 class="font-serif text-2xl sm:text-3xl lg:text-[2.75rem] lg:leading-[1.08] font-semibold tracking-[-0.025em] text-white ab-text-shadow">
                    Your gateway to<br class="hidden lg:inline">
                    <span class="italic font-normal text-brand-accent-light">the Himalayas.</span>
                </h2>
                <p class="hidden lg:block mt-4 text-sm sm:text-base text-brand-ivory/85 leading-relaxed max-w-md">
                    Manage journeys, bookings, guides, and stories across Nepal from one unified workspace.
                </p>
                <div class="mt-5 lg:mt-8 pt-4 border-t border-white/15 flex items-center gap-2 text-xs font-medium text-brand-ivory/80 tracking-wide">
                    <svg class="w-3.5 h-3.5 text-brand-accent-light shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>{{ $authImageCaption }}</span>
                </div>
            </div>
        </aside>

        {{-- Right Auth Form Panel --}}
        <main class="bg-brand-offwhite flex flex-col justify-between px-6 py-7 sm:px-10 lg:px-14 xl:px-20">
            {{-- Top Navigation --}}
            <div class="hidden lg:flex justify-end">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-brand-muted hover:text-brand-primary transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent rounded-lg px-2 py-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to website
                </a>
            </div>

            {{-- Form Container --}}
            <div class="w-full max-w-[400px] mx-auto my-auto py-8 lg:py-10">
                <div class="mb-8">
                    <h1 class="font-serif text-3xl sm:text-[2.15rem] font-semibold tracking-[-0.025em] text-brand-primary leading-tight">
                        @yield('heading', 'Welcome back')
                    </h1>
                    <p class="mt-2 text-sm text-brand-muted leading-relaxed">
                        @yield('subtitle', 'Sign in to your account')
                    </p>
                </div>

                @if (session('success'))
                    <div role="status" class="mb-5 rounded-xl border border-brand-secondary/30 bg-emerald-50 px-4 py-3 text-sm font-medium text-brand-secondary-dark">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-brand-accent/30 bg-blue-50 px-4 py-3 text-sm font-medium text-brand-primary">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>

            {{-- Subtle Legal Footer --}}
            <footer class="pt-6 border-t border-brand-primary/10 flex flex-wrap items-center justify-between gap-2 text-xs text-brand-muted">
                <span>&copy; {{ date('Y') }} {{ $siteName }}</span>
                <div class="flex items-center gap-4">
                    @if (Route::has('privacy'))
                        <a href="{{ route('privacy') }}" class="hover:text-brand-primary transition">Privacy</a>
                    @endif
                    @if (Route::has('terms'))
                        <a href="{{ route('terms') }}" class="hover:text-brand-primary transition">Terms</a>
                    @endif
                    @if (Route::has('contact.index'))
                        <a href="{{ route('contact.index') }}" class="hover:text-brand-primary transition">Support</a>
                    @endif
                </div>
            </footer>
        </main>
    </div>
</body>

</html>
