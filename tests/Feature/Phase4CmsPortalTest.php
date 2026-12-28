<?php

namespace Tests\Feature;

use App\Models\Automation\AutomationRule;
use App\Models\Booking\Booking;
use App\Models\Cms\ContentRevision;
use App\Models\Cms\CustomForm;
use App\Models\Cms\UrlRedirect;
use App\Models\Content\Page;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Crm\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase4CmsPortalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'CMS Admin',
            'email' => 'cms-admin@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_sitemap_robots_and_rss_endpoints_work(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');

        $this->get('/blog/feed.xml')
            ->assertOk()
            ->assertSee('<rss', false);
    }

    public function test_url_redirect_middleware_redirects_and_counts_hits(): void
    {
        $redirect = UrlRedirect::create([
            'source_path' => '/old-everest',
            'target_path' => '/packages',
            'status_code' => 301,
            'is_active' => true,
        ]);

        $this->get('/old-everest')->assertRedirect('/packages')->assertStatus(301);
        $this->assertSame(1, $redirect->fresh()->hits);
    }

    public function test_dynamic_form_submission_creates_lead_and_fires_automation_rule(): void
    {
        $admin = $this->admin();

        AutomationRule::create([
            'name' => 'Auto Follow-Up Task',
            'event' => 'lead.created',
            'conditions' => [],
            'actions' => [[
                'type' => 'create_task',
                'title' => 'Call new inquiry lead',
                'user_id' => $admin->id,
                'due_days' => 1,
            ]],
            'is_active' => true,
        ]);

        $form = CustomForm::create([
            'name' => 'Visa Inquiry',
            'slug' => 'visa-inquiry',
            'fields' => [
                ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true],
            ],
            'create_lead' => true,
            'is_active' => true,
        ]);

        $this->get('/forms/visa-inquiry')->assertOk()->assertSee('Visa Inquiry');

        $this->post('/forms/visa-inquiry', [
            'name' => 'Elena Traveler',
            'email' => 'elena@example.com',
            'message' => 'Need Nepal tourist visa info.',
        ])->assertRedirect('/forms/visa-inquiry');

        $this->assertDatabaseHas('leads', ['email' => 'elena@example.com']);
        $this->assertDatabaseHas('form_submissions', ['custom_form_id' => $form->id]);
        $this->assertSame(1, Task::where('title', 'Call new inquiry lead')->count());
        $this->assertSame(1, AutomationRule::first()->run_count);
    }

    public function test_newsletter_subscribe_unsubscribe_and_export(): void
    {
        $admin = $this->admin();

        $this->post('/newsletter/subscribe', [
            'email' => 'sub@example.com',
            'name' => '=FormulaTest',
        ])->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'sub@example.com', 'status' => 'subscribed']);

        $csv = $this->actingAs($admin)->get(route('admin.cms.newsletter.export'))->streamedContent();
        $this->assertStringContainsString("'=FormulaTest", $csv);

        $this->post('/newsletter/unsubscribe', ['email' => 'sub@example.com'])->assertRedirect();
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'sub@example.com', 'status' => 'unsubscribed']);
    }

    public function test_page_revision_is_captured_and_restorable(): void
    {
        $admin = $this->admin();
        $page = Page::create([
            'name' => 'about-test',
            'title' => 'Original Title',
            'slug' => 'about-test',
            'sections' => [['type' => 'text', 'title' => 'Intro', 'content' => '<p>V1</p>']],
            'template' => 'default',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->put(route('admin.pages.update', $page), [
            'name' => 'about-test',
            'title' => 'Updated Title',
            'template' => 'default',
            'is_active' => '1',
            'sections' => json_encode([['type' => 'text', 'title' => 'Intro', 'content' => '<p>V2</p>']]),
        ])->assertRedirect();

        $this->assertSame('Updated Title', $page->fresh()->title);
        $revision = ContentRevision::firstOrFail();

        $this->actingAs($admin)->post(route('admin.cms.revisions.restore', $revision))->assertRedirect();
        $this->assertSame('Original Title', $page->fresh()->title);
    }

    public function test_customer_portal_isolates_customer_from_admin_and_staff_panels(): void
    {
        $existingCustomer = Customer::create([
            'name' => 'Portal Guest',
            'email' => 'traveler@example.com',
            'phone' => '+9779800001234',
            'tier' => 'standard',
        ]);
        Booking::create([
            'customer_id' => $existingCustomer->id,
            'customer_name' => 'Portal Guest',
            'customer_email' => 'traveler@example.com',
            'customer_phone' => '+9779800001234',
            'travel_start_date' => now()->addDays(20)->toDateString(),
            'travel_end_date' => now()->addDays(25)->toDateString(),
            'number_of_travelers' => 1,
            'subtotal' => 400,
            'tax' => 52,
            'total_amount' => 452,
            'paid_amount' => 0,
            'due_amount' => 452,
        ]);

        $this->post('/portal/register', [
            'name' => 'Portal Guest',
            'email' => 'traveler@example.com',
            'phone' => '+9779800001234',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/portal/dashboard');

        $user = User::where('email', 'traveler@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertSame($user->id, $existingCustomer->fresh()->user_id);

        $this->get('/portal/dashboard')->assertOk()->assertSee($existingCustomer->customer_code)->assertSee('452.00');
        $this->put('/portal/profile', [
            'name' => 'Portal Guest',
            'phone' => '+9779800009999',
            'nationality' => 'Nepali',
            'passport_number' => 'NP123456',
        ])->assertRedirect();

        $this->assertSame('NP123456', $existingCustomer->fresh()->passport_number);

        // Customer cannot access admin or staff panels
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/staff/dashboard')->assertForbidden();
    }

    public function test_all_phase4_admin_screens_render(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.cms.seo.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.redirects.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.forms.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.newsletter.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.automation.index'))->assertOk();
    }
}
