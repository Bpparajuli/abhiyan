@extends('layouts.app')

@section('title', 'Travel Cost Calculator')
@section('meta_description', 'Calculate your travel budget with our free travel cost calculator. Get estimates for
    accommodation, transport, meals, and more.')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">{{ content('calculator.title') }}</h1>
                <p class="text-gray-600 mt-2">Plan your trip budget with our free calculator</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('calculator.calculate') }}" id="calculatorForm">
                    @csrf

                    <div class="space-y-6">
                        <!-- Destination -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Destination *</label>
                            <select name="destination" required
                                class="w-full rounded-md border-gray-300 focus:border-brand-accent focus:ring-brand-accent">
                                <option value="">Select Destination</option>
                                @foreach ($destinations as $dest)
                                    <option value="{{ $dest }}">{{ $dest }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Duration & Travelers -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Duration (Days) *</label>
                                <input type="number" name="duration" min="1" max="30" value="5" required
                                    class="w-full rounded-md border-gray-300 focus:border-brand-accent focus:ring-brand-accent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Number of Travelers *</label>
                                <input type="number" name="travelers" min="1" max="20" value="2" required
                                    class="w-full rounded-md border-gray-300 focus:border-brand-accent focus:ring-brand-accent">
                            </div>
                        </div>

                        <!-- Hotel Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Accommodation Type</label>
                            <div class="grid grid-cols-3 gap-3">
                                <label
                                    class="border rounded-lg p-3 text-center cursor-pointer hover:bg-gray-50 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-beige">
                                    <input type="radio" name="hotel_type" value="budget" class="hidden" checked>
                                    <div class="font-medium">Budget</div>
                                    <div class="text-sm text-gray-500">$20-40/day</div>
                                </label>
                                <label
                                    class="border rounded-lg p-3 text-center cursor-pointer hover:bg-gray-50 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-beige">
                                    <input type="radio" name="hotel_type" value="standard" class="hidden">
                                    <div class="font-medium">Standard</div>
                                    <div class="text-sm text-gray-500">$50-80/day</div>
                                </label>
                                <label
                                    class="border rounded-lg p-3 text-center cursor-pointer hover:bg-gray-50 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-beige">
                                    <input type="radio" name="hotel_type" value="luxury" class="hidden">
                                    <div class="font-medium">Luxury</div>
                                    <div class="text-sm text-gray-500">$100+/day</div>
                                </label>
                            </div>
                        </div>

                        <!-- Transport Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Transport Type</label>
                            <div class="grid grid-cols-3 gap-3">
                                <label
                                    class="border rounded-lg p-3 text-center cursor-pointer hover:bg-gray-50 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-beige">
                                    <input type="radio" name="transport_type" value="bus" class="hidden" checked>
                                    <div class="font-medium">Bus</div>
                                    <div class="text-sm text-gray-500">Economy</div>
                                </label>
                                <label
                                    class="border rounded-lg p-3 text-center cursor-pointer hover:bg-gray-50 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-beige">
                                    <input type="radio" name="transport_type" value="private" class="hidden">
                                    <div class="font-medium">Private Vehicle</div>
                                    <div class="text-sm text-gray-500">Comfort</div>
                                </label>
                                <label
                                    class="border rounded-lg p-3 text-center cursor-pointer hover:bg-gray-50 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-beige">
                                    <input type="radio" name="transport_type" value="flight" class="hidden">
                                    <div class="font-medium">Flight</div>
                                    <div class="text-sm text-gray-500">Fast & Easy</div>
                                </label>
                            </div>
                        </div>

                        <!-- Guide Option -->
                        <div>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="checkbox" name="include_guide" value="1"
                                    class="w-5 h-5 rounded border-gray-300 text-brand-accent focus:ring-brand-accent">
                                <span class="text-gray-700">Include Professional Guide (+$30/day)</span>
                            </label>
                        </div>

                        <button type="submit"
                            class="w-full bg-brand-primary text-white py-3 rounded-lg hover:bg-brand-accent font-semibold">
                            Calculate Estimated Cost
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 text-center text-sm text-gray-500">
                <p>Note: This is an estimate. Actual costs may vary based on season, availability, and specific preferences.
                </p>
            </div>
        </div>
    </div>

    <script>
        // Auto-highlight selected option styling
        document.querySelectorAll('.border.rounded-lg').forEach(label => {
            const radio = label.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                label.classList.add('border-brand-primary', 'bg-brand-beige');
            }

            label.addEventListener('click', function() {
                document.querySelectorAll('.border.rounded-lg').forEach(l => {
                    l.classList.remove('border-brand-primary', 'bg-brand-beige');
                });
                this.classList.add('border-brand-primary', 'bg-brand-beige');
            });
        });
    </script>
@endsection
