<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351d13">
    <meta name="description" content="Complete order {{ $order->order_number }} securely with Cashfree.">
    <title>Secure payment | {{ $siteSettings->store_name }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/toast.css') }}">
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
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
            <p class="eyebrow eyebrow-dark">Secure checkout</p>
            <h1>Complete your <em>payment</em></h1>
            <p>Order {{ $order->order_number }} is saved and waiting for payment confirmation.</p>
        </div>
        <div class="checkout-layout">
            <section class="cart-items" aria-label="Order items">
                @foreach ($order->items as $item)
                    <article class="cart-item">
                        <div class="cart-item-details">
                            <p class="cart-item-brand">{{ $item->brand }} · {{ $item->pack_size }}</p>
                            <h2>{{ $item->product_name }}</h2>
                            <p>Quantity: {{ $item->quantity }}</p>
                        </div>
                        <strong class="cart-item-price">₹{{ number_format((float) $item->line_total, 2) }}</strong>
                    </article>
                @endforeach
            </section>
            <aside class="cart-summary" aria-labelledby="payment-summary-heading">
                <h2 id="payment-summary-heading">Order total</h2>
                <div class="cart-summary-row cart-summary-total">
                    <span>Total due</span>
                    <strong>₹{{ number_format((float) $order->total, 2) }}</strong>
                </div>
                <p>Payments are processed securely by Cashfree. Your order is confirmed only after payment is verified.</p>
                <button class="cart-primary-link" id="cashfree-checkout" type="button">Continue to Cashfree</button>
                <p id="cashfree-checkout-status" role="status" aria-live="polite"></p>
                <a class="cart-back-link" href="{{ route('my-orders') }}">Return to my orders</a>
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
    <script>
        const cashfree = Cashfree({ mode: @json($cashfreeMode) });
        const checkoutButton = document.getElementById('cashfree-checkout');
        const checkoutStatus = document.getElementById('cashfree-checkout-status');

        checkoutButton.addEventListener('click', async () => {
            checkoutButton.disabled = true;
            checkoutStatus.textContent = 'Opening secure payment...';

            try {
                await cashfree.checkout({
                    paymentSessionId: @json($paymentSessionId),
                    redirectTarget: '_self'
                });
            } catch (error) {
                checkoutStatus.textContent = 'Cashfree could not be opened. Please try again or return to My orders.';
                checkoutButton.disabled = false;
            }
        });
    </script>
    @include('partials.app-loader')
    @include('partials.toasts')
</body>
</html>
