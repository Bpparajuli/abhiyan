<?php

namespace Tests\Feature;

use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthAndPackageTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => $role . '@example.com',
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'active',
        ]);
    }

    private function admin(): User
    {
        return $this->makeUser('admin');
    }

    private function staff(): User
    {
        return $this->makeUser('staff');
    }

    private function makePackage(User $creator): Package
    {
        return Package::create([
            'name' => 'Everest Base Camp',
            'short_description' => 'Classic trek.',
            'full_description' => 'A detailed description.',
            'destination' => 'Everest',
            'duration_days' => 12,
            'duration_nights' => 11,
            'price' => 1500,
            'featured_image' => 'packages/test.jpg',
            'gallery_images' => ['packages/gallery/a.jpg'],
            'itinerary' => [['day' => 1, 'title' => 'Arrival', 'description' => 'Land in KTM']],
            'inclusions' => ['Guide', 'Permits'],
            'exclusions' => ['Flights'],
            'best_season' => ['Mar', 'Apr'],
            'is_featured' => true,
            'is_active' => true,
            'min_group_size' => 1,
            'max_group_size' => 10,
            'difficulty_level' => 'easy',
            'created_by' => $creator->id,
        ]);
    }

    public function test_guest_sees_login_and_register_in_navbar(): void
    {
        $response = $this->get('/packages');

        $response->assertOk();
        $response->assertSee('Login');
        $response->assertSee('Register');
    }

    public function test_authenticated_user_sees_profile_name_in_navbar(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get('/packages');

        $response->assertOk();
        $response->assertSee($admin->name);
        $response->assertSee('Admin Panel');
    }

    public function test_authenticated_admin_visiting_login_redirects_to_admin_dashboard(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_authenticated_staff_visiting_login_redirects_to_staff_dashboard(): void
    {
        $staff = $this->staff();

        $this->actingAs($staff)->get('/login')
            ->assertRedirect(route('staff.dashboard'));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = $this->admin();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_staff_login_redirects_to_staff_dashboard(): void
    {
        $staff = $this->staff();

        $this->post('/login', [
            'email' => $staff->email,
            'password' => 'password',
        ])->assertRedirect(route('staff.dashboard'));

        $this->assertAuthenticatedAs($staff);
    }

    public function test_users_can_logout(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_inactive_session_logs_user_out(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->withSession(['last_activity_at' => time() - (16 * 60)])
            ->get('/admin/packages')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_recent_activity_keeps_session_alive(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->withSession(['last_activity_at' => time() - (5 * 60)])
            ->get('/admin/packages')
            ->assertOk();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_package_edit_page_loads_existing_data(): void
    {
        $admin = $this->admin();
        $package = $this->makePackage($admin);

        $response = $this->actingAs($admin)->get(route('admin.packages.edit', $package));

        $response->assertOk();
        $response->assertSee('Edit Package');
        $response->assertDontSee('Create New Package');
        $response->assertSee($package->name);
        $response->assertSee(route('admin.packages.update', $package), false);
        $response->assertSee('value="Everest"', false);
    }

    public function test_package_update_updates_record_without_duplicate(): void
    {
        $admin = $this->admin();
        $package = $this->makePackage($admin);

        $payload = [
            'name' => 'Everest Base Camp Deluxe',
            'short_description' => 'Updated summary.',
            'full_description' => 'Updated full description.',
            'destination' => 'Khumbu',
            'duration_days' => 14,
            'price' => 1800,
            'min_group_size' => 2,
            'max_group_size' => 12,
            'difficulty_level' => 'moderate',
            'best_season' => ['Mar', 'Apr', 'May'],
            'itinerary' => json_encode([['day' => 1, 'title' => 'Arrival', 'description' => 'Land in KTM']]),
            'inclusions' => "Guide\nPermits\nMeals",
            'exclusions' => "Flights\nInsurance",
            'is_active' => '1',
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.packages.update', $package), $payload);

        $response->assertRedirect(route('admin.packages.index'));

        $package->refresh();

        $this->assertSame('Everest Base Camp Deluxe', $package->name);
        $this->assertSame(Str::slug('Everest Base Camp Deluxe'), $package->slug);
        $this->assertSame(12, $package->max_group_size);
        $this->assertSame(2, $package->min_group_size);
        $this->assertSame('moderate', $package->difficulty_level);
        $this->assertSame(['Mar', 'Apr', 'May'], $package->best_season);
        $this->assertSame('packages/test.jpg', $package->featured_image);

        $this->assertDatabaseCount('packages', 1);
    }
}
