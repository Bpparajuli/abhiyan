@extends('layouts.app')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-brand-primary px-6 py-4">
                    <h1 class="text-xl font-semibold text-white">Book Your {{ ucfirst($type) }}</h1>
                </div>

                <div class="p-6">
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold">{{ $item->name }}</h2>
                        <p class="text-gray-600">{{ $item->description ?? 'No description available' }}</p>
                    </div>

                    <form method="POST" action="{{ route('booking.store') }}">
                        @csrf
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                                    <input type="text" name="customer_name" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email *</label>
                                    <input type="email" name="customer_email" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone *</label>
                                    <input type="tel" name="customer_phone" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Number of Travelers *</label>
                                    <input type="number" name="number_of_travelers" min="1" value="1" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Travel Start Date *</label>
                                    <input type="date" name="travel_start_date" required
                                        class="mt-1 block w-full rounded-md border-gray-300" min="{{ date('Y-m-d') }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Travel End Date *</label>
                                    <input type="date" name="travel_end_date" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Special Requests</label>
                                <textarea name="special_requests" rows="3" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-brand-primary text-white py-3 rounded-lg hover:bg-brand-accent font-semibold">
                                Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('input[name="travel_start_date"]').addEventListener('change', function() {
            const endDateInput = document.querySelector('input[name="travel_end_date"]');
            endDateInput.min = this.value;
            if (endDateInput.value && endDateInput.value <= this.value) {
                endDateInput.value = '';
            }
        });
    </script>
@endsection
