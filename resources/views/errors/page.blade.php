<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#321b12">
    <meta name="description" content="Kavin's V2 Samayal — traditional Tamil flavours, homemade with love.">
    <title>{{ $code }} | Kavin's V2 Samayal</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/errors.css') }}">
</head>
<body class="error-page">
    <div class="announcement">
        <span><i class="bi bi-stars" aria-hidden="true"></i> A taste of tradition, made with love</span>
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Kavin's V2 Samayal home">
                <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                <span class="brand-name">Kavin's <strong>V2 Samayal</strong></span>
            </a>
            @include('partials.auth-session-action')
        </div>
    </header>

    <main class="error-main">
        <section class="error-card" aria-labelledby="error-title">
            <div class="error-art" aria-hidden="true">
                <span class="error-orbit error-orbit-one"></span>
                <span class="error-orbit error-orbit-two"></span>
                <span class="error-code">{{ $code }}</span>
                <span class="error-icon"><i class="bi {{ $icon }}"></i></span>
                <span class="error-art-caption">Kavin's V2 Samayal</span>
            </div>

            <div class="error-content">
                <p class="error-eyebrow">{{ $eyebrow }}</p>
                <h1 id="error-title">{{ $title }}</h1>
                <p class="error-message">{{ $message }}</p>
                <div class="error-actions">
                    <a class="error-primary" href="{{ $primaryUrl }}">
                        {{ $primaryLabel }}
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="error-secondary" href="{{ route('products') }}">Explore our products</a>
                </div>
                <p class="error-help">If the problem continues, please try again in a little while.</p>
            </div>
        </section>
    </main>
    @include('partials.app-loader')
</body>
</html>
