<dialog class="auth-dialog" id="auth-dialog" aria-labelledby="auth-title">
    <div class="auth-dialog-shell">
        <aside class="auth-visual" aria-hidden="true">
            <span class="auth-visual-brand">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span>{{ $siteSettings->store_name }}</span>
            </span>
            <div class="auth-visual-copy">
                <span><i class="bi bi-stars"></i> {{ $siteSettings->tagline }}</span>
                <p>{{ $siteSettings->hero_title }}<br><em>{{ $siteSettings->hero_highlight }}</em></p>
                <small>{{ $siteSettings->hero_description }}</small>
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
            <p class="auth-purchase-note" id="auth-purchase-note" role="status" aria-live="polite" hidden></p>

            <form class="auth-form" id="login-form" method="post" action="{{ route('login.submit') }}">
                @csrf
                <input type="hidden" name="purchase_intent" id="auth-purchase-intent" value="{{ old('purchase_intent') }}">
                <input type="hidden" name="purchase_product_id" id="auth-purchase-product-id" value="{{ old('purchase_product_id') }}">
                <label for="auth-login-email">Email address</label>
                <div class="auth-input-wrap">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <input id="auth-login-email" name="email" type="email" autocomplete="username" placeholder="you@example.com" value="{{ old('email') }}" required>
                </div>

                <label for="auth-login-password">Password</label>
                <div class="auth-input-wrap">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <input id="auth-login-password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                </div>

                <label class="auth-remember">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>

                <button class="auth-submit" type="submit">Sign in <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                <p class="auth-message" id="login-message" role="status" aria-live="polite"></p>
                <p class="auth-prompt">New here? <button type="button" data-auth-mode="register">Create an account</button></p>
            </form>

            <form class="auth-form" id="register-form" method="post" action="{{ route('register.submit') }}" hidden>
                @csrf
                <label for="auth-register-email">Email address</label>
                <div class="auth-input-wrap">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <input id="auth-register-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                </div>

                <label for="auth-register-password">Password</label>
                <div class="auth-input-wrap">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <input id="auth-register-password" name="password" type="password" autocomplete="new-password" placeholder="Create a password" required>
                </div>

                <label for="auth-register-password-confirmation">Confirm Password</label>
                <div class="auth-input-wrap">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <input id="auth-register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirm your password" required>
                </div>

                <button class="auth-submit" type="submit">Create account <i class="bi bi-arrow-right" aria-hidden="true"></i></button>

                <p class="auth-message" id="register-message" role="status" aria-live="polite"></p>
                <p class="auth-prompt">Already have an account? <button type="button" data-auth-mode="login">Sign in</button></p>
            </form>
        </section>
    </div>
</dialog>
