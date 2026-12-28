@php
    $seamlessTop = (bool) ($seamlessTop ?? false);
    $siteName = trim((string) content('site.name', 'Abhiyan')) ?: 'Abhiyan';
    $siteLogo = trim((string) content('site.logo', ''));
    $phone = trim((string) content('contact.phone', ''));
    $phone2 = trim((string) content('contact.phone2', ''));
    $email = trim((string) content('contact.email', ''));
    $email2 = trim((string) content('contact.email2', ''));
    $address = trim((string) content('contact.address', ''));

    $socials = array_filter([
        'facebook' => [
            'label' => 'Facebook',
            'url' => trim((string) content('social.facebook', '')),
        ],
        'instagram' => [
            'label' => 'Instagram',
            'url' => trim((string) content('social.instagram', '')),
        ],
        'twitter' => [
            'label' => 'Twitter / X',
            'url' => trim((string) content('social.twitter', '')),
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'url' => trim((string) content('social.linkedin', '')),
        ],
    ], fn ($item) => $item['url'] !== '' && $item['url'] !== '#');

    $telHref = fn (string $raw) => 'tel:' . preg_replace('/[^0-9+]/', '', $raw);
@endphp

@once
    <style>
        .ab-footer {
            background:
                radial-gradient(65% 55% at 12% 0%, rgba(28, 80, 167, 0.22) 0%, rgba(7, 14, 26, 0) 68%),
                linear-gradient(180deg, #091322 0%, #070E1A 42%, #050A14 100%);
            color: #F4F1EA;
        }
        .ab-footer-serif {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
        }
        .ab-footer-link {
            color: #B9C3D3;
            text-decoration-line: underline;
            text-decoration-color: transparent;
            text-underline-offset: 4px;
            text-decoration-thickness: 1px;
            transition: color 180ms cubic-bezier(0.22, 1, 0.36, 1), text-decoration-color 180ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .ab-footer-link:hover {
            color: #F4F1EA;
            text-decoration-color: rgba(107, 155, 240, 0.8);
        }
        .ab-footer-link:focus-visible,
        .ab-footer-focus:focus-visible {
            outline: 2px solid #6B9BF0;
            outline-offset: 3px;
            border-radius: 4px;
        }
        .ab-footer-wordmark {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(3.25rem, 12.5vw, 11rem);
            line-height: 0.9;
            letter-spacing: -0.035em;
            color: rgba(244, 241, 234, 0.055);
        }
    </style>
@endonce

<div class="mt-0 relative">
    @if (!$seamlessTop)
        {{-- Restrained Himalayan ridgeline transition on light inner pages --}}
        <div class="w-full overflow-hidden leading-none pointer-events-none select-none -mb-px" aria-hidden="true">
            <svg viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg"
                class="block w-full h-10 sm:h-14 md:h-[72px]" preserveAspectRatio="none">
                <path d="M0 72V50L116 32L210 46L354 14L468 42L568 28L716 49L868 8L998 38L1112 20L1246 44L1354 24L1440 40V72H0Z"
                    fill="#091322" fill-opacity="0.12" />
                <path d="M0 72V56L138 38L268 54L412 22L544 48L668 34L808 56L942 18L1076 46L1196 28L1330 50L1440 36V72H0Z"
                    fill="#091322" />
            </svg>
        </div>
    @endif

    <footer id="contact" class="ab-footer relative overflow-hidden {{ $seamlessTop ? 'border-t border-[#F4F1EA]/10' : '' }}">
        <div class="max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-12 pt-16 md:pt-20 pb-8 relative z-10">

            {{-- Band 1: Brand Statement + Quiet Newsletter Dispatch --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 pb-14 md:pb-16 border-b border-[#F4F1EA]/12 items-end">
                <div class="lg:col-span-7 space-y-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group ab-footer-focus">
                        @if ($siteLogo !== '')
                            <img src="{{ media_url($siteLogo) }}" alt="{{ $siteName }}" class="h-10 w-auto object-contain brightness-0 invert opacity-95">
                        @else
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"
                                class="shrink-0 transition-transform duration-300 group-hover:scale-105" aria-hidden="true">
                                <rect x="0.75" y="0.75" width="34.5" height="34.5" rx="17.25" stroke="#F4F1EA" stroke-opacity="0.28" stroke-width="1.25" />
                                <path d="M8 24.5L15.4 13.5L19.8 19.8L22.9 15.8L28 24.5H8Z" stroke="#F4F1EA" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M13.2 17L15.4 13.5L17.4 16.4" stroke="#6B9BF0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="ab-footer-serif text-3xl sm:text-[2.125rem] font-semibold tracking-[-0.02em] text-[#F4F1EA]">{{ $siteName }}</span>
                        @endif
                    </a>
                    <p class="text-[15px] leading-relaxed text-[#B9C3D3] max-w-[46ch]">
                        {{ content('footer.about') }}
                    </p>
                </div>

                <div class="lg:col-span-5 lg:pl-8"
                    x-data="{
                        email: '',
                        status: 'idle',
                        message: '',
                        async submit() {
                            if (!this.email.trim()) return;
                            this.status = 'loading';
                            this.message = '';
                            try {
                                const res = await fetch('{{ route('newsletter.subscribe') }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]')?.content || '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({ email: this.email.trim(), source: 'footer' })
                                });
                                const data = await res.json().catch(() => ({}));
                                if (!res.ok) {
                                    this.status = 'error';
                                    this.message = data?.errors?.email?.[0] || data?.message || 'Please enter a valid email address.';
                                    return;
                                }
                                this.status = 'success';
                                this.message = 'You are subscribed to seasonal route updates.';
                                this.email = '';
                            } catch (e) {
                                this.status = 'error';
                                this.message = 'Could not subscribe right now. Please try again.';
                            }
                        }
                    }">
                    <h3 class="ab-footer-serif text-2xl font-medium tracking-[-0.015em] text-[#F4F1EA]">
                        Field notes from the trail
                    </h3>
                    <p class="text-sm text-[#B9C3D3] mt-1.5 mb-5 max-w-[40ch]">
                        Seasonal departures, permit updates, and quiet routes — never clutter.
                    </p>

                    <form method="POST" action="{{ route('newsletter.subscribe') }}" @submit.prevent="submit"
                        class="flex flex-col sm:flex-row gap-2.5">
                        @csrf
                        <input type="hidden" name="source" value="footer">
                        <label for="ab-footer-newsletter-email" class="sr-only">Email address</label>
                        <input id="ab-footer-newsletter-email"
                            type="email"
                            name="email"
                            x-model="email"
                            required
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="flex-1 min-w-0 h-11 px-4 rounded-lg bg-[#F4F1EA]/[0.05] border border-[#F4F1EA]/20 text-sm text-[#F4F1EA] placeholder:text-[#8E9CB4] focus:bg-[#F4F1EA]/[0.08] focus:border-[#6B9BF0] focus:outline-none focus:ring-2 focus:ring-[#6B9BF0]/40 transition">
                        <button type="submit"
                            :disabled="status === 'loading'"
                            class="h-11 px-6 rounded-lg bg-[#F4F1EA] text-[#070E1A] text-sm font-semibold hover:bg-[#DCE6F7] disabled:opacity-60 transition inline-flex items-center justify-center gap-2 shrink-0 ab-footer-focus">
                            <span x-show="status !== 'loading'">Subscribe</span>
                            <span x-show="status === 'loading'" x-cloak>Saving…</span>
                            <svg x-show="status !== 'loading'" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </button>
                    </form>

                    <p aria-live="polite" x-show="message" x-cloak
                        class="mt-2.5 text-xs font-medium"
                        :class="status === 'error' ? 'text-[#FCA5A5]' : 'text-[#86EFAC]'"
                        x-text="message"></p>
                </div>
            </div>

            {{-- Band 2: Clean 4-Column Navigation & Contact Matrix --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-8 gap-y-10 py-12 md:py-14">
                <nav aria-label="Explore">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8E9CB4] mb-4">Explore</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('packages.index') }}" class="ab-footer-link">Packages</a></li>
                        <li><a href="{{ route('destinations.index') }}" class="ab-footer-link">Destinations</a></li>
                        <li><a href="{{ route('hotels.index') }}" class="ab-footer-link">Hotels &amp; Stays</a></li>
                        <li><a href="{{ route('transports.index') }}" class="ab-footer-link">Transport</a></li>
                        <li><a href="{{ route('rentals.index') }}" class="ab-footer-link">Gear Rentals</a></li>
                        <li><a href="{{ route('guides.index') }}" class="ab-footer-link">Local Guides</a></li>
                    </ul>
                </nav>

                <nav aria-label="Plan and Read">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8E9CB4] mb-4">Plan &amp; Read</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('calculator.index') }}" class="ab-footer-link">Travel Calculator</a></li>
                        <li><a href="{{ route('booking.status') }}" class="ab-footer-link">Booking Status</a></li>
                        <li><a href="{{ route('blog.index') }}" class="ab-footer-link">Travel Stories</a></li>
                        <li><a href="{{ route('photos.index') }}" class="ab-footer-link">Photo Gallery</a></li>
                        <li><a href="{{ route('faqs.index') }}" class="ab-footer-link">FAQs</a></li>
                    </ul>
                </nav>

                <nav aria-label="Company">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8E9CB4] mb-4">Company</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('contact.index') }}" class="ab-footer-link">Contact Us</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="ab-footer-link">Login</a></li>
                            <li><a href="{{ route('portal.register') }}" class="ab-footer-link">Register</a></li>
                        @else
                            <li>
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->role === 'customer' ? route('portal.dashboard') : route('staff.dashboard')) }}"
                                    class="ab-footer-link">My Dashboard</a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="ab-footer-link text-left">Logout ({{ auth()->user()->name }})</button>
                                </form>
                            </li>
                        @endguest
                        <li><a href="{{ route('privacy') }}" class="ab-footer-link">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="ab-footer-link">Terms &amp; Conditions</a></li>
                    </ul>
                </nav>

                <div class="col-span-2 md:col-span-1">
                    <h4 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8E9CB4] mb-4">Reach Us</h4>
                    <ul class="space-y-3 text-sm text-[#B9C3D3]">
                        @if ($phone !== '')
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#8E9CB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <a href="{{ $telHref($phone) }}" class="ab-footer-link tabular-nums">{{ $phone }}</a>
                            </li>
                        @endif
                        @if ($phone2 !== '')
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#8E9CB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="6" y="2" width="12" height="20" rx="2"/><path d="M12 18h.01"/>
                                </svg>
                                <a href="{{ $telHref($phone2) }}" class="ab-footer-link tabular-nums">{{ $phone2 }}</a>
                            </li>
                        @endif
                        @if ($email !== '')
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#8E9CB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>
                                </svg>
                                <a href="mailto:{{ $email }}" class="ab-footer-link break-all">{{ $email }}</a>
                            </li>
                        @endif
                        @if ($email2 !== '')
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#8E9CB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>
                                </svg>
                                <a href="mailto:{{ $email2 }}" class="ab-footer-link break-all">{{ $email2 }}</a>
                            </li>
                        @endif
                        @if ($address !== '')
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#8E9CB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span class="leading-snug">{{ $address }}</span>
                            </li>
                        @endif
                    </ul>

                    @if (!empty($socials))
                        <div class="flex flex-wrap items-center gap-2.5 mt-6">
                            @foreach ($socials as $network => $social)
                                <a href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $social['label'] }}"
                                    class="w-10 h-10 rounded-full border border-[#F4F1EA]/18 text-[#B9C3D3] hover:text-[#F4F1EA] hover:border-[#6B9BF0] hover:bg-[#1C50A7]/25 transition inline-flex items-center justify-center ab-footer-focus">
                                    @switch($network)
                                        @case('facebook')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V22h3.4z"/>
                                            </svg>
                                            @break
                                        @case('instagram')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                                            </svg>
                                            @break
                                        @case('twitter')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                            </svg>
                                            @break
                                        @case('linkedin')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M6.94 8.5H3.56V19.5h3.38V8.5zM5.25 3.5A1.97 1.97 0 1 0 5.25 7.44 1.97 1.97 0 0 0 5.25 3.5zM20.44 13.02c0-3.16-1.69-4.74-4.05-4.74-1.87 0-2.71 1.03-3.18 1.75V8.5H9.84c.04.96 0 11 0 11h3.37v-6.14c0-.33.02-.66.12-.89.26-.66.86-1.35 1.87-1.35 1.32 0 1.85 1.01 1.85 2.49v5.89h3.39v-6.48z"/>
                                            </svg>
                                            @break
                                    @endswitch
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Band 3: Subtle Oversized Signature Wordmark + Legal Baseline --}}
            <div class="pt-2">
                <div class="overflow-hidden -mb-1 sm:-mb-3 select-none pointer-events-none" aria-hidden="true">
                    <div class="ab-footer-wordmark text-center truncate">{{ $siteName }}</div>
                </div>

                <div class="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-4 pt-5 border-t border-[#F4F1EA]/10 text-xs text-[#8E9CB4]">
                    <p class="tabular-nums text-center sm:text-left">
                        &copy; {{ date('Y') }} {{ content('footer.copyright') }}
                    </p>
                    <div class="flex items-center gap-6">
                        <a href="{{ route('privacy') }}" class="ab-footer-link">Privacy</a>
                        <a href="{{ route('terms') }}" class="ab-footer-link">Terms</a>
                        <button type="button"
                            onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                            aria-label="Back to top"
                            class="inline-flex items-center gap-1.5 text-[#B9C3D3] hover:text-[#F4F1EA] transition ab-footer-focus">
                            <span>Back to top</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m18 15-6-6-6 6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
