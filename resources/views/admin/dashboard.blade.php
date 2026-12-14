@extends('admin.layout')

@section('title', 'Dashboard')
@section('description', 'A quick overview of your store and administration workspace.')

@section('page_actions')
    @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SUPERADMIN], true))
        <a class="admin-button admin-button-light" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View website</a>
    @endif
@endsection

@section('content')
    <section class="admin-welcome">
        <div>
            <span class="admin-welcome-kicker"><i class="bi bi-stars" aria-hidden="true"></i> Your workspace</span>
            <h2>Welcome to your workspace</h2>
            <p>Use the management sections assigned to your role.</p>
        </div>
        <span class="admin-welcome-mark" aria-hidden="true"><i class="bi bi-shop-window"></i></span>
    </section>

    <section class="admin-metrics" aria-label="Store overview">
        @if (auth()->user()->hasPermission('products.manage'))
            <article class="admin-metric-card">
                <span class="admin-metric-icon metric-spice"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                <span class="admin-metric-label">Catalog products</span>
                <strong>{{ $productCount }}</strong>
                <small>Active products</small>
            </article>
        @endif
        @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_USERS_VIEW))
            <article class="admin-metric-card">
                <span class="admin-metric-icon metric-green"><i class="bi bi-people" aria-hidden="true"></i></span>
                <span class="admin-metric-label">User accounts</span>
                <strong>{{ $userCount }}</strong>
                <small>Normal user accounts</small>
            </article>
        @endif
        @if (auth()->user()->hasPermission('orders.manage'))
            <article class="admin-metric-card">
                <span class="admin-metric-icon metric-gold"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                <span class="admin-metric-label">Orders</span>
                <strong>{{ $orderCount }}</strong>
                <small>Customer orders</small>
            </article>
        @endif
        @if (auth()->user()->hasPermission('website.manage'))
            <article class="admin-metric-card">
                <span class="admin-metric-icon metric-ink"><i class="bi bi-window" aria-hidden="true"></i></span>
                <span class="admin-metric-label">Website settings</span>
                <strong class="metric-live">Available</strong>
                <small>Manage storefront content</small>
            </article>
        @endif
    </section>

    @if (auth()->user()->hasPermission('products.manage'))
        <section class="admin-panel catalog-overview">
            <div class="admin-panel-heading">
                <div><h2>Product catalog</h2><p>{{ $productCount }} active {{ $productCount === 1 ? 'product' : 'products' }} in the public catalog.</p></div>
                <a class="admin-text-link" href="{{ route('admin.products') }}">Manage products <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="dashboard-product-list">
                @forelse ($products as $product)
                    <div class="dashboard-product-item">
                        <span class="dashboard-product-image"><img src="{{ $product->imageUrl() }}" alt=""></span>
                        <span class="dashboard-product-name"><strong>{{ $product->name }} · {{ $product->color }}</strong><small>{{ $product->brand }} · {{ $product->pack_size }}</small></span>
                        <strong class="dashboard-product-price">₹{{ number_format((float) $product->price, 2) }}</strong>
                    </div>
                @empty
                    <p class="admin-dashboard-empty">No active products. Add a product to publish it in the catalog.</p>
                @endforelse
            </div>
        </section>
    @endif

    @if (auth()->user()->hasPermission('orders.manage'))
        <section class="admin-panel catalog-overview">
            <div class="admin-panel-heading">
                <div><h2>Recent orders</h2><p>Payment and fulfillment status for the latest customer orders.</p></div>
                <a class="admin-text-link" href="{{ route('admin.orders') }}">Manage orders <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="dashboard-product-list">
                @forelse ($recentOrders as $order)
                    <div class="dashboard-product-item">
                        <span class="dashboard-product-name">
                            <strong>{{ $order->order_number }} · {{ $order->customer_name }}</strong>
                            <small>Payment: {{ str($order->payment_status)->title() }} · Fulfillment: {{ str($order->status)->replace('_', ' ')->title() }}</small>
                        </span>
                        <strong class="dashboard-product-price">₹{{ number_format((float) $order->total, 2) }}</strong>
                    </div>
                @empty
                    <p class="admin-dashboard-empty">No customer orders yet.</p>
                @endforelse
            </div>
        </section>
    @endif

    @php
        $hasQuickLinks = auth()->user()->hasPermission(\App\Models\User::PERMISSION_USERS_VIEW)
            || auth()->user()->hasPermission(\App\Models\User::PERMISSION_MANAGE_ROLES)
            || auth()->user()->hasPermission(\App\Models\User::PERMISSION_MANAGE_PERMISSIONS)
            || auth()->user()->role === \App\Models\User::ROLE_SUPERADMIN
            || auth()->user()->hasPermission('products.manage')
            || auth()->user()->hasPermission('orders.manage')
            || auth()->user()->hasPermission('stocks.manage')
            || auth()->user()->hasPermission('website.manage');
    @endphp

    @if ($hasQuickLinks)
        <section class="admin-panel quick-links-panel">
            <div class="admin-panel-heading">
                <div><h2>Quick links</h2><p>Jump to an available management area.</p></div>
            </div>
            <div class="admin-quick-links">
                @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_USERS_VIEW))
                    <a href="{{ route('admin.users') }}"><span class="quick-link-icon metric-green"><i class="bi bi-people" aria-hidden="true"></i></span><span><strong>Users management</strong><small>Manage user accounts</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_MANAGE_ROLES))
                    <a href="{{ route('admin.roles') }}"><span class="quick-link-icon metric-ink"><i class="bi bi-diagram-3" aria-hidden="true"></i></span><span><strong>Roles</strong><small>Manage role access</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_MANAGE_PERMISSIONS))
                    <a href="{{ route('admin.permissions') }}"><span class="quick-link-icon metric-ink"><i class="bi bi-key" aria-hidden="true"></i></span><span><strong>Permissions</strong><small>Manage workspace permissions</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->role === \App\Models\User::ROLE_SUPERADMIN)
                    <a href="{{ route('admin.logs') }}"><span class="quick-link-icon metric-ink"><i class="bi bi-journal-text" aria-hidden="true"></i></span><span><strong>Logs</strong><small>Review admin activity</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->hasPermission('products.manage'))
                    <a href="{{ route('admin.products') }}"><span class="quick-link-icon metric-spice"><i class="bi bi-box-seam" aria-hidden="true"></i></span><span><strong>Products management</strong><small>Manage the product catalog</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->hasPermission('orders.manage'))
                    <a href="{{ route('admin.orders') }}"><span class="quick-link-icon metric-gold"><i class="bi bi-receipt" aria-hidden="true"></i></span><span><strong>Orders</strong><small>Review and update orders</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->hasPermission('stocks.manage'))
                    <a href="{{ route('admin.stocks') }}"><span class="quick-link-icon metric-green"><i class="bi bi-boxes" aria-hidden="true"></i></span><span><strong>Stocks</strong><small>Manage stock</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
                @if (auth()->user()->hasPermission('website.manage'))
                    <a href="{{ route('admin.website') }}"><span class="quick-link-icon metric-gold"><i class="bi bi-window" aria-hidden="true"></i></span><span><strong>Website management</strong><small>Manage storefront content</small></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                @endif
            </div>
        </section>
    @endif
@endsection
