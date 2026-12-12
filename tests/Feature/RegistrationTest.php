<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_with_a_hashed_password(): void
    {
        $response = $this->post(route('register.submit'), [
            'email' => 'cook@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertRedirect(route('home', ['auth' => 'login']));
        $this->assertDatabaseHas('users', [
            'email' => 'cook@example.com',
            'name' => 'cook',
        ]);

        $user = User::where('email', 'cook@example.com')->firstOrFail();
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));
    }

    public function test_registration_rejects_a_mismatched_confirmation(): void
    {
        $response = $this->from(route('home', ['auth' => 'register']))
            ->post(route('register.submit'), [
                'email' => 'cook@example.com',
                'password' => 'secret-password',
                'password_confirmation' => 'different-password',
            ]);

        $response->assertRedirect(route('home', ['auth' => 'register']));
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_an_email_that_is_already_registered(): void
    {
        User::factory()->create(['email' => 'cook@example.com']);

        $response = $this->from(route('home', ['auth' => 'register']))
            ->post(route('register.submit'), [
                'email' => 'cook@example.com',
                'password' => 'secret-password',
                'password_confirmation' => 'secret-password',
            ]);

        $response->assertRedirect(route('home', ['auth' => 'register']));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }
}
