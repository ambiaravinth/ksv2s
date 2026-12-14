<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders', [
            'orders' => Order::query()
                ->with('items')
                ->latest()
                ->paginate(15),
            'orderCount' => Order::query()->count(),
            'pendingPaymentCount' => Order::query()->where('payment_status', Order::PAYMENT_PENDING)->count(),
            'paidOrderCount' => Order::query()->where('payment_status', Order::PAYMENT_PAID)->count(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Order::FULFILLMENT_STATUSES))],
        ]);

        if ($order->payment_status !== Order::PAYMENT_PAID
            && \in_array($validated['status'], [
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
            ], true)) {
            return redirect()
                ->route('admin.orders')
                ->withErrors(['order' => 'Only paid orders can move to processing, shipped, or delivered.']);
        }

        $order->status = $validated['status'];
        $order->saveOrFail();

        return redirect()->route('admin.orders')->with('status', 'Order status updated.');
    }
}
