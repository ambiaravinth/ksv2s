@include('errors.page', [
    'code' => '500',
    'eyebrow' => 'Unexpected error',
    'title' => 'Sorry, something went wrong',
    'message' => "We've run into an unexpected problem. We're looking into it and working to get things back to normal.",
    'icon' => 'bi-tools',
    'primaryLabel' => 'Try the homepage',
    'primaryUrl' => route('home'),
])
