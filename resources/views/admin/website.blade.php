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
            <p>The homepage and product catalog are available. These settings are shown as a preview and are not editable yet.</p>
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
@endsection
