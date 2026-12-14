@extends('admin.layout')

@section('title', 'Website management')
@section('description', 'Update your storefront identity, homepage content, and imagery.')

@section('page_actions')
    @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SUPERADMIN], true))
        <a class="admin-button admin-button-light" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View website</a>
    @endif
@endsection

@section('content')
    <section class="website-preview-card">
        <div class="website-preview-copy">
            <span class="website-preview-kicker"><i class="bi bi-globe2" aria-hidden="true"></i> Public storefront</span>
            <h2>{{ $settings->store_name }}</h2>
            <p>{{ $settings->tagline }}</p>
            @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SUPERADMIN], true))
                <a class="admin-button admin-button-light" href="{{ route('home') }}">Open public website <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            @endif
        </div>
        <div class="website-preview-mark" aria-hidden="true"><img src="{{ $settings->logoUrl() }}" alt=""></div>
    </section>

    <section class="website-settings-grid" aria-label="Website content settings">
        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading">
                <span class="setting-icon metric-spice"><i class="bi bi-shop" aria-hidden="true"></i></span>
                <span class="admin-status status-neutral">Store identity</span>
            </div>
            <h3>Store identity</h3>
            <p>Set the name and tagline shown across the public storefront.</p>
            <form class="website-setting-form" method="post" action="{{ route('admin.website.settings') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="section" value="identity">
                <label class="admin-user-field">
                    <span>Store name</span>
                    <input name="store_name" type="text" value="{{ old('store_name', $settings->store_name) }}" maxlength="150" required>
                    @if ($errors->getBag('siteSettings')->has('store_name'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('store_name') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Store tagline</span>
                    <input name="tagline" type="text" value="{{ old('tagline', $settings->tagline) }}" maxlength="255" required>
                    @if ($errors->getBag('siteSettings')->has('tagline'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('tagline') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Store mobile number (with country code)</span>
                    <input name="store_mobile" type="tel" value="{{ old('store_mobile', $settings->store_mobile) }}" maxlength="16" autocomplete="tel" placeholder="+919876543210">
                    @if ($errors->getBag('siteSettings')->has('store_mobile'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('store_mobile') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Store address</span>
                    <textarea name="store_address" rows="3" maxlength="1000">{{ old('store_address', $settings->store_address) }}</textarea>
                    @if ($errors->getBag('siteSettings')->has('store_address'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('store_address') }}</small>
                    @endif
                </label>
                <div class="website-settings-actions">
                    <button class="admin-button" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save website settings</button>
                </div>
            </form>
        </article>

        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading">
                <span class="setting-icon metric-gold"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
                <span class="admin-status status-live">Storefront banner</span>
            </div>
            <h3>Announcement banner</h3>
            <p>This short message appears at the top of the public pages.</p>
            <form class="website-setting-form" method="post" action="{{ route('admin.website.settings') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="section" value="announcement">
                <label class="admin-user-field">
                    <span>Announcement message</span>
                    <input name="announcement" type="text" value="{{ old('announcement', $settings->announcement) }}" maxlength="255" required>
                    @if ($errors->getBag('siteSettings')->has('announcement'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('announcement') }}</small>
                    @endif
                </label>
                <div class="website-settings-actions">
                    <button class="admin-button" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save website settings</button>
                </div>
            </form>
        </article>

        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading">
                <span class="setting-icon metric-green"><i class="bi bi-layout-text-window" aria-hidden="true"></i></span>
                <span class="admin-status status-live">Homepage</span>
            </div>
            <h3>Homepage hero</h3>
            <p>Update the opening message and background image visitors see first.</p>
            <form class="website-setting-form" method="post" action="{{ route('admin.website.settings') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="section" value="hero">
                <label class="admin-user-field">
                    <span>Eyebrow text</span>
                    <input name="hero_eyebrow" type="text" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}" maxlength="120" required>
                    @if ($errors->getBag('siteSettings')->has('hero_eyebrow'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('hero_eyebrow') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Heading</span>
                    <input name="hero_title" type="text" value="{{ old('hero_title', $settings->hero_title) }}" maxlength="120" required>
                    @if ($errors->getBag('siteSettings')->has('hero_title'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('hero_title') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Highlighted heading</span>
                    <input name="hero_highlight" type="text" value="{{ old('hero_highlight', $settings->hero_highlight) }}" maxlength="120" required>
                    @if ($errors->getBag('siteSettings')->has('hero_highlight'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('hero_highlight') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Description</span>
                    <textarea name="hero_description" rows="3" maxlength="2000" required>{{ old('hero_description', $settings->hero_description) }}</textarea>
                    @if ($errors->getBag('siteSettings')->has('hero_description'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('hero_description') }}</small>
                    @endif
                </label>
                <label class="admin-user-field">
                    <span>Hero background image (optional replacement)</span>
                    <input name="hero_image" type="file" accept=".jpg,.jpeg,.png,.webp">
                    <small class="admin-product-help">JPG, PNG, or WebP; maximum 5 MB.</small>
                    @if ($errors->getBag('siteSettings')->has('hero_image'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('hero_image') }}</small>
                    @endif
                </label>
                <img class="website-hero-image-preview" src="{{ $settings->heroImageUrl() }}" alt="Current homepage hero background">
                <label class="website-image-remove">
                    <input name="remove_hero_image" type="checkbox" value="1" @checked(old('remove_hero_image'))>
                    <span>Use the default hero image</span>
                </label>
                <div class="website-settings-actions">
                    <button class="admin-button" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save website settings</button>
                </div>
            </form>
        </article>

        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading">
                <span class="setting-icon metric-ink"><i class="bi bi-images" aria-hidden="true"></i></span>
                <span class="admin-status status-neutral">Store assets</span>
            </div>
            <h3>Brand and product imagery</h3>
            <p>Replace the storefront logo here. Product pack images are managed with each product.</p>
            <form class="website-setting-form" method="post" action="{{ route('admin.website.settings') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="section" value="imagery">
                <div class="website-asset-row">
                    <img class="website-logo-preview" src="{{ $settings->logoUrl() }}" alt="Current store logo">
                    <span><strong>Store logo</strong><small>Shown in the header, story section, and footer.</small></span>
                </div>
                <label class="admin-user-field">
                    <span>Replace store logo (optional)</span>
                    <input name="logo" type="file" accept=".jpg,.jpeg,.png,.webp">
                    <small class="admin-product-help">JPG, PNG, or WebP; maximum 5 MB.</small>
                    @if ($errors->getBag('siteSettings')->has('logo'))
                        <small class="admin-field-error">{{ $errors->getBag('siteSettings')->first('logo') }}</small>
                    @endif
                </label>
                <label class="website-image-remove">
                    <input name="remove_logo" type="checkbox" value="1" @checked(old('remove_logo'))>
                    <span>Use the default store logo</span>
                </label>
                <div class="website-settings-actions">
                    <button class="admin-button" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save website settings</button>
                </div>
            </form>
        </article>
    </section>

    <section class="admin-panel website-social-panel" aria-labelledby="website-social-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="website-social-heading">Social media links</h2>
                <p>Add the profile links for the public footer. The email address also appears in the footer contact section.</p>
            </div>
        </div>

        <form class="website-social-form" method="post" action="{{ route('admin.website.social-links') }}">
            @csrf
            @method('PUT')

            <div class="website-social-grid">
                @foreach ($socialPlatforms as $provider => $platform)
                    @php($socialLink = $socialLinks->get($provider))
                    <label class="admin-user-field">
                        <span>{{ $platform['label'] }}</span>
                        <input
                            type="{{ $platform['input_type'] }}"
                            name="links[{{ $provider }}]"
                            value="{{ old('links.'.$provider, $socialLink?->url ?? '') }}"
                            placeholder="{{ $platform['placeholder'] }}"
                            maxlength="{{ $platform['input_type'] === 'email' ? 254 : 2048 }}"
                            autocomplete="{{ $platform['input_type'] === 'email' ? 'email' : 'url' }}">
                        @if ($errors->has('links.'.$provider))
                            <small class="admin-field-error">{{ $errors->first('links.'.$provider) }}</small>
                        @endif
                    </label>
                @endforeach
            </div>

            <button class="admin-button" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save social links</button>
        </form>
    </section>

    @if ($isSuperadmin)
        <section class="admin-panel website-social-panel" aria-labelledby="cashfree-settings-heading">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="cashfree-settings-heading">Cashfree payments</h2>
                    <p>Configure the API credentials used to create and verify customer payments. Credentials are encrypted at rest and are never shown after saving.</p>
                </div>
                @if ($cashfreeSettings?->is_enabled && $cashfreeSettings->hasCredentials())
                    <span class="admin-status status-live">Enabled</span>
                @else
                    <span class="admin-status status-neutral">Disabled</span>
                @endif
            </div>

            <form class="website-social-form" method="post" action="{{ route('admin.website.cashfree') }}">
                @csrf
                @method('PUT')
                <div class="website-social-grid">
                    <label class="admin-user-field">
                        <span>Environment</span>
                        <select name="environment" required>
                            <option value="sandbox" @selected(old('environment', $cashfreeSettings?->environment ?? 'sandbox') === 'sandbox')>Sandbox / test</option>
                            <option value="production" @selected(old('environment', $cashfreeSettings?->environment ?? 'sandbox') === 'production')>Production / live</option>
                        </select>
                        @if ($errors->getBag('cashfreeSettings')->has('environment'))
                            <small class="admin-field-error">{{ $errors->getBag('cashfreeSettings')->first('environment') }}</small>
                        @endif
                    </label>
                    <label class="admin-user-field">
                        <span>Cashfree App ID</span>
                        <input name="app_id" type="text" maxlength="255" autocomplete="off" placeholder="{{ $cashfreeSettings?->hasCredentials() ? 'Saved — leave blank to keep current App ID' : 'Enter your Cashfree App ID' }}">
                        @if ($errors->getBag('cashfreeSettings')->has('app_id'))
                            <small class="admin-field-error">{{ $errors->getBag('cashfreeSettings')->first('app_id') }}</small>
                        @endif
                    </label>
                    <label class="admin-user-field">
                        <span>Cashfree Secret Key</span>
                        <input name="secret_key" type="password" maxlength="4000" autocomplete="new-password" placeholder="{{ $cashfreeSettings?->hasCredentials() ? 'Saved — leave blank to keep current key' : 'Enter your Cashfree Secret Key' }}">
                        @if ($errors->getBag('cashfreeSettings')->has('secret_key'))
                            <small class="admin-field-error">{{ $errors->getBag('cashfreeSettings')->first('secret_key') }}</small>
                        @endif
                    </label>
                </div>
                <label class="website-image-remove">
                    <input name="is_enabled" type="checkbox" value="1" @checked(old('is_enabled', $cashfreeSettings?->is_enabled ?? false))>
                    <span>Enable Cashfree checkout</span>
                </label>
                <label class="website-image-remove">
                    <input name="clear_credentials" type="checkbox" value="1">
                    <span>Remove saved credentials</span>
                </label>
                @if ($errors->getBag('cashfreeSettings')->any())
                    <div class="admin-field-error" role="alert">{{ $errors->getBag('cashfreeSettings')->first() }}</div>
                @endif
                <button class="admin-button" type="submit"><i class="bi bi-shield-lock" aria-hidden="true"></i> Save Cashfree settings</button>
            </form>
        </section>
    @endif
@endsection
