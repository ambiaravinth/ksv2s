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

    @if (auth()->user()->hasPermission('orders.manage'))
        <section class="admin-panel dashboard-order-overview">
            <div class="admin-panel-heading">
                <div><h2>Order status overview</h2><p>Fulfillment status across {{ $orderCount }} {{ $orderCount === 1 ? 'order' : 'orders' }}.</p></div>
                <a class="admin-text-link" href="{{ route('admin.orders') }}">Manage orders <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="dashboard-order-status-grid">
                @foreach ($orderStatusOverview as $status)
                    <article class="dashboard-order-status dashboard-order-status--{{ $status['key'] }}">
                        <div class="dashboard-order-status-heading">
                            <span>{{ $status['label'] }}</span>
                            <strong>{{ $status['count'] }}</strong>
                        </div>
                        <div class="dashboard-order-status-track" aria-hidden="true">
                            <span style="width: {{ number_format($status['percentage'], 1, '.', '') }}%"></span>
                        </div>
                        <small>{{ number_format($status['percentage'], 1) }}% of orders</small>
                    </article>
                @endforeach
            </div>

            <div class="dashboard-recent-orders">
                <div class="dashboard-stock-section-heading">
                    <strong>Recent orders</strong>
                    <a class="admin-text-link" href="{{ route('admin.orders') }}">View all <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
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
            </div>
        </section>
    @endif

    @if (auth()->user()->hasPermission('stocks.manage'))
        <section class="admin-panel dashboard-stock-overview">
            <div class="admin-panel-heading">
                <div><h2>Stock overview</h2><p>Material-by-material quantity readings and stock ranges.</p></div>
                <a class="admin-text-link" href="{{ route('admin.stocks') }}">Manage stocks <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="dashboard-stock-metrics">
                <article class="dashboard-stock-metric">
                    <span class="dashboard-stock-metric-icon stock-metric-neutral"><i class="bi bi-boxes" aria-hidden="true"></i></span>
                    <span><small>Materials tracked</small><strong>{{ $stockItemCount }}</strong></span>
                </article>
                <article class="dashboard-stock-metric dashboard-stock-metric-low">
                    <span class="dashboard-stock-metric-icon stock-metric-low"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
                    <span><small>Low · below 20</small><strong>{{ $lowStockCount }}</strong></span>
                </article>
                <article class="dashboard-stock-metric dashboard-stock-metric-normal">
                    <span class="dashboard-stock-metric-icon stock-metric-normal"><i class="bi bi-bar-chart" aria-hidden="true"></i></span>
                    <span><small>Normal · 20 to 100</small><strong>{{ $normalStockCount }}</strong></span>
                </article>
                <article class="dashboard-stock-metric dashboard-stock-metric-good">
                    <span class="dashboard-stock-metric-icon stock-metric-good"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                    <span><small>Good · above 100</small><strong>{{ $goodStockCount }}</strong></span>
                </article>
            </div>

            <div class="dashboard-material-chart">
                <div class="dashboard-stock-section-heading">
                    <strong>Quantity by material</strong>
                    <small>Bar scale: 0 to 100 units; values are labeled exactly.</small>
                </div>
                <div class="dashboard-material-chart-legend" aria-label="Quantity ranges">
                    <span class="dashboard-material-legend-low">Low: &lt;20</span>
                    <span class="dashboard-material-legend-normal">Normal: 20 to 100</span>
                    <span class="dashboard-material-legend-good">Good: &gt;100</span>
                </div>
                @forelse ($dashboardStockItems as $stockItem)
                    @php
                        $materialQuantity = (float) $stockItem->quantity;
                        $materialRange = $materialQuantity < 20 ? 'low' : ($materialQuantity <= 100 ? 'normal' : 'good');
                        $materialBarWidth = min(max($materialQuantity, 0), 100);
                    @endphp
                    <div class="dashboard-material-chart-row dashboard-material-chart-row--{{ $materialRange }}">
                        <span class="dashboard-material-name">
                            <strong>{{ $stockItem->name }}</strong>
                            <small>{{ $stockItem->category }}</small>
                        </span>
                        <span class="dashboard-material-reading">
                            <strong>{{ number_format($materialQuantity, 3) }}</strong>
                            <small>{{ $stockItem->unit }}</small>
                        </span>
                        <span class="dashboard-material-bar-wrap">
                            <span class="dashboard-material-bar" aria-hidden="true"><span style="width: {{ number_format($materialBarWidth, 1, '.', '') }}%"></span></span>
                            <span class="dashboard-material-range">{{ str($materialRange)->title() }}</span>
                        </span>
                    </div>
                @empty
                    <p class="admin-dashboard-empty">Add stock materials to see the quantity chart here.</p>
                @endforelse
            </div>

            <div class="dashboard-stock-quantity-section">
                <div class="dashboard-stock-section-heading">
                    <strong>Total quantity on hand</strong>
                    <small>Totals are grouped by unit.</small>
                </div>
                @if ($stockQuantityTotals->isNotEmpty())
                    <div class="dashboard-stock-unit-totals">
                        @foreach ($stockQuantityTotals as $quantityTotal)
                            <div class="dashboard-stock-unit-total">
                                <span>{{ $quantityTotal->unit }}</span>
                                <strong>{{ number_format((float) $quantityTotal->total_quantity, 3) }}</strong>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="admin-dashboard-empty">No stock materials have been added yet.</p>
                @endif
            </div>
        </section>
    @endif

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
