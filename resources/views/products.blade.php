<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351d13">
    <meta name="description" content="Explore TKINGS honeycomb flavor chips in five colorful 35 g packs.">
    <title>Products | Kavin's V2 Samayal</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/products.css') }}">
</head>
<body>
    @php
        $productPacks = [
            ['image' => 'p1.png', 'variant' => 'Dark', 'color' => 'dark'],
            ['image' => 'p2.png', 'variant' => 'Red', 'color' => 'red'],
            ['image' => 'p3.png', 'variant' => 'Blue', 'color' => 'blue'],
            ['image' => 'p4.png', 'variant' => 'Green', 'color' => 'green'],
            ['image' => 'p5.png', 'variant' => 'Golden', 'color' => 'golden'],
        ];
    @endphp

    <div class="announcement">
        <span><i class="bi bi-stars" aria-hidden="true"></i> A taste of tradition, made with love</span>
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Kavin's V2 Samayal home">
                <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                <span class="brand-name">Kavin's <strong>V2 Samayal</strong></span>
            </a>

            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
                <a class="nav-link" href="{{ route('home') }}#featured">Featured</a>
                <a class="nav-link active" href="{{ route('products') }}" aria-current="page">Products</a>
                <a class="nav-link" href="{{ route('home') }}#story">Our story</a>
            </nav>

            <button class="sign-in-link" type="button" data-auth-open="login" aria-haspopup="dialog">
                <i class="bi bi-person" aria-hidden="true"></i>
                <span>Sign in</span>
            </button>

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

    @include('partials.auth-dialog')

    <main>
        <section class="products-hero" aria-labelledby="products-title">
            <div class="products-hero-inner">
                <p class="eyebrow"><span></span> A little something special</p>
                <h1 id="products-title">Find your<br><em>favorite pack.</em></h1>
                <p>Crunchy honeycomb chips, made with natural honey and spice. Pick the pack color you love.</p>
                <a class="products-hero-link" href="#catalog">Explore all packs <i class="bi bi-arrow-down" aria-hidden="true"></i></a>
            </div>
        </section>

        <section class="catalog-section" id="catalog" aria-labelledby="catalog-title">
            <div class="catalog-heading">
                <div>
                    <p class="eyebrow eyebrow-dark">TKINGS · 35 g</p>
                    <h2 id="catalog-title">Honeycomb <em>flavor chips</em></h2>
                    <p>One delicious crunch, in five colorful packs.</p>
                </div>
                <span class="catalog-assurance"><i class="bi bi-heart-fill" aria-hidden="true"></i> Made with love</span>
            </div>

            <div class="catalog-layout">
                <aside class="catalog-filters" aria-label="Filter products">
                    <div class="filter-heading">
                        <h3><i class="bi bi-sliders" aria-hidden="true"></i> Filter packs</h3>
                        <button class="filter-reset" id="filter-reset" type="button">Reset</button>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label" for="product-search">Search</label>
                        <div class="catalog-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input id="product-search" type="search" placeholder="Search packs" autocomplete="off">
                        </div>
                    </div>

                    <fieldset class="filter-group filter-colors">
                        <legend class="filter-label">Pack color</legend>
                        @foreach ($productPacks as $pack)
                            <label class="color-option">
                                <input type="checkbox" name="pack-color" value="{{ $pack['color'] }}">
                                <span class="color-swatch swatch-{{ $pack['color'] }}" aria-hidden="true"></span>
                                <span>{{ $pack['variant'] }}</span>
                            </label>
                        @endforeach
                    </fieldset>

                    <div class="filter-group">
                        <label class="filter-label" for="price-limit">Maximum price</label>
                        <input class="price-range" id="price-limit" type="range" min="0" max="5" step="1" value="5">
                        <div class="price-range-labels">
                            <span>₹0</span>
                            <output id="price-limit-value" for="price-limit">Up to ₹5</output>
                        </div>
                    </div>

                    <p class="filter-note"><i class="bi bi-truck" aria-hidden="true"></i> 35 g pack · MRP includes all taxes</p>
                </aside>

                <div class="catalog-results">
                    <div class="catalog-toolbar">
                        <p id="catalog-count" aria-live="polite">Showing 5 packs</p>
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
                        @foreach ($productPacks as $index => $pack)
                            <article
                                class="catalog-card"
                                data-order="{{ $index }}"
                                data-color="{{ $pack['color'] }}"
                                data-color-label="{{ $pack['variant'] }}"
                                data-price="5"
                                data-name="TKINGS Honeycomb Flavor Chips {{ $pack['variant'] }} pack">
                                <div class="catalog-card-image">
                                    <span class="pack-color-label">{{ $pack['variant'] }} pack</span>
                                    <img
                                        src="{{ asset('styles/images/product/' . $pack['image']) }}"
                                        alt="TKINGS honeycomb flavor chips in a {{ strtolower($pack['variant']) }} 35 gram pack"
                                        loading="lazy">
                                </div>
                                <div class="catalog-card-body">
                                    <p class="catalog-brand">TKINGS <span>·</span> 35 g</p>
                                    <h3>Honeycomb Flavor Chips</h3>
                                    <p class="catalog-description">Crunchy chips with natural honey and spice.</p>
                                    <div class="catalog-tags">
                                        <span><i class="bi bi-flower1" aria-hidden="true"></i> 100% natural</span>
                                        <span><i class="bi bi-check-circle" aria-hidden="true"></i> Vegetarian</span>
                                    </div>
                                    <div class="catalog-price">
                                        <strong>₹5.00</strong>
                                        <span>MRP incl. of all taxes</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <p class="catalog-empty" id="catalog-empty" hidden>No packs match these filters. Try changing your search or filters.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="{{ route('home') }}">
                <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                <span class="brand-name">Kavin's <strong>V2 Samayal</strong></span>
            </a>
            <p>Traditional flavours, homemade with love.</p>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} Kavin's V2 Samayal</span>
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
        const colorFilters = document.querySelectorAll('input[name="pack-color"]');
        const priceLimit = document.getElementById('price-limit');
        const priceLimitValue = document.getElementById('price-limit-value');
        const sortSelect = document.getElementById('catalog-sort');
        const catalogCount = document.getElementById('catalog-count');
        const catalogEmpty = document.getElementById('catalog-empty');

        function updateCatalog() {
            const searchTerm = searchInput.value.trim().toLowerCase();
            const selectedColors = Array.from(colorFilters)
                .filter((filter) => filter.checked)
                .map((filter) => filter.value);
            const maximumPrice = Number(priceLimit.value);
            const sortOrder = sortSelect.value;
            const sortedCards = productCards.slice().sort((first, second) => {
                const firstName = first.dataset.name.toLowerCase();
                const secondName = second.dataset.name.toLowerCase();
                const colorOrder = first.dataset.colorLabel.localeCompare(second.dataset.colorLabel);
                const priceDifference = Number(first.dataset.price) - Number(second.dataset.price);

                if (sortOrder === 'name-asc') return firstName.localeCompare(secondName) || colorOrder;
                if (sortOrder === 'name-desc') return secondName.localeCompare(firstName) || -colorOrder;
                if (sortOrder === 'price-asc') return priceDifference || colorOrder;
                if (sortOrder === 'price-desc') return -priceDifference || -colorOrder;
                return Number(first.dataset.order) - Number(second.dataset.order);
            });
            let visibleCount = 0;

            sortedCards.forEach((card) => {
                const matchesSearch = card.dataset.name.toLowerCase().includes(searchTerm);
                const matchesColor = selectedColors.length === 0 || selectedColors.includes(card.dataset.color);
                const matchesPrice = Number(card.dataset.price) <= maximumPrice;
                const isVisible = matchesSearch && matchesColor && matchesPrice;

                card.hidden = !isVisible;
                if (isVisible) visibleCount += 1;
                catalogGrid.appendChild(card);
            });

            catalogCount.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'pack' : 'packs'}`;
            catalogEmpty.hidden = visibleCount > 0;
            priceLimitValue.textContent = `Up to ₹${maximumPrice}`;
        }

        searchInput.addEventListener('input', updateCatalog);
        colorFilters.forEach((filter) => filter.addEventListener('change', updateCatalog));
        priceLimit.addEventListener('input', updateCatalog);
        sortSelect.addEventListener('change', updateCatalog);

        document.getElementById('filter-reset').addEventListener('click', () => {
            searchInput.value = '';
            colorFilters.forEach((filter) => {
                filter.checked = false;
            });
            priceLimit.value = priceLimit.max;
            sortSelect.value = 'featured';
            updateCatalog();
        });
    </script>
    <script src="{{ asset('styles/auth-dialog.js') }}"></script>
</body>
</html>
