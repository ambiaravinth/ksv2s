@extends('admin.layout')

@section('title', 'Products management')
@section('description', 'Review the product packs currently shown in your public catalog.')

@section('page_actions')
    <button class="admin-button" type="button" disabled><i class="bi bi-plus-lg" aria-hidden="true"></i> Add product</button>
@endsection

@section('content')
    @php
        $productPacks = [
            ['image' => 'p1.png', 'variant' => 'Dark'],
            ['image' => 'p2.png', 'variant' => 'Red'],
            ['image' => 'p3.png', 'variant' => 'Blue'],
            ['image' => 'p4.png', 'variant' => 'Green'],
            ['image' => 'p5.png', 'variant' => 'Golden'],
        ];
    @endphp

    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-box-seam" aria-hidden="true"></i></span><span><small>Catalog packs</small><strong>5 variants</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-currency-rupee" aria-hidden="true"></i></span><span><small>Listed pack price</small><strong>₹5.00</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-bag-check" aria-hidden="true"></i></span><span><small>Pack size</small><strong>35 g</strong></span></article>
    </div>

    <section class="admin-panel admin-table-panel">
        <div class="admin-panel-heading">
            <div><h2>Catalog products</h2><p>Honeycomb flavor chips · natural honey and spice</p></div>
            <span class="admin-status status-live"><i class="bi bi-check-circle" aria-hidden="true"></i> Listed on website</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table product-admin-table">
                <thead><tr><th>Product</th><th>Pack color</th><th>Pack size</th><th>Price</th><th>Listing</th></tr></thead>
                <tbody>
                    @foreach ($productPacks as $pack)
                        <tr>
                            <td><span class="admin-product-cell"><img src="{{ asset('styles/images/product/' . $pack['image']) }}" alt=""><span><strong>Honeycomb Flavor Chips</strong><small>TKINGS · Natural honey &amp; spice</small></span></span></td>
                            <td>{{ $pack['variant'] }}</td>
                            <td>35 g</td>
                            <td><strong>₹5.00</strong></td>
                            <td><span class="admin-status status-live">Listed</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="admin-table-footnote"><i class="bi bi-info-circle" aria-hidden="true"></i> Product editing and inventory tracking are not connected in this preview.</p>
    </section>
@endsection
