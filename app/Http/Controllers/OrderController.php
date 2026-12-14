<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\CashfreeSetting;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use App\Services\CashfreeGateway;
use App\Services\OrderService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use JsonException;
use UnexpectedValueException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->normalUser($request);

        return view('orders.index', array_merge($this->storefrontDetails(), [
            'orders' => $user->orders()
                ->with('items')
                ->latest()
                ->paginate(10),
        ]));
    }

    public function buyNow(
        Request $request,
        Product $product,
        OrderService $orders,
        CashfreeGateway $gateway
    ): View|RedirectResponse {
        $user = $this->normalUser($request);
        abort_unless($product->is_active, 404);
        $unavailable = $this->checkoutUnavailable($user, $gateway);

        if ($unavailable !== null) {
            return $unavailable;
        }

        $order = $orders->createPendingOrder($user, [$product->id => 1]);

        return $this->startPayment($order, $user, $gateway);
    }

    public function checkoutCart(
        Request $request,
        OrderService $orders,
        CashfreeGateway $gateway
    ): View|RedirectResponse {
        $user = $this->normalUser($request);
        $unavailable = $this->checkoutUnavailable($user, $gateway);

        if ($unavailable !== null) {
            return $unavailable;
        }

        $cartItems = $user->cartItems()->with('product')->orderBy('id')->get();

        if ($cartItems->isEmpty() || $cartItems->contains(fn (CartItem $item): bool => ! $item->product->is_active)) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'Remove unavailable products and add an available product before checkout.']);
        }

        $products = $cartItems->mapWithKeys(
            fn (CartItem $item): array => [$item->product_id => $item->quantity]
        )->all();
        $order = $orders->createPendingOrder($user, $products);
        $response = $this->startPayment($order, $user, $gateway);

        if ($response instanceof View) {
            foreach ($cartItems as $cartItem) {
                CartItem::query()
                    ->whereKey($cartItem->getKey())
                    ->where('user_id', $user->getKey())
                    ->where('quantity', $cartItem->quantity)
                    ->delete();
            }
        }

        return $response;
    }

    public function payAgain(Request $request, Order $order, CashfreeGateway $gateway): View|RedirectResponse
    {
        $user = $this->normalUser($request);
        abort_unless($order->user_id === $user->getKey(), 404);
        abort_if($order->payment_status === Order::PAYMENT_PAID, 409);

        $unavailable = $this->checkoutUnavailable($user, $gateway);

        if ($unavailable !== null) {
            return $unavailable;
        }

        if ($order->payment_status === Order::PAYMENT_FAILED) {
            $order->payment_status = Order::PAYMENT_PENDING;
            $order->saveOrFail();
        }

        return $this->startPayment($order, $user, $gateway);
    }

    public function cashfreeReturn(Request $request, string $order): RedirectResponse
    {
        $user = $this->normalUser($request);
        $customerOrder = Order::query()
            ->where('user_id', $user->getKey())
            ->where('order_number', $order)
            ->firstOrFail();

        try {
            if (app(CashfreeGateway::class)->fetchOrderStatus($customerOrder) === 'PAID') {
                $customerOrder->markPaid();
            }
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::warning('Cashfree return verification failed.', [
                'order_number' => $customerOrder->order_number,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('my-orders')
                ->withErrors(['payment' => 'We could not confirm your payment yet. Your order status will update when Cashfree confirms it.']);
        }

        return redirect()
            ->route('my-orders')
            ->with('status', $customerOrder->fresh()->payment_status === Order::PAYMENT_PAID
                ? 'Payment received. Your order is confirmed.'
                : 'Payment is being confirmed. Your order status will update shortly.');
    }

    public function cashfreeWebhook(Request $request, CashfreeGateway $gateway): JsonResponse
    {
        $payload = $request->getContent();

        if (! $gateway->verifyWebhookSignature(
            $payload,
            $request->header('x-webhook-timestamp'),
            $request->header('x-webhook-signature')
        )) {
            Log::warning('Cashfree webhook signature verification failed.');

            return response()->json(['message' => 'Invalid webhook signature.'], 400);
        }

        try {
            $event = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return response()->json(['message' => 'Invalid webhook payload.'], 400);
        }

        $orderNumber = data_get($event, 'data.order.order_id');
        $paymentStatus = data_get($event, 'data.payment.payment_status');
        $paymentId = data_get($event, 'data.payment.cf_payment_id');

        if (! \is_string($orderNumber) || ! \is_string($paymentStatus)) {
            return response()->json(['message' => 'Webhook is missing order or payment details.'], 400);
        }

        $order = Order::query()->where('cashfree_order_id', $orderNumber)->firstOrFail();

        if ($paymentStatus === 'SUCCESS') {
            $order->markPaid(\is_scalar($paymentId) ? (string) $paymentId : null);
        } elseif (\in_array($paymentStatus, ['FAILED', 'USER_DROPPED', 'CANCELLED'], true)
            && $order->payment_status !== Order::PAYMENT_PAID) {
            $order->payment_status = Order::PAYMENT_FAILED;
            $order->saveOrFail();
        }

        return response()->json(['message' => 'Webhook processed.']);
    }

    private function startPayment(Order $order, User $user, CashfreeGateway $gateway): View|RedirectResponse
    {
        try {
            $paymentSessionId = $gateway->createPaymentSession($order, $user);
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::error('Cashfree checkout initialization failed.', [
                'order_number' => $order->order_number,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('my-orders')
                ->withErrors(['payment' => 'We could not start the Cashfree payment. Your order is saved; please try again from My orders.']);
        }

        $settings = CashfreeSetting::query()->firstOrFail();

        return view('checkout.cashfree', array_merge($this->storefrontDetails(), [
            'order' => $order,
            'paymentSessionId' => $paymentSessionId,
            'cashfreeMode' => $settings->environment,
        ]));
    }

    private function checkoutUnavailable(User $user, CashfreeGateway $gateway): ?RedirectResponse
    {
        if (! $gateway->isEnabled()) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['payment' => 'Online payments are not available right now. Please try again later.']);
        }

        $phoneDigits = preg_replace('/\D+/', '', (string) $user->mobile);

        if (! \is_string($phoneDigits) || \strlen($phoneDigits) < 10 || \strlen($phoneDigits) > 12) {
            return redirect()
                ->route('profile.edit')
                ->withErrors(['mobile' => 'Add a valid phone number in your profile before placing an order.']);
        }

        return null;
    }

    private function normalUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active && $user->role === User::ROLE_NORMAL, 403);

        return $user;
    }

    /**
     * @return array{
     *     siteSettings: SiteSetting,
     *     socialPlatforms: array<string, array{label: string, aria_label: string, icon: string, input_type: string, placeholder: string}>,
     *     socialLinks: Collection<int, SocialLink>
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
