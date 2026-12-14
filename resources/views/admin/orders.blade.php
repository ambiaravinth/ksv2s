@extends('admin.layout')

@section('title', 'Orders')
@section('description', 'Review customer orders, payment state, and fulfillment progress.')

@section('content')
    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-receipt" aria-hidden="true"></i></span><span><small>Total orders</small><strong>{{ $orderCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span><span><small>Awaiting payment</small><strong>{{ $pendingPaymentCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-check2-circle" aria-hidden="true"></i></span><span><small>Paid orders</small><strong>{{ $paidOrderCount }}</strong></span></article>
    </div>

    <section class="admin-panel admin-table-panel admin-orders-panel">
        <div class="admin-panel-heading">
            <div><h2>Customer orders</h2><p>Payment is verified by Cashfree. Update fulfillment status after payment.</p></div>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead>
                    <tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Fulfillment</th></tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><br><small>{{ $order->created_at->format('M j, Y g:i A') }}</small></td>
                            <td>{{ $order->customer_name }}<br><small>{{ $order->customer_email }} · {{ $order->customer_phone }}</small></td>
                            <td>
                                @foreach ($order->items as $item)
                                    <div>{{ $item->product_name }} × {{ $item->quantity }}</div>
                                @endforeach
                            </td>
                            <td><strong>₹{{ number_format((float) $order->total, 2) }}</strong></td>
                            <td><span class="admin-status {{ $order->payment_status === 'paid' ? 'status-live' : ($order->payment_status === 'failed' ? 'status-waiting' : 'status-neutral') }}">{{ ucfirst($order->payment_status) }}</span></td>
                            <td>
                                @if ($order->payment_status === \App\Models\Order::PAYMENT_PAID)
                                    <form method="post" action="{{ route('admin.orders.status', $order) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="admin-user-field">
                                            <span class="sr-only">Fulfillment status for {{ $order->order_number }}</span>
                                            <select
                                                name="status"
                                                data-current-status="{{ $order->status }}"
                                                onchange="confirmFulfillmentChange(this)">
                                                @foreach (\App\Models\Order::FULFILLMENT_STATUSES as $status => $label)
                                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                    </form>
                                @else
                                    <span class="admin-status status-neutral">{{ str($order->status)->replace('_', ' ')->title() }}</span>
                                @endif
                            </td>
                        </tr>
                        @if ($order->delivery_address)
                            <tr><td colspan="6"><small>Delivery: {{ $order->delivery_address }}@if ($order->delivery_landmark), {{ $order->delivery_landmark }}@endif @if ($order->delivery_pincode) · {{ $order->delivery_pincode }}@endif</small></td></tr>
                        @endif
                    @empty
                        <tr><td colspan="6">There are no customer orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->links('vendor.pagination.admin') }}
    </section>

    <script>
        function confirmFulfillmentChange(select) {
            const previousStatus = select.dataset.currentStatus;
            const selectedStatus = select.options[select.selectedIndex].text;

            if (!window.confirm(`Change fulfillment status to "${selectedStatus}"?`)) {
                select.value = previousStatus;
                return;
            }

            select.form.submit();
        }
    </script>
@endsection
