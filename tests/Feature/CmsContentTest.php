<?php

namespace Tests\Feature;

use App\Models\Content\BlogPost;
use App\Models\Content\Page;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use App\Models\Travel\Transport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsContentTest extends TestCase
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

    private function blogPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Trekking in Nepal',
            'excerpt' => 'A short summary of trekking in Nepal.',
            'content' => '<h2>Heading</h2><p>Some <strong>bold</strong> text.</p><ul><li>One</li><li>Two</li></ul><p style="text-align:center">Centered</p><script>alert(1)</script>',
            'category' => 'Trekking',
            'tags' => 'travel, nepal, trek',
            'status' => 'published',
            'featured_image' => UploadedFile::fake()->image('blog.jpg'),
        ], $overrides);
    }

    public function test_blog_html_is_sanitized_and_rendered_as_html(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.blog.store'), $this->blogPayload())
            ->assertRedirect(route('admin.blog.index'));

        $post = BlogPost::firstOrFail();

        $this->assertStringContainsString('<h2>', $post->content);

        $rendered = $post->rendered_content;
        $this->assertStringContainsString('<h2>', $rendered);
        $this->assertStringContainsString('<strong>', $rendered);
        $this->assertStringContainsString('<ul>', $rendered);
        $this->assertStringContainsString('text-align:center', $rendered);
        $this->assertStringNotContainsString('<script', $rendered);
        $this->assertStringNotContainsString('alert(1)', $rendered);

        $this->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('<h2>Heading</h2>', false)
            ->assertSee('<strong>bold</strong>', false)
            ->assertDontSee('alert(1)');
    }

    public function test_blog_tags_comma_string_is_parsed_to_array(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.blog.store'), $this->blogPayload());

        $this->assertSame(['travel', 'nepal', 'trek'], BlogPost::firstOrFail()->tags);
    }

    public function test_transport_image_upload_and_fallback(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.transports.store'), [
            'type' => 'bus',
            'name' => 'Luxury Bus',
            'from_location' => 'Kathmandu',
            'to_location' => 'Pokhara',
            'price_per_person' => 25,
            'is_active' => '1',
            'featured_image' => UploadedFile::fake()->image('bus.jpg'),
        ])->assertRedirect(route('admin.transports.index'));

        $withImage = Transport::firstOrFail();
        $this->assertNotNull($withImage->featured_image);
        Storage::disk('public')->assertExists($withImage->featured_image);
        $this->assertStringContainsString('/storage/', $withImage->featured_image_url);

        $fallback = Transport::create([
            'type' => 'van',
            'name' => 'No Image Van',
            'from_location' => 'Pokhara',
            'to_location' => 'Chitwan',
            'price_per_person' => 10,
            'featured_image' => 'transports/missing.jpg',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $this->assertSame(asset('images/placeholder.jpg'), $fallback->featured_image_url);

        $this->get(route('transports.index'))->assertOk()->assertSee('Luxury Bus');
    }

    public function test_transport_admin_form_has_enctype(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.transports.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_privacy_and_terms_pages_render_defaults(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Data Retention');

        $this->get(route('terms'))
            ->assertOk()
            ->assertSee('Force Majeure')
            ->assertSee('Cancellations');
    }

    public function test_privacy_page_uses_cms_content_when_present(): void
    {
        $admin = $this->admin();

        Page::create([
            'name' => 'privacy-policy',
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'sections' => [['type' => 'text', 'title' => '', 'content' => '<h2>Custom Privacy Body</h2>']],
            'seo' => ['meta_title' => 'Privacy Policy', 'meta_description' => 'Custom'],
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Custom Privacy Body');
    }

    public function test_package_filters_by_destination_travelers_duration_category(): void
    {
        $admin = $this->admin();

        $nepal = Destination::create(['name' => 'Nepal', 'type' => 'country', 'classification' => 'domestic', 'is_active' => true]);
        $pokhara = Destination::create(['name' => 'Pokhara', 'parent_id' => $nepal->id, 'type' => 'city', 'classification' => 'domestic', 'is_active' => true]);

        $package = Package::create([
            'name' => 'Pokhara Lakeside Trek',
            'short_description' => 'Short',
            'full_description' => 'Full',
            'destination' => 'Pokhara',
            'category' => 'Trekking',
            'duration_days' => 10,
            'duration_nights' => 9,
            'price' => 500,
            'max_group_size' => 6,
            'featured_image' => 'packages/x.jpg',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);
        $package->destinations()->attach($pokhara->id, ['is_primary' => true]);

        $this->get('/packages?destination=nepal')->assertOk()->assertSee('Pokhara Lakeside Trek');
        $this->get('/packages?category=Trekking')->assertOk()->assertSee('Pokhara Lakeside Trek');
        $this->get('/packages?travelers=10')->assertOk()->assertDontSee('Pokhara Lakeside Trek');
        $this->get('/packages?duration=5')->assertOk()->assertDontSee('Pokhara Lakeside Trek');
    }
}
