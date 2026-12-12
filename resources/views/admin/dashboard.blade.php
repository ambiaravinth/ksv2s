@extends('admin.layout')

@section('title', 'Dashboard')
@section('description', 'A quick overview of your store and administration workspace.')

@section('page_actions')
    <a class="admin-button admin-button-light" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View website</a>
@endsection

@section('content')
    <section class="admin-welcome">
        <div>
            <span class="admin-welcome-kicker"><i class="bi bi-stars" aria-hidden="true"></i> Your store at a glance</span>
            <h2>Welcome to your workspace</h2>
            <p>Manage your product catalog and get ready to bring your online store to life.</p>
        </div>
        <span class="admin-welcome-mark" aria-hidden="true"><i class="bi bi-shop-window"></i></span>
    </section>

    <section class="admin-metrics" aria-label="Store overview">
        <article class="admin-metric-card">
            <span class="admin-metric-icon metric-spice"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
            <span class="admin-metric-label">Catalog packs</span>
            <strong>5</strong>
            <small>Honeycomb chips pack colors</small>
        </article>
        <article class="admin-metric-card">
            <span class="admin-metric-icon metric-green"><i class="bi bi-people" aria-hidden="true"></i></span>
            <span class="admin-metric-label">User accounts</span>
            <strong class="metric-unavailable">Not connected</strong>
            <small>User management is a preview</small>
        </article>
        <article class="admin-metric-card">
            <span class="admin-metric-icon metric-gold"><i class="bi bi-receipt" aria-hidden="true"></i></span>
            <span class="admin-metric-label">Orders</span>
            <strong class="metric-unavailable">Not connected</strong>
            <small>Order processing is not configured</small>
        </article>
        <article class="admin-metric-card">
            <span class="admin-metric-icon metric-ink"><i class="bi bi-window" aria-hidden="true"></i></span>
            <span class="admin-metric-label">Public website</span>
            <strong class="metric-live">Available</strong>
            <small>Homepage and product catalog</small>
        </article>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel catalog-overview">
            <div class="admin-panel-heading">
                <div><h2>Product catalog</h2><p>Five colorful packs, one honeycomb favorite.</p></div>
                <a class="admin-text-link" href="{{ route('admin.products') }}">Manage products <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="dashboard-product-list">
                @foreach ([
                    ['image' => 'p1.png', 'name' => 'Dark pack', 'color' => 'dark'],
                    ['image' => 'p2.png', 'name' => 'Red pack', 'color' => 'red'],
                    ['image' => 'p3.png', 'name' => 'Blue pack', 'color' => 'blue'],
                    ['image' => 'p4.png', 'name' => 'Green pack', 'color' => 'green'],
                    ['image' => 'p5.png', 'name' => 'Golden pack', 'color' => 'golden'],
                ] as $pack)
                    <div class="dashboard-product-item">
                        <span class="dashboard-product-image"><img src="{{ asset('styles/images/product/' . $pack['image']) }}" alt=""></span>
                        <span class="dashboard-product-name"><strong>{{ $pack['name'] }}</strong><small>Honeycomb flavor chips · 35 g</small></span>
                        <strong class="dashboard-product-price">₹5.00</strong>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="admin-panel quick-links-panel">
            <div class="admin-panel-heading">
                <div><h2>Quick links</h2><p>Jump to a management area.</p></div>
            </div>
            <div class="admin-quick-links">
                <a href="{{ route('admin.users') }}"><span class="quick-link-icon metric-green"><i class="bi bi-people" aria-hidden="true"></i></span><span><strong>Users management</strong><small>Account area preview</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                <a href="{{ route('admin.products') }}"><span class="quick-link-icon metric-spice"><i class="bi bi-box-seam" aria-hidden="true"></i></span><span><strong>Products management</strong><small>View all five pack colors</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                <a href="{{ route('admin.orders') }}"><span class="quick-link-icon metric-gold"><i class="bi bi-receipt" aria-hidden="true"></i></span><span><strong>Orders &amp; leads</strong><small>Review sample requests</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                <a href="{{ route('admin.stocks') }}"><span class="quick-link-icon metric-green"><i class="bi bi-boxes" aria-hidden="true"></i></span><span><strong>Stocks</strong><small>Example raw materials</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                <a href="{{ route('admin.website') }}"><span class="quick-link-icon metric-gold"><i class="bi bi-window" aria-hidden="true"></i></span><span><strong>Website management</strong><small>Content and appearance</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            </div>
            <div class="admin-setup-note"><i class="bi bi-lightbulb" aria-hidden="true"></i><span>Connect authentication and store data to enable live management.</span></div>
        </section>
    </div>
@endsection
