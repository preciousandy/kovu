@extends('layouts.app')

@section('title', $product['name'] . ' — KovuPet Shop | kovupet.com')

@section('content')
<div class="bloom-page">
    <div class="bloom-container">
        <a href="{{ route('shop.index') }}" class="bm-back-link">&larr; Return to Shop</a>

        @if(session('shop_success'))
            <div class="alert-success" style="margin-bottom: 20px;">{{ session('shop_success') }}</div>
        @endif

        {{-- 2-COLUMN BLOOM PRODUCT DETAIL SPLIT --}}
        <div class="bm-pdp-grid">
            <div class="bm-pdp-image js-parallax-media {{ $product['view_style'] ?? 'bm-style-1' }}">
                <div class="bm-media-stage">
                    <img src="{{ asset(ltrim($product['image'], '/')) }}" alt="{{ $product['name'] }}" class="bm-media-img" onerror="this.src='{{ asset('images/kovu-collar-product.jpg') }}'">
                    <span class="bm-media-sheen" aria-hidden="true"></span>
                </div>
            </div>

            <div>
                <div class="bm-card__cat">{{ $product['category'] }} &middot; {{ $product['pet_type'] }} &middot; SKU: {{ $product['sku'] }}</div>
                <h1 class="bm-pdp-title">{{ $product['name'] }}</h1>

                <div class="bm-pdp-rating">
                    <span style="color:var(--bm-amber); letter-spacing:1px;">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <strong>({{ number_format($product['rating'], 1) }})</strong>
                    <span>&middot; {{ $product['reviews_count'] }} verified pet-parent reviews</span>
                </div>

                <div class="bm-pdp-price">
                    ${{ number_format($product['price'], 2) }}
                    @if($product['compare_price'])
                        <span class="bm-card__compare" style="font-size:1.1rem;">${{ number_format($product['compare_price'], 2) }}</span>
                    @endif
                </div>

                <p class="bm-pdp-desc">{{ $product['description'] }}</p>

                <div class="bm-divider"></div>

                <form action="{{ route('cart.add') }}" method="POST" id="pdpAddToCartForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                    <input type="hidden" name="variant" id="pdpVariantInput" value="{{ $product['variants'][0] ?? 'Standard' }}">
                    <input type="hidden" name="color" id="pdpColorInput" value="{{ $product['colors'][0] ?? 'Matte Obsidian' }}">

                    <span class="bm-option-label">Size / Configuration</span>
                    <div class="bm-option-pills" data-option-target="pdpVariantInput">
                        @foreach($product['variants'] as $idx => $variant)
                            <button type="button" class="bm-option-pill {{ $idx === 0 ? 'is-selected' : '' }}" data-value="{{ $variant }}">{{ $variant }}</button>
                        @endforeach
                    </div>

                    <span class="bm-option-label">Color / Finish</span>
                    <div class="bm-option-pills" data-option-target="pdpColorInput">
                        @foreach($product['colors'] as $idx => $color)
                            <button type="button" class="bm-option-pill {{ $idx === 0 ? 'is-selected' : '' }}" data-value="{{ $color }}">{{ $color }}</button>
                        @endforeach
                    </div>

                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:14px; margin:20px 0;">
                        <div>
                            <span class="bm-option-label" style="margin-bottom:6px;">Quantity</span>
                            <div class="bm-qty-stepper">
                                <button type="button" data-qty-minus>&minus;</button>
                                <input type="number" name="quantity" value="1" min="1" max="20">
                                <button type="button" data-qty-plus>+</button>
                            </div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
                        <button type="submit" class="bm-btn bm-btn--amber bm-btn--full">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            Add to Cart
                        </button>
                        <button type="submit" name="buy_now" value="1" class="bm-btn bm-btn--outline bm-btn--full">
                            Buy Now
                        </button>
                    </div>
                </form>

                <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
                    <form action="{{ route('wishlist.toggle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                        @php $isSaved = in_array($product['id'], $wishlist, true); @endphp
                        <button type="submit" class="bm-btn bm-btn--ghost">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $isSaved ? '#F59E0B' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            {{ $isSaved ? 'Saved in Wishlist' : 'Add to Wishlist' }}
                        </button>
                    </form>

                    <button type="button" class="bm-btn bm-btn--ghost" onclick="navigator.clipboard && navigator.clipboard.writeText(window.location.href); this.textContent='Link Copied!';">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                        Share
                    </button>
                </div>

                {{-- Technical Specifications --}}
                <div class="bm-panel" style="padding:18px 20px; box-shadow:none;">
                    <strong style="display:block; margin-bottom:10px; font-size:0.92rem;">Key Specifications</strong>
                    @foreach($product['specs'] as $label => $value)
                        <div style="display:flex; justify-content:space-between; gap:12px; padding:7px 0; border-bottom:1px solid var(--bm-border-light); font-size:0.86rem;">
                            <span style="color:var(--bm-muted);">{{ $label }}</span>
                            <span style="color:var(--bm-ink); font-weight:600; text-align:right;">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- BLOOM 3-COLUMN TRUST STRIP --}}
        <div class="bm-trust-strip">
            <div class="bm-trust-item">
                <div class="bm-trust-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <div>
                    <strong>Free Shipping</strong>
                    <span>Complimentary tracked shipping on all KovuPet orders</span>
                </div>
            </div>
            <div class="bm-trust-item">
                <div class="bm-trust-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                </div>
                <div>
                    <strong>1-Year Warranty</strong>
                    <span>Full hardware replacement coverage included</span>
                </div>
            </div>
            <div class="bm-trust-item">
                <div class="bm-trust-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                </div>
                <div>
                    <strong>30-Day Easy Returns</strong>
                    <span>Try risk-free with your dog or cat for 30 days</span>
                </div>
            </div>
        </div>

        {{-- RELATED PRODUCTS (4-COLUMN BLOOM GRID) --}}
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <h2 style="font-size:1.5rem; font-weight:800; margin:0;">Related Products</h2>
            <a href="{{ route('shop.index') }}" style="color:var(--bm-amber-hover); font-weight:700; font-size:0.92rem;">View All &rarr;</a>
        </div>

        <div class="bm-related-grid">
            @foreach($related as $rel)
                <a href="{{ route('shop.product', $rel['slug']) }}" class="bm-related-card">
                    <div class="bm-related-card__media js-parallax-media {{ $rel['view_style'] ?? 'bm-style-1' }}">
                        <div class="bm-media-stage">
                            <img src="{{ asset(ltrim($rel['image'], '/')) }}" alt="{{ $rel['name'] }}" class="bm-media-img" onerror="this.src='{{ asset('images/kovu-collar-product.jpg') }}'">
                            <span class="bm-media-sheen" aria-hidden="true"></span>
                        </div>
                    </div>
                    <div class="bm-related-card__body">
                        <div class="bm-related-card__title">{{ $rel['name'] }}</div>
                        <div class="bm-related-card__price">${{ number_format($rel['price'], 2) }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-option-target]').forEach(function (group) {
        var input = document.getElementById(group.dataset.optionTarget);
        group.querySelectorAll('.bm-option-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                group.querySelectorAll('.bm-option-pill').forEach(function (b) { b.classList.remove('is-selected'); });
                btn.classList.add('is-selected');
                if (input) input.value = btn.dataset.value;
            });
        });
    });

    document.querySelectorAll('.bm-qty-stepper').forEach(function (stepper) {
        var inp = stepper.querySelector('input');
        stepper.querySelector('[data-qty-minus]').addEventListener('click', function () {
            inp.value = Math.max(1, parseInt(inp.value || '1', 10) - 1);
        });
        stepper.querySelector('[data-qty-plus]').addEventListener('click', function () {
            inp.value = Math.min(20, parseInt(inp.value || '1', 10) + 1);
        });
    });
});
</script>
@endsection

