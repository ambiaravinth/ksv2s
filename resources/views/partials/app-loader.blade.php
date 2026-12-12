<style>
    body.app-is-loading {
        overflow: hidden;
    }

    .app-loading-overlay {
        position: fixed;
        z-index: 99999;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 24px;
        background: rgba(37, 24, 19, .46);
        -webkit-backdrop-filter: blur(7px);
        backdrop-filter: blur(7px);
        opacity: 1;
        visibility: visible;
        transition: opacity .24s ease, visibility .24s ease;
    }

    .app-loading-overlay.app-loading-overlay-hidden {
        pointer-events: none;
        opacity: 0;
        visibility: hidden;
    }

    .app-loading-card {
        display: flex;
        width: min(100%, 340px);
        flex-direction: column;
        align-items: center;
        padding: 34px 30px 28px;
        border: 1px solid rgba(255, 255, 255, .72);
        border-radius: 22px;
        background: #fffdf9;
        box-shadow: 0 24px 70px rgba(32, 18, 12, .25);
        text-align: center;
    }

    .app-loading-mark {
        position: relative;
        display: grid;
        width: 66px;
        height: 66px;
        place-items: center;
        margin-bottom: 20px;
        border: 2px solid #ead9c5;
        border-top-color: #a64b27;
        border-radius: 50%;
        animation: app-loader-spin 1.15s linear infinite;
    }

    .app-loading-mark::after {
        position: absolute;
        inset: 7px;
        border: 1px solid #f0e5d7;
        border-radius: 50%;
        content: "";
    }

    .app-loading-core {
        z-index: 1;
        color: #71341f;
        font-family: Georgia, serif;
        font-size: 1.45rem;
        font-weight: 700;
        animation: app-loader-counter-spin 1.15s linear infinite;
    }

    .app-loading-title {
        margin: 0;
        color: #35251e;
        font-family: Georgia, serif;
        font-size: 1.16rem;
        font-weight: 700;
    }

    .app-loading-message {
        min-height: 1.4em;
        margin: 8px 0 20px;
        color: #78685e;
        font-size: .84rem;
        line-height: 1.5;
    }

    .app-loading-progress {
        width: 142px;
        height: 4px;
        overflow: hidden;
        border-radius: 99px;
        background: #eee5db;
    }

    .app-loading-progress span {
        display: block;
        width: 42%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #a64b27, #d59b57);
        animation: app-loader-progress 1.4s ease-in-out infinite;
    }

    @keyframes app-loader-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes app-loader-counter-spin {
        to {
            transform: rotate(-360deg);
        }
    }

    @keyframes app-loader-progress {
        0% {
            transform: translateX(-110%);
        }

        100% {
            transform: translateX(250%);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .app-loading-overlay,
        .app-loading-mark,
        .app-loading-core,
        .app-loading-progress span {
            animation: none;
            transition: none;
        }
    }
</style>

<div class="app-loading-overlay" id="app-loading-overlay" aria-busy="true">
    <div class="app-loading-card" role="status" aria-live="polite">
        <div class="app-loading-mark" aria-hidden="true">
            <span class="app-loading-core">K</span>
        </div>
        <p class="app-loading-title">Please wait</p>
        <p class="app-loading-message" data-loader-message>We're getting everything ready for you.</p>
        <div class="app-loading-progress" aria-hidden="true"><span></span></div>
    </div>
</div>

<noscript>
    <style>
        #app-loading-overlay {
            display: none !important;
        }
    </style>
</noscript>

<script>
    (() => {
        const overlay = document.getElementById('app-loading-overlay');
        const message = overlay.querySelector('[data-loader-message]');

        function showLoader(status) {
            message.textContent = status;
            overlay.classList.remove('app-loading-overlay-hidden');
            overlay.setAttribute('aria-busy', 'true');
            document.body.classList.add('app-is-loading');
        }

        function hideLoader() {
            overlay.classList.add('app-loading-overlay-hidden');
            overlay.setAttribute('aria-busy', 'false');
            document.body.classList.remove('app-is-loading');
        }

        document.body.classList.add('app-is-loading');

        if (document.readyState === 'complete') {
            hideLoader();
        } else {
            window.addEventListener('load', hideLoader, { once: true });
        }

        window.addEventListener('pageshow', hideLoader);

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (
                !(form instanceof HTMLFormElement) ||
                event.defaultPrevented ||
                form.hasAttribute('data-no-loader') ||
                form.method.toLowerCase() === 'dialog' ||
                (form.target && form.target.toLowerCase() !== '_self')
            ) {
                return;
            }

            showLoader('Please wait while we process your request.');
        });

        document.addEventListener('click', (event) => {
            if (
                event.defaultPrevented ||
                event.button !== 0 ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey ||
                !(event.target instanceof Element)
            ) {
                return;
            }

            const link = event.target.closest('a[href]');

            if (!link || link.hasAttribute('download') || (link.target && link.target.toLowerCase() !== '_self')) {
                return;
            }

            const destination = new URL(link.href, window.location.href);

            if (destination.origin !== window.location.origin) {
                return;
            }

            if (
                destination.pathname === window.location.pathname &&
                destination.search === window.location.search
            ) {
                return;
            }

            showLoader('Please wait while we open that page.');
        });
    })();
</script>
