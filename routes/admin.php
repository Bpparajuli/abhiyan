<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\Communication\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\Communication\EmailController as AdminEmailController;
use App\Http\Controllers\Admin\Content\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\Content\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\Content\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\Content\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\Content\PageController as AdminPageController;
use App\Http\Controllers\Admin\Content\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\Content\SiteContentController as AdminSiteContentController;
use App\Http\Controllers\Admin\Content\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\Crm\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\Crm\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\Crm\QuoteController as AdminQuoteController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\Finance\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\Finance\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\Finance\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\Reports\BookingReportController as AdminBookingReportController;
use App\Http\Controllers\Admin\Reports\FinancialReportController as AdminFinancialReportController;
use App\Http\Controllers\Admin\Reports\StaffPerformanceController as AdminStaffPerformanceController;
use App\Http\Controllers\Admin\Reports\TaskReportController as AdminTaskReportController;
use App\Http\Controllers\Admin\Tasks\CalendarController as AdminCalendarController;
use App\Http\Controllers\Admin\Tasks\TaskAssignmentController as AdminTaskAssignmentController;
use App\Http\Controllers\Admin\Tasks\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\Travel\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\Travel\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\Travel\GuideProfileController as AdminGuideProfileController;
use App\Http\Controllers\Admin\Travel\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\Travel\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\Travel\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\Travel\TransportController as AdminTransportController;
use App\Http\Controllers\Admin\User\StaffConfigController as AdminStaffConfigController;
use App\Http\Controllers\Admin\User\UserController as AdminUserController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // User Management & Staff Config
        Route::resource('users', AdminUserController::class);
        Route::put('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
        Route::delete('/users/{id}/force-delete', [AdminUserController::class, 'forceDelete'])->name('users.force-delete');

        Route::get('/staff-config/{user}/edit', [AdminStaffConfigController::class, 'edit'])->name('staff-config.edit');
        Route::put('/staff-config/{user}', [AdminStaffConfigController::class, 'update'])->name('staff-config.update');

        // CRM: Customers, Leads/Pipeline, Quotes
        Route::prefix('crm')->name('crm.')->group(function () {
            Route::resource('customers', AdminCustomerController::class);
            Route::post('/customers/{customer}/activities', [AdminCustomerController::class, 'addActivity'])->name('customers.activities.store');

            Route::get('/leads/pipeline', [AdminLeadController::class, 'pipeline'])->name('leads.pipeline');
            Route::resource('leads', AdminLeadController::class);
            Route::post('/leads/{lead}/status', [AdminLeadController::class, 'updateStatus'])->name('leads.update-status');
            Route::post('/leads/{lead}/activities', [AdminLeadController::class, 'addActivity'])->name('leads.activities.store');

            Route::resource('quotes', AdminQuoteController::class)->except(['edit', 'update']);
            Route::post('/quotes/{quote}/send', [AdminQuoteController::class, 'send'])->name('quotes.send');
            Route::post('/quotes/{quote}/convert', [AdminQuoteController::class, 'convert'])->name('quotes.convert');
        });

        // Travel Catalog
        Route::resource('packages', AdminPackageController::class)->except(['show']);
        Route::put('/packages/{id}/restore', [AdminPackageController::class, 'restore'])->name('packages.restore');
        Route::delete('/packages/{id}/force-delete', [AdminPackageController::class, 'forceDelete'])->name('packages.force-delete');

        Route::resource('hotels', AdminHotelController::class)->except(['show']);
        Route::put('/hotels/{id}/restore', [AdminHotelController::class, 'restore'])->name('hotels.restore');
        Route::delete('/hotels/{id}/force-delete', [AdminHotelController::class, 'forceDelete'])->name('hotels.force-delete');

        Route::resource('transports', AdminTransportController::class)->except(['show']);
        Route::put('/transports/{id}/restore', [AdminTransportController::class, 'restore'])->name('transports.restore');
        Route::delete('/transports/{id}/force-delete', [AdminTransportController::class, 'forceDelete'])->name('transports.force-delete');

        Route::resource('rentals', AdminRentalController::class)->except(['show']);
        Route::put('/rentals/{id}/restore', [AdminRentalController::class, 'restore'])->name('rentals.restore');
        Route::delete('/rentals/{id}/force-delete', [AdminRentalController::class, 'forceDelete'])->name('rentals.force-delete');

        Route::resource('guides', AdminGuideProfileController::class)->except(['show']);
        Route::put('/guides/{id}/restore', [AdminGuideProfileController::class, 'restore'])->name('guides.restore');
        Route::delete('/guides/{id}/force-delete', [AdminGuideProfileController::class, 'forceDelete'])->name('guides.force-delete');

        Route::resource('destinations', AdminDestinationController::class)->except(['show']);
        Route::post('/destinations/{destination}/toggle-active', [AdminDestinationController::class, 'toggleActive'])->name('destinations.toggle-active');

        // Bookings Operations Hub
        Route::resource('bookings', AdminBookingController::class)->except(['create', 'store']);
        Route::put('/bookings/{id}/restore', [AdminBookingController::class, 'restore'])->name('bookings.restore');
        Route::delete('/bookings/{id}/force-delete', [AdminBookingController::class, 'forceDelete'])->name('bookings.force-delete');
        Route::post('/bookings/{booking}/update-status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
        Route::post('/bookings/{booking}/generate-invoice', [AdminBookingController::class, 'generateInvoice'])->name('bookings.generate-invoice');
        Route::post('/bookings/{booking}/record-payment', [AdminBookingController::class, 'recordPayment'])->name('bookings.record-payment');

        // Tasks & Calendar
        Route::get('/tasks/kanban', [AdminTaskController::class, 'kanban'])->name('tasks.kanban');
        Route::resource('tasks', AdminTaskController::class);
        Route::post('/tasks/{task}/update-status', [AdminTaskController::class, 'updateStatus'])->name('tasks.update-status');
        Route::post('/tasks/{task}/add-comment', [AdminTaskController::class, 'addComment'])->name('tasks.add-comment');
        Route::put('/tasks/{id}/restore', [AdminTaskController::class, 'restore'])->name('tasks.restore');
        Route::delete('/tasks/{id}/force-delete', [AdminTaskController::class, 'forceDelete'])->name('tasks.force-delete');

        Route::get('/task-assignments', [AdminTaskAssignmentController::class, 'index'])->name('tasks.assignments');
        Route::post('/tasks/{task}/assign', [AdminTaskAssignmentController::class, 'assign'])->name('tasks.assign');
        Route::post('/tasks/{task}/reassign', [AdminTaskAssignmentController::class, 'reassign'])->name('tasks.reassign');
        Route::delete('/tasks/{task}/unassign/{user}', [AdminTaskAssignmentController::class, 'unassign'])->name('tasks.unassign');

        Route::get('/calendar', [AdminCalendarController::class, 'index'])->name('calendar.index');
        Route::get('/calendar/events', [AdminCalendarController::class, 'getEvents'])->name('calendar.events');
        Route::post('/calendar/events', [AdminCalendarController::class, 'storeEvent'])->name('calendar.store-event');

        // Content & CMS
        Route::resource('blog', AdminBlogController::class);
        Route::put('/blog/{id}/restore', [AdminBlogController::class, 'restore'])->name('blog.restore');
        Route::delete('/blog/{id}/force-delete', [AdminBlogController::class, 'forceDelete'])->name('blog.force-delete');

        Route::resource('testimonials', AdminTestimonialController::class);
        Route::post('/testimonials/{testimonial}/approve', [AdminTestimonialController::class, 'approve'])->name('testimonials.approve');

        Route::resource('faqs', AdminFaqController::class);
        Route::post('/faqs/reorder', [AdminFaqController::class, 'reorder'])->name('faqs.reorder');

        Route::resource('photos', AdminPhotoController::class);
        Route::put('/photos/{id}/restore', [AdminPhotoController::class, 'restore'])->name('photos.restore');
        Route::delete('/photos/{id}/force-delete', [AdminPhotoController::class, 'forceDelete'])->name('photos.force-delete');

        Route::resource('menus', AdminMenuController::class);

        Route::prefix('content')->name('content.')->group(function () {
            Route::get('/site', [AdminSiteContentController::class, 'index'])->name('site.index');
            Route::post('/site', [AdminSiteContentController::class, 'update'])->name('site.update');
            Route::post('/site/discard-draft', [AdminSiteContentController::class, 'discardDraft'])->name('site.discard-draft');
            Route::post('/site/restore/{revision}', [AdminSiteContentController::class, 'restore'])->name('site.restore');

            Route::get('/media', [AdminMediaController::class, 'index'])->name('media.index');
            Route::get('/media/picker', [AdminMediaController::class, 'picker'])->name('media.picker');
            Route::post('/media/sync', [AdminMediaController::class, 'sync'])->name('media.sync');
            Route::post('/media/select', [AdminMediaController::class, 'select'])->name('media.select');
            Route::post('/media', [AdminMediaController::class, 'store'])->name('media.store');
            Route::post('/media/{media}/alt', [AdminMediaController::class, 'updateAlt'])->name('media.alt');
            Route::delete('/media/{media}', [AdminMediaController::class, 'destroy'])->name('media.destroy');
        });

        Route::resource('pages', AdminPageController::class);
        Route::put('/pages/{id}/restore', [AdminPageController::class, 'restore'])->name('pages.restore');
        Route::delete('/pages/{id}/force-delete', [AdminPageController::class, 'forceDelete'])->name('pages.force-delete');
        Route::get('/pages/preview/{id}', [AdminPageController::class, 'preview'])->name('pages.preview');

        // Finance
        Route::prefix('finance')->name('finance.')->group(function () {
            Route::resource('transactions', AdminTransactionController::class)->except(['show']);
            Route::resource('accounts', AdminAccountController::class)->except(['show']);
            Route::resource('invoices', AdminInvoiceController::class)->except(['edit', 'update', 'destroy']);
            Route::post('/invoices/{invoice}/mark-paid', [AdminInvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
            Route::get('/invoices/{invoice}/pdf', [AdminInvoiceController::class, 'generatePDF'])->name('invoices.pdf');
        });

        // Communication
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

        Route::resource('contact-messages', AdminContactMessageController::class)->only(['index', 'show', 'destroy']);
        Route::post('/contact-messages/{contactMessage}/reply', [AdminContactMessageController::class, 'reply'])->name('contact-messages.reply');

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/bookings', [AdminBookingReportController::class, 'index'])->name('bookings');
            Route::get('/bookings/export', [AdminBookingReportController::class, 'export'])->name('bookings.export');
            Route::get('/financial', [AdminFinancialReportController::class, 'index'])->name('financial');
            Route::get('/tasks', [AdminTaskReportController::class, 'index'])->name('tasks');
            Route::get('/staff-performance', [AdminStaffPerformanceController::class, 'index'])->name('staff-performance');
        });

        // Double-Entry Accounting (Phase 3)
        Route::prefix('accounting')->name('accounting.')->group(function () {
            Route::get('/accounts', [\App\Http\Controllers\Admin\Accounting\ChartOfAccountController::class, 'index'])->name('accounts.index');
            Route::post('/accounts', [\App\Http\Controllers\Admin\Accounting\ChartOfAccountController::class, 'store'])->name('accounts.store');
            Route::delete('/accounts/{account}', [\App\Http\Controllers\Admin\Accounting\ChartOfAccountController::class, 'destroy'])->name('accounts.destroy');

            Route::get('/journals', [\App\Http\Controllers\Admin\Accounting\JournalEntryController::class, 'index'])->name('journals.index');
            Route::get('/journals/create', [\App\Http\Controllers\Admin\Accounting\JournalEntryController::class, 'create'])->name('journals.create');
            Route::post('/journals', [\App\Http\Controllers\Admin\Accounting\JournalEntryController::class, 'store'])->name('journals.store');
            Route::get('/journals/{journal}', [\App\Http\Controllers\Admin\Accounting\JournalEntryController::class, 'show'])->name('journals.show');
            Route::post('/journals/{journal}/void', [\App\Http\Controllers\Admin\Accounting\JournalEntryController::class, 'void'])->name('journals.void');

            Route::get('/vendors', [\App\Http\Controllers\Admin\Accounting\VendorController::class, 'index'])->name('vendors.index');
            Route::post('/vendors', [\App\Http\Controllers\Admin\Accounting\VendorController::class, 'store'])->name('vendors.store');
            Route::delete('/vendors/{vendor}', [\App\Http\Controllers\Admin\Accounting\VendorController::class, 'destroy'])->name('vendors.destroy');

            Route::get('/bills', [\App\Http\Controllers\Admin\Accounting\VendorBillController::class, 'index'])->name('bills.index');
            Route::post('/bills', [\App\Http\Controllers\Admin\Accounting\VendorBillController::class, 'store'])->name('bills.store');
            Route::post('/bills/{bill}/approve', [\App\Http\Controllers\Admin\Accounting\VendorBillController::class, 'approve'])->name('bills.approve');
            Route::post('/bills/{bill}/pay', [\App\Http\Controllers\Admin\Accounting\VendorBillController::class, 'pay'])->name('bills.pay');

            Route::get('/expenses', [\App\Http\Controllers\Admin\Accounting\ExpenseClaimController::class, 'index'])->name('expenses.index');
            Route::post('/expenses', [\App\Http\Controllers\Admin\Accounting\ExpenseClaimController::class, 'store'])->name('expenses.store');
            Route::post('/expenses/{expense}/approve', [\App\Http\Controllers\Admin\Accounting\ExpenseClaimController::class, 'approve'])->name('expenses.approve');
            Route::post('/expenses/{expense}/reject', [\App\Http\Controllers\Admin\Accounting\ExpenseClaimController::class, 'reject'])->name('expenses.reject');
            Route::post('/expenses/{expense}/pay', [\App\Http\Controllers\Admin\Accounting\ExpenseClaimController::class, 'pay'])->name('expenses.pay');

            Route::get('/reports', [\App\Http\Controllers\Admin\Accounting\AccountingReportController::class, 'index'])->name('reports.index');

            Route::get('/settings', [\App\Http\Controllers\Admin\Accounting\AccountingSettingsController::class, 'index'])->name('settings.index');
            Route::post('/settings/tax-rules', [\App\Http\Controllers\Admin\Accounting\AccountingSettingsController::class, 'storeTaxRule'])->name('settings.tax-rules.store');
            Route::post('/settings/fx', [\App\Http\Controllers\Admin\Accounting\AccountingSettingsController::class, 'storeExchangeRate'])->name('settings.fx.store');
            Route::post('/settings/transfer', [\App\Http\Controllers\Admin\Accounting\AccountingSettingsController::class, 'transfer'])->name('settings.transfer');
            Route::post('/settings/bank-import', [\App\Http\Controllers\Admin\Accounting\AccountingSettingsController::class, 'importBankCsv'])->name('settings.bank-import');
        });

        // Enterprise CMS Tools (Phase 4)
        Route::prefix('cms')->name('cms.')->group(function () {
            Route::get('/seo', [\App\Http\Controllers\Admin\Cms\SeoController::class, 'index'])->name('seo.index');
            Route::post('/revisions/{revision}/restore', [\App\Http\Controllers\Admin\Cms\SeoController::class, 'restoreRevision'])->name('revisions.restore');

            Route::get('/redirects', [\App\Http\Controllers\Admin\Cms\RedirectController::class, 'index'])->name('redirects.index');
            Route::post('/redirects', [\App\Http\Controllers\Admin\Cms\RedirectController::class, 'store'])->name('redirects.store');
            Route::delete('/redirects/{redirect}', [\App\Http\Controllers\Admin\Cms\RedirectController::class, 'destroy'])->name('redirects.destroy');

            Route::get('/forms', [\App\Http\Controllers\Admin\Cms\FormBuilderController::class, 'index'])->name('forms.index');
            Route::post('/forms', [\App\Http\Controllers\Admin\Cms\FormBuilderController::class, 'store'])->name('forms.store');
            Route::get('/forms/{form}/submissions', [\App\Http\Controllers\Admin\Cms\FormBuilderController::class, 'submissions'])->name('forms.submissions');
            Route::delete('/forms/{form}', [\App\Http\Controllers\Admin\Cms\FormBuilderController::class, 'destroy'])->name('forms.destroy');

            Route::get('/newsletter', [\App\Http\Controllers\Admin\Cms\NewsletterController::class, 'index'])->name('newsletter.index');
            Route::get('/newsletter/export', [\App\Http\Controllers\Admin\Cms\NewsletterController::class, 'export'])->name('newsletter.export');
        });

        // Automation Engine (Phase 4)
        Route::prefix('automation')->name('automation.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Automation\AutomationRuleController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\Automation\AutomationRuleController::class, 'store'])->name('store');
            Route::post('/{rule}/toggle', [\App\Http\Controllers\Admin\Automation\AutomationRuleController::class, 'toggle'])->name('toggle');
            Route::delete('/{rule}', [\App\Http\Controllers\Admin\Automation\AutomationRuleController::class, 'destroy'])->name('destroy');
        });
    });
