<?php

use Illuminate\Support\Facades\Route;

// ================= AUTH =================
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ================= ADMIN CONTROLLERS =================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Http\Controllers\Admin\User\UserController as AdminUserController;
use App\Http\Controllers\Admin\User\StaffConfigController as AdminStaffConfigController;

use App\Http\Controllers\Admin\Travel\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\Travel\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\Travel\TransportController as AdminTransportController;
use App\Http\Controllers\Admin\Travel\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\Travel\GuideProfileController as AdminGuideProfileController;
use App\Http\Controllers\Admin\Travel\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\Travel\BookingController as AdminBookingController;

use App\Http\Controllers\Admin\Tasks\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\Tasks\CalendarController as AdminCalendarController;

use App\Http\Controllers\Admin\Content\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\Content\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\Content\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\Content\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\Content\PageController as AdminPageController;

use App\Http\Controllers\Admin\Finance\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\Finance\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\Finance\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\Communication\EmailController as AdminEmailController;
use App\Http\Controllers\Admin\Reports\FinancialReportController as AdminFinancialReportController;


// ================= STAFF CONTROLLERS =================
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\TaskController as StaffTaskController;
use App\Http\Controllers\Staff\BookingController as StaffBookingController;

// ================= FRONTEND CONTROLLERS =================
use App\Http\Controllers\Frontend\HomeController;

use App\Http\Controllers\Frontend\PackageController;
use App\Http\Controllers\Frontend\HotelController;
use App\Http\Controllers\Frontend\TransportController;
use App\Http\Controllers\Frontend\RentalController;
use App\Http\Controllers\Frontend\GuideController;
use App\Http\Controllers\Frontend\DestinationController;
use App\Http\Controllers\Frontend\BookingController;

use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\FaqController;
use App\Http\Controllers\Frontend\PhotoController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\LegalController;

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\TravelCalculatorController;

// ================= API =================
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ================= PACKAGES =================
Route::get('/packages', [PackageController::class, 'index'])
    ->name('packages.index');

Route::get('/packages/{slug}', [PackageController::class, 'show'])
    ->name('packages.show');

// ================= DESTINATIONS =================
Route::get('/destinations', [DestinationController::class, 'index'])
    ->name('destinations.index');

Route::get('/destinations/{slug}', [DestinationController::class, 'show'])
    ->name('destinations.show');

// ================= HOTELS =================
Route::get('/hotels', [HotelController::class, 'index'])
    ->name('hotels.index');

Route::get('/hotels/{slug}', [HotelController::class, 'show'])
    ->name('hotels.show');

// ================= TRANSPORTS =================
Route::get('/transports', [TransportController::class, 'index'])
    ->name('transports.index');

Route::get('/transports/{id}', [TransportController::class, 'show'])
    ->name('transports.show');

// ================= RENTALS =================
Route::get('/rentals', [RentalController::class, 'index'])
    ->name('rentals.index');

Route::get('/rentals/{id}', [RentalController::class, 'show'])
    ->name('rentals.show');

// ================= GUIDES =================
Route::get('/guides', [GuideController::class, 'index'])
    ->name('guides.index');

Route::get('/guides/{slug}', [GuideController::class, 'show'])
    ->name('guides.show');

/*
|--------------------------------------------------------------------------
| BOOKING ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('booking')->name('booking.')->group(function () {

    Route::get('/{type}/{id}', [BookingController::class, 'create'])
        ->name('create');

    Route::get('/checkout', [BookingController::class, 'showForm'])
        ->name('checkout');

    Route::post('/store', [BookingController::class, 'store'])
        ->name('store');

    Route::get('/confirmation/{booking}', [BookingController::class, 'confirmation'])
        ->name('confirmation');

    Route::get('/status', [BookingController::class, 'status'])
        ->name('status');

    Route::post('/lookup', [BookingController::class, 'lookup'])
        ->name('lookup');

    // Cart AJAX
    Route::post('/add-to-cart', [BookingController::class, 'addToCart'])
        ->name('add-to-cart');

    Route::post('/remove-from-cart', [BookingController::class, 'removeFromCart'])
        ->name('remove-from-cart');

    Route::post('/clear-cart', [BookingController::class, 'clearCart'])
        ->name('clear-cart');
});

/*
|--------------------------------------------------------------------------
| BLOG
|--------------------------------------------------------------------------
*/

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->name('blog.show');

/*
|--------------------------------------------------------------------------
| FAQ
|--------------------------------------------------------------------------
*/

Route::get('/faqs', [FaqController::class, 'index'])
    ->name('faqs.index');

/*
|--------------------------------------------------------------------------
| PHOTOS
|--------------------------------------------------------------------------
*/

Route::get('/photos', [PhotoController::class, 'index'])
    ->name('photos.index');

Route::get('/photos/{id}', [PhotoController::class, 'show'])
    ->name('photos.show');

Route::post('/photos/{id}/inquiry', [PhotoController::class, 'inquiry'])
    ->name('photos.inquiry');

/*
|--------------------------------------------------------------------------
| DYNAMIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/page/{slug}', [PageController::class, 'show'])
    ->name('page.show');

/*
|--------------------------------------------------------------------------
| LEGAL PAGES (CMS-backed with editable defaults)
|--------------------------------------------------------------------------
*/

Route::get('/privacy-policy', [LegalController::class, 'privacy'])
    ->name('privacy');

Route::get('/terms-conditions', [LegalController::class, 'terms'])
    ->name('terms');

/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact.index');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| TRAVEL CALCULATOR
|--------------------------------------------------------------------------
*/

Route::get('/travel-calculator', [TravelCalculatorController::class, 'index'])
    ->name('calculator.index');

Route::post('/travel-calculator/calculate', [TravelCalculatorController::class, 'calculate'])
    ->name('calculator.calculate');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | USER MANAGEMENT
        |--------------------------------------------------------------------------
        */
        Route::resource('users', AdminUserController::class);

        Route::put('/users/{id}/restore', [AdminUserController::class, 'restore'])
            ->name('users.restore');

        Route::delete('/users/{id}/force-delete', [AdminUserController::class, 'forceDelete'])
            ->name('users.force-delete');

        /*
        |--------------------------------------------------------------------------
        | STAFF CONFIG
        |--------------------------------------------------------------------------
        */

        Route::get('/staff-config/{user}/edit', [AdminStaffConfigController::class, 'edit'])
            ->name('staff-config.edit');

        Route::put('/staff-config/{user}', [AdminStaffConfigController::class, 'update'])
            ->name('staff-config.update');

        /*
        |--------------------------------------------------------------------------
        | PACKAGES
        |--------------------------------------------------------------------------
        */

        Route::resource('packages', AdminPackageController::class)
            ->except(['show']);

        Route::put('/packages/{id}/restore', [AdminPackageController::class, 'restore'])
            ->name('packages.restore');

        Route::delete('/packages/{id}/force-delete', [AdminPackageController::class, 'forceDelete'])
            ->name('packages.force-delete');

        /*
        |--------------------------------------------------------------------------
        | HOTELS
        |--------------------------------------------------------------------------
        */

        Route::resource('hotels', AdminHotelController::class)
            ->except(['show']);

        Route::put('/hotels/{id}/restore', [AdminHotelController::class, 'restore'])
            ->name('hotels.restore');

        Route::delete('/hotels/{id}/force-delete', [AdminHotelController::class, 'forceDelete'])
            ->name('hotels.force-delete');

        /*
        |--------------------------------------------------------------------------
        | TRANSPORTS
        |--------------------------------------------------------------------------
        */

        Route::resource('transports', AdminTransportController::class)
            ->except(['show']);

        Route::put('/transports/{id}/restore', [AdminTransportController::class, 'restore'])
            ->name('transports.restore');

        Route::delete('/transports/{id}/force-delete', [AdminTransportController::class, 'forceDelete'])
            ->name('transports.force-delete');

        /*
        |--------------------------------------------------------------------------
        | RENTALS
        |--------------------------------------------------------------------------
        */

        Route::resource('rentals', AdminRentalController::class)
            ->except(['show']);

        Route::put('/rentals/{id}/restore', [AdminRentalController::class, 'restore'])
            ->name('rentals.restore');

        Route::delete('/rentals/{id}/force-delete', [AdminRentalController::class, 'forceDelete'])
            ->name('rentals.force-delete');

        /*
        |--------------------------------------------------------------------------
        | GUIDES
        |--------------------------------------------------------------------------
        */

        Route::resource('guides', AdminGuideProfileController::class)
            ->except(['show']);

        Route::put('/guides/{id}/restore', [AdminGuideProfileController::class, 'restore'])
            ->name('guides.restore');

        Route::delete('/guides/{id}/force-delete', [AdminGuideProfileController::class, 'forceDelete'])
            ->name('guides.force-delete');

        /*
        |--------------------------------------------------------------------------
        | DESTINATIONS
        |--------------------------------------------------------------------------
        */

        Route::resource('destinations', AdminDestinationController::class)
            ->except(['show']);

        Route::post('/destinations/{destination}/toggle-active', [AdminDestinationController::class, 'toggleActive'])
            ->name('destinations.toggle-active');

        /*
        |--------------------------------------------------------------------------
        | BOOKINGS
        |--------------------------------------------------------------------------
        */

        Route::resource('bookings', AdminBookingController::class)
            ->except(['create', 'store']);

        Route::put('/bookings/{id}/restore', [AdminBookingController::class, 'restore'])
            ->name('bookings.restore');

        Route::delete('/bookings/{id}/force-delete', [AdminBookingController::class, 'forceDelete'])
            ->name('bookings.force-delete');

        Route::post('/bookings/{booking}/update-status', [AdminBookingController::class, 'updateStatus'])
            ->name('bookings.update-status');

        /*
        |--------------------------------------------------------------------------
        | TASKS
        |--------------------------------------------------------------------------
        */

        Route::get('/tasks/kanban', [AdminTaskController::class, 'kanban'])
            ->name('tasks.kanban');

        Route::resource('tasks', AdminTaskController::class);

        Route::post('/tasks/{task}/update-status', [AdminTaskController::class, 'updateStatus'])
            ->name('tasks.update-status');

        Route::post('/tasks/{task}/add-comment', [AdminTaskController::class, 'addComment'])
            ->name('tasks.add-comment');

        Route::put('/tasks/{id}/restore', [AdminTaskController::class, 'restore'])
            ->name('tasks.restore');

        Route::delete('/tasks/{id}/force-delete', [AdminTaskController::class, 'forceDelete'])
            ->name('tasks.force-delete');

        /*
        |--------------------------------------------------------------------------
        | CALENDAR
        |--------------------------------------------------------------------------
        */

        Route::get('/calendar', [AdminCalendarController::class, 'index'])
            ->name('calendar.index');

        Route::get('/calendar/events', [AdminCalendarController::class, 'getEvents'])
            ->name('calendar.events');

        Route::post('/calendar/events', [AdminCalendarController::class, 'storeEvent'])
            ->name('calendar.store-event');

        /*
        |--------------------------------------------------------------------------
        | BLOG
        |--------------------------------------------------------------------------
        */

        Route::resource('blog', AdminBlogController::class);

        Route::put('/blog/{id}/restore', [AdminBlogController::class, 'restore'])
            ->name('blog.restore');

        Route::delete('/blog/{id}/force-delete', [AdminBlogController::class, 'forceDelete'])
            ->name('blog.force-delete');

        /*
        |--------------------------------------------------------------------------
        | TESTIMONIALS
        |--------------------------------------------------------------------------
        */

        Route::resource('testimonials', AdminTestimonialController::class);

        Route::post('/testimonials/{testimonial}/approve', [AdminTestimonialController::class, 'approve'])
            ->name('testimonials.approve');

        /*
        |--------------------------------------------------------------------------
        | FAQS
        |--------------------------------------------------------------------------
        */

        Route::resource('faqs', AdminFaqController::class);

        Route::post('/faqs/reorder', [AdminFaqController::class, 'reorder'])
            ->name('faqs.reorder');

        /*
        |--------------------------------------------------------------------------
        | PHOTOS
        |--------------------------------------------------------------------------
        */

        Route::resource('photos', AdminPhotoController::class);

        Route::put('/photos/{id}/restore', [AdminPhotoController::class, 'restore'])
            ->name('photos.restore');

        Route::delete('/photos/{id}/force-delete', [AdminPhotoController::class, 'forceDelete'])
            ->name('photos.force-delete');

        /*
        |--------------------------------------------------------------------------
        | PAGES
        |--------------------------------------------------------------------------
        */

        Route::resource('pages', AdminPageController::class);

        // Menus
        Route::resource('menus', \App\Http\Controllers\Admin\Content\MenuController::class);

        Route::put('/pages/{id}/restore', [AdminPageController::class, 'restore'])
            ->name('pages.restore');

        Route::delete('/pages/{id}/force-delete', [AdminPageController::class, 'forceDelete'])
            ->name('pages.force-delete');

        Route::get('/pages/preview/{id}', [AdminPageController::class, 'preview'])
            ->name('pages.preview');

        /*
        |--------------------------------------------------------------------------
        | Finance
        |--------------------------------------------------------------------------
        */

        Route::prefix('finance')->name('finance.')->group(function () {
            Route::resource('transactions', AdminTransactionController::class);
            Route::resource('accounts', AdminAccountController::class);
            Route::resource('invoices', AdminInvoiceController::class);
            Route::post('/invoices/{invoice}/mark-paid', [AdminInvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
            Route::get('/invoices/{invoice}/pdf', [AdminInvoiceController::class, 'generatePDF'])->name('invoices.pdf');
        });

        /*
        |--------------------------------------------------------------------------
        | Email Communication
        |--------------------------------------------------------------------------
        */

        Route::prefix('emails')->name('emails.')->group(function () {
            Route::get('/inbox', [AdminEmailController::class, 'inbox'])->name('inbox');
            Route::get('/sent', [AdminEmailController::class, 'sent'])->name('sent');
            Route::get('/compose', [AdminEmailController::class, 'compose'])->name('compose');
            Route::post('/send', [AdminEmailController::class, 'store'])->name('send');
            Route::get('/{email}', [AdminEmailController::class, 'show'])->name('show');
            Route::post('/{email}/reply', [AdminEmailController::class, 'reply'])->name('reply');
            Route::post('/{email}/toggle-star', [AdminEmailController::class, 'toggleStar'])->name('toggle-star');
            Route::delete('/{email}/trash', [AdminEmailController::class, 'moveToTrash'])->name('trash');
        });


        // Contact Messages
        Route::resource('contact-messages', \App\Http\Controllers\Admin\Communication\ContactMessageController::class)->only(['index', 'show', 'destroy']);
        Route::post('/contact-messages/{contactMessage}/reply', [\App\Http\Controllers\Admin\Communication\ContactMessageController::class, 'reply'])->name('contact-messages.reply');

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/bookings', [\App\Http\Controllers\Admin\Reports\BookingReportController::class, 'index'])->name('bookings');
            Route::get('/bookings/export', [\App\Http\Controllers\Admin\Reports\BookingReportController::class, 'export'])->name('bookings.export');
            Route::get('/tasks', [\App\Http\Controllers\Admin\Reports\TaskReportController::class, 'index'])->name('tasks');
            Route::get('/staff-performance', [\App\Http\Controllers\Admin\Reports\StaffPerformanceController::class, 'index'])->name('staff-performance');
        });

        // Task Assignments
        Route::get('/task-assignments', [\App\Http\Controllers\Admin\Tasks\TaskAssignmentController::class, 'index'])->name('tasks.assignments');
        Route::post('/tasks/{task}/assign', [\App\Http\Controllers\Admin\Tasks\TaskAssignmentController::class, 'assign'])->name('tasks.assign');
        Route::post('/tasks/{task}/reassign', [\App\Http\Controllers\Admin\Tasks\TaskAssignmentController::class, 'reassign'])->name('tasks.reassign');
        Route::delete('/tasks/{task}/unassign/{user}', [\App\Http\Controllers\Admin\Tasks\TaskAssignmentController::class, 'unassign'])->name('tasks.unassign');


        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/financial', [AdminFinancialReportController::class, 'index'])->name('financial');
        });
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN REGISTRATION
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| STAFF ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/dashboard', [StaffDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/tasks', [StaffTaskController::class, 'index'])
            ->name('tasks.index');

        Route::get('/tasks/{task}', [StaffTaskController::class, 'show'])
            ->name('tasks.show');

        Route::post('/tasks/{task}/update-status', [StaffTaskController::class, 'updateStatus'])
            ->name('tasks.update-status');

        Route::post('/tasks/{task}/add-comment', [StaffTaskController::class, 'addComment'])
            ->name('tasks.add-comment');

        Route::get('/bookings/{booking}', [StaffBookingController::class, 'show'])
            ->name('bookings.show');

        // Add inside staff group:
        Route::get('/tasks/calendar', [\App\Http\Controllers\Staff\CalendarController::class, 'index'])->name('tasks.calendar');
        Route::get('/calendar/events', [\App\Http\Controllers\Staff\CalendarController::class, 'getEvents'])->name('calendar.events');
        Route::get('/tasks/dashboard', [StaffDashboardController::class, 'index'])->name('tasks.dashboard');
    });

/*
|--------------------------------------------------------------------------
| API ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('api')
    ->name('api.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])
            ->name('notifications.unread-count');

        Route::get('/notifications/recent', [NotificationController::class, 'recent'])
            ->name('notifications.recent');

        Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.mark-read');

        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');
    });
