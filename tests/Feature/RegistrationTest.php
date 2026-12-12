<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_with_a_hashed_password(): void
    {
        Notification::fake();

        $response = $this->post(route('register.submit'), [
            'email' => 'cook@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => User::ROLE_SUPERADMIN,
        ]);

        $response->assertRedirect(route('home', ['auth' => 'login']));
        $this->assertDatabaseHas('users', [
            'email' => 'cook@example.com',
            'name' => 'cook',
            'role' => User::ROLE_NORMAL,
            'email_verified_at' => null,
        ]);

        $user = User::where('email', 'cook@example.com')->firstOrFail();
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        Notification::assertSentTo($user, VerifyEmail::class);

        $verificationMail = (new VerifyEmail())->toMail($user);
        $this->assertTrue(URL::hasValidSignature(Request::create($verificationMail->actionUrl)));
    }

    public function test_signed_verification_link_marks_the_users_email_as_verified(): void
    {
        $user = User::factory()->unverified()->create();
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->get($verificationUrl);

        $response->assertRedirect(route('home', ['auth' => 'login']));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_signed_verification_link_rejects_a_hash_for_another_email(): void
    {
        $user = User::factory()->unverified()->create();
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('someone-else@example.com')]
        );

        $this->get($verificationUrl)->assertForbidden();
        $this->assertNull($user->fresh()->email_verified_at);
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
