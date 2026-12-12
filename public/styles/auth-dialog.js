const authDialog = document.getElementById('auth-dialog');

if (authDialog) {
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
