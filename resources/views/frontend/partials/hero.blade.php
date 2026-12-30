<div class="relative bg-cover bg-center h-[520px] flex items-center"
    style="background-image: url('{{ asset('images/hero-bg.jpg') }}');">
    <div class="absolute inset-0 ab-scrim-hero"></div>
    <div class="max-w-4xl mx-auto px-6 relative z-10 text-center text-white">
        <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl font-semibold tracking-tight mb-4 ab-text-shadow">Discover Your Next Adventure</h1>
        <p class="text-lg sm:text-xl text-brand-ivory/95 max-w-2xl mx-auto mb-8 ab-text-shadow">Explore the most beautiful destinations with our expert guides</p>
        <a href="{{ route('packages.index') }}" class="ab-btn-light !px-8 !py-3.5 text-base">
            Explore Packages
        </a>
    </div>
</div>
