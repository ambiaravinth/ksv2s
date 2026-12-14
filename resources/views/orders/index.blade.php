<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351d13">
    <meta name="description" content="View your {{ $siteSettings->store_name }} order history and status.">
    <title>My orders | {{ $siteSettings->store_name }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/orders.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/toast.css') }}">
</head>
<body>
    <div class="announcement">
        <span><i class="bi bi-stars" aria-hidden="true"></i> {{ $siteSettings->announcement }}</span>
    </div>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings->store_name }} home">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>
            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
                <a class="nav-link" href="{{ route('products') }}">Products</a>
            </nav>
            @include('partials.auth-session-action')
        </div>
    </header>

    <main class="cart-main">
        <div class="cart-page-heading">
            <p class="eyebrow eyebrow-dark">Your account</p>
            <h1>My <em>orders</em></h1>
            <p>Track payment and delivery status, and revisit your order history.</p>
        </div>

        @if ($orders->isEmpty())
            <section class="cart-empty">
                <span class="cart-empty-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                <h2>No orders yet</h2>
                <p>Your orders will appear here after you start checkout.</p>
                <a class="cart-primary-link" href="{{ route('products') }}">Browse products <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </section>
        @else
            <section class="order-history" aria-label="Order history">
                @foreach ($orders as $order)
                    <article class="order-history-card">
                        <header class="order-history-heading">
                            <div>
                                <p class="cart-item-brand">Order placed {{ $order->created_at->format('M j, Y · g:i A') }}</p>
                                <h2>{{ $order->order_number }}</h2>
                            </div>
                            <span class="order-status order-status-{{ $order->status }}">{{ str($order->status)->replace('_', ' ')->title() }}</span>
                        </header>
                        <div class="order-history-items">
                            @foreach ($order->items as $item)
                                <div class="order-history-item">
                                    <span>{{ $item->product_name }} · {{ $item->pack_size }} × {{ $item->quantity }}</span>
                                    <strong>₹{{ number_format((float) $item->line_total, 2) }}</strong>
                                </div>
                            @endforeach
                        </div>
                        <footer class="order-history-footer">
                            <span>Payment: <strong class="order-payment-{{ $order->payment_status }}">{{ str($order->payment_status)->title() }}</strong></span>
                            <strong>Total: ₹{{ number_format((float) $order->total, 2) }}</strong>
                            @if ($order->payment_status !== \App\Models\Order::PAYMENT_PAID && $order->status !== \App\Models\Order::STATUS_CANCELLED)
                                <form method="post" action="{{ route('my-orders.pay', $order) }}">
                                    @csrf
                                    <button class="cart-primary-link" type="submit">Pay now</button>
                                </form>
                            @endif
                        </footer>
                        @if ($order->delivery_address)
                            <p class="order-delivery-address"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $order->delivery_address }}@if ($order->delivery_landmark), {{ $order->delivery_landmark }}@endif @if ($order->delivery_pincode) · {{ $order->delivery_pincode }}@endif</p>
                        @endif
                    </article>
                @endforeach
                {{ $orders->links() }}
            </section>
        @endif
        <a class="cart-back-link" href="{{ route('profile.edit') }}">Manage my profile and delivery details</a>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="{{ route('home') }}">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>
            <p>{{ $siteSettings->tagline }}</p>
            @include('partials.store-contact')
            @include('partials.social-links')
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $siteSettings->store_name }}</span>
                <a href="{{ route('home') }}">Back to the website <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>
    @include('partials.app-loader')
    @include('partials.toasts')
</body>
</html>
