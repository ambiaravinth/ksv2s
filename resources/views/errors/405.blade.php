@include('errors.page', [
    'code' => '405',
    'eyebrow' => 'Request not supported',
    'title' => "We can't process that request",
    'message' => 'That action is not available here. Please return to the home page and try again.',
    'icon' => 'bi-signpost-split',
    'primaryLabel' => 'Go to homepage',
    'primaryUrl' => route('home'),
])
