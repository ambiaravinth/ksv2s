<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request, CartService $cart): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
            'purchase_intent' => ['nullable', 'in:add_to_cart,buy_now'],
            'purchase_product_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('home', ['auth' => 'login'])
                ->withErrors($validator)
                ->withInput($request->only('email', 'purchase_intent', 'purchase_product_id'));
        }

        $credentials = $validator->safe()->only(['email', 'password']) + ['is_active' => true];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return redirect()
                ->route('home', ['auth' => 'login'])
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->withInput($request->only('email', 'purchase_intent', 'purchase_product_id'));
        }

        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        $user = Auth::user();

        if ($user instanceof User && $user->hasPermission(User::PERMISSION_ADMIN_DASHBOARD)) {
            return redirect()->route('admin.dashboard');
        }

        $data = $validator->validated();
        $purchaseIntent = $data['purchase_intent'] ?? null;
        $productId = $data['purchase_product_id'] ?? null;

        if (
            $user instanceof User
            && $user->role === User::ROLE_NORMAL
            && $purchaseIntent !== null
            && $productId !== null
        ) {
            $product = Product::query()
                ->whereKey($productId)
                ->where('is_active', true)
                ->first();

            if ($product === null) {
                return redirect()
                    ->route('products')
                    ->withErrors(['product' => 'That product is no longer available. Please choose another one.']);
            }

            if ($purchaseIntent === 'buy_now') {
                return redirect()->route('cart.place-order', $product);
            }

            if (! $cart->add($user, $product)) {
                return redirect()
                    ->route('cart.index')
                    ->withErrors(['cart' => 'You can add up to 99 of each product.']);
            }

            return redirect()
                ->route('cart.index')
                ->with('status', 'Product added to your cart.');
        }

        return redirect()->route('home');
    }

    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('home', ['auth' => 'register'])
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $data = $validator->validated();

        $user = User::create([
            'name' => explode('@', $data['email'], 2)[0],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_NORMAL,
        ]);
        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('home', ['auth' => 'login'])
            ->with('status', 'A verification email has been sent. Please check your inbox.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
