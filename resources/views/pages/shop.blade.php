@extends('layouts.app')

@section('title', 'Shop KovuPet — AI Smart Pet Collars, Straps & Accessories | kovupet.com')

@section('content')
<div class="bloom-page">
    {{-- 1. BLOOM EDITORIAL HERO --}}
    <section class="bm-hero">
        <div class="bloom-container">
            <h1>Shop KovuPet</h1>
            <p>Discover AI-powered smart collars, breakaway cat straps, multi-pet packs, and accessories engineered for dogs &amp; cats.</p>
        </div>
    </section>

    <section class="bloom-container">
        @if(session('shop_success'))
            <div class="alert-success" style="margin-bottom: 20px;">{{ session('shop_success') }}</div>
        @endif
        @if(session('shop_error'))
            <div class="alert-error" style="margin-bottom: 20px;">{{ session('shop_error') }}</div>
        @endif

        {{-- 2. ADVANCED SEARCH, CATEGORY, PET & SORT TOOLBAR --}}
        <div class="bm-toolbar">
            <div class="bm-toolbar-top">
                <div class="bm-search-wrap">
                    <svg class="bm-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="search"
                        id="shopSearchInput"
                        class="bm-search-input"
                        placeholder="Search collars, cat breakaway, straps, bundles..."
                        value="{{ $searchQuery }}"
                        aria-label="Search KovuPet products"
                    >
                    <button type="button" id="shopSearchClear" class="bm-search-clear {{ $searchQuery ? 'is-visible' : '' }}" aria-label="Clear search">&times;</button>
                </div>

                <div class="bm-toolbar-controls">
                    <button type="button" id="wishlistFilterBtn" class="bm-wishlist-filter-btn" aria-pressed="false">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <span>Saved (<span id="wishlistCountBadge">{{ count($wishlist) }}</span>)</span>
                    </button>

                    <select id="shopSortSelect" class="bm-select" aria-label="Sort products">
                        <option value="featured" {{ $activeSort === 'featured' ? 'selected' : '' }}>Sort: Featured</option>
                        <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="rating" {{ $activeSort === 'rating' ? 'selected' : '' }}>Top Rated</option>
                    </select>
                </div>
            </div>

            <div class="bm-filter-row">
                <div class="bm-pills" id="categoryPills" role="tablist" aria-label="Product Categories">
                    @foreach($categories as $cat)
                        <button
                            type="button"
                            class="bm-pill {{ $activeCategory === $cat ? 'is-active' : '' }}"
                            data-category="{{ $cat }}"
                        >{{ $cat }}</button>
                    @endforeach
                </div>

                <div class="bm-pills bm-pet-pills" id="petPills" aria-label="Filter by Pet">
                    @foreach(['All' => 'All Pets', 'Dogs' => 'Dogs', 'Cats' => 'Cats'] as $val => $label)
                        <button
                            type="button"
                            class="bm-pill {{ $activePet === $val ? 'is-active' : '' }}"
                            data-pet="{{ $val }}"
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bm-results-meta">
            <span>Showing <strong id="shopVisibleCount">{{ count($products) }}</strong> of {{ count($allProducts) }} products</span>
            <span>Free Express Shipping &middot; 30-Day Money-Back Guarantee &middot; Use code <strong>KOVU10</strong> for 10% off</span>
        </div>

        {{-- 3. 3-COLUMN BLOOM PRODUCT GRID --}}
        <div class="bm-grid" id="shopProductGrid">
            @foreach($allProducts as $product)
                @php
                    $isSaved = in_array($product['id'], $wishlist, true);
                    $initiallyVisible = collect($products)->contains('id', $product['id']);
                @endphp
                <article
                    class="bm-card"
                    data-product-id="{{ $product['id'] }}"
                    data-name="{{ strtolower($product['name'] . ' ' . $product['category'] . ' ' . $product['short_description'] . ' ' . $product['pet_type']) }}"
                    data-category="{{ $product['category'] }}"
                    data-pet="{{ $product['pet_type'] }}"
                    data-price="{{ $product['price'] }}"
                    data-rating="{{ $product['rating'] }}"
                    data-reviews="{{ $product['reviews_count'] }}"
                    data-saved="{{ $isSaved ? '1' : '0' }}"
                    style="{{ $initiallyVisible ? '' : 'display:none;' }}"
                >
                    <div class="bm-card__media js-parallax-media {{ $product['view_style'] ?? 'bm-style-1' }}">
                        <a href="{{ route('shop.product', $product['slug']) }}" class="bm-media-stage" aria-label="{{ $product['name'] }}">
                            <img src="{{ asset(ltrim($product['image'], '/')) }}" alt="{{ $product['name'] }}" class="bm-media-img" onerror="this.src='{{ asset('images/kovu-collar-product.jpg') }}'">
                            <span class="bm-media-sheen" aria-hidden="true"></span>
                        </a>

                        <button
                            type="button"
                            class="bm-card__wish {{ $isSaved ? 'is-saved' : '' }}"
                            data-wish-toggle="{{ $product['id'] }}"
                            aria-label="Save {{ $product['name'] }} to wishlist"
                            title="Save to wishlist"
                        >
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2.1"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </button>

                        <button
                            type="button"
                            class="bm-btn bm-btn--amber bm-card__quickview"
                            data-quickview="{{ $product['id'] }}"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            Quick View
                        </button>
                    </div>

                    <div class="bm-card__body">
                        <div class="bm-card__cat">{{ $product['category'] }} &middot; {{ $product['pet_type'] }}</div>
                        <h3 class="bm-card__title">
                            <a href="{{ route('shop.product', $product['slug']) }}">{{ $product['name'] }}</a>
                        </h3>

                        <div class="bm-card__price-row">
                            <div>
                                <span class="bm-card__price">${{ number_format($product['price'], 2) }}</span>
                                @if($product['compare_price'])
                                    <span class="bm-card__compare">${{ number_format($product['compare_price'], 2) }}</span>
                                @endif
                            </div>
                            <div class="bm-card__stars">&#9733; {{ number_format($product['rating'], 1) }} <span>({{ $product['reviews_count'] }})</span></div>
                        </div>

                        <div class="bm-card__actions">
                            <form action="{{ route('cart.add') }}" method="POST" class="js-add-to-cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="variant" value="{{ $product['variants'][0] ?? 'Standard' }}">
                                <input type="hidden" name="color" value="{{ $product['colors'][0] ?? 'Matte Obsidian' }}">
                                <button type="submit" class="bm-btn bm-btn--amber bm-btn--full">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="bm-empty" id="shopEmptyState" style="{{ count($products) > 0 ? 'display:none;' : '' }}">
            <h3 style="margin: 0 0 8px; color: var(--bm-ink);">No matching KovuPet products found</h3>
            <p style="margin: 0 0 20px; color: var(--bm-muted);">Try clearing your search or switching back to all categories.</p>
            <button type="button" id="resetFiltersBtn" class="bm-btn bm-btn--amber">Reset All Filters</button>
        </div>
    </section>

    {{-- 4. BLOOM NEWSLETTER STRIP ("Stay in the loop") --}}
    <section class="bm-newsletter">
        <div class="bloom-container">
            <h2>Stay in the loop</h2>
            <p>Get early access to new KovuPet collar straps, firmware drops, and exclusive pet-parent discounts.</p>
            <form action="{{ route('lead.submit') }}#free-guide" method="POST" class="bm-newsletter-form">
                @csrf
                <input type="hidden" name="first_name" value="Shop Subscriber">
                <input type="hidden" name="pet_name" value="My Pet">
                <input type="hidden" name="goal" value="Shop updates & exclusive offers">
                <input type="email" name="email" class="bm-newsletter-input" placeholder="Enter your email address..." required aria-label="Email address">
                <button type="submit" class="bm-newsletter-submit" aria-label="Subscribe">&rarr;</button>
            </form>
        </div>
    </section>
</div>

{{-- QUICK VIEW MODAL --}}
<div class="bm-backdrop" id="shopBackdrop"></div>

<div class="bm-modal" id="quickViewModal" role="dialog" aria-modal="true" aria-labelledby="qvTitle">
    <div class="bm-modal-grid">
        <div style="border-radius: 16px; overflow: hidden; border: 1px solid var(--bm-border); background: var(--bm-subtle); aspect-ratio: 1/1;">
            <img id="qvImage" src="" alt="" style="width:100%; height:100%; object-fit:cover; display:block;">
        </div>
        <div style="display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:start; gap:12px;">
                <span id="qvCategory" class="bm-card__cat" style="margin:0;"></span>
                <button type="button" id="qvClose" class="bm-btn bm-btn--ghost" style="padding:4px 10px; font-size:1.3rem;" aria-label="Close quick view">&times;</button>
            </div>
            <h2 id="qvTitle" style="font-size:1.45rem; font-weight:800; margin:6px 0 8px; color:var(--bm-ink);"></h2>
            <div id="qvRating" class="bm-pdp-rating" style="margin-bottom:10px;"></div>
            <div id="qvPrice" style="font-size:1.5rem; font-weight:800; color:var(--bm-ink); margin-bottom:12px;"></div>
            <p id="qvDesc" style="font-size:0.92rem; color:var(--bm-muted-2); line-height:1.6; margin-bottom:16px;"></p>

            <form action="{{ route('cart.add') }}" method="POST" id="qvForm" class="js-add-to-cart-form" style="margin-top:auto;">
                @csrf
                <input type="hidden" name="product_id" id="qvProductId" value="">
                <input type="hidden" name="variant" id="qvVariantInput" value="">
                <input type="hidden" name="color" id="qvColorInput" value="">

                <span class="bm-option-label">Select Size / Option</span>
                <div class="bm-option-pills" id="qvVariantPills"></div>

                <span class="bm-option-label">Color</span>
                <div class="bm-option-pills" id="qvColorPills"></div>

                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px; margin-top:14px;">
                    <div class="bm-qty-stepper">
                        <button type="button" data-qty-minus>&minus;</button>
                        <input type="number" name="quantity" id="qvQty" value="1" min="1" max="20">
                        <button type="button" data-qty-plus>+</button>
                    </div>
                    <button type="submit" class="bm-btn bm-btn--amber" style="flex:1;">Add to Cart</button>
                </div>

                <a id="qvFullLink" href="#" style="display:inline-block; margin-top:14px; font-size:0.88rem; font-weight:700; color:var(--bm-amber-hover);">View Full Product Details &rarr;</a>
            </form>
        </div>
    </div>
</div>

{{-- SLIDE-OVER MINI-CART DRAWER --}}
<aside class="bm-drawer" id="miniCartDrawer" aria-label="Shopping Cart Drawer">
    <div class="bm-drawer__head">
        <strong style="font-size:1.1rem; color:var(--bm-ink);">Your Cart (<span id="drawerCartCount">{{ $cart['count'] }}</span>)</strong>
        <button type="button" id="drawerClose" class="bm-btn bm-btn--ghost" style="padding:4px 10px; font-size:1.3rem;" aria-label="Close cart">&times;</button>
    </div>
    <div class="bm-drawer__body" id="drawerCartBody">
        {{-- Populated dynamically by shop.js --}}
    </div>
    <div class="bm-drawer__foot">
        <div class="bm-summary-line" style="margin-bottom:14px;">
            <span style="font-weight:700; color:var(--bm-ink);">Subtotal</span>
            <strong id="drawerSubtotal" style="font-size:1.15rem; color:var(--bm-amber);">${{ number_format($cart['subtotal'], 2) }}</strong>
        </div>
        <div style="display:grid; gap:10px;">
            <a href="{{ route('checkout.index') }}" class="bm-btn bm-btn--amber bm-btn--full" id="drawerCheckoutBtn">Proceed to Checkout</a>
            <a href="{{ route('cart.index') }}" class="bm-btn bm-btn--outline bm-btn--full">View Full Cart</a>
        </div>
    </div>
</aside>

<div class="bm-toast" id="shopToast" role="status" aria-live="polite"></div>

<script>
    window.KOVUPET_SHOP_DATA = {
        products: @json($allProducts),
        cart: @json($cart),
        routes: {
            add: "{{ route('cart.add') }}",
            update: "{{ route('cart.update') }}",
            remove: "{{ route('cart.remove') }}",
            wishlist: "{{ route('wishlist.toggle') }}",
            productBase: "{{ url('/shop/product') }}"
        },
        csrf: "{{ csrf_token() }}"
    };
</script>
<script src="{{ asset('js/shop.js') }}?v={{ filemtime(public_path('js/shop.js')) }}" defer></script>
@endsection

