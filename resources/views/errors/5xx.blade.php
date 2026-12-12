@include('errors.page', [
    'code' => $exception->getStatusCode(),
    'eyebrow' => 'Temporary service issue',
    'title' => 'Sorry, something went wrong',
    'message' => "We're having trouble completing your request. Please try again shortly.",
    'icon' => 'bi-tools',
    'primaryLabel' => 'Try the homepage',
    'primaryUrl' => route('home'),
])
