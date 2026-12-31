<?php

namespace Tests\Feature;

use App\Models\Content\BlogPost;
use App\Models\Content\Photo;
use App\Models\Media;
use App\Models\Travel\Destination;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaLibraryGalleryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Media Admin',
            'email' => 'media-admin@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_media_library_and_picker_display_images_from_all_folders(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get(route('admin.content.media.index'));
        $response->assertOk()
            ->assertSee('Media Library')
            ->assertSee('Sync Folders')
            ->assertSee('uploads/photos')
            ->assertSee('media')
            ->assertSee('site-images');

        // Confirm real files across public, uploads (including subfolders), and public_images disks were indexed
        $this->assertGreaterThan(100, Media::where('disk', 'public')->where('folder', 'media')->count());
        $this->assertGreaterThan(150, Media::where('disk', 'uploads')->where('folder', 'like', 'uploads/photos%')->count());
        $this->assertGreaterThan(0, Media::where('disk', 'public_images')->count());

        // Picker JSON returns items, folder_counts, and filters cleanly by uploads/photos
        $picker = $this->actingAs($admin)->getJson(route('admin.content.media.picker', [
            'folder' => 'uploads/photos',
        ]))->assertOk()
            ->assertJsonStructure(['items', 'folders', 'folder_counts', 'total', 'current_page', 'last_page']);

        $this->assertGreaterThan(70, $picker->json('total'));
        $this->assertSame('uploads', $picker->json('items.0.disk'));
    }

    public function test_selecting_upload_folder_photo_imports_to_public_disk_for_forms(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->getJson(route('admin.content.media.picker', ['folder' => 'uploads/photos']))->assertOk();
        $uploadItem = Media::where('disk', 'uploads')->where('folder', 'uploads/photos')->firstOrFail();

        $res = $this->actingAs($admin)->postJson(route('admin.content.media.select'), [
            'media_id' => $uploadItem->id,
        ])->assertOk()
            ->assertJsonStructure(['item' => ['id', 'path', 'disk', 'url', 'filename']]);

        $this->assertSame('public', $res->json('item.disk'));
        $importedPath = $res->json('item.path');
        $this->assertStringStartsWith('media/', $importedPath);
        Storage::disk('public')->assertExists($importedPath);
    }

    public function test_content_forms_render_select_from_gallery_and_save_without_file_upload(): void
    {
        $admin = $this->admin();
        Storage::fake('public');
        Storage::disk('public')->put('media/everest.jpg', 'img-data');
        Storage::disk('public')->put('media/gokyo.jpg', 'img-data');

        // Verify all content & travel create forms render Select from Gallery button
        $createRoutes = [
            'admin.blog.create',
            'admin.photos.create',
            'admin.testimonials.create',
            'admin.hotels.create',
            'admin.guides.create',
            'admin.destinations.create',
            'admin.packages.create',
            'admin.rentals.create',
            'admin.transports.create',
        ];
        foreach ($createRoutes as $routeName) {
            $this->actingAs($admin)->get(route($routeName))
                ->assertOk()
                ->assertSee('Select from Gallery')
                ->assertSee('cmsMediaPicker');
        }

        // Blog post saved strictly via gallery selection
        $this->actingAs($admin)->post(route('admin.blog.store'), [
            'title' => 'Gallery Blog Post',
            'excerpt' => 'Picked from media library.',
            'content' => '<p>Body copy</p>',
            'status' => 'published',
            'featured_image_selected' => 'media/everest.jpg',
        ])->assertRedirect(route('admin.blog.index'));

        $blog = BlogPost::where('title', 'Gallery Blog Post')->firstOrFail();
        $this->assertSame('media/everest.jpg', $blog->featured_image);

        // Hotel saved strictly via gallery selection
        $this->actingAs($admin)->post(route('admin.hotels.store'), [
            'name' => 'Gallery Test Hotel',
            'address' => 'Thamel',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'star_rating' => 5,
            'description' => 'Test description',
            'base_price_per_night' => 150,
            'featured_image_selected' => 'media/everest.jpg',
        ])->assertRedirect(route('admin.hotels.index'));

        $this->assertSame('media/everest.jpg', Hotel::where('name', 'Gallery Test Hotel')->value('featured_image'));

        // Photo record saved strictly via gallery selection
        $this->actingAs($admin)->post(route('admin.photos.store'), [
            'title' => 'Gallery Photo Entry',
            'image_selected' => 'media/everest.jpg',
        ])->assertRedirect(route('admin.photos.index'));

        $this->assertSame('media/everest.jpg', Photo::where('title', 'Gallery Photo Entry')->value('image_path'));

        // Destination saved with featured + multi-select gallery
        $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'name' => 'Gallery Test Dest',
            'classification' => 'domestic',
            'featured_image_selected' => 'media/everest.jpg',
            'gallery_images_selected' => ['media/everest.jpg', 'media/gokyo.jpg'],
        ])->assertRedirect(route('admin.destinations.index'));

        $dest = Destination::where('name', 'Gallery Test Dest')->firstOrFail();
        $this->assertSame('media/everest.jpg', $dest->featured_image);
        $this->assertSame(['media/everest.jpg', 'media/gokyo.jpg'], $dest->gallery_images);

        // Package saved strictly via gallery selection + multi-select gallery
        $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Gallery Test Package',
            'short_description' => 'Short desc',
            'full_description' => 'Full desc',
            'duration_days' => 5,
            'price' => 500,
            'status' => 'published',
            'featured_image_selected' => 'media/everest.jpg',
            'gallery_images_selected' => ['media/gokyo.jpg'],
        ])->assertRedirect(route('admin.packages.index'));

        $pkg = Package::where('name', 'Gallery Test Package')->firstOrFail();
        $this->assertSame('media/everest.jpg', $pkg->featured_image);
        $this->assertSame(['media/gokyo.jpg'], $pkg->gallery_images);

        // Deleting a blog post using shared media/everest.jpg must NOT remove the file from disk
        $this->actingAs($admin)->delete(route('admin.blog.force-delete', $blog->id))->assertRedirect();
        Storage::disk('public')->assertExists('media/everest.jpg');
    }
}
