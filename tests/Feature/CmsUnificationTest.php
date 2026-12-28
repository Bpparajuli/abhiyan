<?php

namespace Tests\Feature;

use App\Models\Crm\Notification;
use App\Models\Crm\UserNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CmsUnificationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    private function legacyPage(User $admin, string $slug = 'legacy-home', bool $active = true): int
    {
        return DB::table('pages')->insertGetId([
            'name' => $slug,
            'title' => 'Legacy ' . ucfirst($slug),
            'slug' => $slug,
            'sections' => json_encode(['hero', 'packages', 'testimonials']),
            'template' => 'default',
            'is_active' => $active,
            'created_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_legacy_page_with_string_sections_renders_on_frontend(): void
    {
        $admin = $this->admin();
        $this->legacyPage($admin);

        $this->get(route('page.show', 'legacy-home'))->assertOk();
    }

    public function test_pages_manager_is_the_central_website_content_hub(): void
    {
        $admin = $this->admin();
        $this->legacyPage($admin);

        $this->actingAs($admin)
            ->get(route('admin.content.site.index'))
            ->assertOk()
            ->assertSee('Website Content')
            ->assertSee('All Pages')
            ->assertSee('Legacy Legacy-home');
    }

    public function test_central_content_tabs_render(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.content.site.index', ['group' => 'home']))->assertOk()->assertSee('Hero Title');
        $this->actingAs($admin)->get(route('admin.content.site.index', ['group' => 'general']))->assertOk();
        $this->actingAs($admin)->get(route('admin.content.site.index', ['group' => 'pages']))->assertOk();
        $this->actingAs($admin)->get(route('admin.content.media.index'))->assertOk();
    }

    public function test_pages_list_route_redirects_to_central_hub(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.pages.index'))
            ->assertRedirect(route('admin.content.site.index', ['group' => 'dynamic-pages']));
    }

    public function test_page_edit_preview_and_update_work_from_central_editor(): void
    {
        $admin = $this->admin();
        $id = $this->legacyPage($admin);

        // Inline editor inside the central hub
        $this->actingAs($admin)
            ->get(route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $id]))
            ->assertOk()
            ->assertSee('Edit Page')
            ->assertSee('Page Sections');

        // Standalone edit and preview routes still work
        $this->actingAs($admin)->get(route('admin.pages.edit', $id))->assertOk();
        $this->actingAs($admin)->get(route('admin.pages.preview', $id))->assertOk();

        // Save changes (publish)
        $sections = json_encode([
            ['type' => 'text', 'title' => 'Welcome', 'content' => '<p>Hello world</p>'],
        ]);

        $this->actingAs($admin)->put(route('admin.pages.update', $id), [
            'name' => 'about-us',
            'title' => 'About Us',
            'template' => 'default',
            'is_active' => '1',
            'seo' => ['meta_title' => 'About', 'meta_description' => 'About us'],
            'sections' => $sections,
        ])->assertRedirect(route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $id]));

        $row = DB::table('pages')->where('id', $id)->first();
        $this->assertSame('About Us', $row->title);
        $this->assertSame('about-us', $row->slug);
        $this->assertEquals(1, $row->is_active);

        $this->get(route('page.show', 'about-us'))
            ->assertOk()
            ->assertSee('Welcome')
            ->assertSee('Hello world', false);
    }

    public function test_creating_a_page_from_central_editor_works(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'name' => 'services',
            'title' => 'Our Services',
            'template' => 'default',
            'is_active' => '1',
            'sections' => json_encode([['type' => 'text', 'title' => 'Services', 'content' => '<p>We help.</p>']]),
        ])->assertRedirect();

        $row = DB::table('pages')->where('slug', 'our-services')->first();
        $this->assertNotNull($row);
        $this->assertSame('Our Services', $row->title);

        $this->actingAs($admin)
            ->get(route('admin.content.site.index', ['group' => 'dynamic-pages']))
            ->assertOk()
            ->assertSee('Our Services');
    }

    public function test_draft_page_is_hidden_publicly_but_previewable(): void
    {
        $admin = $this->admin();
        $id = $this->legacyPage($admin, 'draft-page', false);

        $this->get(route('page.show', 'draft-page'))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.pages.preview', $id))->assertOk();
    }

    public function test_notifications_api_works(): void
    {
        $admin = $this->admin();
        $notification = Notification::create([
            'title' => 'Task assigned',
            'message' => 'You have a new task',
            'type' => 'task_assigned',
        ]);
        $userNotification = UserNotification::create([
            'user_id' => $admin->id,
            'notification_id' => $notification->id,
            'is_read' => false,
        ]);

        $this->actingAs($admin)->getJson('/api/notifications/unread-count')
            ->assertOk()->assertJson(['count' => 1]);

        $this->actingAs($admin)->getJson('/api/notifications/recent')
            ->assertOk()->assertJsonCount(1, 'notifications');

        $this->actingAs($admin)->postJson('/api/notifications/' . $userNotification->id . '/mark-read')
            ->assertOk()->assertJson(['success' => true]);

        $this->assertTrue((bool) $userNotification->fresh()->is_read);

        $this->actingAs($admin)->postJson('/api/notifications/mark-all-read')
            ->assertOk()->assertJson(['success' => true]);
    }
}
