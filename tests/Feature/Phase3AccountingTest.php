<?php

namespace Tests\Feature;

use App\Models\Accounting\ChartOfAccount;
use App\Models\Accounting\ExpenseClaim;
use App\Models\Accounting\JournalEntry;
use App\Models\Accounting\Vendor;
use App\Models\Accounting\VendorBill;
use App\Models\Booking\Booking;
use App\Models\Finance\Account;
use App\Models\Finance\Invoice;
use App\Models\Finance\Transaction;
use App\Models\User;
use App\Services\AccountingService;
use App\Services\FinanceService;
use Database\Seeders\ChartOfAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Phase3AccountingTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Accountant Admin',
            'email' => 'acct@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_unbalanced_journal_entry_is_rejected_and_balanced_void_preserves_trial_balance(): void
    {
        $this->seed(ChartOfAccountSeeder::class);
        $admin = $this->admin();
        $this->actingAs($admin);

        $bank = ChartOfAccount::where('code', '1020')->firstOrFail();
        $capital = ChartOfAccount::where('code', '3010')->firstOrFail();
        $service = app(AccountingService::class);

        $rejected = false;
        try {
            $service->postJournalEntry(['description' => 'Bad Entry'], [
                ['chart_of_account_id' => $bank->id, 'debit' => 100, 'credit' => 0],
                ['chart_of_account_id' => $capital->id, 'debit' => 0, 'credit' => 90],
            ]);
        } catch (ValidationException $e) {
            $rejected = true;
        }
        $this->assertTrue($rejected);

        $entry = $service->postJournalEntry(['description' => 'Owner capital'], [
            ['chart_of_account_id' => $bank->id, 'debit' => 5000, 'credit' => 0],
            ['chart_of_account_id' => $capital->id, 'debit' => 0, 'credit' => 5000],
        ]);

        $tb = $service->trialBalance();
        $this->assertTrue($tb['is_balanced']);
        $this->assertEquals(5000.0, $tb['total_debit']);

        $bs = $service->balanceSheet();
        $this->assertTrue($bs['is_balanced']);
        $this->assertEquals(5000.0, $bs['total_assets']);

        $service->voidJournalEntry($entry, 'Correction');
        $this->assertSame('void', $entry->fresh()->status);
        $this->assertTrue($service->trialBalance()['is_balanced']);
    }

    public function test_invoice_vendor_bill_expense_claim_and_trip_profitability_integrate_with_gl(): void
    {
        $this->seed(ChartOfAccountSeeder::class);
        $admin = $this->admin();
        $bank = Account::create(['name' => 'Operating USD', 'currency' => 'USD', 'balance' => 10000, 'is_active' => true]);

        $booking = Booking::create([
            'customer_name' => 'Tenzing Sherpa',
            'customer_email' => 'tenzing@example.com',
            'customer_phone' => '9800000001',
            'travel_start_date' => now()->addDays(15)->toDateString(),
            'travel_end_date' => now()->addDays(25)->toDateString(),
            'number_of_travelers' => 2,
            'subtotal' => 2000,
            'tax' => 260,
            'total_amount' => 2260,
            'paid_amount' => 0,
            'due_amount' => 2260,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin);
        $invoice = app(FinanceService::class)->generateInvoice($booking);
        $this->post(route('admin.finance.invoices.mark-paid', $invoice), [
            'account_id' => $bank->id,
        ])->assertRedirect();

        $this->assertSame(1, JournalEntry::where('reference_type', 'invoice')->count());

        // Vendor + Bill + Approve + Pay
        $vendor = Vendor::create(['name' => 'Everest Hotel Group', 'type' => 'hotel', 'currency' => 'USD']);
        $this->actingAs($admin)->post(route('admin.accounting.bills.store'), [
            'vendor_id' => $vendor->id,
            'booking_id' => $booking->id,
            'bill_date' => now()->toDateString(),
            'due_date' => now()->addDays(10)->toDateString(),
            'description' => 'Teahouse lodging',
            'quantity' => 1,
            'unit_price' => 800,
            'tax' => 0,
        ])->assertRedirect();

        $bill = VendorBill::firstOrFail();
        $this->actingAs($admin)->post(route('admin.accounting.bills.approve', $bill))->assertRedirect();
        $this->assertSame('approved', $bill->fresh()->status);

        $this->actingAs($admin)->post(route('admin.accounting.bills.pay', $bill), [
            'account_id' => $bank->id,
            'amount' => 800,
        ])->assertRedirect();
        $this->assertSame('paid', $bill->fresh()->status);

        // Expense claim submit + approve + pay
        $this->actingAs($admin)->post(route('admin.accounting.expenses.store'), [
            'booking_id' => $booking->id,
            'category' => 'permits',
            'title' => 'TIMS & Park Entry',
            'amount' => 100,
            'expense_date' => now()->toDateString(),
        ])->assertRedirect();

        $claim = ExpenseClaim::firstOrFail();
        $this->actingAs($admin)->post(route('admin.accounting.expenses.approve', $claim))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.accounting.expenses.pay', $claim), [
            'account_id' => $bank->id,
        ])->assertRedirect();
        $this->assertSame('paid', $claim->fresh()->status);

        // Verify Trial Balance, Balance Sheet, and Trip Profitability
        $service = app(AccountingService::class);
        $this->assertTrue($service->trialBalance()['is_balanced']);
        $this->assertTrue($service->balanceSheet()['is_balanced']);

        $profit = $service->bookingProfitability($booking->id)->first();
        $this->assertEquals(2260.0, $profit['revenue']);
        $this->assertEquals(900.0, $profit['total_cost']);
        $this->assertEquals(1360.0, $profit['net_profit']);
    }

    public function test_transfer_fx_conversion_and_bank_csv_auto_match_work(): void
    {
        $this->seed(ChartOfAccountSeeder::class);
        $admin = $this->admin();
        $from = Account::create(['name' => 'Cash USD', 'currency' => 'USD', 'balance' => 1000, 'is_active' => true]);
        $to = Account::create(['name' => 'Bank USD', 'currency' => 'USD', 'balance' => 500, 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.accounting.settings.transfer'), [
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => 250,
            'exchange_rate' => 1,
        ])->assertRedirect();

        $this->assertEquals(750.0, (float) $from->fresh()->balance);
        $this->assertEquals(750.0, (float) $to->fresh()->balance);

        $npr = app(AccountingService::class)->convertCurrency(10, 'USD', 'NPR');
        $this->assertEquals(1340.0, $npr);

        // Bank CSV import matches the +250 transfer income line
        $csv = "date,description,amount,reference\n" . now()->toDateString() . ",Deposit,250.00,DEP-1\n";
        $file = UploadedFile::fake()->createWithContent('statement.csv', $csv);

        $this->actingAs($admin)->post(route('admin.accounting.settings.bank-import'), [
            'account_id' => $to->id,
            'csv' => $file,
        ])->assertRedirect();

        $this->assertDatabaseHas('bank_statement_lines', [
            'account_id' => $to->id,
            'status' => 'matched',
        ]);
    }

    public function test_all_phase3_accounting_screens_render(): void
    {
        $this->seed(ChartOfAccountSeeder::class);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.accounting.accounts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.journals.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.journals.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.vendors.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.bills.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.expenses.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.settings.index'))->assertOk();
    }
}
