<?php

use Illuminate\Support\Facades\Route;

// ================= AUTH =================
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ================= FRONTEND CONTROLLERS =================
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DestinationController;
use App\Http\Controllers\Frontend\FaqController;
use App\Http\Controllers\Frontend\GuideController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\HotelController;
use App\Http\Controllers\Frontend\LegalController;
use App\Http\Controllers\Frontend\PackageController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentCallbackController;
use App\Http\Controllers\Frontend\PhotoController;
use App\Http\Controllers\Frontend\QuotePublicController;
use App\Http\Controllers\Frontend\RentalController;
use App\Http\Controllers\Frontend\TransportController;
use App\Http\Controllers\Frontend\TravelCalculatorController;

// ================= API =================
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'active', 'role:super_admin'])->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| PUBLIC FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');

Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{slug}', [HotelController::class, 'show'])->name('hotels.show');

Route::get('/transports', [TransportController::class, 'index'])->name('transports.index');
Route::get('/transports/{id}', [TransportController::class, 'show'])->name('transports.show');

Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
Route::get('/rentals/{id}', [RentalController::class, 'show'])->name('rentals.show');

Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guides/{slug}', [GuideController::class, 'show'])->name('guides.show');

/*
|--------------------------------------------------------------------------
| BOOKING & CART ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/checkout', [BookingController::class, 'showForm'])->name('checkout');
    Route::post('/store', [BookingController::class, 'store'])->name('store');
    Route::get('/confirmation/{booking}', [BookingController::class, 'confirmation'])->name('confirmation');
    Route::get('/status', [BookingController::class, 'status'])->name('status');
    Route::post('/lookup', [BookingController::class, 'lookup'])->middleware('throttle:10,1')->name('lookup');

    Route::post('/add-to-cart', [BookingController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/remove-from-cart', [BookingController::class, 'removeFromCart'])->name('remove-from-cart');
    Route::post('/clear-cart', [BookingController::class, 'clearCart'])->name('clear-cart');

    Route::get('/{type}/{id}', [BookingController::class, 'create'])->name('create');
});

/*
|--------------------------------------------------------------------------
| PUBLIC QUOTES & PAYMENT CALLBACKS
|--------------------------------------------------------------------------
*/

Route::get('/quote/{token}', [QuotePublicController::class, 'show'])->name('quotes.public');
Route::post('/quote/{token}/accept', [QuotePublicController::class, 'accept'])->middleware('throttle:10,1')->name('quotes.public.accept');
Route::post('/quote/{token}/reject', [QuotePublicController::class, 'reject'])->middleware('throttle:10,1')->name('quotes.public.reject');

Route::match(['get', 'post'], '/payments/callback/{gateway}', [PaymentCallbackController::class, 'handle'])
    ->name('payments.callback');

/*
|--------------------------------------------------------------------------
| CONTENT, CONTACT & CALCULATOR
|--------------------------------------------------------------------------
*/

Route::get('/blog/feed.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'rss'])->name('blog.rss');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');

Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
Route::get('/photos/{id}', [PhotoController::class, 'show'])->name('photos.show');
Route::post('/photos/{id}/inquiry', [PhotoController::class, 'inquiry'])->middleware('throttle:10,1')->name('photos.inquiry');

Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');

Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/terms-conditions', [LegalController::class, 'terms'])->name('terms');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

Route::get('/travel-calculator', [TravelCalculatorController::class, 'index'])->name('calculator.index');
Route::post('/travel-calculator/calculate', [TravelCalculatorController::class, 'calculate'])->name('calculator.calculate');
Route::post('/travel-calculator/request-quote', [TravelCalculatorController::class, 'requestQuote'])->middleware('throttle:10,1')->name('calculator.request-quote');

/*
|--------------------------------------------------------------------------
| MODULAR PANEL ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__ . '/admin.php';
require __DIR__ . '/staff.php';
require __DIR__ . '/portal.php';

/*
|--------------------------------------------------------------------------
| SEO, SITEMAP, RSS, DYNAMIC FORMS & NEWSLETTER
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'xml'])->name('seo.sitemap');
Route::get('/robots.txt', [\App\Http\Controllers\Frontend\SitemapController::class, 'robots'])->name('seo.robots');

Route::get('/forms/{slug}', [\App\Http\Controllers\Frontend\FormController::class, 'show'])->name('forms.show');
Route::post('/forms/{slug}', [\App\Http\Controllers\Frontend\FormController::class, 'submit'])->middleware('throttle:10,1')->name('forms.submit');

Route::post('/newsletter/subscribe', [\App\Http\Controllers\Frontend\NewsletterController::class, 'subscribe'])->middleware('throttle:15,1')->name('newsletter.subscribe');
Route::post('/newsletter/unsubscribe', [\App\Http\Controllers\Frontend\NewsletterController::class, 'unsubscribe'])->middleware('throttle:15,1')->name('newsletter.unsubscribe');

/*
|--------------------------------------------------------------------------
| INTERNAL API ROUTES
|--------------------------------------------------------------------------
*/

// Public cart badge count (fixes 404 console error in site header).
Route::get('/api/cart/count', function () {
    return response()->json(['count' => count(session('booking_cart', []))]);
})->name('api.cart.count');

Route::prefix('api')
    ->name('api.')
    ->middleware(['auth', 'active'])
    ->group(function () {
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
        Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('notifications.recent');
        Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    });
