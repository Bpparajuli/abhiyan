@extends('layouts.auth')

@section('title', 'Register User')
@section('heading', 'Register staff user')
@section('subtitle', 'Create a new admin, editor, or staff account.')

@section('content')
    <form class="space-y-4" method="POST" action="{{ route('register') }}">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-brand-dark mb-1.5">Full name</label>
            <input id="name" name="name" type="text" required value="{{ old('name') }}"
                class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            @error('name')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-brand-dark mb-1.5">Email address</label>
            <input id="email" name="email" type="email" required value="{{ old('email') }}"
                class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            @error('email')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-sm font-semibold text-brand-dark mb-1.5">Role</label>
                <select id="role" name="role" required
                    class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    <option value="editor" @selected(old('role') === 'editor')>Editor</option>
                    <option value="staff" @selected(old('role') === 'staff')>Staff</option>
                </select>
            </div>
            <div>
                <label for="phone" class="block text-sm font-semibold text-brand-dark mb-1.5">Phone <span class="font-normal text-brand-muted">(optional)</span></label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                    class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold text-brand-dark mb-1.5">Password</label>
                <input id="password" name="password" type="password" required
                    class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
                @error('password')<p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-brand-dark mb-1.5">Confirm</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                    class="block w-full rounded-xl border border-brand-primary/20 bg-white px-4 py-2.5 text-sm text-brand-dark focus:outline-none focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/20 transition">
            </div>
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-brand-primary px-5 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(0,35,102,0.18)] hover:bg-brand-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent focus-visible:ring-offset-2 transition">
            Create User
        </button>
    </form>
@endsection
