<?php

namespace Tests\Feature;

use App\Models\Booking\Booking;
use App\Models\Communication\ContactMessage;
use App\Models\Content\BlogPost;
use App\Models\Content\Menu;
use App\Models\Content\MenuItem;
use App\Models\Crm\Task;
use App\Models\Crm\TaskAssignment;
use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Models\Finance\Transaction;
use App\Models\Settings\StaffConfig;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\User;
use App\Services\FinanceService;
use App\Services\MenuService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class Phase1FixesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin One',
            'email' => 'admin@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    private function staff(string $status = 'active'): User
    {
        return User::create([
            'name' => 'Staff One',
            'email' => 'staff@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'staff',
            'status' => $status,
        ]);
    }

    public function test_suspended_user_cannot_login_or_access_staff_routes(): void
    {
        $suspended = $this->staff('suspended');

        $this->post('/login', [
            'email' => $suspended->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($suspended)->get('/staff/dashboard')->assertRedirect('/login');
    }

    public function test_staff_calendar_route_does_not_collide_with_task_wildcard(): void
    {
        $staff = $this->staff();

        $this->actingAs($staff)->get('/staff/tasks/calendar')->assertOk();
        $this->actingAs($staff)->get('/staff/tasks/dashboard')->assertOk();
    }

    public function test_has_module_access_reads_staff_config_property_correctly(): void
    {
        $admin = $this->admin();
        $staff = $this->staff();
        StaffConfig::create([
            'user_id' => $staff->id,
            'configured_by' => $admin->id,
            'module_access' => ['packages'],
            'packages_permission' => 'all',
            'hotels_permission' => 'none',
            'transports_permission' => 'none',
            'rentals_permission' => 'none',
            'guides_permission' => 'none',
            'bookings_permission' => 'none',
            'blog_permission' => 'none',
            'pages_permission' => 'none',
        ]);

        $this->assertTrue($staff->hasModuleAccess('packages'));
        $this->assertFalse($staff->hasModuleAccess('hotels'));
        $this->assertTrue($staff->hasPermission('packages.edit'));
    }

    public function test_account_store_accepts_default_currency_without_validator_crash(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.finance.accounts.store'), [
            'name' => 'Operating USD',
            'bank_name' => 'Nabil Bank',
        ])->assertRedirect(route('admin.finance.accounts.index'));

        $this->assertDatabaseHas('accounts', [
            'name' => 'Operating USD',
            'currency' => 'USD',
        ]);
    }

    public function test_transaction_update_and_delete_keep_account_balance_in_sync(): void
    {
        $admin = $this->admin();
        $account = Account::create(['name' => 'Main Cash', 'currency' => 'USD', 'balance' => 1000, 'is_active' => true]);

        $service = app(FinanceService::class);
        $tx = $service->recordTransaction([
            'type' => 'income',
            'category' => 'booking_payment',
            'amount' => 500,
            'transaction_date' => now()->toDateString(),
            'account_id' => $account->id,
            'created_by' => $admin->id,
        ]);

        $this->assertEquals(1500.0, (float) $account->fresh()->balance);

        $this->actingAs($admin)->put(route('admin.finance.transactions.update', $tx), [
            'type' => 'income',
            'category' => 'booking_payment',
            'amount' => 300,
            'description' => 'Adjusted',
            'transaction_date' => now()->toDateString(),
            'account_id' => $account->id,
        ])->assertRedirect(route('admin.finance.transactions.index'));

        $this->assertEquals(1300.0, (float) $account->fresh()->balance);

        $this->actingAs($admin)->delete(route('admin.finance.transactions.destroy', $tx))
            ->assertRedirect(route('admin.finance.transactions.index'));

        $this->assertEquals(1000.0, (float) $account->fresh()->balance);
    }

    public function test_standalone_invoice_can_be_created_marked_paid_once_and_printed(): void
    {
        $admin = $this->admin();
        $account = Account::create(['name' => 'Bank USD', 'currency' => 'USD', 'balance' => 0, 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.finance.invoices.store'), [
            'customer_name' => 'Alice Traveler',
            'customer_email' => 'alice@example.com',
            'items' => [
                ['description' => 'Visa Assistance', 'quantity' => 2, 'unit_price' => 50],
            ],
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();
        $this->assertNull($invoice->booking_id);
        $this->assertEquals(113.0, (float) $invoice->total_amount);

        // Printable HTML fallback works without DomPDF
        $this->actingAs($admin)
            ->get(route('admin.finance.invoices.pdf', $invoice))
            ->assertOk()
            ->assertSee($invoice->invoice_number);

        // Mark paid succeeds once
        $this->actingAs($admin)->post(route('admin.finance.invoices.mark-paid', $invoice), [
            'account_id' => $account->id,
        ])->assertRedirect(route('admin.finance.invoices.show', $invoice));

        $this->assertEquals('paid', $invoice->fresh()->status);
        $this->assertEquals(113.0, (float) $account->fresh()->balance);

        // Second mark-paid is blocked
        $this->actingAs($admin)->post(route('admin.finance.invoices.mark-paid', $invoice), [
            'account_id' => $account->id,
        ])->assertSessionHasErrors('invoice');
        $this->assertEquals(113.0, (float) $account->fresh()->balance);
    }

    public function test_booking_checkout_signed_confirmation_and_lookup_prevent_idor(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $package = Package::create([
            'name' => 'Everest Short Trek',
            'short_description' => 'Scenic trek',
            'full_description' => 'A scenic 5-day trek in the Everest Region.',
            'destination' => 'Everest Region',
            'duration_days' => 5,
            'duration_nights' => 4,
            'price' => 1000,
            'featured_image' => 'images/placeholder.jpg',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        // Add to cart and submit checkout using fixed BookingStoreRequest
        $this->postJson(route('booking.add-to-cart'), [
            'type' => 'package',
            'id' => $package->id,
        ])->assertOk()->assertJson(['success' => true]);

        $response = $this->post(route('booking.store'), [
            'customer_name' => 'Bob Explorer',
            'customer_email' => 'bob@example.com',
            'customer_phone' => '+9779800000000',
            'travel_start_date' => now()->addDays(10)->toDateString(),
            'travel_end_date' => now()->addDays(15)->toDateString(),
            'number_of_travelers' => 2,
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect();
        $this->assertEquals(1130.0, (float) $booking->total_amount);
        $this->assertNotNull($booking->customer_id);

        // Unsigned guest request is blocked (prevents sequential IDOR)
        $this->get(route('booking.confirmation', $booking))->assertForbidden();

        // Signed link works
        $this->get(URL::signedRoute('booking.confirmation', ['booking' => $booking->id]))->assertOk();

        // Wrong email on lookup does not disclose booking
        $this->post(route('booking.lookup'), [
            'booking_number' => $booking->booking_number,
            'customer_email' => 'wrong@example.com',
        ])->assertSessionHas('error');

        // Matching email succeeds
        $this->post(route('booking.lookup'), [
            'booking_number' => $booking->booking_number,
            'customer_email' => 'bob@example.com',
        ])->assertOk()->assertSee($booking->booking_number);
    }

    public function test_admin_dashboards_reports_and_staff_performance_work_on_sqlite(): void
    {
        $admin = $this->admin();
        $staff = $this->staff();

        $task = Task::create([
            'title' => 'Check permits',
            'priority' => 'urgent',
            'status' => 'completed',
            'due_date' => now()->toDateString(),
            'created_by' => $admin->id,
            'completed_by' => $staff->id,
            'completed_at' => now(),
        ]);
        TaskAssignment::create(['task_id' => $task->id, 'user_id' => $staff->id, 'status' => 'completed']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.financial'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.bookings'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.tasks'))->assertOk()->assertSee('100%');
        $this->actingAs($admin)->get(route('admin.reports.staff-performance'))->assertOk()->assertSee($staff->name);
    }

    public function test_menu_service_sanitizes_javascript_urls_and_labels(): void
    {
        $menu = Menu::create(['name' => 'Header', 'location' => 'header', 'is_active' => true]);
        MenuItem::create([
            'menu_id' => $menu->id,
            'label' => '<script>alert(1)</script>',
            'url' => 'javascript:alert(1)',
            'order' => 1,
            'is_active' => true,
        ]);

        $html = app(MenuService::class)->renderNav('header');
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    public function test_booking_csv_export_neutralizes_formula_injection(): void
    {
        $admin = $this->admin();
        Booking::create([
            'customer_name' => '=CMD|calc!A0',
            'customer_email' => 'evil@example.com',
            'customer_phone' => '12345',
            'travel_start_date' => now()->addDays(5)->toDateString(),
            'travel_end_date' => now()->addDays(8)->toDateString(),
            'number_of_travelers' => 1,
            'subtotal' => 100,
            'tax' => 13,
            'total_amount' => 113,
            'paid_amount' => 0,
            'due_amount' => 113,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.bookings.export'));
        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString("'=CMD|calc!A0", $content);
    }

    public function test_hotel_and_blog_generate_unique_slugs(): void
    {
        $admin = $this->admin();
        $h1 = Hotel::create([
            'name' => 'Yak & Yeti',
            'address' => 'Durbar Marg',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'description' => 'Historic 5-star hotel in Kathmandu.',
            'featured_image' => 'images/hotel-placeholder.jpg',
            'star_rating' => 5,
            'base_price_per_night' => 150,
            'created_by' => $admin->id,
        ]);
        $h2 = Hotel::create([
            'name' => 'Yak & Yeti',
            'address' => 'Thamel',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'description' => 'Sister boutique hotel in Thamel.',
            'featured_image' => 'images/hotel-placeholder.jpg',
            'star_rating' => 4,
            'base_price_per_night' => 90,
            'created_by' => $admin->id,
        ]);
        $this->assertNotSame($h1->slug, $h2->slug);

        $p1 = BlogPost::create(['title' => 'Nepal Guide', 'excerpt' => 'Excerpt 1', 'content' => 'Hello', 'featured_image' => 'images/blog-placeholder.jpg', 'status' => 'draft', 'author_id' => $admin->id]);
        $p2 = BlogPost::create(['title' => 'Nepal Guide', 'excerpt' => 'Excerpt 2', 'content' => 'World', 'featured_image' => 'images/blog-placeholder.jpg', 'status' => 'draft', 'author_id' => $admin->id]);
        $this->assertNotSame($p1->slug, $p2->slug);
    }

    public function test_contact_message_model_and_reply_mail_work(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $this->post(route('contact.store'), [
            'name' => 'Maya Gurung',
            'email' => 'maya@example.com',
            'phone' => '+9779811111111',
            'subject' => 'Custom Annapurna Trip',
            'message' => 'Looking for a 10-day itinerary.',
        ])->assertRedirect();

        $msg = ContactMessage::firstOrFail();
        $this->actingAs($admin)->post(route('admin.contact-messages.reply', $msg), [
            'reply_message' => 'We would love to help!',
        ])->assertRedirect(route('admin.contact-messages.index'));

        $this->assertSame('replied', $msg->fresh()->status);
        Mail::assertSent(\App\Mail\ContactReplyMail::class);
    }

    public function test_send_task_reminders_command_sends_notification(): void
    {
        $admin = $this->admin();
        $staff = $this->staff();
        $task = Task::create([
            'title' => 'Confirm guide briefing',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => now()->toDateString(),
            'created_by' => $admin->id,
        ]);
        TaskAssignment::create(['task_id' => $task->id, 'user_id' => $staff->id, 'status' => 'assigned']);

        $this->artisan('tasks:send-reminders')->assertExitCode(0);
        $this->assertNotNull($task->fresh()->reminded_at);
    }
}
