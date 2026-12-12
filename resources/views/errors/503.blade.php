@include('errors.page', [
    'code' => '503',
    'eyebrow' => 'A little kitchen refresh',
    'title' => "We'll be back soon",
    'message' => "We're making improvements behind the scenes. Please check back soon — we can't wait to welcome you back.",
    'icon' => 'bi-cup-hot',
    'primaryLabel' => 'Try again',
    'primaryUrl' => url()->current(),
])
