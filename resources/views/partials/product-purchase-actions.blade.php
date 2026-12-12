@if (auth()->check() && auth()->user()->role === \App\Models\User::ROLE_NORMAL)
    <div class="product-purchase-actions">
        <form class="product-cart-form" method="post" action="{{ route('cart.items.store', $product) }}">
            @csrf
            <button class="product-action-button product-cart-button" type="submit">
                <i class="bi bi-bag-plus" aria-hidden="true"></i> Add to cart
            </button>
        </form>
        <a class="product-action-button product-buy-button" href="{{ route('cart.place-order', $product) }}">
            Buy now <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
@elseif (auth()->guest())
    <div class="product-purchase-actions">
        <button
            class="product-action-button product-cart-button"
            type="button"
            data-auth-open="login"
            data-purchase-intent="add_to_cart"
            data-product-id="{{ $product->id }}"
            aria-label="Sign in to add {{ $product->name }} to your cart">
            <i class="bi bi-bag-plus" aria-hidden="true"></i> Add to cart
        </button>
        <button
            class="product-action-button product-buy-button"
            type="button"
            data-auth-open="login"
            data-purchase-intent="buy_now"
            data-product-id="{{ $product->id }}"
            aria-label="Sign in to buy {{ $product->name }} now">
            Buy now <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </div>
@endif
