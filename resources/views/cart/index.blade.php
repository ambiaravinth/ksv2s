<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351d13">
    <meta name="description" content="Review the products in your {{ $siteSettings->store_name }} cart.">
    <title>Your cart | {{ $siteSettings->store_name }}</title>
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
            <p class="eyebrow eyebrow-dark">Your selections</p>
            <h1>Your <em>cart</em></h1>
            <p>Review your products and quantities before continuing.</p>
        </div>

        @if ($items->isEmpty())
            <section class="cart-empty">
                <span class="cart-empty-icon"><i class="bi bi-bag" aria-hidden="true"></i></span>
                <h2>Your cart is waiting</h2>
                <p>Explore the catalog and add something delicious.</p>
                <a class="cart-primary-link" href="{{ route('products') }}">Browse products <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </section>
        @else
            <div class="cart-layout">
                <section class="cart-items" aria-label="Items in your cart">
                    @foreach ($items as $item)
                        <article class="cart-item">
                            <img class="cart-item-image" src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->name }}">
                            <div class="cart-item-details">
                                <div class="cart-item-heading">
                                    <div>
                                        <p class="cart-item-brand">{{ $item->product->brand }} · {{ $item->product->pack_size }}</p>
                                        <h2>{{ $item->product->name }}</h2>
                                    </div>
                                    @if ($item->product->is_active)
                                        <strong class="cart-item-price">₹{{ number_format((float) $item->product->price * $item->quantity, 2) }}</strong>
                                    @else
                                        <span class="cart-unavailable">Unavailable</span>
                                    @endif
                                </div>

                                @if ($item->product->is_active)
                                    <form class="cart-item-update" method="post" action="{{ route('cart.items.update', $item->product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label>
                                            <span>Quantity</span>
                                            <input name="quantity" type="number" min="1" max="99" value="{{ $item->quantity }}" required>
                                        </label>
                                        <button class="cart-secondary-button" type="submit">Update</button>
                                    </form>
                                @else
                                    <p class="cart-unavailable-message">This product is no longer available. Remove it to update your cart.</p>
                                @endif

                                <form method="post" action="{{ route('cart.items.destroy', $item->product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cart-remove-button" type="submit"><i class="bi bi-trash3" aria-hidden="true"></i> Remove</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </section>

                <aside class="cart-summary" aria-labelledby="cart-summary-heading">
                    <h2 id="cart-summary-heading">Cart summary</h2>
                    <div class="cart-summary-row">
                        <span>Products</span>
                        <strong>{{ $items->sum('quantity') }}</strong>
                    </div>
                    <div class="cart-summary-row cart-summary-total">
                        <span>Available items total</span>
                        <strong>₹{{ number_format($cartTotal, 2) }}</strong>
                    </div>
                    @if ($items->contains(fn ($item) => ! $item->product->is_active))
                        <p>Remove unavailable products before continuing to checkout.</p>
                    @else
                        <p>Place your order securely with Cashfree.</p>
                        <form method="post" action="{{ route('cart.checkout') }}">
                            @csrf
                            <button class="cart-primary-link" type="submit">Continue to payment <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                        </form>
                    @endif
                    <a class="cart-primary-link" href="{{ route('products') }}">Continue shopping <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </aside>
            </div>
        @endif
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
