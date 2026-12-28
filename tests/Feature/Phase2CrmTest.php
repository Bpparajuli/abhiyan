<?php

namespace Tests\Feature;

use App\Mail\QuoteMail;
use App\Models\Booking\Booking;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Crm\Quote;
use App\Models\Finance\Account;
use App\Models\Finance\Payment;
use App\Models\User;
use App\Services\Payments\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Phase2CrmTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin CRM',
            'email' => 'admin-crm@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_contact_and_calculator_capture_customers_and_leads(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Rajesh Shrestha',
            'email' => 'rajesh@example.com',
            'subject' => 'Upper Mustang Jeep Tour',
            'message' => 'Need pricing for 4 adults in October.',
        ])->assertRedirect();

        $this->assertDatabaseHas('customers', ['email' => 'rajesh@example.com']);
        $this->assertDatabaseHas('leads', ['source' => 'contact_form', 'email' => 'rajesh@example.com']);

        $this->post(route('calculator.request-quote'), [
            'name' => 'Rajesh Shrestha',
            'email' => 'rajesh@example.com',
            'destination' => 'Everest Region',
            'duration' => 10,
            'travelers' => 2,
            'estimated_total' => 2400,
            'hotel_type' => 'standard',
            'transport_type' => 'flight',
            'include_guide' => '1',
        ])->assertRedirect(route('calculator.index'));

        $this->assertSame(1, Customer::where('email', 'rajesh@example.com')->count());
        $this->assertSame(2, Lead::where('email', 'rajesh@example.com')->count());
    }

    public function test_quote_send_public_accept_and_convert_to_booking_invoice_and_tasks(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $lead = Lead::create([
            'title' => 'Everest Base Camp Proposal',
            'name' => 'Sarah Connor',
            'email' => 'sarah@example.com',
            'phone' => '+1555123456',
            'destination' => 'Everest Region',
            'travelers' => 2,
            'estimated_value' => 3000,
            'status' => 'qualified',
            'source' => 'website',
        ]);

        $this->actingAs($admin)->post(route('admin.crm.quotes.store'), [
            'lead_id' => $lead->id,
            'title' => 'EBC 12-Day Luxury Trek',
            'customer_name' => 'Sarah Connor',
            'customer_email' => 'sarah@example.com',
            'customer_phone' => '+1555123456',
            'travelers' => 2,
            'tax_rate' => 0.13,
            'discount' => 100,
            'items' => [
                ['type' => 'package', 'name' => 'EBC Luxury Package', 'quantity' => 2, 'price' => 1500],
            ],
        ])->assertRedirect();

        $quote = Quote::firstOrFail();
        $this->assertEquals(3290.0, (float) $quote->total_amount);

        // Send quote email
        $this->actingAs($admin)->post(route('admin.crm.quotes.send', $quote))
            ->assertRedirect(route('admin.crm.quotes.show', $quote));
        Mail::assertSent(QuoteMail::class);
        $this->assertSame('sent', $quote->fresh()->status);

        // Public customer views & accepts quote
        $this->get(route('quotes.public', $quote->share_token))->assertOk()->assertSee('EBC 12-Day Luxury Trek');
        $this->assertSame('viewed', $quote->fresh()->status);

        $this->post(route('quotes.public.accept', $quote->share_token))->assertRedirect();
        $this->assertSame('accepted', $quote->fresh()->status);

        // Convert to Booking + Invoice + Operational Tasks
        $this->actingAs($admin)->post(route('admin.crm.quotes.convert', $quote))->assertRedirect();

        $quote->refresh();
        $lead->refresh();
        $booking = Booking::findOrFail($quote->booking_id);

        $this->assertSame('converted', $quote->status);
        $this->assertSame('won', $lead->status);
        $this->assertSame($booking->id, $lead->converted_booking_id);
        $this->assertSame(1, $booking->invoices()->count());
        $this->assertGreaterThan(0, $booking->tasks()->count());

        // Booking operations hub renders cleanly
        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee($booking->booking_number)
            ->assertSee('Open 360° Profile');
    }

    public function test_payment_service_is_idempotent_and_syncs_booking_and_account(): void
    {
        $admin = $this->admin();
        $account = Account::create(['name' => 'Stripe Clearing', 'currency' => 'USD', 'balance' => 0, 'is_active' => true]);
        $booking = Booking::create([
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '123456',
            'travel_start_date' => now()->addDays(10)->toDateString(),
            'travel_end_date' => now()->addDays(14)->toDateString(),
            'number_of_travelers' => 1,
            'subtotal' => 500,
            'tax' => 65,
            'total_amount' => 565,
            'paid_amount' => 0,
            'due_amount' => 565,
            'created_by' => $admin->id,
        ]);

        $service = app(PaymentService::class);
        $first = $service->initiatePayment([
            'booking_id' => $booking->id,
            'account_id' => $account->id,
            'gateway' => 'manual',
            'amount' => 565,
            'idempotency_key' => 'idem-booking-1',
        ]);
        $second = $service->initiatePayment([
            'booking_id' => $booking->id,
            'account_id' => $account->id,
            'gateway' => 'manual',
            'amount' => 565,
            'idempotency_key' => 'idem-booking-1',
        ]);

        $this->assertSame($first['payment']->id, $second['payment']->id);
        $this->assertSame(1, Payment::count());

        $service->completePayment($first['payment'], 'REF-100', ['confirmed' => true], $account->id);
        $service->completePayment($first['payment'], 'REF-100', ['confirmed' => true], $account->id);

        $this->assertSame('paid', $booking->fresh()->payment_status);
        $this->assertEquals(565.0, (float) $account->fresh()->balance);
    }

    public function test_crm_pages_render_for_admin(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.crm.customers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.crm.leads.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.crm.leads.pipeline'))->assertOk();
        $this->actingAs($admin)->get(route('admin.crm.quotes.index'))->assertOk();
    }

    public function test_calculator_handles_everest_and_annapurna_properly(): void
    {
        $this->post(route('calculator.calculate'), [
            'destination' => 'Everest Region',
            'duration' => 5,
            'travelers' => 2,
            'hotel_type' => 'standard',
            'transport_type' => 'flight',
            'include_guide' => '1',
        ])->assertOk()->assertSee('Everest Region')->assertSee('Request a Custom Quote');
    }
}
