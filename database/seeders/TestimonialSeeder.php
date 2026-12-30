<?php

namespace Database\Seeders;

use App\Models\Content\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Exact verified client testimonials imported from resources/testimonials.sql.
     */
    public function run(): void
    {
        $approverId = User::whereIn('role', ['super_admin', 'admin'])->orderBy('id')->value('id');

        $items = [
            [
                'customer_name' => 'Kofi Danquah',
                'customer_photo' => 'testimonials/cjYGSIEvHnqva610oGGky4qMS5VxdYze4N92w49v.jpg',
                'location' => 'Berlin, Germany',
                'testimonial' => "My visit to Nepal was truly a wonderful and unforgettable experience! From exploring the vibrant city of Kathmandu to enjoying the natural beauty of Chitwan, Pokhara, Butwal and the incredible wildlife of Bardiya National Park, every destination offered something special. The breathtaking landscapes, rich culture, delicious food and warm hospitality of the people made my journey even more memorable.\n\nA heartfelt thank you to Abhiyan Global Services for the wonderful hospitality, support and for making my stay so fulfilling and enjoyable. I had an amazing time in Nepal and sincerely hope to visit again soon!",
                'rating' => 5,
                'approved_at' => '2026-12-03 01:12:35',
            ],
            [
                'customer_name' => 'Michael Anderson',
                'customer_photo' => 'testimonials/vCp92XdE5cPQqOQjiER9dl6kX3ELqGtWHzoWcPmj.png',
                'location' => 'USA',
                'testimonial' => 'My trekking experience in the Annapurna region was absolutely incredible! The breathtaking mountain views, beautiful villages and welcoming local people made every step worthwhile. Nepal is truly a paradise for nature and adventure lovers. Special thanks to Abhiyan Global Services for their wonderful hospitality and support. I hope to return to Nepal again!',
                'rating' => 5,
                'approved_at' => '2026-12-03 01:12:35',
            ],
            [
                'customer_name' => 'Sophie Williams',
                'customer_photo' => 'testimonials/sQOzgzlipDIm61rsANxZz1NQebTeKejk9EdN9UVT.png',
                'location' => 'Australia',
                'testimonial' => 'The journey to Tilicho Lake was challenging but absolutely worth it! The spectacular landscapes, crystal-clear lake and surrounding Himalayan peaks made it an unforgettable adventure. Nepal has so much natural beauty to offer. Thank you to Abhiyan Global Services for the excellent hospitality. I would happily visit Nepal again.',
                'rating' => 5,
                'approved_at' => '2026-12-03 01:12:35',
            ],
            [
                'customer_name' => 'Emma Johnson',
                'customer_photo' => 'testimonials/Y3l6kkdVAilUdi3Xa23xkMjkTeRP1dHaJv3BTUa4.png',
                'location' => 'Canada',
                'testimonial' => 'Nepal exceeded all my expectations! Trekking through the Annapurna Circuit gave me the opportunity to experience incredible mountains, traditional villages and a beautiful culture. The people were incredibly welcoming, and the entire trip was memorable. Special thanks to Abhiyan Global Services for their kindness and hospitality. Until next time, Nepal.',
                'rating' => 5,
                'approved_at' => '2026-12-03 01:12:35',
            ],
            [
                'customer_name' => 'Isabella Rossi',
                'customer_photo' => 'testimonials/4wJuQt8hv3bXpqIYbnIE2Uopf6YrCZ1cvJIiPIQX.png',
                'location' => 'Italy',
                'testimonial' => "Visiting Lumbini was a peaceful and meaningful experience. Exploring the birthplace of Lord Buddha and experiencing the spiritual atmosphere was something I will always remember. Nepal's cultural heritage is truly remarkable. Many thanks to Abhiyan Global Services for their warm welcome and excellent assistance throughout my visit.",
                'rating' => 5,
                'approved_at' => '2026-12-03 01:12:35',
            ],
            [
                'customer_name' => 'Rahul Sharma',
                'customer_photo' => 'testimonials/rormDpCNRWAULWQssS8Dnv7ioy1OQ15iMzKPK5KK.png',
                'location' => 'India',
                'testimonial' => 'Nepal felt like a home away from home! I enjoyed visiting Kathmandu, exploring its temples, experiencing the local culture and spending quality time in Pokhara. The hospitality was excellent and the overall experience was fantastic. A big thank you to Abhiyan Global Services for making my trip so memorable. Hope to visit again soon!',
                'rating' => 5,
                'approved_at' => '2026-12-23 05:33:00',
            ],
            [
                'customer_name' => 'Zhang Jun',
                'customer_photo' => null,
                'location' => 'China',
                'testimonial' => 'My business trip to Kathmandu was a great experience. I appreciated the warm welcome, professional communication and smooth coordination throughout my stay. I also enjoyed exploring the local culture and experiencing Nepali hospitality. Thank you, Abhiyan Global Services, for making my visit comfortable and productive.',
                'rating' => 5,
                'approved_at' => '2026-12-23 05:41:12',
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                [
                    'customer_name' => $item['customer_name'],
                    'location' => $item['location'],
                ],
                [
                    'customer_photo' => $item['customer_photo'],
                    'testimonial' => $item['testimonial'],
                    'rating' => $item['rating'],
                    'is_approved' => true,
                    'is_featured' => true,
                    'approved_by' => $approverId,
                    'approved_at' => $item['approved_at'],
                ]
            );
        }
    }
}
