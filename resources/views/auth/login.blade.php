@extends('layouts.auth')

@section('title', 'Sign In')
@section('heading', 'Welcome back')
@section('subtitle', 'Sign in with your email and password to continue.')

@section('content')
    <form x-data="{ showPassword: false, submitting: false }"
        @submit="submitting = true"
        class="space-y-5"
        method="POST"
        action="{{ route('login') }}">
        @csrf

        {{-- Email Field --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-brand-dark mb-1.5">Email address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-brand-muted" aria-hidden="true">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </span>
                <input id="email" name="email" type="email" autocomplete="email" required autofocus
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/40' : 'border-brand-primary/20 bg-white' }} pl-10 pr-4 py-3 text-sm text-brand-dark placeholder:text-brand-subtle focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            </div>
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password Field --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-brand-dark">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand-accent hover:text-brand-primary transition">
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-brand-muted" aria-hidden="true">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </span>
                <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                    autocomplete="current-password" required
                    placeholder="Enter your password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    class="block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50/40' : 'border-brand-primary/20 bg-white' }} pl-10 pr-11 py-3 text-sm text-brand-dark placeholder:text-brand-subtle focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
                <button type="button" @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-brand-muted hover:text-brand-primary focus-visible:outline-none focus-visible:text-brand-primary transition">
                    <svg x-show="!showPassword" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input id="remember" name="remember" type="checkbox"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-brand-primary/30 text-brand-primary focus:ring-brand-accent/30">
                <span class="text-sm text-brand-dark/90">Keep me signed in</span>
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit" :disabled="submitting"
            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-brand-primary px-5 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(0,35,102,0.18)] hover:bg-brand-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent focus-visible:ring-offset-2 disabled:opacity-70 disabled:cursor-wait transition">
            <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span x-show="!submitting">Sign in</span>
            <span x-show="submitting" x-cloak>Signing in...</span>
        </button>
    </form>

    @if (Route::has('portal.register') || Route::has('contact.index'))
        <div class="mt-8 pt-6 border-t border-brand-primary/10 text-center space-y-2 text-sm text-brand-muted">
            @if (Route::has('portal.register'))
                <p>
                    New traveler?
                    <a href="{{ route('portal.register') }}" class="font-semibold text-brand-primary hover:text-brand-accent underline underline-offset-4 decoration-brand-primary/30 transition">
                        Create an account
                    </a>
                </p>
            @endif
            @if (Route::has('contact.index'))
                <p class="text-xs">
                    Need help accessing your account?
                    <a href="{{ route('contact.index') }}" class="font-semibold text-brand-muted hover:text-brand-primary underline underline-offset-4 transition">
                        Contact support
                    </a>
                </p>
            @endif
        </div>
    @endif
@endsection
