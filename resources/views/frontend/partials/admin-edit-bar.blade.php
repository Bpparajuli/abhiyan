@if (auth()->check() && auth()->user()->isAdmin() && !request()->boolean('cms_preview'))
    @php
        $editUrl = route('admin.content.site.index', ['group' => 'home']);
        $editLabel = 'Edit Website Content';

        if (request()->routeIs('home')) {
            $editUrl = route('admin.content.site.index', ['group' => 'home']);
            $editLabel = 'Edit Homepage';
        } elseif (request()->routeIs('page.show') && isset($page) && $page->exists) {
            $editUrl = route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $page->id]);
            $editLabel = 'Edit This Page';
        } elseif (request()->routeIs('packages.*', 'destinations.*', 'hotels.*', 'transports.*', 'rentals.*', 'guides.*', 'blog.*', 'faqs.*', 'photos.*', 'calculator.*', 'contact.*')) {
            $editUrl = route('admin.content.site.index', ['group' => 'pages']);
            $editLabel = 'Edit Page Headings';
        }
    @endphp
    <div class="fixed bottom-5 right-5 z-[9999] print:hidden">
        <a href="{{ $editUrl }}"
            class="inline-flex items-center gap-2 bg-brand-dark text-brand-ivory px-4 py-2.5 rounded-full shadow-2xl border border-brand-accent-light/30 text-xs font-semibold hover:bg-brand-accent transition">
            <span>✏️</span>
            <span>{{ $editLabel }}</span>
        </a>
    </div>
@endif
