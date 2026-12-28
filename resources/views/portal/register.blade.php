@extends('layouts.auth')

@section('subtitle', 'Create your Traveler Portal account')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow">
        <form method="POST" action="{{ route('portal.register.submit') }}" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium text-gray-700">Full Name *</label><input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-md border-gray-300"></div>
            <div><label class="block text-sm font-medium text-gray-700">Email *</label><input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-md border-gray-300"></div>
            <div><label class="block text-sm font-medium text-gray-700">Phone</label><input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border-gray-300"></div>
            <div><label class="block text-sm font-medium text-gray-700">Password *</label><input type="password" name="password" required class="mt-1 w-full rounded-md border-gray-300"></div>
            <div><label class="block text-sm font-medium text-gray-700">Confirm Password *</label><input type="password" name="password_confirmation" required class="mt-1 w-full rounded-md border-gray-300"></div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md font-semibold hover:bg-indigo-700">Create Account</button>
        </form>
        <p class="mt-4 text-center text-sm text-gray-600">Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Sign in</a></p>
    </div>
@endsection
