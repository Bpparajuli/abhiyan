<footer class="bg-gray-900 text-white mt-12">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">Abhiyan Travel</h3>
                <p class="text-gray-400">Your trusted partner for unforgettable travel experiences in Nepal and beyond.
                </p>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('packages.index') }}" class="hover:text-white">Packages</a></li>
                    <li><a href="{{ route('destinations.index') }}" class="hover:text-white">Destinations</a></li>
                    <li><a href="{{ route('hotels.index') }}" class="hover:text-white">Hotels</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-white">Contact</a></li>
                    @guest
                        <li><a href="{{ route('login') }}" class="hover:text-white">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white">Register</a></li>
                    @else
                        <li><a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('staff.dashboard') }}" class="hover:text-white">My Dashboard</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="hover:text-white">Logout ({{ auth()->user()->name }})</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Support</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('faqs.index') }}" class="hover:text-white">FAQs</a></li>
                    <li><a href="{{ route('booking.status') }}" class="hover:text-white">Booking Status</a></li>
                    <li><a href="{{ route('calculator.index') }}" class="hover:text-white">Travel Calculator</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white">Terms &amp; Conditions</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Contact Us</h4>
                <ul class="space-y-2 text-gray-400">
                    <li>📞 +977 1 1234567</li>
                    <li>✉️ info@abhiyan.com</li>
                    <li>📍 Kathmandu, Nepal</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; {{ date('Y') }} Abhiyan Travel Agency. All rights reserved.</p>
        </div>
    </div>
</footer>
