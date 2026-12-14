<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_storefront_content_and_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $page = $this->actingAs($admin)
            ->get(route('admin.website'))
            ->assertOk();
        $page
            ->assertSee('Store identity')
            ->assertSee('Announcement banner')
            ->assertSee('Homepage hero')
            ->assertSee('Brand and product imagery')
            ->assertSee('View website')
            ->assertSee('View public website')
            ->assertSee('Open public website');
        $this->assertSame(4, substr_count($page->getContent(), 'Save website settings'));

        $this->actingAs($admin)
            ->put(route('admin.website.settings'), [
                'section' => 'identity',
                'store_name' => 'Spice Garden',
                'tagline' => 'Fresh flavours for every home.',
                'store_mobile' => '+919876543210',
                'store_address' => '12 Market Road, Chennai',
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHas('siteSettingsStatus');

        $this->actingAs($admin)
            ->put(route('admin.website.settings'), [
                'section' => 'announcement',
                'announcement' => 'New season, new flavours!',
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHas('siteSettingsStatus');

        $this->actingAs($admin)
            ->put(route('admin.website.settings'), [
                'section' => 'hero',
                'hero_eyebrow' => 'Prepared with care',
                'hero_title' => 'Taste the difference.',
                'hero_highlight' => 'Made for sharing.',
                'hero_description' => 'Discover small-batch favourites from our kitchen.',
                'hero_image' => UploadedFile::fake()->image('hero-background.png'),
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHas('siteSettingsStatus');

        $this->actingAs($admin)
            ->put(route('admin.website.settings'), [
                'section' => 'imagery',
                'logo' => UploadedFile::fake()->image('store-logo.png'),
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHas('siteSettingsStatus');

        $settings = SiteSetting::query()->firstOrFail();
        $this->assertSame('Spice Garden', $settings->store_name);
        $this->assertSame('+919876543210', $settings->store_mobile);
        $this->assertSame('12 Market Road, Chennai', $settings->store_address);
        $this->assertSame('New season, new flavours!', $settings->announcement);
        $this->assertSame('Taste the difference.', $settings->hero_title);
        Storage::disk('public')->assertExists($settings->logo_path);
        Storage::disk('public')->assertExists($settings->hero_image_path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Spice Garden')
            ->assertSee('New season, new flavours!')
            ->assertSee('Prepared with care')
            ->assertSee('Taste the difference.')
            ->assertSee('Made for sharing.')
            ->assertSee('Discover small-batch favourites from our kitchen.')
            ->assertSee($settings->logoUrl(), false)
            ->assertSee($settings->heroImageUrl(), false)
            ->assertSee('Contact')
            ->assertSee('href="tel:+919876543210"', false)
            ->assertSee('12 Market Road, Chennai');

        $this->get(route('products'))
            ->assertOk()
            ->assertSee('Spice Garden')
            ->assertSee('New season, new flavours!')
            ->assertSee($settings->logoUrl(), false)
            ->assertSee('href="tel:+919876543210"', false)
            ->assertSee('12 Market Road, Chennai');

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Spice Garden')
            ->assertSee('New season, new flavours!')
            ->assertSee($settings->logoUrl(), false);

        $this->get(route('admin.website'))
            ->assertDontSee('Manage product images')
            ->assertSee('Spice Garden');

        $logoPath = $settings->logo_path;
        $heroImagePath = $settings->hero_image_path;
        $this->put(route('admin.website.settings'), [
            'section' => 'hero',
            'hero_eyebrow' => $settings->hero_eyebrow,
            'hero_title' => $settings->hero_title,
            'hero_highlight' => $settings->hero_highlight,
            'hero_description' => $settings->hero_description,
            'remove_hero_image' => '1',
        ])->assertRedirect(route('admin.website'));

        $this->put(route('admin.website.settings'), [
            'section' => 'imagery',
            'remove_logo' => '1',
        ])->assertRedirect(route('admin.website'));

        $settings->refresh();
        $this->assertNull($settings->logo_path);
        $this->assertNull($settings->hero_image_path);
        Storage::disk('public')->assertMissing($logoPath);
        Storage::disk('public')->assertMissing($heroImagePath);
    }

    public function test_website_settings_require_permission_and_validate_content(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($user)
            ->put(route('admin.website.settings'), [])
            ->assertForbidden();

        $this->actingAs($admin)
            ->from(route('admin.website'))
            ->put(route('admin.website.settings'), [
                'section' => 'identity',
                'store_name' => '',
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHasErrors(['store_name'], null, 'siteSettings');

        $this->actingAs($admin)
            ->from(route('admin.website'))
            ->put(route('admin.website.settings'), [
                'section' => 'identity',
                'store_name' => 'Spice Garden',
                'tagline' => 'Fresh flavours.',
                'store_mobile' => '12345',
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHasErrors(['store_mobile'], null, 'siteSettings');

        $this->assertSame(
            "Kavin's V2 Samayal",
            SiteSetting::query()->firstOrFail()->store_name
        );
    }

    public function test_custom_website_manager_does_not_see_public_website_links(): void
    {
        $roleManager = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($roleManager)
            ->post(route('admin.roles.store'), ['name' => 'Website Editor'])
            ->assertRedirect(route('admin.roles'));

        $role = Role::query()->where('key', 'website-editor')->firstOrFail();
        $websitePermission = Permission::query()->where('key', 'website.manage')->firstOrFail();
        $this->put(route('admin.roles.update-permissions', $role), [
            'permissions' => [$websitePermission->id],
        ])->assertRedirect(route('admin.roles'));

        $editor = User::factory()->create(['role' => $role->key]);
        $this->actingAs($editor)
            ->get(route('admin.website'))
            ->assertOk()
            ->assertDontSee('View website')
            ->assertDontSee('View public website')
            ->assertDontSee('Open public website');
    }

    public function test_status_and_validation_messages_render_as_auto_dismissing_toasts(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->withSession(['siteSettingsStatus' => 'Website settings updated.'])
            ->from(route('admin.website'))
            ->put(route('admin.website.settings'), [
                'section' => 'identity',
                'store_name' => '',
                'tagline' => 'A test tagline.',
            ])
            ->assertRedirect(route('admin.website'));

        $this->get(route('admin.website'))
            ->assertOk()
            ->assertSee('styles/toast.css')
            ->assertSee('popover="manual"', false)
            ->assertSee('Website settings updated.')
            ->assertSee('The store name field is required.')
            ->assertSee('window.setTimeout(() => dismissToast(toast), 3000)', false)
            ->assertDontSee('admin-data-notice-success')
            ->assertDontSee('admin-data-notice-error');
    }
}
