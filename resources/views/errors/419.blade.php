@include('errors.page', [
    'code' => '419',
    'eyebrow' => 'Session expired',
    'title' => 'Please refresh and try again',
    'message' => 'For your security, this page expired after a period of inactivity. Return home and start again.',
    'icon' => 'bi-hourglass-split',
    'primaryLabel' => 'Return to homepage',
    'primaryUrl' => route('home'),
])
