<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', content('site.name', config('app.name')) . ' - Your trusted travel partner')">
    <title>@yield('title', content('site.name', config('app.name', 'Abhiyan')))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    @include('partials.assets')
    @stack('styles')
</head>

<body class="bg-brand-offwhite text-brand-dark font-sans antialiased" x-data="{ mobileMenuOpen: false }">
    <!-- Header -->
    @include('frontend.partials.header')

    <!-- Main Content (pt-[72px] prevents fixed navbar overlap) -->
    <main class="min-h-screen pt-[72px]">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-emerald-50 border border-brand-secondary/30 text-brand-secondary-dark px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Footer -->
    @include('frontend.partials.footer')

    @include('frontend.partials.admin-edit-bar')
    @include('partials.inactivity-timer')

    <!-- Shared Toast + Cart Helper (replaces raw browser alerts) -->
    <div id="abToast" role="status" aria-live="polite"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[120] hidden max-w-sm w-[92vw] sm:w-auto px-5 py-3 rounded-full shadow-2xl border text-sm font-semibold flex items-center gap-3 transition-all duration-300"></div>
    <script>
        window.showAbToast = function (message, tone = 'success') {
            const el = document.getElementById('abToast');
            if (!el) return;
            el.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-[120] max-w-sm w-[92vw] sm:w-auto px-5 py-3 rounded-full shadow-2xl border text-sm font-semibold flex items-center gap-2.5 transition-all duration-300 ' +
                (tone === 'error'
                    ? 'bg-red-950 text-white border-red-400/40'
                    : 'bg-brand-dark text-brand-ivory border-brand-accent-light/40');
            el.textContent = message;
            clearTimeout(window.__abToastTimer);
            window.__abToastTimer = setTimeout(() => { el.classList.add('hidden'); }, 3500);
        };

        window.addToCart = async function (type, id, btn = null) {
            const label = btn ? btn.textContent : '';
            if (btn) { btn.disabled = true; btn.textContent = 'Adding...'; }
            try {
                const res = await fetch('{{ route('booking.add-to-cart') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ type, id })
                });
                const data = await res.json().catch(() => ({}));
                if (data.success) {
                    const badge = document.getElementById('cartCount');
                    if (badge && typeof data.cart_count === 'number') {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                    }
                    window.showAbToast('Added to booking cart — redirecting to checkout...', 'success');
                    setTimeout(() => { window.location.href = '{{ route('booking.checkout') }}'; }, 550);
                } else {
                    window.showAbToast(data.message || 'Could not add item to cart.', 'error');
                    if (btn) { btn.disabled = false; btn.textContent = label; }
                }
            } catch (e) {
                window.showAbToast('Connection error. Please try again.', 'error');
                if (btn) { btn.disabled = false; btn.textContent = label; }
            }
        };
    </script>
    @stack('scripts')
</body>

</html>
