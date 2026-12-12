@include('errors.page', [
    'code' => $exception->getStatusCode(),
    'eyebrow' => 'Request unavailable',
    'title' => "We couldn't complete that request",
    'message' => 'Please check the page address or return to the home page.',
    'icon' => 'bi-exclamation-circle',
    'primaryLabel' => 'Go to homepage',
    'primaryUrl' => route('home'),
])
