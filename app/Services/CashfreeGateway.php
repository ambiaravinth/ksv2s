<?php

namespace App\Services;

use App\Models\CashfreeSetting;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use UnexpectedValueException;

class CashfreeGateway
{
    private const API_VERSION = '2023-08-01';

    public function isEnabled(): bool
    {
        $settings = CashfreeSetting::query()->first();

        return $settings instanceof CashfreeSetting
            && $settings->is_enabled
            && $settings->hasCredentials();
    }

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    public function createPaymentSession(Order $order, User $user): string
    {
        $settings = CashfreeSetting::query()->first();

        if (! $settings instanceof CashfreeSetting || ! $settings->is_enabled || ! $settings->hasCredentials()) {
            throw new UnexpectedValueException('Cashfree payments are not configured.');
        }

        if (filled($order->payment_session_id)) {
            return $order->payment_session_id;
        }

        $phone = preg_replace('/\D+/', '', (string) $user->mobile);

        if (! \is_string($phone) || \strlen($phone) < 10 || \strlen($phone) > 12) {
            throw new UnexpectedValueException('Update your profile with a valid phone number before placing an order.');
        }

        $response = Http::acceptJson()
            ->asJson()
            ->timeout(20)
            ->withHeaders([
                'x-client-id' => $settings->app_id,
                'x-client-secret' => $settings->secret_key,
                'x-api-version' => self::API_VERSION,
                'x-idempotency-key' => $order->gateway_idempotency_key,
            ])
            ->post($settings->apiBaseUrl().'/orders', [
                'order_id' => $order->cashfree_order_id,
                'order_amount' => (float) $order->total,
                'order_currency' => $order->currency,
                'customer_details' => [
                    'customer_id' => (string) $user->getKey(),
                    'customer_name' => $order->customer_name,
                    'customer_email' => $order->customer_email,
                    'customer_phone' => $phone,
                ],
                'order_meta' => [
                    'return_url' => route('payments.cashfree.return', ['order' => $order->order_number]),
                    'notify_url' => route('payments.cashfree.webhook'),
                ],
                'order_note' => 'Store order '.$order->order_number,
            ]);
        $response->throw();
        $sessionId = $response->json('payment_session_id');
        $cashfreeOrderId = $response->json('order_id');

        if (! \is_string($sessionId)
            || $sessionId === ''
            || ! \is_string($cashfreeOrderId)
            || $cashfreeOrderId !== $order->cashfree_order_id) {
            throw new UnexpectedValueException('Cashfree did not return a payment session.');
        }

        $order->payment_session_id = $sessionId;
        $order->saveOrFail();

        return $sessionId;
    }

    public function verifyWebhookSignature(string $payload, ?string $timestamp, ?string $signature): bool
    {
        $settings = CashfreeSetting::query()->first();

        if (! $settings instanceof CashfreeSetting
            || ! $settings->hasCredentials()
            || ! \is_string($timestamp)
            || $timestamp === ''
            || ! \is_string($signature)
            || $signature === '') {
            return false;
        }

        $expected = base64_encode(hash_hmac('sha256', $timestamp.$payload, $settings->secret_key, true));

        return hash_equals($expected, $signature);
    }

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    public function fetchOrderStatus(Order $order): ?string
    {
        $settings = CashfreeSetting::query()->first();

        if (! $settings instanceof CashfreeSetting || ! $settings->hasCredentials()) {
            throw new UnexpectedValueException('Cashfree credentials are not configured.');
        }

        $response = Http::acceptJson()
            ->timeout(20)
            ->withHeaders([
                'x-client-id' => $settings->app_id,
                'x-client-secret' => $settings->secret_key,
                'x-api-version' => self::API_VERSION,
                'x-request-id' => (string) Str::uuid(),
            ])
            ->get($settings->apiBaseUrl().'/orders/'.rawurlencode((string) $order->cashfree_order_id));
        $response->throw();
        $status = $response->json('order_status');

        return \is_string($status) ? $status : null;
    }
}
