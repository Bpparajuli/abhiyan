@extends('layouts.app')

@section('title', $photo->title)

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $photo->image_url }}" class="w-full" alt="{{ $photo->title }}">

                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $photo->title }}</h1>

                    <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-4">
                        @if ($photo->location)
                            <span>📍 {{ $photo->location }}</span>
                        @endif
                        @if ($photo->photographer_name)
                            <span>📷 By: {{ $photo->photographer_name }}</span>
                        @endif
                        @if ($photo->category)
                            <span>🏷️ {{ $photo->category }}</span>
                        @endif
                    </div>

                    @if ($photo->description)
                        <p class="text-gray-700 mb-6">{{ $photo->description }}</p>
                    @endif

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                @if ($photo->price)
                                    <span
                                        class="text-2xl font-bold text-brand-accent">${{ number_format($photo->price) }}</span>
                                    <span class="text-gray-500">for high-resolution download</span>
                                @else
                                    <span class="text-gray-600">Contact us for pricing and licensing</span>
                                @endif
                            </div>
                            <button onclick="openInquiryModal()"
                                class="bg-brand-primary text-white px-6 py-2 rounded-lg hover:bg-brand-accent">
                                Request Photo
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inquiry Modal -->
    <div id="inquiryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold mb-4">Request This Photo</h3>
            <form method="POST" action="{{ route('photos.inquiry', $photo->id) }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <input type="text" name="name" placeholder="Your Name" required
                            class="w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <input type="email" name="email" placeholder="Your Email" required
                            class="w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <textarea name="message" rows="4" placeholder="Tell us how you want to use this photo..." required
                            class="w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeInquiryModal()"
                            class="px-4 py-2 border rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 bg-brand-primary text-white rounded-md hover:bg-brand-accent">Send Request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openInquiryModal() {
            document.getElementById('inquiryModal').classList.remove('hidden');
            document.getElementById('inquiryModal').classList.add('flex');
        }

        function closeInquiryModal() {
            document.getElementById('inquiryModal').classList.add('hidden');
            document.getElementById('inquiryModal').classList.remove('flex');
        }
    </script>
@endsection
