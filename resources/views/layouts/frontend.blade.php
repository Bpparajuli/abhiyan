<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', content('site.name', config('app.name', 'Abhiyan')) . ' — ' . content('site.tagline', 'Explore. Connect. Grow.'))</title>
    <meta name="description" content="@yield('meta_description', content('home.hero.description', 'Technology-powered travel experiences designed for explorers, adventurers, and global travelers.'))">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('partials.assets')
    <style>
        body { overflow-x: hidden; }
        h1, h2, h3, h4, .serif { font-family: 'Playfair Display', Georgia, serif; font-weight: 600; }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            border: 1px solid rgba(107, 155, 240, 0.24);
        }
        .glass-light {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(20px) saturate(170%);
            -webkit-backdrop-filter: blur(20px) saturate(170%);
            border: 1px solid rgba(0, 35, 102, 0.14);
        }

        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-16px); } }
        .animate-float { animation: float 6s ease-in-out infinite; }

        @keyframes textReveal { from { opacity: 0; transform: translateY(32px); } to { opacity: 1; transform: translateY(0); } }
        .reveal-text { animation: textReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }

        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .marquee-track { display: flex; width: max-content; animation: marquee 42s linear infinite; }
        .marquee-track:hover { animation-play-state: paused; }

        .bento-card { transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease; }
        .bento-card:hover { transform: translateY(-4px); z-index: 10; }

        .hero-bg { will-change: transform; transition: transform 0.1s linear; }

        .diagonal-top { clip-path: polygon(0 4%, 100% 0, 100% 100%, 0 100%); }
        .diagonal-bottom { clip-path: polygon(0 0, 100% 0, 100% 96%, 0 100%); }

        .display-text { font-size: clamp(2.85rem, 7vw, 6.2rem); line-height: 0.94; letter-spacing: -0.03em; }

        .ripple-btn { position: relative; overflow: hidden; transition: all 0.25s ease; }
        .ripple-btn:hover { transform: translateY(-2px); box-shadow: 0 16px 36px rgba(0, 35, 102, 0.24); }
        .ripple { position: absolute; background: rgba(255, 255, 255, 0.45); border-radius: 50%; transform: scale(0); animation: ripple-anim 0.6s linear; pointer-events: none; }
        @keyframes ripple-anim { to { transform: scale(4); opacity: 0; } }

        .bg-img-cover { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    </style>
    @stack('styles')
</head>
<body class="bg-brand-offwhite text-brand-dark font-sans">

    @yield('content')

    <script>
        // Hero Parallax (respects reduced motion)
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const heroBg = document.getElementById('heroBg');
        if (heroBg && !prefersReducedMotion) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                if (scrolled < window.innerHeight * 1.4) {
                    heroBg.style.transform = `translateY(${scrolled * 0.35}px)`;
                }
            }, { passive: true });
        }

        // Counter Animation
        const counters = document.querySelectorAll('.counter');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = +entry.target.dataset.target;
                    if (prefersReducedMotion || !target) {
                        entry.target.innerText = target.toLocaleString() + '+';
                        counterObserver.unobserve(entry.target);
                        return;
                    }
                    let count = 0;
                    const increment = Math.max(1, target / 80);
                    const updateCount = () => {
                        if (count < target) {
                            count += increment;
                            entry.target.innerText = Math.ceil(count).toLocaleString() + '+';
                            requestAnimationFrame(updateCount);
                        } else {
                            entry.target.innerText = target.toLocaleString() + '+';
                        }
                    };
                    updateCount();
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(c => counterObserver.observe(c));

        // Ripple Effect
        if (!prefersReducedMotion) {
            document.querySelectorAll('.ripple-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const rect = e.currentTarget.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    this.appendChild(ripple);
                    setTimeout(() => ripple.remove(), 600);
                });
            });
        }
    </script>
    @include('frontend.partials.admin-edit-bar')
    @include('partials.inactivity-timer')
    @stack('scripts')
</body>
</html>
