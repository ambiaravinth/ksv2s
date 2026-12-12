@extends('admin.layout')

@section('title', 'Stocks')
@section('description', 'Preview raw-material stock tracking for a food business.')

@section('page_actions')
    <button class="admin-button" type="button" disabled><i class="bi bi-plus-lg" aria-hidden="true"></i> Add material</button>
@endsection

@section('content')
    @php
        $materials = [
            ['name' => 'Raw honey', 'category' => 'Sweetener', 'quantity' => '8.0', 'unit' => 'kg', 'reorder' => '3.0 kg', 'level' => 78, 'status' => 'In stock', 'statusClass' => 'status-live'],
            ['name' => 'Dried red chilies', 'category' => 'Spice', 'quantity' => '4.5', 'unit' => 'kg', 'reorder' => '5.0 kg', 'level' => 42, 'status' => 'Low stock', 'statusClass' => 'status-waiting'],
            ['name' => 'Turmeric powder', 'category' => 'Spice', 'quantity' => '7.0', 'unit' => 'kg', 'reorder' => '4.0 kg', 'level' => 71, 'status' => 'In stock', 'statusClass' => 'status-live'],
            ['name' => 'Black pepper', 'category' => 'Spice', 'quantity' => '1.8', 'unit' => 'kg', 'reorder' => '2.0 kg', 'level' => 24, 'status' => 'Reorder', 'statusClass' => 'status-low'],
            ['name' => 'Coriander seeds', 'category' => 'Spice', 'quantity' => '10.0', 'unit' => 'kg', 'reorder' => '4.0 kg', 'level' => 83, 'status' => 'In stock', 'statusClass' => 'status-live'],
            ['name' => 'Vegetable cooking oil', 'category' => 'Cooking oil', 'quantity' => '15.0', 'unit' => 'L', 'reorder' => '6.0 L', 'level' => 66, 'status' => 'In stock', 'statusClass' => 'status-live'],
        ];
    @endphp

    <div class="admin-data-notice">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <span><strong>Temporary examples:</strong> Ingredients and quantities are illustrative only. Confirm your actual recipe, units, and stock before using inventory data.</span>
    </div>

    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-boxes" aria-hidden="true"></i></span><span><small>Example materials</small><strong>6 items</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span><span><small>At or below reorder level</small><strong>2 examples</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-rulers" aria-hidden="true"></i></span><span><small>Tracked units</small><strong>kg and liters</strong></span></article>
    </div>

    <section class="admin-panel admin-table-panel admin-stocks-panel">
        <div class="admin-panel-heading">
            <div><h2>Raw materials</h2><p>Sample food ingredients with example reorder levels.</p></div>
            <span class="admin-status status-neutral">Sample data</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table stock-admin-table">
                <thead><tr><th>Material</th><th>Category</th><th>On hand</th><th>Reorder at</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($materials as $material)
                        <tr>
                            <td><strong>{{ $material['name'] }}</strong></td>
                            <td>{{ $material['category'] }}</td>
                            <td>
                                <span class="stock-quantity">{{ $material['quantity'] }} <small>{{ $material['unit'] }}</small></span>
                                <span class="stock-level"><span class="{{ $material['statusClass'] }}" style="width: {{ $material['level'] }}%"></span></span>
                            </td>
                            <td>{{ $material['reorder'] }}</td>
                            <td><span class="admin-status {{ $material['statusClass'] }}">{{ $material['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="admin-table-footnote"><i class="bi bi-info-circle" aria-hidden="true"></i> Stock adjustments, supplier records, and reorder notifications are not connected.</p>
    </section>
@endsection
