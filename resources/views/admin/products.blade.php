@extends('admin.layout')

@section('title', 'Products management')
@section('description', 'Add, update, and remove products shown in the public catalog.')

@section('page_actions')
    <a class="admin-button" href="#add-product"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add product</a>
@endsection

@section('content')
    @if (session('status'))
        <div class="admin-data-notice admin-data-notice-success" role="status">{{ session('status') }}</div>
    @endif

    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-box-seam" aria-hidden="true"></i></span><span><small>Total products</small><strong>{{ $products->total() }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-eye" aria-hidden="true"></i></span><span><small>Visible in catalog</small><strong>{{ $activeProductCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-eye-slash" aria-hidden="true"></i></span><span><small>Hidden products</small><strong>{{ $products->total() - $activeProductCount }}</strong></span></article>
    </div>

    <section class="admin-panel admin-user-create-panel" id="add-product">
        <div class="admin-panel-heading">
            <div><h2>Add a product</h2><p>Active products appear in the public Products catalog. Images are optional.</p></div>
        </div>

        @if ($errors->getBag('createProduct')->any())
            <div class="admin-data-notice admin-data-notice-error" role="alert">{{ $errors->getBag('createProduct')->first() }}</div>
        @endif

        <form class="admin-user-form admin-product-form" method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="admin-user-form-grid">
                <label class="admin-user-field">
                    <span>Product name</span>
                    <input name="name" type="text" value="{{ old('name') }}" maxlength="150" required>
                    @error('name', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Brand</span>
                    <input name="brand" type="text" value="{{ old('brand') }}" maxlength="100" required>
                    @error('brand', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Color / variant</span>
                    <input name="color" type="text" value="{{ old('color') }}" maxlength="60" required>
                    @error('color', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Pack size</span>
                    <input name="pack_size" type="text" value="{{ old('pack_size') }}" maxlength="40" placeholder="e.g. 35 g" required>
                    @error('pack_size', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Price (₹)</span>
                    <input name="price" type="number" value="{{ old('price') }}" min="0.01" max="9999999.99" step="0.01" required>
                    @error('price', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Sort order</span>
                    <input name="sort_order" type="number" value="{{ old('sort_order', 0) }}" min="0" max="999999" step="1">
                    @error('sort_order', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field admin-product-description">
                    <span>Description</span>
                    <textarea name="description" rows="3" maxlength="2000" required>{{ old('description') }}</textarea>
                    @error('description', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Product image (optional)</span>
                    <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
                    <small class="admin-product-help">JPG, PNG, or WebP; maximum 5 MB.</small>
                    @error('image', 'createProduct')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-product-active">
                    <input name="is_active" type="checkbox" value="1" @checked(old('is_active', true))>
                    <span>Show this product in the public catalog</span>
                </label>
            </div>
            <button class="admin-button" type="submit"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add product</button>
        </form>
    </section>

    <section class="admin-panel admin-table-panel">
        <div class="admin-panel-heading">
            <div><h2>Catalog products</h2><p>Changes to active products are reflected on the public Products page.</p></div>
            <span class="admin-status status-neutral">{{ $products->total() }} products</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table admin-products-table">
                <thead><tr><th>Product</th><th>Color</th><th>Pack size</th><th>Price</th><th>Status</th><th>Manage</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <span class="admin-product-cell">
                                    <img src="{{ $product->imageUrl() }}" alt="">
                                    <span><strong>{{ $product->name }}</strong><small>{{ $product->brand }}</small></span>
                                </span>
                            </td>
                            <td>{{ $product->color }}</td>
                            <td>{{ $product->pack_size }}</td>
                            <td><strong>₹{{ number_format((float) $product->price, 2) }}</strong></td>
                            <td>
                                @if ($product->is_active)
                                    <span class="admin-status status-live">Visible</span>
                                @else
                                    <span class="admin-status status-neutral">Hidden</span>
                                @endif
                            </td>
                            <td>
                                <details class="admin-user-actions">
                                    <summary>Manage</summary>
                                    <div class="admin-user-action-panel admin-product-action-panel">
                                        <form class="admin-user-inline-form admin-product-edit-form" method="post" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <strong>Edit product</strong>
                                            @if ($errors->getBag('product-'.$product->id)->any())
                                                <div class="admin-data-notice admin-data-notice-error" role="alert">{{ $errors->getBag('product-'.$product->id)->first() }}</div>
                                            @endif
                                            <label class="admin-user-field"><span>Product name</span><input name="name" type="text" value="{{ old('product.'.$product->id.'.name', $product->name) }}" maxlength="150" required>@error('name', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Brand</span><input name="brand" type="text" value="{{ old('product.'.$product->id.'.brand', $product->brand) }}" maxlength="100" required>@error('brand', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Color / variant</span><input name="color" type="text" value="{{ old('product.'.$product->id.'.color', $product->color) }}" maxlength="60" required>@error('color', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Pack size</span><input name="pack_size" type="text" value="{{ old('product.'.$product->id.'.pack_size', $product->pack_size) }}" maxlength="40" required>@error('pack_size', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Price (₹)</span><input name="price" type="number" value="{{ old('product.'.$product->id.'.price', $product->price) }}" min="0.01" max="9999999.99" step="0.01" required>@error('price', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Sort order</span><input name="sort_order" type="number" value="{{ old('product.'.$product->id.'.sort_order', $product->sort_order) }}" min="0" max="999999" step="1">@error('sort_order', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Description</span><textarea name="description" rows="3" maxlength="2000" required>{{ old('product.'.$product->id.'.description', $product->description) }}</textarea>@error('description', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Replace image (optional)</span><input name="image" type="file" accept=".jpg,.jpeg,.png,.webp">@error('image', 'product-'.$product->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-product-active"><input name="is_active" type="checkbox" value="1" @checked(old('product.'.$product->id.'.is_active', $product->is_active))><span>Visible in public catalog</span></label>
                                            <button class="admin-button admin-button-light" type="submit">Save changes</button>
                                        </form>

                                        <form class="admin-product-delete-form" method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Permanently delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-button admin-button-danger" type="submit"><i class="bi bi-trash" aria-hidden="true"></i> Delete product</button>
                                        </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty-cell" colspan="6">No products have been added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </section>
@endsection
