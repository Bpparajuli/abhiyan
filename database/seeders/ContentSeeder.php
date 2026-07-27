<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBlogPosts();
        $this->seedTestimonials();
        $this->seedFaqs();
        $this->seedPhotos();
        $this->seedPages();
    }

    /* ================= BLOG POSTS ================= */
    private function seedBlogPosts()
    {
        $data = [];

        for ($i = 1; $i <= 5; $i++) {
            $title = "Travel Blog Post $i";

            $data[] = [
                'title' => $title,
                'slug' => Str::slug($title),
                'category' => ['Travel', 'Guide', 'Tips'][rand(0, 2)],
                'excerpt' => "Short excerpt for blog post $i",
                'content' => "Full blog content for post $i about travel experiences.",
                'featured_image' => "blog$i.jpg",
                'tags' => json_encode(['travel', 'nepal', 'tourism']),
                'author_id' => 1,
                'views' => rand(10, 500),
                'status' => ['draft', 'published'][rand(0, 1)],
                'published_at' => Carbon::now()->subDays(rand(1, 30)),
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('blog_posts')->insert($data);
    }

    /* ================= TESTIMONIALS ================= */
    private function seedTestimonials()
    {
        $data = [];

        for ($i = 1; $i <= 5; $i++) {
            $data[] = [
                'customer_name' => "Customer $i",
                'customer_photo' => "customer$i.jpg",
                'location' => "Kathmandu",
                'booking_id' => null,
                'package_id' => null,
                'testimonial' => "This was an amazing travel experience $i!",
                'rating' => rand(3, 5),
                'is_approved' => true,
                'is_featured' => rand(0, 1),
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('testimonials')->insert($data);
    }

    /* ================= FAQS ================= */
    private function seedFaqs()
    {
        $data = [
            [
                'question' => 'How can I book a tour?',
                'answer' => 'You can book directly from our website booking system.',
                'category' => 'Booking',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Do you provide guides?',
                'answer' => 'Yes, we provide certified travel guides.',
                'category' => 'Services',
                'order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Is payment secure?',
                'answer' => 'Yes, all payments are secure and encrypted.',
                'category' => 'Payment',
                'order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('faqs')->insert($data);
    }

    /* ================= PHOTOS ================= */
    private function seedPhotos()
    {
        $data = [];

        for ($i = 1; $i <= 5; $i++) {
            $data[] = [
                'title' => "Photo $i",
                'description' => "Beautiful travel photo $i",
                'image_path' => "photos/photo$i.jpg",
                'thumbnail_path' => "photos/thumb$i.jpg",
                'category' => ['Nature', 'Mountains', 'City'][rand(0, 2)],
                'location' => 'Nepal',
                'photographer_name' => "Photographer $i",
                'price' => rand(100, 1000),
                'is_featured' => rand(0, 1),
                'is_active' => true,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('photos')->insert($data);
    }

    /* ================= PAGES ================= */
    private function seedPages()
    {
        $pages = [
            [
                'name' => 'home',
                'title' => 'Home Page',
                'slug' => 'home',
                'sections' => json_encode(['hero', 'packages', 'testimonials']),
                'custom_css' => null,
                'seo' => json_encode([
                    'meta_title' => 'Abhiyan Travel Home',
                    'meta_description' => 'Best travel agency in Nepal'
                ]),
                'template' => 'default',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'about',
                'title' => 'About Us',
                'slug' => 'about',
                'sections' => json_encode(['banner', 'story', 'team']),
                'custom_css' => null,
                'seo' => json_encode([
                    'meta_title' => 'About Abhiyan',
                    'meta_description' => 'Learn more about our travel company'
                ]),
                'template' => 'default',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'contact',
                'title' => 'Contact Us',
                'slug' => 'contact',
                'sections' => json_encode(['form', 'map', 'info']),
                'custom_css' => null,
                'seo' => json_encode([
                    'meta_title' => 'Contact Abhiyan',
                    'meta_description' => 'Get in touch with us'
                ]),
                'template' => 'default',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('pages')->insert($pages);
    }
}
