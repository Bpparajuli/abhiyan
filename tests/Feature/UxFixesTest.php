<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UxFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_plan_my_journey_points_to_calculator_even_if_db_has_empty_cart_checkout(): void
    {
        SiteContent::create([
            'key' => 'home.hero.button_text',
            'value' => 'Plan My Journey',
            'published_value' => 'Plan My Journey',
            'group' => 'home',
            'type' => 'text',
        ]);
        SiteContent::create([
            'key' => 'home.hero.button_link',
            'value' => '/booking/checkout',
            'published_value' => '/booking/checkout',
            'group' => 'home',
            'type' => 'url',
        ]);

        $response = $this->get(route('home'));
        $response->assertOk()
            ->assertSee('Plan My Journey')
            ->assertSee('href="' . route('calculator.index') . '"', false);
    }

    public function test_empty_checkout_renders_helpful_empty_state_instead_of_redirecting_home(): void
    {
        $response = $this->get(route('booking.checkout'));
        $response->assertOk()
            ->assertSee('Your booking cart is empty')
            ->assertSee('Explore Packages')
            ->assertSee('Plan Trip Budget');
    }

    public function test_add_to_cart_returns_cart_count(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'ux-admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $pkg = Package::create([
            'name' => 'Langtang Valley Trek',
            'short_description' => 'Scenic valley trek.',
            'full_description' => 'Full description.',
            'destination' => 'Langtang',
            'duration_days' => 7,
            'duration_nights' => 6,
            'price' => 650,
            'featured_image' => 'media/everest.jpg',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $this->postJson(route('booking.add-to-cart'), [
            'type' => 'package',
            'id' => $pkg->id,
        ])->assertOk()
            ->assertJson([
                'success' => true,
                'cart_count' => 1,
            ]);
    }

    public function test_redesigned_login_and_portal_register_pages_render_cleanly(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('Your gateway to')
            ->assertSee('the Himalayas.')
            ->assertSee('showPassword')
            ->assertSee('Create an account')
            ->assertSee('Back to website');

        $this->get(route('portal.register'))
            ->assertOk()
            ->assertSee('Create account')
            ->assertSee('Your gateway to');
    }

    public function test_media_picker_modal_uses_bounded_dimensions_and_close_controls(): void
    {
        $admin = User::create([
            'name' => 'Picker Admin',
            'email' => 'picker-admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get(route('admin.blog.create'))
            ->assertOk()
            ->assertSee('max-w-4xl', false)
            ->assertSee('max-h-[82vh]', false)
            ->assertSee('closePicker()', false)
            ->assertSee('Close gallery picker', false);
    }
}
