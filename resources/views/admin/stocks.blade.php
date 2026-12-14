@extends('admin.layout')

@section('title', 'Stocks')
@section('description', 'Manage raw-material quantities and reorder levels.')

@section('page_actions')
    <button class="admin-button" id="open-stock-update" type="button" @disabled($allStockItems->isEmpty())>
        <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Update stock
    </button>
@endsection

@section('content')
    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-boxes" aria-hidden="true"></i></span><span><small>Total materials</small><strong>{{ $stockItemCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span><span><small>At or below reorder level</small><strong>{{ $reorderCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-rulers" aria-hidden="true"></i></span><span><small>Tracked units</small><strong>{{ $unitCount }}</strong></span></article>
    </div>

    <dialog class="stock-update-dialog" id="stock-update-dialog" aria-labelledby="stock-update-title" aria-describedby="stock-update-description">
        <div class="stock-update-dialog-shell">
            <div class="stock-update-dialog-heading">
                <span class="stock-update-heading-icon" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
                <div class="stock-update-heading-copy">
                    <p class="stock-update-eyebrow">Inventory adjustment</p>
                    <h2 id="stock-update-title">Update stock quantity</h2>
                    <p id="stock-update-description">Find a material, check its current quantity, and enter the updated amount.</p>
                </div>
                <button class="stock-update-close" id="close-stock-update" type="button" aria-label="Close update stock dialog">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <form class="stock-update-form" method="post" action="{{ route('admin.stocks.quantity') }}">
                @csrf
                @method('PATCH')
                <div class="admin-user-field">
                    <label for="stock-item-search">Select material</label>
                    <input
                        id="stock-item-search"
                        name="stock_item_label"
                        type="search"
                        role="combobox"
                        aria-autocomplete="list"
                        aria-haspopup="listbox"
                        aria-expanded="false"
                        aria-controls="stock-item-listbox"
                        value="{{ old('stock_item_label') }}"
                        placeholder="Search materials by name, category, or unit"
                        autocomplete="off"
                        required
                    >
                    <div class="stock-material-picker" id="stock-material-picker">
                        <div class="stock-material-results" id="stock-item-listbox" role="listbox" aria-label="Stock materials" hidden>
                            @forelse ($allStockItems as $stockItem)
                                <div
                                    class="stock-material-option"
                                    id="stock-option-{{ $stockItem->id }}"
                                    role="option"
                                    aria-selected="false"
                                    data-stock-item-id="{{ $stockItem->id }}"
                                    data-stock-item-label="{{ $stockItem->name }} - {{ $stockItem->category }} ({{ $stockItem->unit }})"
                                    data-search="{{ $stockItem->name }} {{ $stockItem->category }} {{ $stockItem->unit }} {{ $stockItem->name }} - {{ $stockItem->category }} ({{ $stockItem->unit }})"
                                    data-quantity="{{ $stockItem->quantity }}"
                                    data-unit="{{ $stockItem->unit }}"
                                >
                                    <span class="stock-material-option-name">
                                        <strong>{{ $stockItem->name }}</strong>
                                        <small>{{ $stockItem->category }}</small>
                                    </span>
                                    <span class="stock-material-option-quantity">{{ number_format((float) $stockItem->quantity, 3) }} {{ $stockItem->unit }}</span>
                                </div>
                            @empty
                                <p class="stock-material-no-results">No materials are available to update.</p>
                            @endforelse
                            <p class="stock-material-no-results" id="stock-material-no-results" hidden>No matching materials found.</p>
                        </div>
                    </div>
                    <small class="stock-select-help">Type to filter by material name, category, or unit.</small>
                    @error('stock_item_id', 'stockQuantity')<small class="admin-field-error">{{ $message }}</small>@enderror
                </div>
                <input id="stock-item-id" name="stock_item_id" type="hidden" value="{{ old('stock_item_id') }}">

                <div class="stock-current-quantity" aria-live="polite">
                    <span class="stock-current-icon" aria-hidden="true"><i class="bi bi-boxes"></i></span>
                    <span class="stock-current-copy">
                        <small>Current available quantity</small>
                        <strong id="current-stock-quantity">Select a material</strong>
                    </span>
                </div>

                <label class="admin-user-field" for="new-stock-quantity">
                    <span>New quantity</span>
                    <input
                        id="new-stock-quantity"
                        name="quantity"
                        type="number"
                        value="{{ old('quantity') }}"
                        min="0"
                        max="999999999.999"
                        step="0.001"
                        placeholder="Enter the updated quantity"
                        required
                    >
                    @error('quantity', 'stockQuantity')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>

                <div class="stock-update-actions">
                    <button class="admin-button admin-button-light" id="cancel-stock-update" type="button">Cancel</button>
                    <button class="admin-button" id="submit-stock-update" type="submit" disabled>
                        <i class="bi bi-check-lg" aria-hidden="true"></i> Update quantity
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <section class="admin-panel admin-user-create-panel" id="add-stock-item">
        <div class="admin-panel-heading">
            <div><h2>Add a material</h2><p>Enter the current quantity and the minimum quantity that should trigger a reorder.</p></div>
        </div>

        <form class="admin-user-form admin-product-form" method="post" action="{{ route('admin.stocks.store') }}">
            @csrf
            <div class="admin-user-form-grid">
                <label class="admin-user-field">
                    <span>Material name</span>
                    <input name="name" type="text" value="{{ old('name') }}" maxlength="150" required>
                    @error('name', 'createStockItem')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Category</span>
                    <input name="category" type="text" value="{{ old('category') }}" maxlength="80" required>
                    @error('category', 'createStockItem')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Quantity on hand</span>
                    <input name="quantity" type="number" value="{{ old('quantity') }}" min="0" max="999999999.999" step="0.001" required>
                    @error('quantity', 'createStockItem')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Unit</span>
                    <input name="unit" type="text" value="{{ old('unit') }}" maxlength="20" placeholder="e.g. kg, L, bags" required>
                    @error('unit', 'createStockItem')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Reorder at</span>
                    <input name="reorder_level" type="number" value="{{ old('reorder_level') }}" min="0" max="999999999.999" step="0.001" required>
                    @error('reorder_level', 'createStockItem')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
            </div>
            <button class="admin-button" type="submit"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add material</button>
        </form>
    </section>

    <section class="admin-panel admin-table-panel admin-stocks-panel">
        <div class="admin-panel-heading">
            <div><h2>Raw materials</h2><p>Stock status is based on the on-hand quantity compared with the reorder level.</p></div>
            <span class="admin-status status-neutral">{{ $stockItemCount }} materials</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table stock-admin-table">
                <thead><tr><th>Material</th><th>Category</th><th>On hand</th><th>Reorder at</th><th>Status</th><th>Manage</th></tr></thead>
                <tbody>
                    @forelse ($stockItems as $stockItem)
                        <tr>
                            <td><strong>{{ $stockItem->name }}</strong></td>
                            <td>{{ $stockItem->category }}</td>
                            <td><span class="stock-quantity">{{ number_format((float) $stockItem->quantity, 3) }} <small>{{ $stockItem->unit }}</small></span></td>
                            <td>{{ number_format((float) $stockItem->reorder_level, 3) }} {{ $stockItem->unit }}</td>
                            <td><span class="admin-status {{ $stockItem->statusClass() }}">{{ $stockItem->statusLabel() }}</span></td>
                            <td>
                                <details class="admin-user-actions" @if ($errors->getBag('stock-item-'.$stockItem->id)->any()) open @endif>
                                    <summary>Manage</summary>
                                    <div class="admin-user-action-panel admin-product-action-panel">
                                        <form class="admin-user-inline-form admin-product-edit-form" method="post" action="{{ route('admin.stocks.update', $stockItem) }}">
                                            @csrf
                                            @method('PUT')
                                            <strong>Edit material</strong>
                                            <label class="admin-user-field"><span>Material name</span><input name="name" type="text" value="{{ old('stockItems.'.$stockItem->id.'.name', $stockItem->name) }}" maxlength="150" required>@error('name', 'stock-item-'.$stockItem->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Category</span><input name="category" type="text" value="{{ old('stockItems.'.$stockItem->id.'.category', $stockItem->category) }}" maxlength="80" required>@error('category', 'stock-item-'.$stockItem->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Quantity on hand</span><input name="quantity" type="number" value="{{ old('stockItems.'.$stockItem->id.'.quantity', $stockItem->quantity) }}" min="0" max="999999999.999" step="0.001" required>@error('quantity', 'stock-item-'.$stockItem->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Unit</span><input name="unit" type="text" value="{{ old('stockItems.'.$stockItem->id.'.unit', $stockItem->unit) }}" maxlength="20" required>@error('unit', 'stock-item-'.$stockItem->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <label class="admin-user-field"><span>Reorder at</span><input name="reorder_level" type="number" value="{{ old('stockItems.'.$stockItem->id.'.reorder_level', $stockItem->reorder_level) }}" min="0" max="999999999.999" step="0.001" required>@error('reorder_level', 'stock-item-'.$stockItem->id)<small class="admin-field-error">{{ $message }}</small>@enderror</label>
                                            <button class="admin-button admin-button-light" type="submit">Save changes</button>
                                        </form>

                                        <form class="admin-product-delete-form" method="post" action="{{ route('admin.stocks.destroy', $stockItem) }}" onsubmit="return confirm('Remove this stock material?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-button admin-button-danger" type="submit"><i class="bi bi-trash" aria-hidden="true"></i> Remove material</button>
                                        </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty-cell" colspan="6">No stock materials yet. Add one above to begin tracking inventory.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">
            {{ $stockItems->links('vendor.pagination.admin') }}
        </div>
        <p class="admin-table-footnote"><i class="bi bi-info-circle" aria-hidden="true"></i> Materials at or below their reorder quantity are flagged for reorder.</p>
    </section>

    <script>
        (() => {
            const dialog = document.getElementById('stock-update-dialog');
            const openButton = document.getElementById('open-stock-update');
            const searchInput = document.getElementById('stock-item-search');
            const picker = document.getElementById('stock-material-picker');
            const listbox = document.getElementById('stock-item-listbox');
            const options = Array.from(listbox.querySelectorAll('[role="option"]'));
            const noResults = document.getElementById('stock-material-no-results');
            const stockItemId = document.getElementById('stock-item-id');
            const currentQuantity = document.getElementById('current-stock-quantity');
            const newQuantity = document.getElementById('new-stock-quantity');
            const submitButton = document.getElementById('submit-stock-update');
            let filteredOptions = [];
            let activeOptionIndex = -1;

            function closeResults() {
                listbox.hidden = true;
                searchInput.setAttribute('aria-expanded', 'false');
                searchInput.removeAttribute('aria-activedescendant');
                activeOptionIndex = -1;
                options.forEach((option) => option.classList.remove('is-active'));
            }

            function showResults(query = searchInput.value) {
                const normalizedQuery = query.trim().toLowerCase();
                filteredOptions = options.filter((option) => {
                    const matches = option.dataset.search.toLowerCase().includes(normalizedQuery);
                    option.hidden = !matches;

                    return matches;
                });
                noResults.hidden = filteredOptions.length > 0;
                listbox.hidden = false;
                searchInput.setAttribute('aria-expanded', 'true');
                activeOptionIndex = -1;
                searchInput.removeAttribute('aria-activedescendant');
                options.forEach((option) => option.classList.remove('is-active'));
            }

            function selectStockItem(option, preserveQuantity = false) {
                stockItemId.value = option.dataset.stockItemId;
                searchInput.value = option.dataset.stockItemLabel;
                currentQuantity.textContent = `${Number(option.dataset.quantity).toFixed(3)} ${option.dataset.unit}`;
                submitButton.disabled = false;
                options.forEach((item) => item.setAttribute('aria-selected', String(item === option)));

                if (!preserveQuantity) {
                    newQuantity.value = '';
                }

                closeResults();
                newQuantity.focus();
            }

            function setActiveOption(index) {
                if (filteredOptions.length === 0) {
                    return;
                }

                activeOptionIndex = (index + filteredOptions.length) % filteredOptions.length;
                const activeOption = filteredOptions[activeOptionIndex];
                options.forEach((option) => option.classList.toggle('is-active', option === activeOption));
                searchInput.setAttribute('aria-activedescendant', activeOption.id);
                activeOption.scrollIntoView({ block: 'nearest' });
            }

            openButton.addEventListener('click', () => {
                dialog.showModal();
                searchInput.focus();
                showResults();
            });

            document.getElementById('close-stock-update').addEventListener('click', () => dialog.close());
            document.getElementById('cancel-stock-update').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
            searchInput.addEventListener('input', () => {
                stockItemId.value = '';
                currentQuantity.textContent = 'Select a material';
                newQuantity.value = '';
                submitButton.disabled = true;
                options.forEach((option) => option.setAttribute('aria-selected', 'false'));
                showResults();
            });
            searchInput.addEventListener('focus', () => showResults());
            searchInput.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    if (listbox.hidden) {
                        showResults();
                    }
                    setActiveOption(activeOptionIndex + 1);
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    if (listbox.hidden) {
                        showResults();
                    }
                    setActiveOption(activeOptionIndex < 0 ? filteredOptions.length - 1 : activeOptionIndex - 1);
                } else if (event.key === 'Enter' && !listbox.hidden) {
                    event.preventDefault();
                    if (activeOptionIndex >= 0) {
                        selectStockItem(filteredOptions[activeOptionIndex]);
                    } else if (filteredOptions.length === 1) {
                        selectStockItem(filteredOptions[0]);
                    }
                } else if (event.key === 'Escape' && !listbox.hidden) {
                    event.preventDefault();
                    closeResults();
                }
            });
            listbox.addEventListener('click', (event) => {
                const option = event.target.closest('[role="option"]');
                if (option) {
                    selectStockItem(option);
                }
            });
            document.addEventListener('click', (event) => {
                if (!picker.contains(event.target) && event.target !== searchInput) {
                    closeResults();
                }
            });

            const previouslySelectedOption = options.find((option) => option.dataset.stockItemId === stockItemId.value);
            if (previouslySelectedOption) {
                selectStockItem(previouslySelectedOption, true);
            }

            @if ($errors->getBag('stockQuantity')->any())
                dialog.showModal();
                if (previouslySelectedOption) {
                    newQuantity.focus();
                } else {
                    searchInput.focus();
                }
            @endif
        })();
    </script>
@endsection
