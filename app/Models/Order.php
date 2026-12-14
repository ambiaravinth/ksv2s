<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $order_number
 * @property int|null $user_id
 * @property string $total
 * @property string $status
 * @property string $payment_status
 * @property string|null $payment_session_id
 * @property string $currency
 * @property string $customer_name
 * @property string $customer_email
 * @property string $customer_phone
 * @property string|null $cashfree_order_id
 * @property string|null $cashfree_payment_id
 * @property string $gateway_idempotency_key
 * @property Carbon|null $paid_at
 */
class Order extends Model
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';

    public const STATUS_NEW = 'new';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_PENDING = 'pending';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    protected $hidden = [
        'payment_session_id',
        'gateway_idempotency_key',
    ];

    public const FULFILLMENT_STATUSES = [
        self::STATUS_NEW => 'New',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_DELIVERED => 'Delivered',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'delivery_address',
        'delivery_landmark',
        'delivery_pincode',
        'total',
        'currency',
        'status',
        'payment_status',
        'cashfree_order_id',
        'payment_session_id',
        'gateway_idempotency_key',
        'cashfree_payment_id',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function markPaid(?string $paymentId = null): void
    {
        if ($this->payment_status === self::PAYMENT_PAID) {
            return;
        }

        $this->payment_status = self::PAYMENT_PAID;
        $this->cashfree_payment_id = $paymentId ?? $this->cashfree_payment_id;
        $this->paid_at = now();

        if ($this->status === self::STATUS_PENDING_PAYMENT) {
            $this->status = self::STATUS_NEW;
        }

        $this->saveOrFail();
    }
}
