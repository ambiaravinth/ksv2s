<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#321b12">
    <meta name="description" content="{{ $siteSettings->tagline }}">
    <title>{{ $siteSettings->store_name }} | {{ $siteSettings->tagline }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="preload" as="image" href="{{ $siteSettings->heroImageUrl() }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/toast.css') }}">
</head>
<body>
    <div class="announcement">
    <span><i class="bi bi-stars" aria-hidden="true"></i> {{ $siteSettings->announcement }}</span>
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="#home" aria-label="{{ $siteSettings->store_name }} home">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>

            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="nav-link active" href="#home">Home</a>
                <a class="nav-link" href="#featured">Featured</a>
                <a class="nav-link" href="{{ route('products') }}">Products</a>
                <a class="nav-link" href="#story">Our story</a>
            </nav>

            @include('partials.auth-session-action')

            <details class="mobile-navigation">
                <summary aria-label="Open navigation menu"><i class="bi bi-list" aria-hidden="true"></i></summary>
                <nav aria-label="Mobile navigation">
                    <a href="#home">Home</a>
                    <a href="#featured">Featured</a>
                    <a href="{{ route('products') }}">Products</a>
                    <a href="#story">Our story</a>
                </nav>
            </details>
        </div>
    </header>

    @guest
        @include('partials.auth-dialog')
    @endguest

    <main>
        <section class="hero" id="home" aria-labelledby="hero-title" style="--hero-background: url('{{ $siteSettings->heroImageUrl() }}')">
            <div class="hero-shade"></div>
            <div class="hero-inner">
                <p class="eyebrow"><span></span> {{ $siteSettings->hero_eyebrow }}</p>
                <h1 id="hero-title">{{ $siteSettings->hero_title }}<br><em>{{ $siteSettings->hero_highlight }}</em></h1>
                <p class="hero-copy">{{ $siteSettings->hero_description }}</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#featured">Discover our picks <i class="bi bi-arrow-down-right" aria-hidden="true"></i></a>
                    <a class="text-link" href="#story">Our story <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="hero-note">
                    <span class="hero-note-icon"><i class="bi bi-heart-fill" aria-hidden="true"></i></span>
                    <span><strong>Homemade with love</strong><small>Rooted in Tamil tradition</small></span>
                </div>
            </div>
            <a class="scroll-cue" href="#featured" aria-label="Scroll to featured products"><i class="bi bi-arrow-down" aria-hidden="true"></i></a>
        </section>

        <section class="values-strip" aria-label="Our values">
            <div class="value-item">
                <span class="value-icon"><i class="bi bi-flower1" aria-hidden="true"></i></span>
                <span><strong>Authentic flavours</strong><small>Inspired by Tamil Nadu</small></span>
            </div>
            <span class="value-divider" aria-hidden="true"></span>
            <div class="value-item">
                <span class="value-icon"><i class="bi bi-house-heart" aria-hidden="true"></i></span>
                <span><strong>Homemade with care</strong><small>Made with love, every time</small></span>
            </div>
            <span class="value-divider" aria-hidden="true"></span>
            <div class="value-item">
                <span class="value-icon"><i class="bi bi-mortarboard" aria-hidden="true"></i></span>
                <span><strong>Tradition in every bite</strong><small>Flavours that feel like home</small></span>
            </div>
        </section>

        <section class="featured-section section-wrap" id="featured" aria-labelledby="featured-title">
            <div class="section-heading">
                <p class="eyebrow eyebrow-dark">Recently updated</p>
                <h2 id="featured-title">The latest from <em>our catalog</em></h2>
                <p>Take a look at the three products most recently updated in our catalog.</p>
            </div>

            <div class="home-latest-grid">
                @forelse ($latestProducts as $product)
                    <article class="home-latest-card">
                        <div class="home-latest-image">
                            <span>Recently updated</span>
                            <img
                                src="{{ $product->imageUrl() }}"
                                alt="{{ $product->brand }} {{ $product->name }}, category {{ $product->color }}, {{ $product->pack_size }} pack"
                                loading="lazy">
                        </div>
                        <div class="home-latest-details">
                            <p class="home-latest-brand">{{ $product->brand }}</p>
                            <h3>{{ $product->name }}</h3>
                            <p class="home-latest-variant">Category: {{ $product->color }} <span aria-hidden="true">·</span> {{ $product->pack_size }}</p>
                            <strong class="home-latest-price">₹{{ number_format((float) $product->price, 2) }}</strong>
                            @include('partials.product-purchase-actions', ['product' => $product])
                        </div>
                    </article>
                @empty
                    <p class="home-latest-empty">There are no products in the catalog just yet.</p>
                @endforelse
            </div>

            <div class="home-latest-action">
                <a class="button button-primary" href="{{ route('products') }}">Browse all products <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>

        <section class="story-section" id="story" aria-labelledby="story-title">
            <div class="story-inner section-wrap">
                <div class="story-mark">
                    <img src="{{ $siteSettings->logoUrl() }}" alt="{{ $siteSettings->store_name }} logo">
                    <span class="story-sparkle sparkle-one" aria-hidden="true">✦</span>
                    <span class="story-sparkle sparkle-two" aria-hidden="true">✦</span>
                </div>
                <div class="story-copy">
                    <p class="eyebrow">The taste of home</p>
                    <h2 id="story-title">Made with love.<br><em>Shared with joy.</em></h2>
                    <p>At {{ $siteSettings->store_name }}, every flavour brings us closer to home. Discover the warmth of Tamil tradition and the care that goes into every homemade masala.</p>
                    <a class="text-link" href="#home">Back to the top <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="#home">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>
            <p>{{ $siteSettings->tagline }}</p>
            @include('partials.store-contact')
            @include('partials.social-links')
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $siteSettings->store_name }}</span>
                <a href="#home">Back to top <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.mobile-navigation a').forEach((link) => {
            link.addEventListener('click', () => {
                link.closest('details').open = false;
            });
        });

        const mobileNavigation = document.querySelector('.mobile-navigation');
        const mobileNavigationSummary = mobileNavigation.querySelector('summary');

        mobileNavigation.addEventListener('toggle', () => {
            mobileNavigationSummary.setAttribute(
                'aria-label',
                mobileNavigation.open ? 'Close navigation menu' : 'Open navigation menu'
            );
        });

    </script>
    <script src="{{ asset('styles/auth-dialog.js') }}"></script>
    @include('partials.app-loader')
    @include('partials.toasts')
</body>
</html>
