<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\SiteContent;
use App\Models\SiteContentRevision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteContentTest extends TestCase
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

    public function test_homepage_renders_with_cms_defaults(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Explore Nepal')
            ->assertSee('Beyond Boundaries')
            ->assertSee('Technology-powered travel experiences');
    }

    public function test_admin_can_update_website_content_and_frontend_reflects(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'pages',
            'content' => [
                'packages__title' => 'Custom Packages Heading',
                'destinations__index__title' => 'Discover Places',
                'destinations__index__subtitle' => 'Pick a place',
            ],
        ])->assertRedirect(route('admin.content.site.index', ['group' => 'pages']));

        $this->assertSame('Custom Packages Heading', SiteContent::getValue('packages.title'));

        $this->get('/packages')->assertOk()->assertSee('Custom Packages Heading');
        $this->get('/destinations')->assertOk()->assertSee('Discover Places');
    }

    public function test_content_revision_can_be_restored(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'pages',
            'content' => ['packages__title' => 'Version A'],
        ]);

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'pages',
            'content' => ['packages__title' => 'Version B'],
        ]);

        $this->assertSame('Version B', SiteContent::getValue('packages.title'));

        $latest = SiteContentRevision::where('group', 'pages')->orderByDesc('id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.content.site.restore', $latest))
            ->assertRedirect(route('admin.content.site.index', ['group' => 'pages']));

        $this->assertSame('Version A', SiteContent::getValue('packages.title'));
    }

    public function test_media_upload_alt_and_safe_deletion(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.content.media.store'), [
            'files' => [UploadedFile::fake()->image('banner.jpg', 800, 600)],
            'folder' => 'banners',
            'alt' => 'Hero banner',
        ])->assertRedirect();

        $media = Media::firstOrFail();
        $this->assertSame('banners', $media->folder);
        $this->assertSame('Hero banner', $media->alt);
        Storage::disk('public')->assertExists($media->path);

        $this->actingAs($admin)->post(route('admin.content.media.alt', $media), [
            'alt' => 'Updated Alt',
            'folder' => 'banners',
        ])->assertRedirect();
        $this->assertSame('Updated Alt', $media->fresh()->alt);

        // Reference it from website content and confirm deletion is blocked.
        SiteContent::setValue('home.hero.image', $media->path);

        $this->actingAs($admin)->delete(route('admin.content.media.destroy', $media))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('media', ['id' => $media->id]);

        // Remove the reference and delete successfully.
        SiteContent::setValue('home.hero.image', 'images/hero-everest.jpg');

        $this->actingAs($admin)->delete(route('admin.content.media.destroy', $media))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_content_image_field_upload_creates_media_and_saves_path(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.content.site.update'), [
            'group' => 'home',
            'content' => ['home__hero__image' => ''],
            'upload' => ['home__hero__image' => UploadedFile::fake()->image('hero.jpg', 1200, 800)],
        ])->assertRedirect(route('admin.content.site.index', ['group' => 'home']));

        $media = Media::firstOrFail();
        Storage::disk('public')->assertExists($media->path);
        $this->assertSame($media->path, SiteContent::getValue('home.hero.image'));
    }

    public function test_admin_cms_screens_render(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.content.site.index'))->assertOk()->assertSee('Website Content');
        $this->actingAs($admin)->get(route('admin.content.site.index', ['group' => 'home']))->assertOk();
        $this->actingAs($admin)->get(route('admin.content.media.index'))->assertOk()->assertSee('Media Library');
    }

    public function test_non_admin_cannot_edit_content(): void
    {
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'status' => 'active',
        ]);

        $this->actingAs($staff)->get(route('admin.content.site.index'))->assertForbidden();
    }
}
