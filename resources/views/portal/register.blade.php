@extends('layouts.auth')

@section('title', 'Create Account')
@section('heading', 'Create account')
@section('subtitle', 'Register for your traveler portal to track bookings and quotes.')

@section('content')
    <form method="POST" action="{{ route('portal.register.submit') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-brand-dark mb-1.5">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                placeholder="Your full name"
                class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark placeholder:text-brand-subtle focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            @error('name')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold text-brand-dark mb-1.5">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                placeholder="you@example.com"
                class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark placeholder:text-brand-subtle focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            @error('email')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="phone" class="block text-sm font-semibold text-brand-dark mb-1.5">Phone <span class="font-normal text-brand-muted">(optional)</span></label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                placeholder="+977 98..."
                class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark placeholder:text-brand-subtle focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            @error('phone')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold text-brand-dark mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
                @error('password')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-brand-dark mb-1.5">Confirm</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            </div>
        </div>
        <button type="submit"
            class="w-full rounded-xl bg-brand-primary px-5 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(0,35,102,0.18)] hover:bg-brand-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent focus-visible:ring-offset-2 transition">
            Create Account
        </button>
    </form>
    <p class="mt-6 pt-5 border-t border-brand-primary/10 text-center text-sm text-brand-muted">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-primary hover:text-brand-accent underline underline-offset-4 decoration-brand-primary/30 transition">Sign in</a>
    </p>
@endsection
