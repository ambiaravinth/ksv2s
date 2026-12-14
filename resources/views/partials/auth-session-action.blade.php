@if (auth()->check())
    <div class="header-auth-actions">
        @if (auth()->user()->role === \App\Models\User::ROLE_NORMAL)
            @php($cartCount = auth()->user()->cartItems()->sum('quantity'))
            <a class="sign-in-link cart-header-link" href="{{ route('cart.index') }}" aria-label="View cart, {{ $cartCount }} {{ $cartCount === 1 ? 'item' : 'items' }}">
                <i class="bi bi-bag" aria-hidden="true"></i>
                <span>Cart</span>
                @if ($cartCount > 0)
                    <span class="cart-count" aria-hidden="true">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                @endif
            </a>
            <a class="sign-in-link" href="{{ route('my-orders') }}">
                <i class="bi bi-receipt" aria-hidden="true"></i>
                <span>My orders</span>
            </a>
        @endif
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
