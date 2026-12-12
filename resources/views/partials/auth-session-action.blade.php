@if (auth()->check())
    <form class="header-auth-form" method="post" action="{{ route('logout.submit') }}">
        @csrf
        <button class="sign-in-link" type="submit">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            <span>Sign out</span>
        </button>
    </form>
@else
    <button class="sign-in-link" type="button" data-auth-open="login" aria-haspopup="dialog">
        <i class="bi bi-person" aria-hidden="true"></i>
        <span>Sign in</span>
    </button>
@endif
