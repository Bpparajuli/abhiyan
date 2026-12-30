@extends('layouts.app')

@section('title', content('contact.title', 'Contact Us') . ' — ' . content('site.name', 'Abhiyan'))
@section('meta_description', content('contact.subtitle', 'Get in touch with us for any inquiries about travel packages, hotels, guides, or custom tours.'))

@section('content')
    @php
        $email = trim((string) content('contact.email', 'info@abhiyan.com'));
        $email2 = trim((string) content('contact.email2', ''));
        $phone = trim((string) content('contact.phone', '+977 1 1234567'));
        $phone2 = trim((string) content('contact.phone2', ''));
        $address = trim((string) content('contact.address', 'Kathmandu, Nepal'));
        $telHref = fn (string $raw) => 'tel:' . preg_replace('/[^0-9+]/', '', $raw);

        $socials = array_filter([
            'facebook' => ['label' => 'Facebook', 'url' => trim((string) content('social.facebook', ''))],
            'instagram' => ['label' => 'Instagram', 'url' => trim((string) content('social.instagram', ''))],
            'twitter' => ['label' => 'Twitter / X', 'url' => trim((string) content('social.twitter', ''))],
            'linkedin' => ['label' => 'LinkedIn', 'url' => trim((string) content('social.linkedin', ''))],
        ], fn ($item) => $item['url'] !== '' && $item['url'] !== '#');

        $subjects = [
            'General Inquiry' => 'General Inquiry',
            'Booking Question' => 'Booking Question',
            'Custom Tour' => 'Custom Tour Request',
            'Partnership' => 'Partnership',
            'Complaint' => 'Complaint',
        ];
    @endphp

    <!-- Alpine Night Hero Band -->
    <section class="relative bg-brand-night text-brand-ivory overflow-hidden pt-16 pb-28 sm:pb-32">
        <div class="absolute inset-0 pointer-events-none"
            style="background: radial-gradient(60% 80% at 85% 0%, rgba(28, 80, 167, 0.35) 0%, rgba(7, 14, 26, 0) 70%), radial-gradient(45% 60% at 10% 100%, rgba(40, 90, 52, 0.25) 0%, rgba(7, 14, 26, 0) 70%);"></div>
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg"
            class="absolute bottom-0 inset-x-0 w-full h-16 sm:h-24 opacity-10 pointer-events-none" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 120V82L160 44L310 74L490 22L670 68L820 34L1010 72L1180 18L1330 62L1440 42V120H0Z" fill="#F4F1EA" />
        </svg>

        <div class="relative z-10 max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-brand-ivory/75 mb-6">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span>/</span>
                <span class="text-brand-ivory font-medium">Contact</span>
            </nav>

            <div class="max-w-3xl">
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold text-white tracking-tight leading-tight">
                    {{ content('contact.title', 'Contact Us') }}
                </h1>
                <p class="text-brand-muted-dark text-base sm:text-lg mt-4 leading-relaxed max-w-[58ch]">
                    {{ content('contact.subtitle', "We'd love to hear from you. Send us a message and we'll respond as soon as possible.") }}
                </p>

                <div class="flex flex-wrap items-center gap-3 mt-7">
                    @if ($phone !== '')
                        <a href="{{ $telHref($phone) }}" class="ab-btn-light !py-2.5 !px-5 text-xs sm:text-sm tabular-nums">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span>{{ $phone }}</span>
                        </a>
                    @endif
                    @if ($email !== '')
                        <a href="mailto:{{ $email }}" class="ab-btn-outline-light !py-2.5 !px-5 text-xs sm:text-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>
                            </svg>
                            <span>{{ $email }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Main Overlapping Split: Dark Contact Card + Modern Inquiry Form -->
    <section class="relative z-20 -mt-16 sm:-mt-20 pb-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1380px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">

            <!-- Left Panel: Alpine Night Direct Contact -->
            <aside class="lg:col-span-5 bg-brand-night text-brand-ivory rounded-3xl border border-brand-accent-light/25 shadow-2xl p-7 sm:p-10 flex flex-col justify-between gap-10 relative overflow-hidden">
                <div class="absolute inset-0 pointer-events-none"
                    style="background: radial-gradient(75% 55% at 100% 0%, rgba(28, 80, 167, 0.28) 0%, rgba(7, 14, 26, 0) 65%);"></div>

                <div class="relative z-10 space-y-8">
                    <div>
                        <h2 class="font-serif text-3xl text-white">Direct Channels</h2>
                        <p class="text-sm text-brand-muted-dark mt-2 leading-relaxed">
                            Reach our Kathmandu trip specialists directly for permits, custom itineraries, group departures, or gear logistics.
                        </p>
                    </div>

                    <div class="space-y-6">
                        @if ($email !== '' || $email2 !== '')
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-white/10 border border-brand-accent-light/25 flex items-center justify-center shrink-0 text-brand-accent-light">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-brand-subtle mb-1">Email</p>
                                    @if ($email !== '')
                                        <a href="mailto:{{ $email }}" class="block text-sm font-medium text-brand-ivory hover:text-brand-accent-light transition break-all">{{ $email }}</a>
                                    @endif
                                    @if ($email2 !== '')
                                        <a href="mailto:{{ $email2 }}" class="block text-sm text-brand-muted-dark hover:text-brand-accent-light transition break-all mt-0.5">{{ $email2 }}</a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($phone !== '' || $phone2 !== '')
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-white/10 border border-brand-accent-light/25 flex items-center justify-center shrink-0 text-brand-accent-light">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-brand-subtle mb-1">Phone / WhatsApp</p>
                                    @if ($phone !== '')
                                        <a href="{{ $telHref($phone) }}" class="block text-sm font-medium text-brand-ivory hover:text-brand-accent-light transition tabular-nums">{{ $phone }}</a>
                                    @endif
                                    @if ($phone2 !== '')
                                        <a href="{{ $telHref($phone2) }}" class="block text-sm text-brand-muted-dark hover:text-brand-accent-light transition tabular-nums mt-0.5">{{ $phone2 }}</a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/10 border border-brand-accent-light/25 flex items-center justify-center shrink-0 text-brand-accent-light">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-subtle mb-1">Office</p>
                                <p class="text-sm font-medium text-brand-ivory leading-relaxed whitespace-pre-line">{{ $address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="pt-6 border-t border-white/10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-subtle mb-3">Office Hours (NPT)</p>
                        <dl class="space-y-2 text-sm tabular-nums">
                            <div class="flex justify-between gap-4">
                                <dt class="text-brand-muted-dark">Monday – Friday</dt>
                                <dd class="text-brand-ivory font-medium">9:00 AM – 6:00 PM</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-brand-muted-dark">Saturday</dt>
                                <dd class="text-brand-ivory font-medium">10:00 AM – 4:00 PM</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-brand-muted-dark">Sunday</dt>
                                <dd class="text-brand-subtle">Closed</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Footer of Dark Card: Reply Promise + Socials -->
                <div class="relative z-10 pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
                    <div class="inline-flex items-center gap-2 text-xs text-emerald-300 font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Typical response within 24 hours
                    </div>
                    @if (!empty($socials))
                        <div class="flex items-center gap-2">
                            @foreach ($socials as $network => $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}"
                                    class="w-9 h-9 rounded-full border border-white/20 text-brand-muted-dark hover:text-white hover:border-brand-accent-light hover:bg-brand-accent/30 transition inline-flex items-center justify-center">
                                    @switch($network)
                                        @case('facebook')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V22h3.4z"/></svg>
                                            @break
                                        @case('instagram')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/></svg>
                                            @break
                                        @case('twitter')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                            @break
                                        @case('linkedin')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 8.5H3.56V19.5h3.38V8.5zM5.25 3.5A1.97 1.97 0 1 0 5.25 7.44 1.97 1.97 0 0 0 5.25 3.5zM20.44 13.02c0-3.16-1.69-4.74-4.05-4.74-1.87 0-2.71 1.03-3.18 1.75V8.5H9.84c.04.96 0 11 0 11h3.37v-6.14c0-.33.02-.66.12-.89.26-.66.86-1.35 1.87-1.35 1.32 0 1.85 1.01 1.85 2.49v5.89h3.39v-6.48z"/></svg>
                                            @break
                                    @endswitch
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </aside>

            <!-- Right Panel: Modern Inquiry Form -->
            <div class="lg:col-span-7 bg-white rounded-3xl border-2 border-brand-primary/15 shadow-2xl p-7 sm:p-10"
                x-data="{ subject: @js(old('subject', '')), sending: false }">
                <div class="mb-7">
                    <h2 class="font-serif text-3xl text-brand-primary">Send Us a Message</h2>
                    <p class="text-sm text-brand-muted mt-1.5">Pick a topic below and tell us a bit about your travel plans.</p>
                </div>

                <form method="POST" action="{{ route('contact.store') }}" @submit="sending = true" class="space-y-5">
                    @csrf
                    <input type="hidden" name="utm_source" value="{{ request('utm_source') }}">
                    <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">
                    <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">

                    <!-- Topic Quick-Select Chips -->
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-2">Topic</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($subjects as $value => $label)
                                <button type="button" @click="subject = @js($value)"
                                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition border"
                                    :class="subject === @js($value)
                                        ? 'bg-brand-primary text-white border-brand-primary'
                                        : 'bg-brand-offwhite text-brand-primary border-brand-primary/15 hover:bg-brand-beige'">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-name" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1.5">Your Name *</label>
                            <input id="contact-name" type="text" name="name" value="{{ old('name') }}" required
                                placeholder="e.g. Aarav Gurung"
                                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm py-3 px-4 focus:bg-white focus:border-brand-accent focus:ring-brand-accent">
                            @error('name')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="contact-email" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1.5">Email Address *</label>
                            <input id="contact-email" type="email" name="email" value="{{ old('email') }}" required
                                placeholder="you@example.com"
                                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm py-3 px-4 focus:bg-white focus:border-brand-accent focus:ring-brand-accent">
                            @error('email')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-phone" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1.5">Phone / WhatsApp</label>
                            <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}"
                                placeholder="+977 98..."
                                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm py-3 px-4 tabular-nums focus:bg-white focus:border-brand-accent focus:ring-brand-accent">
                            @error('phone')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="contact-subject" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1.5">Subject *</label>
                            <select id="contact-subject" name="subject" x-model="subject" required
                                class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm py-3 px-4 focus:bg-white focus:border-brand-accent focus:ring-brand-accent">
                                <option value="">Select Subject</option>
                                @foreach ($subjects as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('subject')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1.5">Message *</label>
                        <textarea id="contact-message" name="message" rows="5" required
                            placeholder="Share your preferred dates, group size, destinations, or questions..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-dark text-sm py-3 px-4 focus:bg-white focus:border-brand-accent focus:ring-brand-accent">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <p class="text-xs text-brand-muted">Your details are kept private and never shared with third parties.</p>
                        <button type="submit" :disabled="sending"
                            class="ab-btn-primary !rounded-xl !px-8 !py-3.5 text-sm sm:text-base shrink-0 disabled:opacity-60">
                            <span x-show="!sending">Send Message</span>
                            <span x-show="sending" x-cloak>Sending...</span>
                            <svg x-show="!sending" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Helpful Quick Links Strip -->
    <section class="bg-brand-beige border-t border-brand-primary/15 py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1380px] mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('calculator.index') }}" class="ab-card p-6 group flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-xl bg-brand-beige border border-brand-primary/15 flex items-center justify-center text-brand-primary">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="11" x2="10" y2="11"/><line x1="14" y1="11" x2="16" y2="11"/><line x1="8" y1="16" x2="10" y2="16"/><line x1="14" y1="16" x2="16" y2="16"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl text-brand-primary group-hover:text-brand-accent transition">Travel Cost Calculator</h3>
                        <p class="text-sm text-brand-muted mt-1">Build a live trip estimate before reaching out.</p>
                    </div>
                </a>

                <a href="{{ route('booking.status') }}" class="ab-card p-6 group flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-xl bg-brand-beige border border-brand-primary/15 flex items-center justify-center text-brand-primary">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl text-brand-primary group-hover:text-brand-accent transition">Check Booking Status</h3>
                        <p class="text-sm text-brand-muted mt-1">Look up your reservation status using your booking ID.</p>
                    </div>
                </a>

                <a href="{{ route('faqs.index') }}" class="ab-card p-6 group flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-xl bg-brand-beige border border-brand-primary/15 flex items-center justify-center text-brand-primary">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl text-brand-primary group-hover:text-brand-accent transition">Frequently Asked Questions</h3>
                        <p class="text-sm text-brand-muted mt-1">Quick answers on permits, visas, gear, and cancellations.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection
