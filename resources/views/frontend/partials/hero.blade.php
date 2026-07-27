<div class="relative bg-cover bg-center h-[500px] flex items-center"
    style="background-image: url('{{ asset('images/hero-bg.jpg') }}');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="container mx-auto px-4 relative z-10 text-center text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Discover Your Next Adventure</h1>
        <p class="text-xl mb-8">Explore the most beautiful destinations with our expert guides</p>
        <a href="{{ route('packages.index') }}"
            class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 inline-block">
            Explore Packages
        </a>
    </div>
</div>
