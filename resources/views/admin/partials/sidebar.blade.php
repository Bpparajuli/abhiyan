@php
    $crmActive = request()->routeIs('admin.crm.*');
    $tasksActive = request()->routeIs('admin.tasks.*', 'admin.calendar.*');
    $financeActive = request()->routeIs('admin.finance.*', 'admin.accounting.*');
    $travelActive = request()->routeIs('admin.packages.*', 'admin.destinations.*', 'admin.hotels.*', 'admin.transports.*', 'admin.rentals.*', 'admin.guides.*');
    $contentActive = request()->routeIs('admin.blog.*', 'admin.testimonials.*', 'admin.faqs.*', 'admin.photos.*', 'admin.menus.*', 'admin.content.*', 'admin.pages.*', 'admin.cms.*', 'admin.automation.*');
    $reportsActive = request()->routeIs('admin.reports.*');
@endphp

<div :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-gray-900 text-white transition-all duration-300 flex flex-col">
    <!-- Logo -->
    <div class="p-4 border-b border-gray-800">
        <h1 class="text-xl font-bold text-center" :class="sidebarOpen ? 'block' : 'hidden'">Abhiyan Admin</h1>
        <h1 class="text-xl font-bold text-center" :class="sidebarOpen ? 'hidden' : 'block'">A</h1>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 space-y-0.5">
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center px-4 py-3 hover:bg-gray-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-indigo-300' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Dashboard</span>
        </a>

        <!-- CRM Dropdown -->
        <div x-data="{ crmOpen: {{ $crmActive ? 'true' : 'false' }} }">
            <button type="button" @click="crmOpen = !crmOpen"
                class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-800 transition {{ $crmActive ? 'bg-gray-800 text-indigo-300' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">CRM</span>
                </div>
                <svg x-show="sidebarOpen" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': crmOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="crmOpen && sidebarOpen" x-cloak class="pl-8 space-y-1 mt-1">
                <a href="{{ route('admin.crm.customers.index') }}"
                    class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.crm.customers.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Customers</a>
                <a href="{{ route('admin.crm.leads.index') }}"
                    class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.crm.leads.index', 'admin.crm.leads.show', 'admin.crm.leads.create', 'admin.crm.leads.edit') ? 'bg-gray-800 text-indigo-300' : '' }}">Leads</a>
                <a href="{{ route('admin.crm.leads.pipeline') }}"
                    class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.crm.leads.pipeline') ? 'bg-gray-800 text-indigo-300' : '' }}">Sales Pipeline</a>
                <a href="{{ route('admin.crm.quotes.index') }}"
                    class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.crm.quotes.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Quotes</a>
            </div>
        </div>

        <!-- Bookings -->
        <a href="{{ route('admin.bookings.index') }}"
            class="flex items-center px-4 py-3 hover:bg-gray-800 transition {{ request()->routeIs('admin.bookings.*') ? 'bg-gray-800 text-indigo-300' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Bookings</span>
        </a>

        <!-- Mailbox -->
        <a href="{{ route('admin.emails.inbox') }}"
            class="flex items-center px-4 py-3 hover:bg-gray-800 transition {{ request()->routeIs('admin.emails.*') ? 'bg-gray-800 text-indigo-300' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Mailbox</span>
        </a>

        <!-- Contact Messages -->
        <a href="{{ route('admin.contact-messages.index') }}"
            class="flex items-center px-4 py-3 hover:bg-gray-800 transition {{ request()->routeIs('admin.contact-messages.*') ? 'bg-gray-800 text-indigo-300' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Contact Messages</span>
        </a>

        <!-- Tasks Dropdown -->
        <div x-data="{ tasksOpen: {{ $tasksActive ? 'true' : 'false' }} }">
            <button type="button" @click="tasksOpen = !tasksOpen"
                class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-800 transition {{ $tasksActive ? 'bg-gray-800 text-indigo-300' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Tasks</span>
                </div>
                <svg x-show="sidebarOpen" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': tasksOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="tasksOpen && sidebarOpen" x-cloak class="pl-8 space-y-1 mt-1">
                <a href="{{ route('admin.tasks.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.tasks.index') ? 'bg-gray-800 text-indigo-300' : '' }}">All Tasks</a>
                <a href="{{ route('admin.tasks.kanban') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.tasks.kanban') ? 'bg-gray-800 text-indigo-300' : '' }}">Kanban Board</a>
                <a href="{{ route('admin.calendar.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.calendar.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Calendar</a>
                <a href="{{ route('admin.tasks.assignments') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.tasks.assignments') ? 'bg-gray-800 text-indigo-300' : '' }}">Assignments</a>
            </div>
        </div>

        <!-- Finance Dropdown -->
        <div x-data="{ financeOpen: {{ $financeActive ? 'true' : 'false' }} }">
            <button type="button" @click="financeOpen = !financeOpen"
                class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-800 transition {{ $financeActive ? 'bg-gray-800 text-indigo-300' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Finance</span>
                </div>
                <svg x-show="sidebarOpen" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': financeOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="financeOpen && sidebarOpen" x-cloak class="pl-8 space-y-1 mt-1">
                <a href="{{ route('admin.finance.transactions.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.finance.transactions.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Transactions</a>
                <a href="{{ route('admin.finance.accounts.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.finance.accounts.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Cash &amp; Bank</a>
                <a href="{{ route('admin.finance.invoices.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.finance.invoices.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Invoices (AR)</a>
                <a href="{{ route('admin.accounting.accounts.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.accounts.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Chart of Accounts</a>
                <a href="{{ route('admin.accounting.journals.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.journals.*') ? 'bg-gray-800 text-indigo-300' : '' }}">General Ledger</a>
                <a href="{{ route('admin.accounting.vendors.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.vendors.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Vendors</a>
                <a href="{{ route('admin.accounting.bills.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.bills.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Vendor Bills (AP)</a>
                <a href="{{ route('admin.accounting.expenses.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.expenses.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Expense Claims</a>
                <a href="{{ route('admin.accounting.reports.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.reports.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Statements &amp; P&amp;L</a>
                <a href="{{ route('admin.accounting.settings.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.accounting.settings.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Tax, FX &amp; Recon</a>
            </div>
        </div>

        <!-- Travel Products Dropdown -->
        <div x-data="{ travelOpen: {{ $travelActive ? 'true' : 'false' }} }">
            <button type="button" @click="travelOpen = !travelOpen"
                class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-800 transition {{ $travelActive ? 'bg-gray-800 text-indigo-300' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Travel Products</span>
                </div>
                <svg x-show="sidebarOpen" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': travelOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="travelOpen && sidebarOpen" x-cloak class="pl-8 space-y-1 mt-1">
                <a href="{{ route('admin.packages.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.packages.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Packages</a>
                <a href="{{ route('admin.destinations.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.destinations.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Destinations</a>
                <a href="{{ route('admin.hotels.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.hotels.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Hotels</a>
                <a href="{{ route('admin.transports.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.transports.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Transports</a>
                <a href="{{ route('admin.rentals.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.rentals.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Rentals</a>
                <a href="{{ route('admin.guides.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.guides.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Guides</a>
            </div>
        </div>

        <!-- Content Dropdown -->
        <div x-data="{ contentOpen: {{ $contentActive ? 'true' : 'false' }} }">
            <button type="button" @click="contentOpen = !contentOpen"
                class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-800 transition {{ $contentActive ? 'bg-gray-800 text-indigo-300' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Content</span>
                </div>
                <svg x-show="sidebarOpen" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': contentOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="contentOpen && sidebarOpen" x-cloak class="pl-8 space-y-1 mt-1">
                <a href="{{ route('admin.blog.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.blog.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Blog</a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.testimonials.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Testimonials</a>
                <a href="{{ route('admin.faqs.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.faqs.*') ? 'bg-gray-800 text-indigo-300' : '' }}">FAQs</a>
                <a href="{{ route('admin.photos.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.photos.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Photos</a>
                <a href="{{ route('admin.menus.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.menus.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Menus</a>
                <a href="{{ route('admin.content.site.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.content.site.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Website Content</a>
                <a href="{{ route('admin.content.media.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.content.media.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Media Library</a>
                <a href="{{ route('admin.cms.seo.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.cms.seo.*') ? 'bg-gray-800 text-indigo-300' : '' }}">SEO &amp; Revisions</a>
                <a href="{{ route('admin.cms.redirects.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.cms.redirects.*') ? 'bg-gray-800 text-indigo-300' : '' }}">URL Redirects</a>
                <a href="{{ route('admin.cms.forms.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.cms.forms.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Dynamic Forms</a>
                <a href="{{ route('admin.cms.newsletter.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.cms.newsletter.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Newsletter</a>
                <a href="{{ route('admin.automation.index') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.automation.*') ? 'bg-gray-800 text-indigo-300' : '' }}">Automations</a>
            </div>
        </div>

        <!-- User Management -->
        <a href="{{ route('admin.users.index') }}"
            class="flex items-center px-4 py-3 hover:bg-gray-800 transition {{ request()->routeIs('admin.users.*', 'admin.staff-config.*') ? 'bg-gray-800 text-indigo-300' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">User Management</span>
        </a>

        <!-- Reports Dropdown -->
        <div x-data="{ reportsOpen: {{ $reportsActive ? 'true' : 'false' }} }">
            <button type="button" @click="reportsOpen = !reportsOpen"
                class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-800 transition {{ $reportsActive ? 'bg-gray-800 text-indigo-300' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">Reports</span>
                </div>
                <svg x-show="sidebarOpen" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': reportsOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="reportsOpen && sidebarOpen" x-cloak class="pl-8 space-y-1 mt-1">
                <a href="{{ route('admin.reports.bookings') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.reports.bookings') ? 'bg-gray-800 text-indigo-300' : '' }}">Booking Report</a>
                <a href="{{ route('admin.reports.financial') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.reports.financial') ? 'bg-gray-800 text-indigo-300' : '' }}">Financial Report</a>
                <a href="{{ route('admin.reports.tasks') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.reports.tasks') ? 'bg-gray-800 text-indigo-300' : '' }}">Task Report</a>
                <a href="{{ route('admin.reports.staff-performance') }}" class="flex items-center px-4 py-2 text-sm hover:bg-gray-800 rounded {{ request()->routeIs('admin.reports.staff-performance') ? 'bg-gray-800 text-indigo-300' : '' }}">Staff Performance</a>
            </div>
        </div>
    </nav>

    <!-- User Footer -->
    <div class="p-4 border-t border-gray-800">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="ml-3" :class="sidebarOpen ? 'block' : 'hidden'">
                <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
            </div>
        </div>
    </div>
</div>
