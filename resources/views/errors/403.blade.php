@include('errors.page', [
    'code' => '403',
    'eyebrow' => 'Access restricted',
    'title' => "Sorry, you don't have permission",
    'message' => 'Your account does not have access to this page. You can return to the home page or continue browsing our products.',
    'icon' => 'bi-shield-lock',
    'primaryLabel' => 'Go to homepage',
    'primaryUrl' => route('home'),
])
