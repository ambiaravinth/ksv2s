const authDialog = document.getElementById('auth-dialog');

if (authDialog) {
    const authModeButtons = document.querySelectorAll('.auth-mode-button');
    const authModeTriggers = document.querySelectorAll('[data-auth-mode]');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const authTitle = document.getElementById('auth-title');
    const purchaseIntentInput = document.getElementById('auth-purchase-intent');
    const purchaseProductIdInput = document.getElementById('auth-purchase-product-id');
    const purchaseNote = document.getElementById('auth-purchase-note');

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

        if (purchaseIntentInput.value === 'add_to_cart') {
            purchaseNote.textContent = isRegister
                ? 'After creating and verifying your account, sign in and return to add this product to your cart.'
                : 'Please sign in first to add this product to your cart.';
            purchaseNote.hidden = false;
        } else if (purchaseIntentInput.value === 'buy_now') {
            purchaseNote.textContent = isRegister
                ? 'After creating and verifying your account, sign in and choose Buy now again to continue.'
                : 'Please sign in first to continue to the order page.';
            purchaseNote.hidden = false;
        } else {
            purchaseNote.textContent = '';
            purchaseNote.hidden = true;
        }
    }

    document.querySelectorAll('[data-auth-open]').forEach((button) => {
        button.addEventListener('click', () => {
            if (button.dataset.purchaseIntent) {
                purchaseIntentInput.value = button.dataset.purchaseIntent;
                purchaseProductIdInput.value = button.dataset.productId || '';
            }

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

    // loginForm.addEventListener('submit', (event) => {
    //     event.preventDefault();
    //     document.getElementById('login-message').textContent =
    //         'Sign-in is not connected yet. Your details have not been sent.';
    // });

    // registerForm.addEventListener('submit', (event) => {
    //     event.preventDefault();
    //     document.getElementById('register-message').textContent =
    //         'Registration is not connected yet. Your details have not been sent.';
    // });
}
