<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#381b10">
    <title>Sign in | {{ config('app.name', "Kavin's V2 Samayal") }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/login.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card" aria-label="Sign in">
            <div class="welcome-panel">
                <a class="brand" href="{{ url('/') }}" aria-label="Kavin's V2 Samayal home">
                    <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                    <span>Kavin's <strong>V2 Samayal</strong></span>
                </a>
                <div class="welcome-copy">
                    <span class="welcome-kicker">Homemade with love</span>
                    <h1>A little spice makes everything nice.</h1>
                    <p>Sign in to continue your journey through the authentic flavours of Tamil Nadu.</p>
                </div>
                <span class="welcome-caption"><i class="bi bi-stars" aria-hidden="true"></i> Traditional goodness, made fresh</span>
            </div>

            <div class="form-panel">
                <a class="mobile-brand" href="{{ url('/') }}">
                    <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                    <span>Kavin's <strong>V2 Samayal</strong></span>
                </a>
                <div class="form-heading">
                    <span class="form-icon" aria-hidden="true"><i class="bi bi-person"></i></span>
                    <p class="eyebrow">Welcome back</p>
                    <h2>Sign in to your account</h2>
                    <p class="subheading">Enter your details below to continue.</p>
                </div>

                <form id="login-form">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input id="email" name="email" type="email" autocomplete="username" placeholder="you@example.com" required>
                    </div>

                    <div class="password-label">
                        <label for="password">Password</label>
                    </div>
                    <div class="input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>

                    <label class="remember-option">
                        <input type="checkbox" name="remember" value="1">
                        <span>Remember me</span>
                    </label>

                    <button class="submit-button" type="submit">Sign in <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <p class="form-message" id="form-message" role="status" aria-live="polite"></p>
                </form>

                <a class="back-link" href="{{ url('/') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to home</a>
                <p class="security-note"><i class="bi bi-shield-check" aria-hidden="true"></i> Your account details are kept private.</p>
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.querySelector('.password-toggle');

        passwordToggle.addEventListener('click', function () {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(showPassword));
            passwordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            passwordToggle.querySelector('i').className = showPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        document.getElementById('login-form').addEventListener('submit', function (event) {
            event.preventDefault();
            document.getElementById('form-message').textContent = 'Sign-in is not connected yet. Your details have not been sent.';
        });
    </script>
</body>
</html>
