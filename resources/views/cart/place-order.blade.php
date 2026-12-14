<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351d13">
    <meta name="description" content="Review {{ $product->name }} before placing an order with {{ $siteSettings->store_name }}.">
    <title>Place your order | {{ $siteSettings->store_name }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/cart.css') }}">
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
            <details class="mobile-navigation">
                <summary aria-label="Open navigation menu"><i class="bi bi-list" aria-hidden="true"></i></summary>
                <nav aria-label="Mobile navigation">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('products') }}">Products</a>
                    <a href="{{ route('cart.index') }}">Your cart</a>
                    <a href="{{ route('my-orders') }}">My orders</a>
                </nav>
            </details>
        </div>
    </header>

    <main class="cart-main">
        <div class="cart-page-heading">
            <p class="eyebrow eyebrow-dark">Almost there</p>
            <h1>Place your <em>order</em></h1>
            <p>Review the product you selected.</p>
        </div>

        <div class="checkout-layout">
            <article class="checkout-product">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                <div>
                    <p class="cart-item-brand">{{ $product->brand }} · {{ $product->pack_size }}</p>
                    <h2>{{ $product->name }}</h2>
                    <p>{{ $product->description }}</p>
                    <span class="checkout-category">Category: {{ $product->color }}</span>
                </div>
                <strong class="checkout-product-price">₹{{ number_format((float) $product->price, 2) }}</strong>
            </article>

            <aside class="cart-summary" aria-labelledby="checkout-summary-heading">
                <h2 id="checkout-summary-heading">Order summary</h2>
                <div class="cart-summary-row">
                    <span>Quantity</span>
                    <strong>1</strong>
                </div>
                <div class="cart-summary-row cart-summary-total">
                    <span>Total</span>
                    <strong>₹{{ number_format((float) $product->price, 2) }}</strong>
                </div>
                <p class="checkout-coming-soon"><i class="bi bi-info-circle" aria-hidden="true"></i> Payment will be securely processed by Cashfree. Your delivery details are taken from your profile.</p>
                <form method="post" action="{{ route('cart.place-order.submit', $product) }}">
                @csrf
                <button class="cart-primary-link" type="submit">Place order · ₹{{ number_format((float) $product->price, 2) }}</button>
                </form>
                <a class="cart-back-link" href="{{ route('my-orders') }}">View my orders</a>
                <a class="cart-back-link" href="{{ route('products') }}">Back to products</a>
            </aside>
        </div>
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
