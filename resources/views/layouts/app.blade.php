<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', config('app.name') . ' - Your trusted travel partner')">
    <title>@yield('title', config('app.name', 'Abhiyan'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-white font-sans" x-data="{ mobileMenuOpen: false }">
    <!-- Header -->
    @include('frontend.partials.header')

    <!-- Main Content -->
    <main class="min-h-screen">
        @if (session('success'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded">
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
    @stack('scripts')
</body>

</html>
