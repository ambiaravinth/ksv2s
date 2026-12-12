@include('errors.page', [
    'code' => '401',
    'eyebrow' => 'Sign-in required',
    'title' => 'Please sign in to continue',
    'message' => 'This page is available to signed-in customers. Sign in to your account and try again.',
    'icon' => 'bi-person-lock',
    'primaryLabel' => 'Sign in',
    'primaryUrl' => route('login'),
])
