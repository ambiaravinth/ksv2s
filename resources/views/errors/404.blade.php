@include('errors.page', [
    'code' => '404',
    'eyebrow' => 'Page not found',
    'title' => "We couldn't find that page",
    'message' => 'The page may have moved, or the link may be incorrect. Let us help you find your way back.',
    'icon' => 'bi-compass',
    'primaryLabel' => 'Go to homepage',
    'primaryUrl' => route('home'),
])
