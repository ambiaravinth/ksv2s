<?php

namespace Tests\Feature;

use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteSocialLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_social_links_and_public_footers_only_show_configured_links(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $links = array_fill_keys(array_keys(SocialLink::PLATFORMS), '');
        $links['instagram'] = 'https://www.instagram.com/kavins';
        $links['email'] = 'hello@example.com';
        $links['tiktok'] = 'https://www.tiktok.com/@kavins';

        $this->actingAs($admin)
            ->get(route('admin.website'))
            ->assertOk()
            ->assertSee('Social media links')
            ->assertSee('Instagram profile URL')
            ->assertSee('Threads profile URL');

        $this->actingAs($admin)
            ->put(route('admin.website.social-links'), ['links' => $links])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('social_links', [
            'platform' => 'instagram',
            'url' => 'https://www.instagram.com/kavins',
        ]);
        $this->assertDatabaseHas('social_links', [
            'platform' => 'facebook',
            'url' => null,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="https://www.instagram.com/kavins"', false)
            ->assertSee('aria-label="Instagram"', false)
            ->assertSee('href="mailto:hello@example.com"', false)
            ->assertSee('Contact')
            ->assertSee('<small>Email</small>', false)
            ->assertSee('<strong>hello@example.com</strong>', false)
            ->assertSee('bi-tiktok')
            ->assertDontSee('bi-facebook')
            ->assertDontSee('bi-threads');

        $this->get(route('products'))
            ->assertOk()
            ->assertSee('href="https://www.instagram.com/kavins"', false)
            ->assertSee('href="mailto:hello@example.com"', false);

        $links['instagram'] = '';
        $this->actingAs($admin)
            ->put(route('admin.website.social-links'), ['links' => $links])
            ->assertRedirect(route('admin.website'));

        $this->get(route('home'))
            ->assertDontSee('bi-instagram')
            ->assertSee('bi-envelope-fill');
    }

    public function test_social_links_require_website_management_permission(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);
        $links = array_fill_keys(array_keys(SocialLink::PLATFORMS), '');

        $this->actingAs($user)
            ->get(route('admin.website'))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('admin.website.social-links'), ['links' => $links])
            ->assertForbidden();
    }

    public function test_social_urls_reject_unsafe_protocols(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $links = array_fill_keys(array_keys(SocialLink::PLATFORMS), '');
        $links['instagram'] = 'javascript:alert(1)';

        $this->actingAs($admin)
            ->from(route('admin.website'))
            ->put(route('admin.website.social-links'), ['links' => $links])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHasErrors('links.instagram');

        $this->assertDatabaseMissing('social_links', ['platform' => 'instagram']);
    }
}
