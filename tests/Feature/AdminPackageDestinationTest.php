<?php

namespace Tests\Feature;

use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPackageDestinationTest extends TestCase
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

    private function destination(array $attrs = []): Destination
    {
        return Destination::create(array_merge([
            'name' => 'Nepal',
            'type' => 'country',
            'classification' => 'domestic',
            'is_active' => true,
        ], $attrs));
    }

    public function test_public_navbar_contains_consistent_menu_links(): void
    {
        $response = $this->get('/packages');

        $response->assertOk();
        foreach (['packages.index', 'destinations.index', 'hotels.index', 'rentals.index', 'guides.index', 'blog.index', 'contact.index'] as $route) {
            $response->assertSee(route($route), false);
        }
    }

    public function test_home_view_uses_same_navigation_links(): void
    {
        $home = file_get_contents(resource_path('views/frontend/home/index.blade.php'));

        foreach (['packages.index', 'destinations.index', 'hotels.index', 'rentals.index', 'guides.index', 'blog.index', 'contact.index'] as $route) {
            $this->assertStringContainsString("route('{$route}')", $home);
        }
    }

    public function test_admin_can_create_hierarchical_destinations(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'name' => 'Nepal',
            'type' => 'country',
            'classification' => 'domestic',
            'is_active' => '1',
        ])->assertRedirect(route('admin.destinations.index'));

        $nepal = Destination::where('name', 'Nepal')->firstOrFail();
        $this->assertSame('nepal', $nepal->slug);

        $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'name' => 'Pokhara',
            'parent_id' => $nepal->id,
            'type' => 'city',
            'classification' => 'domestic',
            'is_active' => '1',
        ])->assertRedirect(route('admin.destinations.index'));

        $this->assertDatabaseHas('destinations', ['name' => 'Pokhara', 'parent_id' => $nepal->id]);
        $this->assertSame('Nepal > Pokhara', Destination::where('name', 'Pokhara')->first()->full_path);
    }

    public function test_destination_cannot_be_deleted_when_linked_to_package(): void
    {
        $admin = $this->admin();
        $nepal = $this->destination();
        $package = Package::create([
            'name' => 'Nepal Tour',
            'short_description' => 'Short',
            'full_description' => 'Full',
            'destination' => 'Nepal',
            'duration_days' => 5,
            'duration_nights' => 4,
            'price' => 100,
            'featured_image' => 'packages/x.jpg',
            'created_by' => $admin->id,
        ]);
        $package->destinations()->attach($nepal->id, ['is_primary' => true]);

        $this->actingAs($admin)->delete(route('admin.destinations.destroy', $nepal))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('destinations', ['id' => $nepal->id]);
    }

    public function test_package_create_saves_destinations_itinerary_and_images(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $nepal = $this->destination();
        $pokhara = $this->destination(['name' => 'Pokhara', 'parent_id' => $nepal->id, 'type' => 'city']);

        $response = $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Nepal Adventure Tour',
            'short_description' => 'An amazing adventure.',
            'full_description' => 'Full details of the adventure.',
            'duration_days' => 10,
            'price' => 1500,
            'currency' => 'USD',
            'status' => 'published',
            'featured_image' => UploadedFile::fake()->image('featured.jpg'),
            'destinations' => [$nepal->id, $pokhara->id],
            'primary_destination' => $nepal->id,
            'best_season' => ['Mar', 'Apr'],
            'inclusions' => "Guide\nPermits",
            'exclusions' => "Flights\nInsurance",
            'itinerary' => [
                ['title' => 'Arrival', 'description' => 'Land in Kathmandu', 'location' => 'Kathmandu'],
                ['title' => 'Trek', 'description' => 'Trek to base camp', 'accommodation' => 'Tea house'],
            ],
        ]);

        $response->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseCount('packages', 1);
        $package = Package::firstOrFail();

        $this->assertSame('Nepal', $package->destination);
        $this->assertCount(2, $package->itinerary);
        $this->assertSame(1, $package->itinerary[0]['day']);
        $this->assertSame('Arrival', $package->itinerary[0]['title']);
        $this->assertSame('Kathmandu', $package->itinerary[0]['location']);
        $this->assertCount(2, $package->destinations);
        $this->assertTrue((bool) $package->destinations->firstWhere('id', $nepal->id)->pivot->is_primary);
        $this->assertSame(['Guide', 'Permits'], $package->inclusions);
    }

    public function test_package_edit_loads_existing_data_and_update_retains_itinerary(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $nepal = $this->destination();
        $everest = $this->destination(['name' => 'Everest', 'parent_id' => $nepal->id, 'type' => 'region']);

        $package = Package::create([
            'name' => 'Everest Trek',
            'short_description' => 'Short',
            'full_description' => 'Full',
            'destination' => 'Nepal',
            'duration_days' => 12,
            'duration_nights' => 11,
            'price' => 2000,
            'currency' => 'USD',
            'featured_image' => 'packages/x.jpg',
            'itinerary' => [
                ['day' => 1, 'title' => 'Arrival', 'description' => 'Land'],
                ['day' => 2, 'title' => 'Trek', 'description' => 'Walk'],
            ],
            'inclusions' => ['Guide'],
            'created_by' => $admin->id,
        ]);
        $package->destinations()->attach($nepal->id, ['is_primary' => true]);

        $this->actingAs($admin)->get(route('admin.packages.edit', $package))
            ->assertOk()
            ->assertSee('Edit Package')
            ->assertSee('Arrival')
            ->assertSee('Nepal');

        $this->actingAs($admin)->put(route('admin.packages.update', $package), [
            'name' => 'Everest Trek Deluxe',
            'short_description' => 'Short updated',
            'full_description' => 'Full updated',
            'duration_days' => 14,
            'price' => 2200,
            'currency' => 'USD',
            'status' => 'published',
            'destinations' => [$nepal->id, $everest->id],
            'primary_destination' => $everest->id,
            'itinerary' => [
                ['title' => 'Trek', 'description' => 'Walk'],
                ['title' => 'Arrival', 'description' => 'Land'],
            ],
        ])->assertRedirect(route('admin.packages.index'));

        $package->refresh();

        $this->assertSame('Everest Trek Deluxe', $package->name);
        $this->assertCount(2, $package->itinerary);
        $this->assertSame('Trek', $package->itinerary[0]['title']);
        $this->assertCount(2, $package->destinations);
        $this->assertTrue((bool) $package->destinations->firstWhere('id', $everest->id)->pivot->is_primary);
        $this->assertDatabaseCount('packages', 1);
    }

    public function test_admin_management_pages_render(): void
    {
        $admin = $this->admin();
        $destination = $this->destination();

        $this->actingAs($admin)->get(route('admin.destinations.index'))->assertOk()->assertSee('Destinations');
        $this->actingAs($admin)->get(route('admin.destinations.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.destinations.edit', $destination))->assertOk();
        $this->actingAs($admin)->get(route('admin.packages.create'))->assertOk();
    }

    public function test_public_package_and_destination_pages_display_data(): void
    {
        $admin = $this->admin();
        $nepal = $this->destination();

        $package = Package::create([
            'name' => 'Nepal Adventure',
            'short_description' => 'Short',
            'full_description' => 'Full',
            'destination' => 'Nepal',
            'duration_days' => 8,
            'duration_nights' => 7,
            'price' => 900,
            'currency' => 'USD',
            'featured_image' => 'packages/missing.jpg',
            'itinerary' => [['day' => 1, 'title' => 'Arrival', 'description' => 'Land', 'location' => 'Kathmandu']],
            'is_active' => true,
            'created_by' => $admin->id,
        ]);
        $package->destinations()->attach($nepal->id, ['is_primary' => true]);

        $this->get(route('packages.show', $package->slug))
            ->assertOk()
            ->assertSee('Nepal Adventure')
            ->assertSee('Arrival')
            ->assertSee('Kathmandu')
            ->assertSee('Nepal')
            ->assertSee('placeholder.jpg');

        $this->get(route('destinations.show', $nepal->slug))
            ->assertOk()
            ->assertSee('Nepal')
            ->assertSee('Nepal Adventure');
    }
}
