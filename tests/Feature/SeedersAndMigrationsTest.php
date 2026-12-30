<?php

namespace Tests\Feature;

use App\Models\Content\BlogPost;
use App\Models\Content\Faq;
use App\Models\Content\Page;
use App\Models\Content\Photo;
use App\Models\Content\Testimonial;
use App\Models\Travel\Destination;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\Travel\Rental;
use App\Models\Travel\Transport;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeedersAndMigrationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_consolidated_migrations_expose_all_merged_columns(): void
    {
        $expectedColumns = [
            'users' => ['role', 'status'],
            'transports' => ['short_description', 'featured_image', 'is_featured'],
            'rentals' => ['short_description', 'featured_image', 'is_featured'],
            'packages' => [
                'category', 'currency', 'is_price_on_request', 'tour_type',
                'traveler_types', 'activities', 'gallery_meta', 'seo_title',
                'meta_description', 'meta_keywords', 'canonical_url', 'social_image',
                'important_notes', 'travel_requirements', 'cancellation_policy',
                'booking_conditions', 'faqs', 'status', 'translations',
            ],
            'destinations' => ['parent_id', 'translations'],
            'blog_posts' => ['translations'],
            'pages' => ['translations'],
            'bookings' => ['customer_id', 'currency', 'exchange_rate'],
            'invoices' => ['booking_id', 'customer_id', 'currency'],
            'contact_messages' => ['customer_id'],
            'tasks' => ['customer_id', 'lead_id'],
        ];

        foreach ($expectedColumns as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
            foreach ($columns as $column) {
                $this->assertTrue(Schema::hasColumn($table, $column), "Missing column: {$table}.{$column}");
            }
        }

        // Verify dead placeholder tables are gone completely.
        foreach (['finance_tables', 'crm_tables', 'content_tables', 'communication_tables', 'settings_tables'] as $legacy) {
            $this->assertFalse(Schema::hasTable($legacy), "Legacy placeholder table still exists: {$legacy}");
        }
    }

    public function test_database_seeder_populates_real_data_and_is_idempotent(): void
    {
        // Seed twice to confirm zero duplicate records or unique-constraint crashes.
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(36, Destination::count(), 'Expected 36 destinations from DOCX');
        $this->assertSame(55, Package::count(), 'Expected 55 packages from DOCX');
        $this->assertSame(7, Testimonial::count(), 'Expected 7 testimonials from SQL');
        $this->assertSame(14, Hotel::count(), 'Expected 14 real Nepal hotels');
        $this->assertSame(12, Transport::count(), 'Expected 12 real Nepal transport routes');
        $this->assertSame(12, Rental::count(), 'Expected 12 real Nepal rentals');
        $this->assertSame(8, GuideProfile::count(), 'Expected 8 realistic guide profiles');
        $this->assertSame(6, BlogPost::count(), 'Expected 6 real Nepal blog posts');
        $this->assertSame(10, Faq::count(), 'Expected 10 traveler FAQs');
        $this->assertSame(8, Photo::count(), 'Expected 8 curated Nepal photos');
        $this->assertSame(0, DB::table('bookings')->count(), 'Seeder must not insert fake dummy bookings');
        $this->assertSame(3, Page::whereIn('slug', ['about-us', 'privacy-policy', 'terms-conditions'])->count());
        $this->assertGreaterThan(0, DB::table('destination_package')->count(), 'Expected destination_package pivot links');
        $this->assertGreaterThan(0, Destination::whereNotNull('parent_id')->count(), 'Expected parent-child destination hierarchy');

        // Spot-check real records & model accessors.
        $this->assertDatabaseHas('hotels', ['name' => "The Dwarika's Hotel", 'city' => 'Kathmandu']);
        $this->assertDatabaseHas('testimonials', ['customer_name' => 'Kofi Danquah', 'location' => 'Berlin, Germany']);
        $this->assertDatabaseHas('blog_posts', ['title' => 'Nepal Visa & Trekking Permit Fees Guide (2025–2026)', 'status' => 'published']);

        $guide = GuideProfile::where('name', 'Pasang Sherpa')->first();
        $this->assertNotNull($guide);
        $this->assertEquals(4.9, $guide->average_rating);
        $this->assertSame(142, $guide->total_reviews);

        // Ensure no placeholder junk survived.
        $this->assertDatabaseMissing('hotels', ['name' => 'Hotel 1']);
        $this->assertDatabaseMissing('guide_profiles', ['name' => 'Guide 1']);
        $this->assertDatabaseMissing('testimonials', ['customer_name' => 'Customer 1']);
        $this->assertDatabaseMissing('blog_posts', ['title' => 'Travel Blog Post 1']);

        // Every destination and package (plus hotels, transports, rentals, guides, blogs, photos)
        // must point to a real image file existing on the public disk.
        foreach (Destination::all() as $dest) {
            $this->assertNotEmpty($dest->featured_image, "Destination {$dest->slug} missing featured_image");
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($dest->featured_image), "Missing destination file: {$dest->slug} -> {$dest->featured_image}");
        }
        foreach (Package::all() as $pkg) {
            $this->assertNotEmpty($pkg->featured_image, "Package {$pkg->slug} missing featured_image");
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($pkg->featured_image), "Missing package file: {$pkg->slug} -> {$pkg->featured_image}");
        }
        foreach (Hotel::all() as $hotel) {
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($hotel->featured_image), "Missing hotel file: {$hotel->slug} -> {$hotel->featured_image}");
        }
        foreach (Transport::all() as $transport) {
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($transport->featured_image), "Missing transport file: {$transport->name} -> {$transport->featured_image}");
        }
        foreach (Rental::all() as $rental) {
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($rental->featured_image), "Missing rental file: {$rental->name} -> {$rental->featured_image}");
        }
        foreach (GuideProfile::all() as $guideRow) {
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($guideRow->profile_image), "Missing guide file: {$guideRow->slug} -> {$guideRow->profile_image}");
        }
        foreach (BlogPost::all() as $post) {
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($post->featured_image), "Missing blog file: {$post->slug} -> {$post->featured_image}");
        }
        foreach (Photo::all() as $photo) {
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($photo->image_path), "Missing photo file: {$photo->image_path}");
            $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('public')->exists($photo->thumbnail_path), "Missing thumb file: {$photo->thumbnail_path}");
        }
    }
}
