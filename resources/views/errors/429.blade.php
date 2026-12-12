@include('errors.page', [
    'code' => '429',
    'eyebrow' => 'A little too fast',
    'title' => 'Please wait a moment',
    'message' => 'We received too many requests in a short time. Please pause briefly, then try again.',
    'icon' => 'bi-hourglass',
    'primaryLabel' => 'Go to homepage',
    'primaryUrl' => route('home'),
])
