<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351d13">
    <meta name="description" content="Explore the product catalog from {{ $siteSettings->store_name }}.">
    <title>Products | {{ $siteSettings->store_name }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/products.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/toast.css') }}">
</head>
<body>
    <div class="announcement">
        <span><i class="bi bi-stars" aria-hidden="true"></i> {{ $siteSettings->announcement }}</span>
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings->store_name }} home">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>

            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
                <a class="nav-link" href="{{ route('home') }}#featured">Featured</a>
                <a class="nav-link active" href="{{ route('products') }}" aria-current="page">Products</a>
                <a class="nav-link" href="{{ route('home') }}#story">Our story</a>
            </nav>

            @include('partials.auth-session-action')

            <details class="mobile-navigation">
                <summary aria-label="Open navigation menu"><i class="bi bi-list" aria-hidden="true"></i></summary>
                <nav aria-label="Mobile navigation">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('home') }}#featured">Featured</a>
                    <a href="{{ route('products') }}" aria-current="page">Products</a>
                    <a href="{{ route('home') }}#story">Our story</a>
                </nav>
            </details>
        </div>
    </header>

    @guest
        @include('partials.auth-dialog')
    @endguest

    <main>
        <section class="products-hero" aria-labelledby="products-title">
            <div class="products-hero-inner">
                <p class="eyebrow"><span></span> A little something special</p>
                <h1 id="products-title">Find your<br><em>favorite pack.</em></h1>
                <p>Discover our products and find something delicious to enjoy.</p>
                <a class="products-hero-link" href="#catalog">Explore our products <i class="bi bi-arrow-down" aria-hidden="true"></i></a>
            </div>
        </section>

        <section class="catalog-section" id="catalog" aria-labelledby="catalog-title">
            <div class="catalog-heading">
                <div>
                    <p class="eyebrow eyebrow-dark">{{ $siteSettings->store_name }}</p>
                    <h2 id="catalog-title">Our <em>products</em></h2>
                    <p>Browse the current product catalog.</p>
                </div>
                <span class="catalog-assurance"><i class="bi bi-heart-fill" aria-hidden="true"></i> Made with love</span>
            </div>

            <div class="catalog-layout">
                <aside class="catalog-filters" aria-label="Filter products">
                    <div class="filter-heading">
                        <h3><i class="bi bi-sliders" aria-hidden="true"></i> Filter products</h3>
                        <button class="filter-reset" id="filter-reset" type="button">Reset</button>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label" for="product-search">Search</label>
                        <div class="catalog-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input id="product-search" type="search" placeholder="Search products" autocomplete="off">
                        </div>
                    </div>

                    <fieldset class="filter-group filter-categories">
                        <legend class="filter-label">Category</legend>
                        @foreach ($categories as $category)
                            <label class="category-option">
                                <input type="checkbox" name="product-category" value="{{ \Illuminate\Support\Str::slug($category) }}">
                                <span>{{ $category }}</span>
                            </label>
                        @endforeach
                    </fieldset>

                    <div class="filter-group">
                        <label class="filter-label" for="price-limit">Maximum price</label>
                        <input class="price-range" id="price-limit" type="range" min="0" max="{{ number_format($maximumPrice, 2, '.', '') }}" step="0.01" value="{{ number_format($maximumPrice, 2, '.', '') }}" @disabled($products->isEmpty())>
                        <div class="price-range-labels">
                            <span>₹0</span>
                            <output id="price-limit-value" for="price-limit">Up to ₹{{ number_format($maximumPrice, 2) }}</output>
                        </div>
                    </div>

                    <p class="filter-note"><i class="bi bi-info-circle" aria-hidden="true"></i> Product details and prices are provided by the store.</p>
                </aside>

                <div class="catalog-results">
                    <div class="catalog-toolbar">
                        <p id="catalog-count" aria-live="polite">Showing {{ $products->count() }} {{ $products->count() === 1 ? 'product' : 'products' }}</p>
                        <label class="sort-control" for="catalog-sort">
                            <span>Sort by</span>
                            <select id="catalog-sort">
                                <option value="featured">Featured</option>
                                <option value="name-asc">Name: A to Z</option>
                                <option value="name-desc">Name: Z to A</option>
                                <option value="price-asc">Price: low to high</option>
                                <option value="price-desc">Price: high to low</option>
                            </select>
                        </label>
                    </div>

                    <div class="catalog-grid" id="catalog-grid">
                        @foreach ($products as $product)
                            <article
                                class="catalog-card"
                                data-order="{{ $product->sort_order }}"
                                data-category="{{ \Illuminate\Support\Str::slug($product->color) }}"
                                data-category-label="{{ $product->color }}"
                                data-price="{{ $product->price }}"
                                data-name="{{ $product->brand }} {{ $product->name }} {{ $product->color }} {{ $product->pack_size }} {{ $product->description }}">
                                <div class="catalog-card-image">
                                    <span class="pack-category-label">{{ $product->color }}</span>
                                    <img
                                        src="{{ $product->imageUrl() }}"
                                        alt="{{ $product->brand }} {{ $product->name }}, category {{ $product->color }}, {{ $product->pack_size }} pack"
                                        loading="lazy">
                                </div>
                                <div class="catalog-card-body">
                                    <p class="catalog-brand">{{ $product->brand }} <span>·</span> {{ $product->pack_size }}</p>
                                    <h3>{{ $product->name }}</h3>
                                    <p class="catalog-description">{{ $product->description }}</p>
                                    <div class="catalog-tags">
                                        <span><i class="bi bi-tag" aria-hidden="true"></i> Category: {{ $product->color }}</span>
                                        <span><i class="bi bi-box-seam" aria-hidden="true"></i> {{ $product->pack_size }}</span>
                                    </div>
                                    <div class="catalog-price">
                                        <strong>₹{{ number_format((float) $product->price, 2) }}</strong>
                                        <span>Price per pack</span>
                                    </div>
                                    @include('partials.product-purchase-actions', ['product' => $product])
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <p class="catalog-empty" id="catalog-empty" @if ($products->isNotEmpty()) hidden @endif>No products match these filters. Try changing your search or filters.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="{{ route('home') }}">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>
            <p>{{ $siteSettings->tagline }}</p>
            @include('partials.store-contact')
            @include('partials.social-links')
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $siteSettings->store_name }}</span>
                <a href="#catalog">Back to products <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>

    <script>
        const mobileNavigation = document.querySelector('.mobile-navigation');
        const mobileNavigationSummary = mobileNavigation.querySelector('summary');

        mobileNavigation.addEventListener('toggle', () => {
            mobileNavigationSummary.setAttribute(
                'aria-label',
                mobileNavigation.open ? 'Close navigation menu' : 'Open navigation menu'
            );
        });

        mobileNavigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileNavigation.open = false;
            });
        });

        const catalogGrid = document.getElementById('catalog-grid');
        const productCards = Array.from(catalogGrid.querySelectorAll('.catalog-card'));
        const searchInput = document.getElementById('product-search');
        const categoryFilters = document.querySelectorAll('input[name="product-category"]');
        const priceLimit = document.getElementById('price-limit');
        const priceLimitValue = document.getElementById('price-limit-value');
        const sortSelect = document.getElementById('catalog-sort');
        const catalogCount = document.getElementById('catalog-count');
        const catalogEmpty = document.getElementById('catalog-empty');

        function updateCatalog() {
            const searchTerm = searchInput.value.trim().toLowerCase();
            const selectedCategories = Array.from(categoryFilters)
                .filter((filter) => filter.checked)
                .map((filter) => filter.value);
            const maximumPrice = Number(priceLimit.value);
            const sortOrder = sortSelect.value;
            const sortedCards = productCards.slice().sort((first, second) => {
                const firstName = first.dataset.name.toLowerCase();
                const secondName = second.dataset.name.toLowerCase();
                const categoryOrder = first.dataset.categoryLabel.localeCompare(second.dataset.categoryLabel);
                const priceDifference = Number(first.dataset.price) - Number(second.dataset.price);

                if (sortOrder === 'name-asc') return firstName.localeCompare(secondName) || categoryOrder;
                if (sortOrder === 'name-desc') return secondName.localeCompare(firstName) || -categoryOrder;
                if (sortOrder === 'price-asc') return priceDifference || categoryOrder;
                if (sortOrder === 'price-desc') return -priceDifference || -categoryOrder;
                return Number(first.dataset.order) - Number(second.dataset.order);
            });
            let visibleCount = 0;

            sortedCards.forEach((card) => {
                const matchesSearch = card.dataset.name.toLowerCase().includes(searchTerm);
                const matchesCategory = selectedCategories.length === 0 || selectedCategories.includes(card.dataset.category);
                const matchesPrice = Number(card.dataset.price) <= maximumPrice;
                const isVisible = matchesSearch && matchesCategory && matchesPrice;

                card.hidden = !isVisible;
                if (isVisible) visibleCount += 1;
                catalogGrid.appendChild(card);
            });

            catalogCount.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'product' : 'products'}`;
            catalogEmpty.hidden = visibleCount > 0;
            priceLimitValue.textContent = `Up to ₹${new Intl.NumberFormat('en-IN', { maximumFractionDigits: 2 }).format(maximumPrice)}`;
        }

        searchInput.addEventListener('input', updateCatalog);
        categoryFilters.forEach((filter) => filter.addEventListener('change', updateCatalog));
        priceLimit.addEventListener('input', updateCatalog);
        sortSelect.addEventListener('change', updateCatalog);

        document.getElementById('filter-reset').addEventListener('click', () => {
            searchInput.value = '';
            categoryFilters.forEach((filter) => {
                filter.checked = false;
            });
            priceLimit.value = priceLimit.max;
            sortSelect.value = 'featured';
            updateCatalog();
        });

        updateCatalog();
    </script>
    <script src="{{ asset('styles/auth-dialog.js') }}"></script>
    @include('partials.app-loader')
    @include('partials.toasts')
</body>
</html>
