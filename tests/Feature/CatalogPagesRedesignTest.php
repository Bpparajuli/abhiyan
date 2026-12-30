<?php

namespace Tests\Feature;

use App\Models\Content\BlogPost;
use App\Models\Travel\Destination;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\Travel\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CatalogPagesRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_12_redesigned_catalog_index_and_show_pages_and_filters_work(): void
    {
        $admin = User::create([
            'name' => 'Catalog Admin',
            'email' => 'catalog@abhiyan.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Destinations
        $dest1 = Destination::create([
            'name' => 'Everest Region',
            'classification' => 'domestic',
            'short_description' => 'High alpine peaks and Sherpa trails.',
            'full_description' => 'Full Everest destination overview.',
            'is_active' => true,
            'is_featured' => true,
        ]);
        $dest2 = Destination::create([
            'name' => 'Bhutan',
            'classification' => 'international',
            'short_description' => 'Kingdom of happiness.',
            'is_active' => true,
            'is_featured' => true,
        ]);

        // Packages
        $pkg1 = Package::create([
            'name' => 'Everest Base Camp Classic',
            'slug' => 'everest-base-camp-classic',
            'short_description' => 'Iconic 14-day trek.',
            'full_description' => 'Detailed itinerary overview.',
            'destination' => 'Nepal',
            'category' => 'Trekking',
            'duration_days' => 14,
            'duration_nights' => 13,
            'price' => 1500,
            'discount_price' => 1299,
            'difficulty_level' => 'difficult',
            'featured_image' => 'images/ebc.jpg',
            'itinerary' => [['day' => 1, 'title' => 'Arrival in Kathmandu', 'location' => 'Kathmandu', 'description' => 'Hotel transfer.']],
            'inclusions' => ['Guide', 'Permits'],
            'exclusions' => ['International flights'],
            'faqs' => [['question' => 'Best season?', 'answer' => 'Spring and Autumn.']],
            'is_featured' => true,
            'is_active' => true,
            'status' => 'active',
            'created_by' => $admin->id,
        ]);
        $pkg1->destinations()->attach($dest1->id, ['is_primary' => true]);

        Package::create([
            'name' => 'Pokhara Valley Escape',
            'slug' => 'pokhara-valley-escape',
            'short_description' => 'Relaxed lake getaway.',
            'full_description' => 'Easy lakeside trip.',
            'destination' => 'Nepal',
            'category' => 'Leisure',
            'duration_days' => 4,
            'duration_nights' => 3,
            'price' => 450,
            'difficulty_level' => 'easy',
            'featured_image' => 'images/pokhara.jpg',
            'is_featured' => true,
            'is_active' => true,
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        // Hotels
        $hotel1 = Hotel::create([
            'name' => 'Everest View Lodge',
            'slug' => 'everest-view-lodge',
            'description' => 'Scenic alpine stay with panoramic views.',
            'address' => 'Syangboche',
            'city' => 'Namche',
            'country' => 'Nepal',
            'star_rating' => 5,
            'base_price_per_night' => 280,
            'amenities' => ['wifi', 'breakfast', 'heating'],
            'featured_image' => 'images/hotel1.jpg',
            'is_featured' => true,
            'is_active' => true,
            'created_by' => $admin->id,
        ]);
        Hotel::create([
            'name' => 'Kathmandu Courtyard',
            'slug' => 'kathmandu-courtyard',
            'description' => 'Heritage stay in Thamel.',
            'address' => 'Thamel',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'star_rating' => 4,
            'base_price_per_night' => 95,
            'featured_image' => 'images/hotel2.jpg',
            'is_featured' => true,
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        // Rentals
        $rental1 = Rental::create([
            'type' => 'equipment',
            'name' => 'Alpine Down Jacket',
            'brand' => 'Sherpa',
            'model' => 'Summit 800',
            'year' => 2026,
            'location' => 'Kathmandu',
            'pickup_address' => 'Thamel Gear Hub, Kathmandu',
            'price_per_day' => 8,
            'price_per_week' => 42,
            'security_deposit' => 50,
            'features' => ['Windproof', '-20C Rated'],
            'is_available' => true,
            'is_featured' => true,
            'quantity_available' => 10,
            'created_by' => $admin->id,
        ]);
        Rental::create([
            'type' => 'car',
            'name' => '4x4 Land Cruiser',
            'location' => 'Pokhara',
            'pickup_address' => 'Lakeside Depot, Pokhara',
            'price_per_day' => 120,
            'is_available' => true,
            'is_featured' => true,
            'quantity_available' => 3,
            'created_by' => $admin->id,
        ]);

        // Guides
        $guide1 = GuideProfile::create([
            'name' => 'Pemba Sherpa',
            'email' => 'pemba@abhiyan.test',
            'phone' => '+9779800000001',
            'bio' => 'Certified high-altitude guide with 15 years in Everest.',
            'languages' => ['English', 'Nepali'],
            'specializations' => ['Trekking', 'Mountaineering'],
            'years_experience' => 15,
            'certifications' => ['NMA Certified'],
            'daily_rate' => 65,
            'hourly_rate' => 12,
            'reviews_summary' => ['average_rating' => 4.9, 'total' => 24],
            'is_active' => true,
            'is_featured' => true,
            'created_by' => $admin->id,
        ]);
        GuideProfile::create([
            'name' => 'Sita Gurung',
            'bio' => 'Heritage and cultural tour specialist.',
            'languages' => ['English', 'French'],
            'specializations' => ['Cultural'],
            'years_experience' => 8,
            'daily_rate' => 45,
            'reviews_summary' => ['average_rating' => 4.8, 'total' => 11],
            'is_active' => true,
            'is_featured' => true,
            'created_by' => $admin->id,
        ]);

        // Blog Posts
        $post1 = BlogPost::create([
            'title' => 'Packing for Everest Base Camp',
            'slug' => 'packing-for-everest-base-camp',
            'excerpt' => 'Complete seasonal packing checklist.',
            'content' => '<p>Layering is essential in the Khumbu valley.</p>',
            'category' => 'Trekking',
            'tags' => ['everest', 'gear'],
            'featured_image' => 'images/blog1.jpg',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'views' => 150,
            'author_id' => $admin->id,
        ]);
        BlogPost::create([
            'title' => 'Kathmandu Heritage Walk',
            'slug' => 'kathmandu-heritage-walk',
            'excerpt' => 'Explore ancient courtyards.',
            'content' => '<p>Start at Patan Durbar Square.</p>',
            'category' => 'Culture',
            'featured_image' => 'images/blog2.jpg',
            'status' => 'published',
            'published_at' => now()->subDays(3),
            'views' => 80,
            'author_id' => $admin->id,
        ]);

        // Index + Show checks across all 6 modules (12 pages total)
        $this->get(route('packages.index'))->assertOk()->assertSee('Featured Departures')->assertSee('Everest Base Camp Classic');
        $this->get(route('packages.index', ['q' => 'Pokhara', 'sort' => 'price_asc']))->assertOk()->assertSee('Pokhara Valley Escape')->assertDontSee('Everest Base Camp Classic');
        $this->get(route('packages.show', $pkg1->slug))->assertOk()->assertSee('Day-by-Day Itinerary')->assertSee('window.addToCart', false);

        $this->get(route('destinations.index'))->assertOk()->assertSee('Featured Destinations')->assertSee('Everest Region')->assertSee('Bhutan');
        $this->get(route('destinations.index', ['classification' => 'international']))->assertOk()->assertSee('Bhutan');
        $this->get(route('destinations.show', $dest1->slug))->assertOk()->assertSee('Everest Base Camp Classic')->assertSee('Explore More Destinations');

        $this->get(route('hotels.index'))->assertOk()->assertSee('Featured Stays')->assertSee('Everest View Lodge');
        $this->get(route('hotels.index', ['city' => 'Kathmandu', 'sort' => 'price_asc']))->assertOk()->assertSee('Kathmandu Courtyard')->assertDontSee('Everest View Lodge');
        $this->get(route('hotels.show', $hotel1->slug))->assertOk()->assertSee('Amenities')->assertSee('window.addToCart', false);

        $this->get(route('rentals.index'))->assertOk()->assertSee('Popular Rentals')->assertSee('Sherpa Summit 800');
        $this->get(route('rentals.index', ['type' => 'car', 'sort' => 'price_asc']))->assertOk()->assertSee('4x4 Land Cruiser')->assertDontSee('Sherpa Summit 800');
        $this->get(route('rentals.show', $rental1->id))->assertOk()->assertSee('save $14')->assertSee('window.addToCart', false);

        $this->get(route('guides.index'))->assertOk()->assertSee('Top-Rated Local Experts')->assertSee('Pemba Sherpa');
        $this->get(route('guides.index', ['specialization' => 'Cultural', 'sort' => 'experience_desc']))->assertOk()->assertSee('Sita Gurung')->assertDontSee('Pemba Sherpa');
        $this->get(route('guides.show', $guide1->slug))->assertOk()->assertSee('NMA Certified')->assertSee('window.addToCart', false);

        $this->get(route('blog.index'))->assertOk()->assertSee('Popular Stories')->assertSee('Packing for Everest Base Camp');
        $this->get(route('blog.index', ['category' => 'Culture', 'sort' => 'popular']))->assertOk()->assertSee('Kathmandu Heritage Walk')->assertDontSee('Complete seasonal packing checklist.');
        $this->get(route('blog.show', $post1->slug))->assertOk()->assertSee('min read')->assertSee('Share Link')->assertDontSee('#4f46e5', false);
    }
}
