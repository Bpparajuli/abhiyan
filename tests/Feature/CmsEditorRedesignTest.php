<?php

namespace Tests\Feature;

use App\Models\Content\Page;
use App\Models\Content\Testimonial;
use App\Models\Media;
use App\Models\SiteContent;
use App\Models\SiteContentRevision;
use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsEditorRedesignTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'CMS Redesign Admin',
            'email' => 'redesign-admin@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_draft_save_is_isolated_from_live_and_visible_only_in_admin_preview(): void
    {
        $admin = $this->admin();

        // Warm homepage catalog cache so we can verify publish clears it
        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has('frontend_home_catalog'));

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'action' => 'draft',
            'content' => [
                'home__hero__title' => 'Draft Hero Headline',
                'home__photos__title' => 'Draft Lens Title',
            ],
        ])->assertRedirect(route('admin.content.site.index', ['group' => 'home']));

        $this->assertTrue(SiteContent::hasDraftChanges('home'));

        // Guest on live "/" still sees published default
        auth()->logout();
        $this->get('/')
            ->assertOk()
            ->assertSee('Explore Nepal')
            ->assertDontSee('Draft Hero Headline')
            ->assertDontSee('Draft Lens Title');

        // Guest attempting ?cms_preview=1 still sees live published content
        $this->get('/?cms_preview=1')
            ->assertOk()
            ->assertSee('Explore Nepal')
            ->assertDontSee('Draft Hero Headline');

        // Admin on ?cms_preview=1 sees unpublished draft content and no floating edit pill
        $this->actingAs($admin)->get('/?cms_preview=1')
            ->assertOk()
            ->assertSee('Draft Hero Headline')
            ->assertSee('Draft Lens Title')
            ->assertDontSee('Edit Homepage');

        // Subsequent guest request in same process must not leak preview mode
        auth()->logout();
        $this->get('/')
            ->assertOk()
            ->assertSee('Explore Nepal')
            ->assertDontSee('Draft Hero Headline');

        // Discard draft clears pending changes
        $this->actingAs($admin)->post(route('admin.content.site.discard-draft'), [
            'group' => 'home',
        ])->assertRedirect(route('admin.content.site.index', ['group' => 'home']));

        $this->assertFalse(SiteContent::hasDraftChanges('home'));

        // Draft again, then publish live
        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'action' => 'draft',
            'content' => [
                'home__hero__title' => 'Published Hero Headline',
                'home__photos__title' => 'Published Through Local',
            ],
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'action' => 'publish',
            'content' => [
                'home__hero__title' => 'Published Hero Headline',
                'home__photos__title' => 'Published Through Local',
            ],
        ])->assertRedirect();

        $this->assertFalse(SiteContent::hasDraftChanges('home'));
        $this->assertFalse(Cache::has('frontend_home_catalog'));

        $revision = SiteContentRevision::where('group', 'home')->latest('id')->firstOrFail();
        $changedKeys = json_decode((string) $revision->changed_keys, true);
        $this->assertContains('home.hero.title', $changedKeys);
        $this->assertContains('home.photos.title', $changedKeys);

        auth()->logout();
        $this->get('/')
            ->assertOk()
            ->assertSee('Published Hero Headline')
            ->assertSee('Published Through Local');
    }

    public function test_reverting_draft_value_back_to_live_removes_draft_marker(): void
    {
        $admin = $this->admin();
        SiteContent::setValue('home.hero.title', 'Live Title');

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'action' => 'draft',
            'content' => ['home__hero__title' => 'Temporary Draft'],
        ])->assertRedirect();
        $this->assertTrue(SiteContent::hasDraftChanges('home'));

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'action' => 'draft',
            'content' => ['home__hero__title' => 'Live Title'],
        ])->assertRedirect();
        $this->assertFalse(SiteContent::hasDraftChanges('home'));
    }

    public function test_single_source_footer_social_links_section_toggles_and_cart_api(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'general',
            'action' => 'publish',
            'content' => [
                'footer__about' => 'Unified Footer Tagline XYZ',
                'footer__copyright' => '© 2026 Unified Abhiyan Copyright',
                'social__facebook' => 'https://facebook.com/abhiyan-test',
                'social__instagram' => 'https://instagram.com/abhiyan-test',
            ],
        ])->assertRedirect();

        // Hide about & tools sections explicitly (UI sends hidden 0 when unchecked)
        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'action' => 'publish',
            'content' => [
                'home__hero__title' => 'Explore Nepal',
                'home__photos__title' => 'Fresh Local Gallery Heading',
                'home__about__enabled' => '0',
                'home__tools__enabled' => '0',
            ],
        ])->assertRedirect();

        auth()->logout();
        $homeHtml = $this->get('/')->assertOk();
        $homeHtml->assertSee('Unified Footer Tagline XYZ')
            ->assertSee('© 2026 Unified Abhiyan Copyright')
            ->assertSee('https://facebook.com/abhiyan-test', false)
            ->assertSee('https://instagram.com/abhiyan-test', false)
            ->assertSee('Fresh Local Gallery Heading')
            ->assertSee(route('portal.register'), false)
            ->assertDontSee('data-cms-section="about"', false)
            ->assertDontSee('data-cms-section="tools"', false);

        $this->get('/packages')
            ->assertOk()
            ->assertSee('Unified Footer Tagline XYZ')
            ->assertSee('© 2026 Unified Abhiyan Copyright')
            ->assertSee('https://facebook.com/abhiyan-test', false)
            ->assertSee(route('portal.register'), false);

        $this->getJson('/api/cart/count')->assertOk()->assertJson(['count' => 0]);

        $this->withSession(['booking_cart' => [['id' => 1], ['id' => 2]]])
            ->getJson('/api/cart/count')
            ->assertOk()
            ->assertJson(['count' => 2]);
    }

    public function test_media_picker_json_ajax_upload_and_page_usage_protection(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        // JSON upload via Media Picker modal endpoint
        $uploadRes = $this->actingAs($admin)->postJson(route('admin.content.media.store'), [
            'files' => [UploadedFile::fake()->image('everest.jpg', 800, 600)],
            'folder' => 'content',
        ])->assertOk()
            ->assertJson(['success' => true, 'count' => 1]);

        $uploadedPath = $uploadRes->json('items.0.path');
        $mediaId = $uploadRes->json('items.0.id');
        Storage::disk('public')->assertExists($uploadedPath);

        // Picker listing JSON
        $this->actingAs($admin)->getJson(route('admin.content.media.picker', ['folder' => 'content']))
            ->assertOk()
            ->assertJsonStructure(['items', 'folders', 'current_page', 'last_page'])
            ->assertJsonFragment(['path' => $uploadedPath]);

        // Unreferenced image shows Unused badge in Media Library
        $this->actingAs($admin)->get(route('admin.content.media.index'))
            ->assertOk()
            ->assertSee('Unused');

        // Reference it inside a dynamic page's sections JSON
        Page::create([
            'name' => 'gallery-check',
            'title' => 'Gallery Check',
            'slug' => 'gallery-check',
            'sections' => [['type' => 'image', 'image' => $uploadedPath, 'caption' => 'Peak']],
            'template' => 'default',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        // Usage badge updates & deletion is blocked
        $this->actingAs($admin)->get(route('admin.content.media.index'))
            ->assertOk()
            ->assertSee('Used (1)');

        $this->actingAs($admin)->delete(route('admin.content.media.destroy', $mediaId))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('media', ['id' => $mediaId]);
    }

    public function test_page_builder_persists_and_renders_all_section_types_safely(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('media/sample-one.jpg', 'img');
        Storage::disk('public')->put('media/gal-1.jpg', 'img');
        Storage::disk('public')->put('media/gal-2.jpg', 'img');
        $admin = $this->admin();

        Package::create([
            'name' => 'Annapurna Circuit Trek',
            'slug' => 'annapurna-circuit-trek',
            'short_description' => 'Classic Himalayan trek.',
            'full_description' => 'Full trek itinerary details.',
            'destination' => 'Nepal',
            'duration_days' => 14,
            'duration_nights' => 13,
            'price' => 1299,
            'featured_image' => 'images/annapurna.jpg',
            'is_featured' => true,
            'is_active' => true,
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        Testimonial::create([
            'customer_name' => 'Sita Sharma',
            'location' => 'Kathmandu',
            'testimonial' => 'Unforgettable trip with amazing guides!',
            'rating' => 5,
            'is_approved' => true,
            'is_featured' => true,
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        $sections = [
            ['type' => 'hero', 'title' => 'Hero Banner Title', 'subtitle' => 'Welcome aboard', 'bg_color' => '#123456', 'button_text' => 'Book Now', 'button_link' => '/packages'],
            ['type' => 'text', 'title' => 'Story Section', 'content' => '<p>Rich story copy</p><script>alert(1)</script>'],
            ['type' => 'image', 'image' => 'media/sample-one.jpg', 'caption' => 'Mountain sunrise', 'alignment' => 'center'],
            ['type' => 'gallery', 'title' => 'Our Gallery', 'images' => ['media/gal-1.jpg', 'media/gal-2.jpg']],
            ['type' => 'features', 'title' => 'Why Choose Us', 'features' => [
                ['icon' => '🏔️', 'title' => 'Local Experts', 'description' => 'Born in the Himalayas.'],
                ['icon' => '🛡️', 'title' => 'Safe Trips', 'description' => '24/7 trip support.'],
            ]],
            ['type' => 'testimonials', 'title' => 'Traveler Reviews'],
            ['type' => 'packages', 'title' => 'Top Packages'],
        ];

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'name' => 'custom-showcase',
            'title' => 'Custom Showcase',
            'template' => 'default',
            'is_active' => '1',
            'sections' => json_encode($sections),
        ])->assertRedirect();

        $page = Page::where('slug', 'custom-showcase')->firstOrFail();
        $this->assertCount(7, $page->sections);
        $this->assertCount(2, $page->sections[3]['images']);
        $this->assertSame('Local Experts', $page->sections[4]['features'][0]['title']);

        // Standalone builder screens load cleanly
        $this->actingAs($admin)->get(route('admin.pages.create'))->assertOk()->assertSee('Create New Page');
        $this->actingAs($admin)->get(route('admin.pages.edit', $page))->assertOk()->assertSee('Edit Page: Custom Showcase');

        // Frontend renders every section and sanitizes <script>
        $this->get(route('page.show', $page->slug))
            ->assertOk()
            ->assertSee('background-color:#123456;', false)
            ->assertSee('Hero Banner Title')
            ->assertSee('Rich story copy')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Mountain sunrise')
            ->assertSee('Our Gallery')
            ->assertSee('gal-1.jpg', false)
            ->assertSee('gal-2.jpg', false)
            ->assertSee('Local Experts')
            ->assertSee('Safe Trips')
            ->assertSee('Sita Sharma')
            ->assertSee('Unforgettable trip with amazing guides!')
            ->assertSee('Annapurna Circuit Trek');

        // Malicious hero bg_color is rejected from inline CSS
        $page->update([
            'sections' => [['type' => 'hero', 'title' => 'Unsafe Color', 'bg_color' => 'rgb(1,2,3); background:url(x)']],
        ]);
        $this->get(route('page.show', $page->slug))
            ->assertOk()
            ->assertDontSee('background-color:rgb(1,2,3)', false);
    }

    public function test_floating_admin_edit_bar_and_redesigned_editor_ui(): void
    {
        $admin = $this->admin();
        $page = Page::create([
            'name' => 'bar-test',
            'title' => 'Bar Test',
            'slug' => 'bar-test',
            'sections' => [['type' => 'text', 'title' => 'Hi', 'content' => '<p>Body</p>']],
            'template' => 'default',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        // Guest never sees floating edit bar
        $this->get('/')->assertOk()->assertDontSee('Edit Homepage');
        $this->get('/page/' . $page->slug)->assertOk()->assertDontSee('Edit This Page');

        // Admin sees context-aware edit pills (except inside preview iframe)
        $this->actingAs($admin)->get('/')->assertOk()->assertSee('Edit Homepage');
        $this->actingAs($admin)->get('/?cms_preview=1')->assertOk()->assertDontSee('Edit Homepage');
        $this->actingAs($admin)->get('/page/' . $page->slug)->assertOk()->assertSee('Edit This Page');
        $this->actingAs($admin)->get('/packages')->assertOk()->assertSee('Edit Page Headings');

        // Site Editor shows new controls and no CKEditor CDN
        $this->actingAs($admin)->get(route('admin.content.site.index', ['group' => 'home']))
            ->assertOk()
            ->assertSee('Live Preview')
            ->assertSee('Save Draft')
            ->assertSee('Publish Live')
            ->assertSee('Revision History')
            ->assertSee('Visible')
            ->assertSee('Locate')
            ->assertDontSee('ckeditor', false);
    }

    public function test_homepage_and_menu_cache_work_with_database_serialization_and_self_heal(): void
    {
        config(['cache.default' => 'database', 'cache.serializable_classes' => false]);
        Cache::forgetDriver('database');

        $menu = \App\Models\Content\Menu::create([
            'name' => 'Header Nav',
            'location' => 'header',
            'is_active' => true,
        ]);
        \App\Models\Content\MenuItem::create([
            'menu_id' => $menu->id,
            'label' => 'Cached Trek Link',
            'url' => '/packages',
            'target' => '_self',
            'order' => 1,
            'is_active' => true,
        ]);

        // Cold request populates cache with plain arrays only
        $this->get('/')->assertOk()->assertSee('Cached Trek Link');

        // Second request hits serialized database cache (must NOT throw __PHP_Incomplete_Class)
        $this->get('/')->assertOk()->assertSee('Cached Trek Link');
        $this->get('/packages')->assertOk()->assertSee('Cached Trek Link');

        // Poison cache entries with serialized Collection to simulate legacy Laravel cache rows
        $poison = serialize(collect(['legacy']));
        \Illuminate\Support\Facades\DB::table('cache')->updateOrInsert(
            ['key' => config('cache.prefix') . 'frontend_home_catalog'],
            ['value' => $poison, 'expiration' => time() + 300]
        );
        \Illuminate\Support\Facades\DB::table('cache')->updateOrInsert(
            ['key' => config('cache.prefix') . 'menu_header'],
            ['value' => $poison, 'expiration' => time() + 300]
        );

        // Must self-heal cleanly with HTTP 200
        $this->get('/')->assertOk()->assertSee('Cached Trek Link');
    }
}
