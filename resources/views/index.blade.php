<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#321b12">
    <meta name="description" content="Discover Kavin's V2 Samayal — traditional Tamil flavours, homemade with love.">
    <title>Kavin's V2 Samayal | Homemade Tamil Flavours</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="preload" as="image" href="{{ asset('styles/images/background/back001.png') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
</head>
<body>
    @php
        $productPacks = [
            ['image' => 'p1.png', 'label' => 'Dark pack'],
            ['image' => 'p2.png', 'label' => 'Red pack'],
            ['image' => 'p3.png', 'label' => 'Blue pack'],
            ['image' => 'p4.png', 'label' => 'Green pack'],
            ['image' => 'p5.png', 'label' => 'Golden pack'],
        ];
    @endphp

    <div class="announcement">
        <span><i class="bi bi-stars" aria-hidden="true"></i> A taste of tradition, made with love</span>
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="#home" aria-label="Kavin's V2 Samayal home">
                <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                <span class="brand-name">Kavin's <strong>V2 Samayal</strong></span>
            </a>

            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="nav-link active" href="#home">Home</a>
                <a class="nav-link" href="#featured">Featured</a>
                <a class="nav-link" href="#story">Our story</a>
            </nav>

            <button class="sign-in-link" type="button" data-auth-open="login" aria-haspopup="dialog">
                <i class="bi bi-person" aria-hidden="true"></i>
                <span>Sign in</span>
            </button>

            <details class="mobile-navigation">
                <summary aria-label="Open navigation menu"><i class="bi bi-list" aria-hidden="true"></i></summary>
                <nav aria-label="Mobile navigation">
                    <a href="#home">Home</a>
                    <a href="#featured">Featured</a>
                    <a href="#story">Our story</a>
                </nav>
            </details>
        </div>
    </header>

    <dialog class="auth-dialog" id="auth-dialog" aria-labelledby="auth-title">
        <div class="auth-dialog-shell">
            <aside class="auth-visual" aria-hidden="true">
                <span class="auth-visual-brand">
                    <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                    <span>Kavin's <strong>V2 Samayal</strong></span>
                </span>
                <div class="auth-visual-copy">
                    <span><i class="bi bi-stars"></i> Homemade with love</span>
                    <p>A little spice.<br><em>A lot of tradition.</em></p>
                    <small>Bring the warmth of Tamil Nadu to your table.</small>
                </div>
                <span class="auth-visual-note"><i class="bi bi-heart-fill"></i> Traditional goodness, made fresh</span>
            </aside>

            <section class="auth-content" aria-label="Account access">
                <button class="auth-close" type="button" data-auth-close aria-label="Close account dialog">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>

                <div class="auth-heading">
                    <span class="auth-heading-icon" aria-hidden="true"><i class="bi bi-person-heart"></i></span>
                    <p class="eyebrow eyebrow-dark">Welcome to our kitchen</p>
                    <h2 id="auth-title">Good to have you back</h2>
                    <p>Sign in or create an account to get started.</p>
                </div>

                <div class="auth-mode-switch" role="group" aria-label="Choose account option">
                    <button class="auth-mode-button is-active" type="button" data-auth-mode="login" aria-pressed="true">Sign in</button>
                    <button class="auth-mode-button" type="button" data-auth-mode="register" aria-pressed="false">Create account</button>
                </div>

                <form class="auth-form" id="login-form">
                    <label for="auth-login-email">Email address</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input id="auth-login-email" name="email" type="email" autocomplete="username" placeholder="you@example.com" required>
                    </div>

                    <label for="auth-login-password">Password</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input id="auth-login-password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                    </div>

                    <label class="auth-remember">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>

                    <button class="auth-submit" type="submit">Sign in <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <p class="auth-message" id="login-message" role="status" aria-live="polite"></p>
                    <p class="auth-prompt">New here? <button type="button" data-auth-mode="register">Create an account</button></p>
                </form>

                <form class="auth-form" id="register-form" hidden>
                    <label for="auth-register-name">Your name</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input id="auth-register-name" name="name" type="text" autocomplete="name" placeholder="Your name" required>
                    </div>

                    <label for="auth-register-email">Email address</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input id="auth-register-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
                    </div>

                    <label for="auth-register-password">Password</label>
                    <div class="auth-input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input id="auth-register-password" name="password" type="password" autocomplete="new-password" placeholder="Create a password" required>
                    </div>

                    <button class="auth-submit" type="submit">Create account <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <p class="auth-message" id="register-message" role="status" aria-live="polite"></p>
                    <p class="auth-prompt">Already have an account? <button type="button" data-auth-mode="login">Sign in</button></p>
                </form>
            </section>
        </div>
    </dialog>

    <main>
        <section class="hero" id="home" aria-labelledby="hero-title">
            <div class="hero-shade"></div>
            <div class="hero-inner">
                <p class="eyebrow"><span></span> From our kitchen to yours</p>
                <h1 id="hero-title">A little spice.<br><em>A lot of tradition.</em></h1>
                <p class="hero-copy">Bringing you the authentic flavours of Tamil Nadu with homemade masalas, carefully crafted with love.</p>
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
                <p class="eyebrow eyebrow-dark">A little something special</p>
                <h2 id="featured-title">Featured <em>pick</em></h2>
                <p>Take a closer look at one of our snack-time favourites.</p>
            </div>

            <article class="featured-card">
                <div class="product-gallery">
                    <div class="product-image-frame">
                        <span class="product-badge"><i class="bi bi-stars" aria-hidden="true"></i> Featured pick</span>
                        <img class="main-product-image" src="{{ asset('styles/images/product/p1.png') }}" alt="TKINGS honeycomb flavor chips in a dark pack">
                    </div>
                    <div class="product-thumbnails" aria-label="Product pack images">
                        @foreach ($productPacks as $index => $pack)
                            <button
                                class="product-thumb{{ $index === 0 ? ' selected' : '' }}"
                                type="button"
                                data-image="{{ asset('styles/images/product/' . $pack['image']) }}"
                                data-alt="TKINGS honeycomb flavor chips in a {{ strtolower($pack['label']) }}"
                                aria-label="View {{ $pack['label'] }}"
                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                <img src="{{ asset('styles/images/product/' . $pack['image']) }}" alt="">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="product-details">
                    <p class="eyebrow eyebrow-dark">TKINGS · 35 g</p>
                    <h3>Honeycomb<br>Flavor Chips</h3>
                    <p class="product-description">Crunchy honeycomb chips with natural honey and spice — a little treat for your day.</p>
                    <div class="product-tags">
                        <span><i class="bi bi-flower1" aria-hidden="true"></i> Natural honey &amp; spice</span>
                        <span><i class="bi bi-box-seam" aria-hidden="true"></i> 35 g pack</span>
                    </div>
                    <div class="product-price-row">
                        <div><small>Pack price</small><strong>₹5.00</strong></div>
                        <a class="button button-outline" href="#story">Discover our story <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </article>
        </section>

        <section class="story-section" id="story" aria-labelledby="story-title">
            <div class="story-inner section-wrap">
                <div class="story-mark">
                    <img src="{{ asset('styles/images/logo-tr.png') }}" alt="Kavin's V2 Samayal logo">
                    <span class="story-sparkle sparkle-one" aria-hidden="true">✦</span>
                    <span class="story-sparkle sparkle-two" aria-hidden="true">✦</span>
                </div>
                <div class="story-copy">
                    <p class="eyebrow">The taste of home</p>
                    <h2 id="story-title">Made with love.<br><em>Shared with joy.</em></h2>
                    <p>At Kavin's V2 Samayal, every flavour brings us closer to home. Discover the warmth of Tamil tradition and the care that goes into every homemade masala.</p>
                    <a class="text-link" href="#home">Back to the top <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="#home">
                <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                <span class="brand-name">Kavin's <strong>V2 Samayal</strong></span>
            </a>
            <p>Traditional flavours, homemade with love.</p>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} Kavin's V2 Samayal</span>
                <a href="#home">Back to top <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>

    <script>
        const mainProductImage = document.querySelector('.main-product-image');

        document.querySelectorAll('.product-thumb').forEach((thumb) => {
            thumb.addEventListener('click', () => {
                mainProductImage.src = thumb.dataset.image;
                mainProductImage.alt = thumb.dataset.alt;

                document.querySelectorAll('.product-thumb').forEach((item) => {
                    const selected = item === thumb;
                    item.classList.toggle('selected', selected);
                    item.setAttribute('aria-pressed', String(selected));
                });
            });
        });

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

        const authDialog = document.getElementById('auth-dialog');
        const authModeButtons = document.querySelectorAll('.auth-mode-button');
        const authModeTriggers = document.querySelectorAll('[data-auth-mode]');
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        const authTitle = document.getElementById('auth-title');

        function setAuthMode(mode) {
            const isRegister = mode === 'register';
            loginForm.hidden = isRegister;
            registerForm.hidden = !isRegister;
            authTitle.textContent = isRegister ? 'Create your account' : 'Good to have you back';

            authModeButtons.forEach((button) => {
                const isActive = button.dataset.authMode === mode;
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-pressed', String(isActive));
            });
            document.getElementById('login-message').textContent = '';
            document.getElementById('register-message').textContent = '';
        }

        document.querySelectorAll('[data-auth-open]').forEach((button) => {
            button.addEventListener('click', () => {
                setAuthMode(button.dataset.authOpen);
                authDialog.showModal();
            });
        });

        authModeTriggers.forEach((button) => {
            button.addEventListener('click', () => setAuthMode(button.dataset.authMode));
        });

        document.querySelector('[data-auth-close]').addEventListener('click', () => authDialog.close());
        authDialog.addEventListener('click', (event) => {
            if (event.target === authDialog) {
                authDialog.close();
            }
        });
        authDialog.addEventListener('close', () => {
            if (new URLSearchParams(window.location.search).has('auth')) {
                window.history.replaceState(null, '', window.location.pathname);
            }
        });

        const requestedAuthMode = new URLSearchParams(window.location.search).get('auth');
        if (requestedAuthMode === 'login' || requestedAuthMode === 'register') {
            setAuthMode(requestedAuthMode);
            authDialog.showModal();
        }

        loginForm.addEventListener('submit', (event) => {
            event.preventDefault();
            document.getElementById('login-message').textContent =
                'Sign-in is not connected yet. Your details have not been sent.';
        });

        registerForm.addEventListener('submit', (event) => {
            event.preventDefault();
            document.getElementById('register-message').textContent =
                'Registration is not connected yet. Your details have not been sent.';
        });
    </script>
</body>
</html>
