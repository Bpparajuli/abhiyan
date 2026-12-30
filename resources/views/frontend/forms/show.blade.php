@extends('layouts.app')

@section('title', $form->name)

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-2xl">
            <div class="bg-white rounded-lg shadow p-8">
                <h1 class="text-2xl font-bold text-gray-900">{{ $form->name }}</h1>
                @if ($form->description)
                    <p class="text-gray-600 mt-2 mb-6">{{ $form->description }}</p>
                @endif
                <form method="POST" action="{{ route('forms.submit', $form->slug) }}" class="space-y-4 mt-4">
                    @csrf
                    @foreach (($form->fields ?? []) as $field)
                        @php
                            $fname = $field['name'] ?? '';
                            $ftype = $field['type'] ?? 'text';
                            $flabel = $field['label'] ?? ucfirst($fname);
                            $freq = !empty($field['required']);
                        @endphp
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ $flabel }}@if($freq) *@endif</label>
                            @if ($ftype === 'textarea')
                                <textarea name="{{ $fname }}" rows="4" @if($freq) required @endif class="w-full rounded-md border-gray-300">{{ old($fname) }}</textarea>
                            @else
                                <input type="{{ $ftype }}" name="{{ $fname }}" value="{{ old($fname) }}" @if($freq) required @endif class="w-full rounded-md border-gray-300">
                            @endif
                        </div>
                    @endforeach
                    <button type="submit" class="w-full bg-brand-primary text-white py-3 rounded-lg font-semibold hover:bg-brand-accent">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
