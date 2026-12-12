@extends('admin.layout')

@section('title', 'Orders')
@section('description', 'Review sample orders and incoming customer leads in one place.')

@section('page_actions')
    <button class="admin-button" type="button" disabled><i class="bi bi-plus-lg" aria-hidden="true"></i> Create order</button>
@endsection

@section('content')
    @php
        $orders = [
            ['reference' => 'DEMO-104', 'customer' => 'Sample customer 01', 'items' => 'Honeycomb chips · 12 packs', 'total' => '₹60.00', 'status' => 'New', 'statusClass' => 'status-waiting'],
            ['reference' => 'DEMO-103', 'customer' => 'Sample customer 02', 'items' => 'Honeycomb chips · 6 packs', 'total' => '₹30.00', 'status' => 'Preparing', 'statusClass' => 'status-preparing'],
            ['reference' => 'DEMO-102', 'customer' => 'Sample customer 03', 'items' => 'Honeycomb chips · 20 packs', 'total' => '₹100.00', 'status' => 'Ready', 'statusClass' => 'status-live'],
        ];

        $leads = [
            ['name' => 'Sample lead 01', 'enquiry' => 'Bulk order enquiry', 'message' => 'Interested in ordering honeycomb chips for an event.', 'status' => 'New'],
            ['name' => 'Sample lead 02', 'enquiry' => 'Product enquiry', 'message' => 'Would like more details about the 35 g pack.', 'status' => 'Follow up'],
        ];
    @endphp

    <div class="admin-data-notice">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <span><strong>Temporary examples:</strong> The orders and leads below are sample entries for layout preview, not live customer data.</span>
    </div>

    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-receipt" aria-hidden="true"></i></span><span><small>Sample orders</small><strong>3 examples</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span><span><small>Need attention</small><strong>1 new</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-chat-dots" aria-hidden="true"></i></span><span><small>Sample leads</small><strong>2 examples</strong></span></article>
    </div>

    <section class="admin-panel admin-table-panel admin-orders-panel">
        <div class="admin-panel-heading">
            <div><h2>Recent orders</h2><p>Example order details and fulfillment status.</p></div>
            <span class="admin-status status-neutral">Sample data</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Reference</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order['reference'] }}</strong></td>
                            <td>{{ $order['customer'] }}</td>
                            <td>{{ $order['items'] }}</td>
                            <td><strong>{{ $order['total'] }}</strong></td>
                            <td><span class="admin-status {{ $order['statusClass'] }}">{{ $order['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="admin-table-footnote"><i class="bi bi-info-circle" aria-hidden="true"></i> Order creation, status changes, and fulfillment are not connected.</p>
    </section>

    <section class="admin-panel admin-leads-panel">
        <div class="admin-panel-heading">
            <div><h2>Customer leads</h2><p>Example enquiries for a future lead follow-up workflow.</p></div>
            <span class="admin-status status-neutral">Sample data</span>
        </div>
        <div class="admin-lead-list">
            @foreach ($leads as $lead)
                <article class="admin-lead-card">
                    <span class="admin-lead-icon"><i class="bi bi-chat-left-text" aria-hidden="true"></i></span>
                    <div class="admin-lead-copy">
                        <div class="admin-lead-heading"><strong>{{ $lead['name'] }}</strong><span class="admin-status status-waiting">{{ $lead['status'] }}</span></div>
                        <h3>{{ $lead['enquiry'] }}</h3>
                        <p>{{ $lead['message'] }}</p>
                    </div>
                    <button class="admin-inline-action" type="button" disabled><i class="bi bi-arrow-return-right" aria-hidden="true"></i> Follow up unavailable</button>
                </article>
            @endforeach
        </div>
    </section>
@endsection
