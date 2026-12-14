@php
    $toastNotifications = collect();

    foreach (['status', 'siteSettingsStatus', 'cashfreeStatus'] as $sessionKey) {
        $message = session($sessionKey);

        if (is_string($message) && $message !== '') {
            $toastNotifications->push(['type' => 'success', 'message' => $message]);
        }
    }

    foreach ($errors->getBags() as $errorBag) {
        if ($errorBag->any()) {
            $toastNotifications->push(['type' => 'error', 'message' => $errorBag->first()]);
        }
    }
@endphp

@if ($toastNotifications->isNotEmpty())
    <div class="app-toast-stack" id="app-toast-stack" popover="manual" aria-live="polite" aria-relevant="additions">
        @foreach ($toastNotifications as $notification)
            <div class="app-toast app-toast--{{ $notification['type'] }}" role="{{ $notification['type'] === 'error' ? 'alert' : 'status' }}" aria-atomic="true">
                <i class="app-toast-icon bi {{ $notification['type'] === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill' }}" aria-hidden="true"></i>
                <p class="app-toast-message">{{ $notification['message'] }}</p>
                <button class="app-toast-dismiss" type="button" aria-label="Dismiss notification">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
        @endforeach
    </div>

    <script>
        (() => {
            const toastStack = document.getElementById('app-toast-stack');

            toastStack.classList.add('is-open');

            if (typeof toastStack.showPopover === 'function') {
                toastStack.showPopover();
            }

            function dismissToast(toast) {
                if (toast.classList.contains('is-leaving')) {
                    return;
                }

                toast.classList.add('is-leaving');
                window.setTimeout(() => {
                    toast.remove();

                    if (toastStack.querySelector('.app-toast')) {
                        return;
                    }

                    toastStack.classList.remove('is-open');

                    if (typeof toastStack.hidePopover === 'function') {
                        toastStack.hidePopover();
                    }
                }, 220);
            }

            toastStack.querySelectorAll('.app-toast').forEach((toast) => {
                toast.querySelector('.app-toast-dismiss').addEventListener('click', () => dismissToast(toast));
                window.setTimeout(() => dismissToast(toast), 3000);
            });
        })();
    </script>
@endif
