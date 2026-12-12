<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $user = $this->normalUser();
        $items = $user->cartItems()->with('product')->orderBy('created_at')->get();
        $cartTotal = $items->sum(
            fn (CartItem $item): float => $item->product->is_active
                ? (float) $item->product->price * $item->quantity
                : 0
        );

        return view('cart.index', array_merge($this->storefrontDetails(), [
            'items' => $items,
            'cartTotal' => $cartTotal,
        ]));
    }

    public function store(Product $product, CartService $cart): RedirectResponse
    {
        $user = $this->normalUser();
        abort_unless($product->is_active, 404);

        $added = $cart->add($user, $product);

        if (! $added) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'You can add up to 99 of each product.']);
        }

        return redirect()
            ->route('cart.index')
            ->with('status', 'Product added to your cart.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $user = $this->normalUser();
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $item = CartItem::query()
            ->where('user_id', $user->getKey())
            ->where('product_id', $product->getKey())
            ->firstOrFail();

        $item->quantity = $validated['quantity'];
        $item->saveOrFail();

        return redirect()
            ->route('cart.index')
            ->with('status', 'Cart quantity updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $user = $this->normalUser();
        $item = CartItem::query()
            ->where('user_id', $user->getKey())
            ->where('product_id', $product->getKey())
            ->firstOrFail();
        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('status', 'Product removed from your cart.');
    }

    public function placeOrder(Product $product): View
    {
        $this->normalUser();
        abort_unless($product->is_active, 404);

        return view('cart.place-order', array_merge($this->storefrontDetails(), [
            'product' => $product,
        ]));
    }

    private function normalUser(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->role === User::ROLE_NORMAL, 403);

        return $user;
    }

    /**
     * @return array{
     *     siteSettings: SiteSetting,
     *     socialPlatforms: array<string, array{label: string, aria_label: string, icon: string, input_type: string, placeholder: string}>,
     *     socialLinks: \Illuminate\Database\Eloquent\Collection<int, SocialLink>
     * }
     */
    private function storefrontDetails(): array
    {
        return [
            'siteSettings' => SiteSetting::query()->firstOrFail(),
            'socialPlatforms' => SocialLink::PLATFORMS,
            'socialLinks' => SocialLink::query()
                ->whereNotNull('url')
                ->where('url', '!=', '')
                ->get()
                ->keyBy('platform'),
        ];
    }
}
