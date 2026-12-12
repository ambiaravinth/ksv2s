@if (auth()->check())
    <div class="header-auth-actions">
        <a class="sign-in-link" href="{{ route('profile.edit') }}">
            <i class="bi bi-person-vcard" aria-hidden="true"></i>
            <span>Profile</span>
        </a>
        <form class="header-auth-form" method="post" action="{{ route('logout.submit') }}">
            @csrf
            <button class="sign-in-link" type="submit">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                <span>Sign out</span>
            </button>
        </form>
    </div>
@else
    <button class="sign-in-link" type="button" data-auth-open="login" aria-haspopup="dialog">
        <i class="bi bi-person" aria-hidden="true"></i>
        <span>Sign in</span>
    </button>
@endif
