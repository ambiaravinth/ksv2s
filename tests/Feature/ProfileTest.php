<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_active_user_roles_can_open_their_profile(): void
    {
        foreach ([User::ROLE_NORMAL, User::ROLE_ADMIN, User::ROLE_SUPERADMIN] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee('My profile')
                ->assertSee('value="+91"', false)
                ->assertSee('Use my current location')
                ->assertSee(route('profile.update'));

            if ($role === User::ROLE_NORMAL) {
                $response->assertDontSee($user->roleLabel());
                $response->assertSee('href="'.route('home').'"', false)
                    ->assertSee('Back to the website');
            } else {
                $response->assertSee($user->roleLabel());
                $response->assertSee('href="'.route('admin.dashboard').'"', false)
                    ->assertSee('Back to admin workspace');
            }

            $this->get(route('home'))
                ->assertSee('href="'.route('profile.edit').'"', false)
                ->assertSee('Profile');

            if ($role !== User::ROLE_NORMAL) {
                $this->get(route('admin.dashboard'))
                    ->assertOk()
                    ->assertSee('href="'.route('profile.edit').'"', false);
            }
        }
    }

    public function test_user_can_update_profile_details_and_clear_optional_fields(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_NORMAL,
            'email' => 'profile@example.com',
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Priya Example',
                'gender' => 'female',
                'mobile' => '+91 98765-43210',
                'alternate_mobile' => '+44 (20) 1234 5678',
                'address' => '12 Example Street',
                'landmark' => 'Near the market',
                'pincode' => '600001',
                'latitude' => '13.0827',
                'longitude' => '80.2707',
                'role' => User::ROLE_SUPERADMIN,
                'email' => 'changed@example.com',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status', 'Your profile has been updated.');

        $user->refresh();
        $this->assertSame('Priya Example', $user->name);
        $this->assertSame('female', $user->gender);
        $this->assertSame('+919876543210', $user->mobile);
        $this->assertSame('+442012345678', $user->alternate_mobile);
        $this->assertSame('12 Example Street', $user->address);
        $this->assertSame('Near the market', $user->landmark);
        $this->assertSame('600001', $user->pincode);
        $this->assertEquals(13.0827, (float) $user->latitude);
        $this->assertEquals(80.2707, (float) $user->longitude);
        $this->assertSame(User::ROLE_NORMAL, $user->role);
        $this->assertSame('profile@example.com', $user->email);

        $this->put(route('profile.update'), [
            'name' => 'Priya Example',
            'mobile' => '+919876543210',
            'gender' => '',
            'alternate_mobile' => '',
            'address' => '',
            'landmark' => '',
            'pincode' => '',
            'latitude' => '',
            'longitude' => '',
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertNull($user->gender);
        $this->assertNull($user->alternate_mobile);
        $this->assertNull($user->address);
        $this->assertNull($user->landmark);
        $this->assertNull($user->pincode);
        $this->assertNull($user->latitude);
        $this->assertNull($user->longitude);
    }

    public function test_invalid_mobile_and_incomplete_location_are_rejected(): void
    {
        $user = User::factory()->create([
            'mobile' => '+919876543210',
        ]);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => 'Profile User',
                'mobile' => '9876543210',
                'latitude' => '13.0827',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors(['mobile', 'longitude']);

        $this->assertSame('+919876543210', $user->fresh()->mobile);
    }

    public function test_inactive_users_cannot_access_the_profile(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertForbidden();
    }
}
