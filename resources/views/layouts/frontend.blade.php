<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Abhiyan') . ' — Explore. Connect. Grow.')</title>
    <meta name="description" content="@yield('meta_description', 'Technology-powered travel experiences designed for explorers, adventurers, and global travelers.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #002366;
            --secondary: #285a34;
            --accent: #1c50a7;
            --beige: #F2EFE9;
            --off-white: #FAFAFA;
            --dark: #050A14;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { 
            font-family: 'Manrope', sans-serif; 
            background-color: var(--off-white); 
            color: var(--dark); 
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .serif { font-family: 'Playfair Display', serif; font-weight: 600; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--beige); }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 4px; }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .glass-light {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .animate-float { animation: float 6s ease-in-out infinite; }
        
        @keyframes textReveal { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        .reveal-text { animation: textReveal 1.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }

        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .marquee-track { display: flex; width: max-content; animation: marquee 40s linear infinite; }

        .reveal { opacity: 0; transform: translateY(80px); transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal.in-view { opacity: 1; transform: translateY(0); }

        .bento-card { transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
        .bento-card:hover { transform: scale(1.02); z-index: 10; }

        .hero-bg { will-change: transform; transition: transform 0.1s linear; }

        .diagonal-top { clip-path: polygon(0 5%, 100% 0, 100% 100%, 0 100%); }
        .diagonal-bottom { clip-path: polygon(0 0, 100% 0, 100% 95%, 0 100%); }

        .display-text { font-size: clamp(3rem, 8vw, 7rem); line-height: 0.9; letter-spacing: -0.03em; }
        .italic-accent { font-style: italic; color: var(--accent); font-weight: 400; }
        
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .ripple-btn { position: relative; overflow: hidden; transition: all 0.3s ease; }
        .ripple-btn:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .ripple { position: absolute; background: rgba(255, 255, 255, 0.5); border-radius: 50%; transform: scale(0); animation: ripple-anim 0.6s linear; pointer-events: none; }
        @keyframes ripple-anim { to { transform: scale(4); opacity: 0; } }

        .bg-img-cover { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    </style>
    @stack('styles')
</head>
<body>

    @yield('content')

    <script>
        // Hero Parallax
        const heroBg = document.getElementById('heroBg');
        if (heroBg) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                if (scrolled < window.innerHeight * 1.5) {
                    heroBg.style.transform = `translateY(${scrolled * 0.4}px)`;
                }
            });
        }

        // Scroll Reveal
        const reveals = document.querySelectorAll('.reveal');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('in-view');
            });
        }, { threshold: 0.1 });
        reveals.forEach(reveal => revealObserver.observe(reveal));

        // Counter Animation
        const counters = document.querySelectorAll('.counter');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = +entry.target.dataset.target;
                    let count = 0;
                    const increment = target / 2000;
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
        }, { threshold: 0.5 });
        counters.forEach(c => counterObserver.observe(c));

        // Ripple Effect
        document.querySelectorAll('.ripple-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                const x = e.clientX - e.target.getBoundingClientRect().left;
                const y = e.clientY - e.target.getBoundingClientRect().top;
                let ripples = document.createElement('span');
                ripples.classList.add('ripple');
                ripples.style.left = x + 'px';
                ripples.style.top = y + 'px';
                this.appendChild(ripples);
                setTimeout(() => ripples.remove(), 600);
            });
        });
    </script>
    @include('frontend.partials.admin-edit-bar')
    @include('partials.inactivity-timer')
    @stack('scripts')
</body>
</html>
