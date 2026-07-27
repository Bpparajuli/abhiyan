<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Travel\Rental;
use App\Models\Travel\Transport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TravelSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPackages();
        $this->seedHotels();
        $this->seedRentals();
        $this->seedTransports();
        $this->SeedBooking();
        $this->seedGuideProfiles();
    }

    /* ================= PACKAGES ================= */
    private function seedPackages()
    {
        $packages = [];

        for ($i = 1; $i <= 20; $i++) {

            $packages[] = [
                'name' => 'Package ' . $i,
                'slug' => Str::slug('Package ' . $i),
                'short_description' => 'Short description ' . $i,
                'full_description' => 'Full description for package ' . $i,
                'destination' => 'Destination ' . $i,
                'duration_days' => rand(3, 15),
                'duration_nights' => rand(2, 14),
                'price' => rand(500, 3000),
                'discount_price' => rand(300, 2500),
                'featured_image' => 'packages/default.jpg',
                'gallery_images' => json_encode([
                    'gallery1.jpg',
                    'gallery2.jpg'
                ]),
                'itinerary' => json_encode([
                    [
                        'day' => 1,
                        'title' => 'Arrival',
                        'description' => 'Arrival description',
                    ]
                ]),
                'inclusions' => json_encode([
                    'Hotel',
                    'Guide',
                    'Transport'
                ]),
                'exclusions' => json_encode([
                    'Flights',
                    'Insurance'
                ]),
                'is_featured' => rand(0, 1),
                'is_active' => true,
                'max_group_size' => rand(5, 20),
                'min_group_size' => 1,
                'difficulty_level' => ['Easy', 'Moderate', 'Hard'][rand(0, 2)],
                'best_season' => json_encode([
                    'Spring',
                    'Autumn'
                ]),
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Package::insert($packages);
    }

    /* ================= HOTELS ================= */
    private function seedHotels()
    {
        $hotels = [];

        for ($i = 1; $i <= 20; $i++) {

            $name = 'Hotel ' . $i;

            $hotels[] = [
                'name' => $name,
                'slug' => Str::slug($name),
                'address' => 'Street ' . $i,
                'city' => 'Kathmandu',
                'country' => 'Nepal',
                'zip_code' => '44600',
                'latitude' => 27.7172,
                'longitude' => 85.3240,
                'star_rating' => rand(1, 5),
                'description' => 'Hotel description ' . $i,

                'amenities' => json_encode([
                    'WiFi',
                    'Restaurant',
                    'Parking'
                ]),

                'room_types' => json_encode([
                    'Standard',
                    'Deluxe',
                    'Suite'
                ]),

                'images' => json_encode([
                    'hotel1.jpg',
                    'hotel2.jpg'
                ]),

                'featured_image' => 'hotels/default.jpg',

                'base_price_per_night' => rand(50, 500),
                'peak_season_price' => rand(100, 700),

                'peak_season_dates' => json_encode([
                    'Oct-Nov',
                    'Mar-Apr'
                ]),

                'is_active' => true,
                'is_featured' => rand(0, 1),

                'created_by' => 1,
                'updated_by' => 1,

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Hotel::insert($hotels);
    }
    /* ================= RENTALS ================= */
    private function seedRentals()
    {
        $rentals = [];

        $types = ['car', 'bike', 'scooter'];

        for ($i = 1; $i <= 20; $i++) {

            $type = $types[array_rand($types)];

            $rentals[] = [
                'type' => $type,
                'name' => ucfirst($type) . ' ' . $i,
                'brand' => 'Toyota',
                'model' => 'Model ' . $i,
                'year' => rand(2018, 2025),

                'location' => 'Kathmandu',
                'pickup_address' => 'Thamel',

                'price_per_day' => rand(20, 150),
                'price_per_week' => rand(100, 700),

                'security_deposit' => rand(50, 500),

                'features' => json_encode([
                    'AC',
                    'GPS',
                    'Bluetooth'
                ]),

                'images' => json_encode([
                    'rental1.jpg'
                ]),

                'is_available' => true,
                'quantity_available' => rand(1, 10),

                'terms_conditions' => 'Valid driving license required.',

                'created_by' => 1,
                'updated_by' => 1,

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Rental::insert($rentals);
    }

    /* ================= TRANSPORT ================= */
    private function seedTransports()
    {
        $transports = [];

        $vehicles = [

            // Tourist Buses
            [
                'type' => 'bus',
                'name' => 'Deluxe Tourist Bus',
                'company_name' => 'Himalayan Travels',
                'capacity' => 40,
                'price_per_person' => 15,
                'private_price' => 250,
            ],
            [
                'type' => 'bus',
                'name' => 'Luxury Sofa Bus',
                'company_name' => 'Mountain Express',
                'capacity' => 35,
                'price_per_person' => 25,
                'private_price' => 400,
            ],

            // Hiace
            [
                'type' => 'van',
                'name' => 'Toyota Hiace',
                'company_name' => 'Nepal Hiace Service',
                'capacity' => 14,
                'price_per_person' => 20,
                'private_price' => 180,
            ],

            // Micro
            [
                'type' => 'micro',
                'name' => 'Mahindra Micro',
                'company_name' => 'City Shuttle Nepal',
                'capacity' => 18,
                'price_per_person' => 10,
                'private_price' => 120,
            ],

            // Jeep / Scorpio
            [
                'type' => 'jeep',
                'name' => 'Mahindra Scorpio',
                'company_name' => 'Adventure Jeep Tours',
                'capacity' => 7,
                'price_per_person' => 35,
                'private_price' => 150,
            ],
            [
                'type' => 'jeep',
                'name' => '4WD Mountain Jeep',
                'company_name' => 'Offroad Nepal',
                'capacity' => 6,
                'price_per_person' => 40,
                'private_price' => 180,
            ],

            // Cars
            [
                'type' => 'car',
                'name' => 'Toyota Corolla',
                'company_name' => 'Kathmandu Car Rental',
                'capacity' => 4,
                'price_per_person' => 25,
                'private_price' => 90,
            ],
            [
                'type' => 'car',
                'name' => 'Hyundai Creta',
                'company_name' => 'Premium Ride Nepal',
                'capacity' => 5,
                'price_per_person' => 30,
                'private_price' => 110,
            ],

            // Coaster
            [
                'type' => 'coaster',
                'name' => 'Toyota Coaster',
                'company_name' => 'Group Travel Nepal',
                'capacity' => 25,
                'price_per_person' => 18,
                'private_price' => 280,
            ],
        ];

        $routes = [
            ['Kathmandu', 'Pokhara'],
            ['Kathmandu', 'Chitwan'],
            ['Pokhara', 'Mustang'],
            ['Kathmandu', 'Lumbini'],
            ['Kathmandu', 'Ramechhap'],
            ['Pokhara', 'Jomsom'],
        ];

        for ($i = 1; $i <= 30; $i++) {

            $vehicle = $vehicles[array_rand($vehicles)];
            $route = $routes[array_rand($routes)];

            $transports[] = [

                'type' => $vehicle['type'],

                'name' => $vehicle['name'] . ' ' . $i,

                'company_name' => $vehicle['company_name'],

                'from_location' => $route[0],
                'to_location' => $route[1],

                'distance_km' => rand(50, 400),
                'duration_hours' => rand(2, 12),

                'price_per_person' => $vehicle['price_per_person'],
                'private_price' => $vehicle['private_price'],

                'capacity' => $vehicle['capacity'],

                'departure_times' => json_encode([
                    '7:00 AM',
                    '9:00 AM',
                    '2:00 PM',
                ]),

                'amenities' => json_encode([
                    'AC',
                    'WiFi',
                    'Charging Port',
                    'Comfort Seat',
                ]),

                'images' => json_encode([
                    'transport1.jpg',
                    'transport2.jpg',
                ]),

                'is_active' => true,

                'created_by' => 1,
                'updated_by' => 1,

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Transport::insert($transports);
    }

    public function SeedBooking()
    {
        $bookings = [];

        for ($i = 1; $i <= 20; $i++) {

            $subtotal = rand(500, 5000);
            $tax = round($subtotal * 0.13, 2);
            $discount = rand(0, 300);

            $total = ($subtotal + $tax) - $discount;

            $paid = rand(0, $total);
            $due = $total - $paid;

            if ($paid == 0) {
                $paymentStatus = 'unpaid';
            } elseif ($paid < $total) {
                $paymentStatus = 'partial';
            } else {
                $paymentStatus = 'paid';
            }

            $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
            $status = $statuses[array_rand($statuses)];

            $bookings[] = [
                'booking_number' => 'BK-' . strtoupper(Str::random(8)),

                'customer_name'  => 'Customer ' . $i,
                'customer_email' => 'customer' . $i . '@example.com',
                'customer_phone' => '98' . rand(10000000, 99999999),

                'customer_address' => json_encode([
                    'country' => 'Nepal',
                    'city'    => 'Kathmandu',
                    'street'  => 'Street ' . $i,
                    'zip'     => '44600',
                ]),

                'booking_date'      => Carbon::now()->subDays(rand(1, 30)),
                'travel_start_date' => Carbon::now()->addDays(rand(5, 30)),
                'travel_end_date'   => Carbon::now()->addDays(rand(31, 60)),

                'number_of_travelers' => rand(1, 6),

                // ✅ GUIDE INCLUDED HERE
                'items' => json_encode([
                    [
                        'type'     => 'tour_package',
                        'name'     => 'Pokhara Tour Package',
                        'quantity' => 1,
                        'price'    => $subtotal,
                    ],
                    [
                        'type'     => 'hotel',
                        'name'     => 'Hotel Himalayan',
                        'quantity' => 2,
                        'price'    => rand(100, 500),
                    ],
                    [
                        'type' => 'guide',
                        'name' => 'Guide ' . rand(1, 20),
                        'experience_years' => rand(1, 15),
                        'daily_rate' => rand(50, 200),
                        'languages' => ['English', 'Nepali'],
                        'specialization' => ['Trekking', 'Tour Guide'],
                    ]
                ]),

                'subtotal'    => $subtotal,
                'tax'          => $tax,
                'discount'     => $discount,
                'total_amount' => $total,
                'paid_amount'  => $paid,
                'due_amount'   => $due,

                'status'         => $status,
                'payment_status' => $paymentStatus,

                'special_requests' => 'Need airport pickup service.',

                'traveler_details' => json_encode([
                    [
                        'name'   => 'Traveler ' . $i,
                        'age'    => rand(20, 45),
                        'gender' => 'Male',
                        'passport_number' => 'NP' . rand(100000, 999999),
                    ]
                ]),

                'emergency_contact' => json_encode([
                    'name'  => 'Emergency Contact ' . $i,
                    'phone' => '97' . rand(10000000, 99999999),
                    'relation' => 'Brother',
                ]),

                'created_by' => 1,
                'updated_by' => 1,

                'confirmed_at' => $status === 'confirmed'
                    ? Carbon::now()->subDays(rand(1, 10))
                    : null,

                'cancelled_at' => $status === 'cancelled'
                    ? Carbon::now()->subDays(rand(1, 5))
                    : null,

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('bookings')->insert($bookings);
    }

    private function seedGuideProfiles()
    {
        $data = [];

        for ($i = 1; $i <= 20; $i++) {

            $name = 'Guide ' . $i;

            $data[] = [
                'name' => $name,
                'slug' => Str::slug($name . '-' . $i),
                'email' => 'guide' . $i . '@example.com',
                'phone' => '98' . rand(10000000, 99999999),
                'bio' => 'Experienced travel guide number ' . $i,

                'languages' => json_encode(['English', 'Nepali']),
                'specializations' => json_encode(['Trekking', 'Tour Guide']),

                'years_experience' => rand(1, 15),

                'certifications' => json_encode(['Certified Guide']),

                'availability' => json_encode(['Mon', 'Tue', 'Wed']),

                'daily_rate' => rand(50, 200),
                'hourly_rate' => rand(10, 50),

                'reviews_summary' => json_encode([
                    'rating' => rand(3, 5),
                    'reviews' => rand(10, 200)
                ]),

                'portfolio_images' => json_encode([
                    'guide1.jpg',
                    'guide2.jpg'
                ]),

                'profile_image' => 'guide-default.jpg',

                'is_active' => true,
                'is_featured' => rand(0, 1),

                'created_by' => 1,
                'updated_by' => 1,

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('guide_profiles')->insert($data);
    }
}
