@if ($socialLinks->isNotEmpty())
    <nav class="footer-social-links" aria-label="Social media links">
        @foreach ($socialPlatforms as $provider => $platform)
            @php($socialLink = $socialLinks->get($provider))
            @if ($socialLink)
                <a
                    href="{{ $provider === 'email' ? 'mailto:'.$socialLink->url : $socialLink->url }}"
                    @if ($provider !== 'email') target="_blank" rel="noopener noreferrer" @endif
                    aria-label="{{ $platform['aria_label'] }}"
                    title="{{ $platform['aria_label'] }}">
                    <i class="bi {{ $platform['icon'] }}" aria-hidden="true"></i>
                </a>
            @endif
        @endforeach
    </nav>
@endif
