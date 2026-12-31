@extends('layouts.app')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

            @if (empty($items))
                <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-10 text-center max-w-2xl mx-auto">
                    <div class="mx-auto w-14 h-14 rounded-full bg-brand-beige text-brand-primary flex items-center justify-center mb-5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3" />
                        </svg>
                    </div>
                    <h2 class="font-serif text-2xl font-semibold text-brand-primary mb-2">Your booking cart is empty</h2>
                    <p class="text-brand-muted text-sm max-w-md mx-auto mb-7">
                        Pick a Himalayan package, hotel, vehicle, guide, or estimate your trip budget first to start planning your journey.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="{{ route('packages.index') }}" class="ab-btn-primary">Explore Packages</a>
                        <a href="{{ route('calculator.index') }}" class="ab-btn-outline">Plan Trip Budget</a>
                        <a href="{{ route('booking.status') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-brand-muted hover:text-brand-primary transition">
                            Check Booking Status
                        </a>
                    </div>
                </div>
            @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Booking Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-semibold mb-4">Your Information</h2>

                        <form method="POST" action="{{ route('booking.store') }}" id="bookingForm">
                            @csrf

                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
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
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone Number *</label>
                                    <input type="tel" name="customer_phone" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Travel Start Date *</label>
                                        <input type="date" name="travel_start_date" required
                                            class="mt-1 block w-full rounded-md border-gray-300"
                                            min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Travel End Date *</label>
                                        <input type="date" name="travel_end_date" required
                                            class="mt-1 block w-full rounded-md border-gray-300"
                                            min="{{ date('Y-m-d', strtotime('+2 days')) }}">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Number of Travelers *</label>
                                    <input type="number" name="number_of_travelers" min="1" max="20"
                                        value="1" required class="mt-1 block w-full rounded-md border-gray-300">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Special Requests</label>
                                    <textarea name="special_requests" rows="3" class="mt-1 block w-full rounded-md border-gray-300"
                                        placeholder="Any special requirements or requests..."></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                        <h2 class="text-xl font-semibold mb-4">Your Cart</h2>

                        <div class="space-y-3 mb-4">
                            @foreach ($items as $item)
                                <div class="flex justify-between items-center border-b pb-2">
                                    <div>
                                        <span class="text-sm text-gray-500">{{ ucfirst($item['type']) }}</span>
                                        <p class="font-medium">{{ $item['name'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold">${{ number_format($item['price'], 2) }}</p>
                                        <form action="{{ route('booking.remove-from-cart') }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <input type="hidden" name="type" value="{{ $item['type'] }}">
                                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                                            <button type="submit"
                                                class="text-red-600 text-xs hover:text-red-800">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="price-summary">
                            <div class="flex justify-between text-gray-600 mb-2">
                                <span>Subtotal:</span>
                                <span id="subtotal">$0</span>
                            </div>
                            <div class="flex justify-between text-gray-600 mb-2">
                                <span>Tax (13%):</span>
                                <span id="tax">$0</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg border-t pt-2">
                                <span>Total:</span>
                                <span id="total" class="text-brand-accent">$0</span>
                            </div>
                        </div>

                        <button type="submit" form="bookingForm"
                            class="w-full mt-6 bg-brand-primary text-white py-3 rounded-lg hover:bg-brand-accent font-semibold">
                            Confirm Booking
                        </button>

                        <div class="mt-4 text-center">
                            <a href="{{ route('packages.index') }}" class="text-brand-accent hover:text-brand-primary-dark text-sm">+
                                Add more items</a>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if (!empty($items))
    <script>
        // Mirror server-side BookingService::calculateTotal() rules.
        const items = @json($items);
        const taxRate = {{ json_encode((float) ($taxRate ?? config('finance.tax_rate', 0.13))) }};

        function calculatePrice() {
            const startDate = document.querySelector('input[name="travel_start_date"]').value;
            const endDate = document.querySelector('input[name="travel_end_date"]').value;
            const travelers = Math.max(1, parseInt(document.querySelector('input[name="number_of_travelers"]').value) || 1);

            if (!startDate || !endDate) {
                document.getElementById('subtotal').innerText = '$0.00';
                document.getElementById('tax').innerText = '$0.00';
                document.getElementById('total').innerText = '$0.00';
                return;
            }

            const start = new Date(startDate);
            const end = new Date(endDate);
            const nights = Math.max(1, Math.ceil((end - start) / (1000 * 60 * 60 * 24)));

            let subtotal = 0;
            items.forEach(item => {
                const price = parseFloat(item.price) || 0;
                switch (item.type) {
                    case 'package':
                        subtotal += price;
                        break;
                    case 'hotel':
                    case 'rental':
                    case 'guide':
                        subtotal += price * nights;
                        break;
                    case 'transport':
                        subtotal += price * travelers;
                        break;
                    default:
                        subtotal += price;
                }
            });

            const tax = subtotal * taxRate;
            const total = subtotal + tax;

            document.getElementById('subtotal').innerText = '$' + subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('tax').innerText = '$' + tax.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('total').innerText = '$' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        document.querySelector('input[name="travel_start_date"]').addEventListener('change', calculatePrice);
        document.querySelector('input[name="travel_end_date"]').addEventListener('change', calculatePrice);
        document.querySelector('input[name="number_of_travelers"]').addEventListener('input', calculatePrice);

        // Set min end date based on start date
        document.querySelector('input[name="travel_start_date"]').addEventListener('change', function() {
            const endDateInput = document.querySelector('input[name="travel_end_date"]');
            endDateInput.min = this.value;
            if (endDateInput.value && endDateInput.value <= this.value) {
                endDateInput.value = '';
            }
            calculatePrice();
        });

        calculatePrice();
    </script>
    @endif
@endsection
