@extends('admin.layout')

@section('title', 'Website management')
@section('description', 'Review the public website identity and content areas.')

@section('page_actions')
    <a class="admin-button admin-button-light" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View website</a>
@endsection

@section('content')
    <section class="website-preview-card">
        <div class="website-preview-copy">
            <span class="website-preview-kicker"><i class="bi bi-globe2" aria-hidden="true"></i> Public storefront</span>
            <h2>Your website is ready to welcome visitors.</h2>
            <p>The homepage and product catalog are available. Manage the social links shown in the public footer below.</p>
            <a class="admin-button admin-button-light" href="{{ route('home') }}">Open public website <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
        <div class="website-preview-mark" aria-hidden="true"><img src="{{ asset('styles/images/logo-tr.png') }}" alt=""></div>
    </section>

    <section class="website-settings-grid" aria-label="Website content settings">
        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading"><span class="setting-icon metric-spice"><i class="bi bi-shop" aria-hidden="true"></i></span><span class="admin-status status-neutral">Store identity</span></div>
            <h3>Kavin's V2 Samayal</h3>
            <p>Traditional flavours, homemade with love.</p>
            <div class="website-setting-detail"><span>Brand name</span><strong>Kavin's V2 Samayal</strong></div>
            <div class="website-setting-detail"><span>Store tagline</span><strong>Traditional flavours, homemade with love.</strong></div>
            <button class="admin-inline-action" type="button" disabled><i class="bi bi-pencil" aria-hidden="true"></i> Editing not connected</button>
        </article>

        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading"><span class="setting-icon metric-gold"><i class="bi bi-megaphone" aria-hidden="true"></i></span><span class="admin-status status-live">Visible</span></div>
            <h3>Announcement banner</h3>
            <p>A short message displayed at the top of the storefront.</p>
            <div class="website-setting-preview">A taste of tradition, made with love</div>
            <button class="admin-inline-action" type="button" disabled><i class="bi bi-pencil" aria-hidden="true"></i> Editing not connected</button>
        </article>

        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading"><span class="setting-icon metric-green"><i class="bi bi-layout-text-window" aria-hidden="true"></i></span><span class="admin-status status-live">Published</span></div>
            <h3>Homepage hero</h3>
            <p>The opening message visitors see when they arrive.</p>
            <div class="website-setting-preview website-hero-preview"><strong>A little spice.</strong><em>A lot of tradition.</em></div>
            <button class="admin-inline-action" type="button" disabled><i class="bi bi-pencil" aria-hidden="true"></i> Editing not connected</button>
        </article>

        <article class="admin-panel website-setting-card">
            <div class="website-setting-heading"><span class="setting-icon metric-ink"><i class="bi bi-images" aria-hidden="true"></i></span><span class="admin-status status-neutral">Store assets</span></div>
            <h3>Brand and product imagery</h3>
            <p>Logo and product pack images currently used across the storefront.</p>
            <div class="website-asset-row">
                <img class="website-logo-preview" src="{{ asset('styles/images/logo-tr.png') }}" alt="Store logo">
                <span><strong>Store logo</strong><small>Product pack images: 5 variants</small></span>
            </div>
            <button class="admin-inline-action" type="button" disabled><i class="bi bi-pencil" aria-hidden="true"></i> Editing not connected</button>
        </article>
    </section>

    <section class="admin-panel website-social-panel" aria-labelledby="website-social-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="website-social-heading">Social media links</h2>
                <p>Add the profile and contact links to show in the public footer. Leave a field empty to hide its icon.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="admin-data-notice admin-data-notice-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->has('links'))
            <div class="admin-data-notice admin-data-notice-error" role="alert">{{ $errors->first('links') }}</div>
        @endif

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
@endsection
