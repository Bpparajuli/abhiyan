<?php

namespace Database\Seeders;

use App\Models\Content\BlogPost;
use App\Models\Content\Faq;
use App\Models\Content\Page;
use App\Models\Content\Photo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = User::whereIn('role', ['super_admin', 'admin'])->orderBy('id')->value('id')
            ?? User::orderBy('id')->value('id')
            ?? 1;

        $this->seedBlogPosts($ownerId);
        $this->seedFaqs();
        $this->seedPhotos($ownerId);
        $this->seedPages($ownerId);
    }

    /* ================= BLOG POSTS (Verified 2025-2026 Nepal Travel Guides) ================= */
    private function seedBlogPosts(int $ownerId): void
    {
        $posts = [
            [
                'title' => 'Nepal Visa & Trekking Permit Fees Guide (2025–2026)',
                'category' => 'Planning',
                'excerpt' => 'Complete breakdown of Nepal tourist visa-on-arrival fees, TIMS cards, Annapurna and Everest conservation permits, plus Manaslu and Upper Mustang restricted-area rates.',
                'content' => <<<'HTML'
<p>Before stepping onto a Himalayan trail or boarding a flight to Kathmandu, knowing the exact official visa and trekking permit fees helps you budget cleanly and avoid surprises at checkpoints.</p>
<h2>1. Nepal Tourist Visa Fees (On Arrival)</h2>
<p>Most nationalities receive a tourist visa on arrival at Tribhuvan International Airport (TIA) and major land borders. Carry a passport valid for at least 6 months, a digital pre-registration slip, and clean USD bills.</p>
<ul>
<li><strong>15 Days (Multiple Entry):</strong> USD 30</li>
<li><strong>30 Days (Multiple Entry):</strong> USD 50</li>
<li><strong>90 Days (Multiple Entry):</strong> USD 125</li>
<li><strong>Visa Extension:</strong> USD 3 per day (up to 150 total days per calendar year)</li>
</ul>
<p><em>Exemptions:</em> Indian citizens do not need a visa. Citizens of most SAARC countries receive their first 30 days free per calendar year (verify current rules for Afghanistan before travel).</p>
<h2>2. Standard Conservation &amp; TIMS Permits</h2>
<ul>
<li><strong>TIMS Card (Trekkers' Information Management System):</strong> NPR 2,000 for foreign trekkers (NPR 1,000 for SAARC nationals), issued through registered agencies with a licensed guide.</li>
<li><strong>Annapurna Conservation Area Permit (ACAP):</strong> NPR 3,000 per entry (NPR 1,000 for SAARC nationals).</li>
<li><strong>Sagarmatha National Park (Everest Region):</strong> NPR 3,000 per entry (NPR 1,500 for SAARC nationals).</li>
<li><strong>Khumbu Pasang Lhamu Rural Municipality Fee:</strong> NPR 3,000 paid locally at Lukla/Monjo (replaces TIMS inside the Khumbu corridor).</li>
</ul>
<h2>3. Restricted Area Permits (RAP)</h2>
<p>Restricted valleys require at least two foreign trekkers, a licensed guide, and advance issuance through a registered Nepali trekking agency like Abhiyan Global Services:</p>
<ul>
<li><strong>Manaslu Circuit RAP:</strong> September–November: USD 100 for the first 7 days + USD 15 per extra day. December–August: USD 75 for the first 7 days + USD 10 per extra day. You also need MCAP (NPR 3,000) and ACAP (NPR 3,000).</li>
<li><strong>Upper Mustang RAP:</strong> Flexible daily rate of USD 50 per person per day (plus ACAP NPR 3,000), allowing tailored shorter itineraries compared with the legacy flat 10-day permit.</li>
</ul>
<p>Because municipal and currency-adjusted NPR rates can update each fiscal year, our operations team confirms current receipts before issuing every booking confirmation.</p>
HTML,
                'featured_image' => 'media/everest.jpg',
                'tags' => ['nepal visa', 'trekking permits', 'tims', 'acap', 'manaslu', 'upper mustang'],
                'views' => 1420,
                'published_at' => now()->subDays(18),
            ],
            [
                'title' => 'Everest Base Camp vs. Annapurna Base Camp: Which Trek Suits You?',
                'category' => 'Trekking',
                'excerpt' => 'A practical side-by-side comparison of altitude, trail access, daily walking hours, scenery, and logistics between Nepal’s two most iconic base camp treks.',
                'content' => <<<'HTML'
<p>Deciding between Everest Base Camp (EBC) and Annapurna Base Camp (ABC) is one of the most common questions first-time Himalayan trekkers ask. Both deliver unforgettable amphitheaters of snow and ice, yet they feel remarkably different on the ground.</p>
<h2>Altitude &amp; Acclimatization</h2>
<ul>
<li><strong>Everest Base Camp:</strong> Base camp sits at 5,364m and Kala Patthar climbs to 5,545m. Expect 12–14 days with two dedicated acclimatization stops (Namche Bazaar and Dingboche).</li>
<li><strong>Annapurna Base Camp:</strong> Base camp sits at 4,130m inside a dramatic 360° glacial sanctuary. Typically completed in 7–10 days with milder altitude exposure.</li>
</ul>
<h2>Trailhead Access</h2>
<p>EBC starts with a dramatic 30–35 minute mountain flight into Lukla (often routed via Ramechhap/Manthali Airport during peak spring and autumn windows), making weather buffers essential. ABC starts by road from Pokhara in under 2 hours — offering predictable scheduling even on tighter itineraries.</p>
<h2>Scenery &amp; Village Rhythm</h2>
<p>Everest rewards hikers with high-altitude suspension bridges, Buddhist monasteries like Tengboche, and raw glacial moraine leading to Mount Everest (8,848.86m). Annapurna offers richer ecological variety: terraced rice paddies, rhododendron forests in spring, hot springs at Jhinu Danda, and towering granite walls directly encircling the sanctuary.</p>
<p><strong>Choose EBC</strong> if standing beneath the world’s highest peak and embracing a classic 2-week expedition is your dream. <strong>Choose ABC</strong> if you want maximum alpine drama in fewer days with lower altitude risk and road access.</p>
HTML,
                'featured_image' => 'media/annapurna-glow.jpg',
                'tags' => ['everest base camp', 'annapurna base camp', 'trek comparison', 'himalayas'],
                'views' => 1185,
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Getting Around Nepal: Real Routes, Drive Times & Flight Tips',
                'category' => 'Guides',
                'excerpt' => 'Realistic highway distances, tourist bus vs. private jeep durations, Pokhara–Jomsom mountain roads, and what to know about peak-season Lukla flights via Ramechhap.',
                'content' => <<<'HTML'
<p>Mountain highways in Nepal rarely measure distance by flat-ground speed. Planning realistic travel blocks between hubs keeps your itinerary calm and enjoyable.</p>
<h2>Major Highway Corridors</h2>
<ul>
<li><strong>Kathmandu ↔ Pokhara (~200 km):</strong> Tourist sofa bus 7–9 hours; private Hiace/jeep 6–7 hours; domestic flight 25 minutes.</li>
<li><strong>Kathmandu ↔ Chitwan / Sauraha (~170 km):</strong> Tourist bus 5–7 hours; private jeep 4.5–6 hours; Bharatpur flight 20 minutes.</li>
<li><strong>Kathmandu ↔ Lumbini (~250–280 km):</strong> Coach 8–10 hours; private van 7–8 hours; Bhairahawa (Gautam Buddha) flight 35 minutes + 30-minute drive.</li>
<li><strong>Pokhara ↔ Chitwan (~145 km):</strong> Tourist bus 4–5 hours; private jeep 3.5–4.5 hours.</li>
<li><strong>Pokhara ↔ Lumbini (~160 km):</strong> Bus 5–6 hours; private SUV 4.5–5.5 hours via Tansen hills.</li>
<li><strong>Pokhara ↔ Jomsom (~160 km):</strong> 4WD mountain jeep 7–9 hours through the Kali Gandaki Gorge; flight 20 minutes (weather dependent).</li>
</ul>
<h2>Lukla Flights &amp; Manthali (Ramechhap) Shuttles</h2>
<p>During peak trekking seasons (roughly late September–November and March–May), civil aviation authorities typically route most Lukla flights out of Manthali Airport in Ramechhap to ease Kathmandu air traffic. Plan a pre-dawn 4–5 hour shuttle drive departing Kathmandu around 1:30–2:30 AM, and always retain 1–2 buffer days at the end of your trip for weather delays.</p>
HTML,
                'featured_image' => 'media/lukla.jpg',
                'tags' => ['nepal transport', 'road distances', 'lukla flight', 'ramechhap', 'pokhara'],
                'views' => 960,
                'published_at' => now()->subDays(11),
            ],
            [
                'title' => 'Best Time to Visit Nepal: Season-by-Season Breakdown',
                'category' => 'Planning',
                'excerpt' => 'How Spring, Monsoon, Autumn, and Winter shape mountain visibility, wildlife sightings, rhododendron blooms, and crowd levels across Nepal.',
                'content' => <<<'HTML'
<p>Nepal rewards travelers year-round once you match the region to the season.</p>
<h2>Autumn (September – November)</h2>
<p>Widely regarded as prime trekking season. Post-monsoon skies turn crystal clear, daytime temperatures are comfortable, and major festivals — Dashain and Tihar — animate villages across the valleys. Book Lukla flights and flagship lodges well ahead.</p>
<h2>Spring (March – May)</h2>
<p>Warmer days bring vibrant hillsides covered in red and pink rhododendrons, ideal visibility in the morning, and prime climbing windows on Everest, Ama Dablam, and Island Peak. Down in Chitwan and Bardiya, thinning grass improves rhino and tiger sightings.</p>
<h2>Monsoon (June – August)</h2>
<p>Lush green terraces and quiet heritage cities dominate Kathmandu and Pokhara, with rain falling mainly in short bursts or overnight. For trekking, head north of the main Himalayan wall into the dry <strong>rain-shadow corridors</strong> of Upper Mustang, Nar Phu, and Dolpo.</p>
<h2>Winter (December – February)</h2>
<p>Crisp, azure mornings and remarkably quiet trails make winter a favorite for lower-elevation treks (Poon Hill, Mardi Himal, Langtang lower valley, Pikey Peak), Kathmandu cultural stays, and peaceful pilgrimages to Lumbini.</p>
HTML,
                'featured_image' => 'media/poon-rhodo.jpg',
                'tags' => ['best time', 'seasons', 'autumn', 'spring', 'winter', 'monsoon'],
                'views' => 835,
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'High-Altitude Acclimatization: Safe Practices Above 3,000 Meters',
                'category' => 'Safety',
                'excerpt' => 'Practical ascent pacing, hydration habits, symptom checklists, and emergency descent rules to keep your Himalayan trek safe and enjoyable.',
                'content' => <<<'HTML'
<p>Acute Mountain Sickness (AMS) does not discriminate by age or fitness — slow, steady ascent is your single best defense on any Himalayan trek above 3,000 meters.</p>
<h2>Core Acclimatization Rules</h2>
<ul>
<li><strong>Climb High, Sleep Low:</strong> Above 3,000m, limit sleeping-elevation gains to roughly 300–500 meters per day, inserting a rest/acclimatization day every 1,000 meters gained.</li>
<li><strong>Hydrate Consistently:</strong> Aim for 3–4 liters of water, herbal tea, or warm soup daily while minimizing alcohol and heavy sedatives.</li>
<li><strong>Keep an Unhurried Pace:</strong> Adopt the classic Nepali pace — <em>"bistari, bistari"</em> (slowly, slowly) — maintaining a conversational breathing rhythm.</li>
<li><strong>Watch Early Symptoms:</strong> Persistent headache, nausea, dizziness, insomnia, or sudden loss of appetite signal mild AMS. Never ascend with worsening symptoms.</li>
</ul>
<h2>When to Descend &amp; Medical Insurance</h2>
<p>If symptoms persist after rest, or if confusion, loss of coordination (ataxia), or breathlessness at rest appear, <strong>descend immediately</strong> with your guide. Before departing home, consult your travel physician regarding altitude medication (such as acetazolamide) and ensure your travel insurance explicitly covers trekking altitudes and emergency helicopter evacuation up to 6,000m.</p>
HTML,
                'featured_image' => 'media/gokyo.jpg',
                'tags' => ['acclimatization', 'altitude sickness', 'trek safety', 'insurance'],
                'views' => 740,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Rain-Shadow Treks in Monsoon: Upper Mustang, Dolpo & Nar Phu',
                'category' => 'Trekking',
                'excerpt' => 'Why June through August is actually one of the most atmospheric times to explore Nepal’s ancient trans-Himalayan valleys.',
                'content' => <<<'HTML'
<p>Most travelers assume Himalayan trekking stops when monsoon clouds reach Pokhara. Yet just north of Annapurna and Dhaulagiri, towering 8,000-meter massifs block the vast majority of moisture — creating dramatic desert valleys bathed in sunlight.</p>
<h2>Upper Mustang</h2>
<p>Former walled kingdom of Lo Manthang sits in stark ochre cliffs dotted with sky caves, crimson monasteries, and wind-carved canyons. Summer brings mild days, blooming barley fields, and direct road-or-trail itineraries paired with the flexible USD 50/day Restricted Area Permit.</p>
<h2>Nar Phu Valley</h2>
<p>Tucked northeast of the main Annapurna Circuit, the twin medieval stone villages of Nar and Phu retain centuries-old Tibetan Buddhist culture with only a fraction of mainstream foot traffic.</p>
<h2>Lower &amp; Upper Dolpo</h2>
<p>Remote sapphire lakes like Shey Phoksundo, ancient Bon monasteries, and dramatic high passes make Dolpo Nepal’s premier wilderness expedition for seasoned hikers seeking solitude between June and September.</p>
HTML,
                'featured_image' => 'media/mustang-gumba.jpg',
                'tags' => ['upper mustang', 'dolpo', 'nar phu', 'monsoon trekking', 'rain shadow'],
                'views' => 612,
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $item) {
            $slug = Str::slug($item['title']);
            BlogPost::updateOrCreate(
                ['slug' => $slug],
                array_merge($item, [
                    'author_id' => $ownerId,
                    'status' => 'published',
                    'created_by' => $ownerId,
                    'updated_by' => $ownerId,
                ])
            );
        }
    }

    /* ================= FAQS (10 Real Practical Traveler FAQs) ================= */
    private function seedFaqs(): void
    {
        $faqs = [
            [
                'category' => 'Booking',
                'order' => 1,
                'question' => 'How do I confirm a tour or trekking booking with Abhiyan Global Services?',
                'answer' => 'Select your package, hotel, rental, or transport service online and submit a booking request. Our Kathmandu operations team confirms permit availability, mountain flight options, and custom adjustments before sending your itemized invoice and deposit link.',
            ],
            [
                'category' => 'Permits & Guides',
                'order' => 2,
                'question' => 'Are licensed trekking guides mandatory in Nepal?',
                'answer' => 'Yes — Nepal Tourism Board regulations require foreign trekkers in most national parks and conservation areas to trek with a licensed guide through a registered agency, and restricted areas (Manaslu, Upper Mustang, Dolpo, Nar Phu) also require at least two foreign trekkers.',
            ],
            [
                'category' => 'Visas',
                'order' => 3,
                'question' => 'Can I obtain a Nepal tourist visa on arrival at Kathmandu Airport?',
                'answer' => 'Yes. Most nationalities receive a tourist visa on arrival at Tribhuvan International Airport: USD 30 for 15 days, USD 50 for 30 days, or USD 125 for 90 days (multiple entry). Bring a passport with 6+ months validity and USD cash or card backup.',
            ],
            [
                'category' => 'Flights & Transport',
                'order' => 4,
                'question' => 'Why do some Lukla flights depart from Ramechhap (Manthali) instead of Kathmandu?',
                'answer' => 'During peak trekking seasons (spring and autumn), civil aviation shifts most Lukla flights to Manthali Airport in Ramechhap to avoid air-traffic congestion at Kathmandu. We arrange timed pre-dawn shuttle transfers (4–5 hours) and recommend keeping 1–2 weather buffer days.',
            ],
            [
                'category' => 'Safety',
                'order' => 5,
                'question' => 'What travel insurance do I need for trekking in Nepal?',
                'answer' => 'All trekkers should carry medical insurance that explicitly covers high-altitude trekking up to the maximum elevation of their route (e.g., 4,200m–5,600m) plus emergency helicopter search and rescue evacuation.',
            ],
            [
                'category' => 'Gear & Packing',
                'order' => 6,
                'question' => 'Can I rent sleeping bags, tents, or trekking poles in Kathmandu?',
                'answer' => 'Yes. Through our Rentals catalog you can reserve sanitized −20°C down sleeping bags, 4-season expedition tents, and alpine poles with microspikes for pickup directly at our Thamel office before departure.',
            ],
            [
                'category' => 'Tours',
                'order' => 7,
                'question' => 'Do you arrange private custom itineraries as well as group departures?',
                'answer' => 'Every itinerary can be tailored privately for couples, families, photographers, or corporate delegations — adjusting daily walking hours, luxury lodge upgrades, helicopter returns, or multi-city extensions to Chitwan, Pokhara, and Lumbini.',
            ],
            [
                'category' => 'Wildlife',
                'order' => 8,
                'question' => 'When is the best season for Chitwan or Bardiya wildlife safaris?',
                'answer' => 'October through April offers pleasant temperatures and clear views. February to April is especially rewarding for tiger and one-horned rhino sightings as tall elephant grass dries and thins near riverbanks.',
            ],
            [
                'category' => 'Payments',
                'order' => 9,
                'question' => 'What currencies do you accept and how are deposits handled?',
                'answer' => 'International packages are quoted in USD, with multi-currency invoicing available in NPR, EUR, GBP, and INR. A booking deposit secures flights, restricted permits, and peak-season lodges, with the balance due prior to departure.',
            ],
            [
                'category' => 'Cancellation',
                'order' => 10,
                'question' => 'What happens if mountain flights are cancelled due to weather?',
                'answer' => 'Mountain weather in Lukla and Jomsom can shift quickly. Our ground team actively monitors live aviation briefings, protects your seat priority on the next flight window, and offers optional overland or shared helicopter contingencies where feasible.',
            ],
        ];

        foreach ($faqs as $item) {
            Faq::updateOrCreate(
                ['question' => $item['question']],
                array_merge($item, ['is_active' => true])
            );
        }
    }

    /* ================= PHOTOS (Curated Nepal Gallery) ================= */
    private function seedPhotos(int $ownerId): void
    {
        $photos = [
            [
                'title' => 'First Light Over Kala Patthar & Everest',
                'description' => 'Golden dawn striking the summit pyramid of Mount Everest (8,848.86m) above the Khumbu Glacier.',
                'image_path' => 'media/everest.jpg',
                'thumbnail_path' => 'media/thumbs/everest.jpg',
                'category' => 'Mountains',
                'location' => 'Everest Region, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Annapurna Reflections on Phewa Lake',
                'description' => 'Early morning wooden boats moored at Lakeside Pokhara beneath the crisp reflection of Machhapuchhre.',
                'image_path' => 'media/phewa-boats.jpg',
                'thumbnail_path' => 'media/thumbs/phewa-boats.jpg',
                'category' => 'Nature',
                'location' => 'Pokhara, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Boudhanath Stupa at Blue Hour',
                'description' => 'Prayer flags and butter lamps glowing around one of the largest spherical stupas in the world.',
                'image_path' => 'media/boudha-drone.jpg',
                'thumbnail_path' => 'media/thumbs/boudha-drone.jpg',
                'category' => 'Culture',
                'location' => 'Kathmandu, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'One-Horned Rhino Crossing the Rapti River',
                'description' => 'Dawn river mist parting for a Greater One-horned Rhinoceros inside Chitwan National Park.',
                'image_path' => 'media/rhino-water.jpg',
                'thumbnail_path' => 'media/thumbs/rhino-water.jpg',
                'category' => 'Wildlife',
                'location' => 'Chitwan National Park, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Turquoise Waters of Tilicho Lake (4,919m)',
                'description' => 'Glacial meltwater gleaming beneath the towering north face of the Great Barrier in Manang.',
                'image_path' => 'media/tilicho-wide.jpg',
                'thumbnail_path' => 'media/thumbs/tilicho-wide.jpg',
                'category' => 'Mountains',
                'location' => 'Manang, Annapurna Region',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Sacred Garden & Maya Devi Temple',
                'description' => 'Quiet evening reflections across the Puskarini Sacred Pond at the UNESCO birthplace of Lord Buddha.',
                'image_path' => 'media/lumbini.jpg',
                'thumbnail_path' => 'media/thumbs/lumbini.jpg',
                'category' => 'Culture',
                'location' => 'Lumbini, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Pottery Square Craftsmanship in Bhaktapur',
                'description' => 'Rows of sun-drying terracotta vessels arranged beside historic brick courtyards and pagoda shrines.',
                'image_path' => 'media/patan-wide.jpg',
                'thumbnail_path' => 'media/thumbs/patan-wide.jpg',
                'category' => 'City',
                'location' => 'Bhaktapur, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Ochre Cliffs of Upper Mustang',
                'description' => 'Ancient sky caves and sculpted canyon walls rising behind the walled settlement of Lo Manthang.',
                'image_path' => 'media/mustang-gumba.jpg',
                'thumbnail_path' => 'media/thumbs/mustang-gumba.jpg',
                'category' => 'Mountains',
                'location' => 'Upper Mustang, Nepal',
                'photographer_name' => 'Abhiyan Field Archive',
                'price' => null,
                'is_featured' => true,
            ],
        ];

        foreach ($photos as $item) {
            Photo::updateOrCreate(
                ['image_path' => $item['image_path']],
                array_merge($item, [
                    'is_active' => true,
                    'uploaded_by' => $ownerId,
                ])
            );
        }
    }

    /* ================= CMS PAGE (Page Builder `about-us` — leaves `/` and `/contact` clean) ================= */
    private function seedPages(int $ownerId): void
    {
        $sections = [
            [
                'type' => 'hero',
                'title' => 'About Abhiyan Global Services',
                'subtitle' => 'Rooted in Kathmandu, guiding curious travelers across the Himalayas, sacred heritage cities, and wild Terai reserves with genuine Nepali hospitality.',
                'bg_color' => '#002366',
                'button_text' => 'Explore Packages',
                'button_link' => '/packages',
            ],
            [
                'type' => 'text',
                'title' => 'Our Story & Operating Philosophy',
                'content' => '<p>Abhiyan Global Services was built around a simple promise: every journey in Nepal should feel thoughtfully orchestrated, culturally grounded, and deeply personal — never rushed or transactional.</p><p>From classic Everest and Annapurna treks to quiet Lumbini pilgrimages, Chitwan and Bardiya wildlife safaris, corporate delegations, private mountain transport, and sanitized expedition gear rentals, our Kathmandu team coordinates every permit, lodge, guide, and contingency under one roof.</p><blockquote>"Bistari, bistari" — moving with care, respect for local communities, and reliable logistics at every elevation.</blockquote>',
            ],
            [
                'type' => 'features',
                'title' => 'Why Travelers Choose Abhiyan',
                'features' => [
                    [
                        'icon' => '🏔️',
                        'title' => 'Licensed Himalayan Teams',
                        'description' => 'NTB-licensed trekking, climbing, heritage, and naturalist guides trained in wilderness first aid and altitude care.',
                    ],
                    [
                        'icon' => '🧭',
                        'title' => 'End-to-End Logistics',
                        'description' => 'Permits, Manthali shuttles, mountain flights, vetted lodges, 4WD fleet transfers, and gear rentals managed in-house.',
                    ],
                    [
                        'icon' => '🤝',
                        'title' => 'Transparent & Tailored',
                        'description' => 'Clear itemized USD pricing, no hidden permit markups, and flexible custom itineraries crafted around your pace.',
                    ],
                ],
            ],
            [
                'type' => 'testimonials',
                'title' => 'Words From Recent Travelers',
            ],
            [
                'type' => 'packages',
                'title' => 'Signature Journeys',
            ],
            [
                'type' => 'cta',
                'title' => 'Ready to Plan Your Nepal Journey?',
                'description' => 'Speak directly with our Kathmandu travel specialists to design a custom trek, heritage tour, wildlife safari, or private group departure.',
                'button_text' => 'Contact Our Team',
                'button_link' => '/contact',
            ],
        ];

        Page::updateOrCreate(
            ['slug' => 'about-us'],
            [
                'name' => 'about',
                'title' => 'About Us',
                'sections' => $sections,
                'custom_css' => null,
                'seo' => [
                    'meta_title' => 'About Abhiyan Global Services | Trusted Nepal Travel & Trekking',
                    'meta_description' => 'Meet Abhiyan Global Services — Kathmandu-based licensed trekking, heritage tour, wildlife safari, hotel, transport, and rental specialists across Nepal.',
                ],
                'template' => 'default',
                'is_active' => true,
                'created_by' => $ownerId,
                'updated_by' => $ownerId,
            ]
        );
    }
}
