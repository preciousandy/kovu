@extends('layouts.app')

@section('title', 'Shopping Cart — KovuPet Shop | kovupet.com')

@section('content')
<div class="bloom-page">
    <div class="bloom-container" style="padding-top: 36px; padding-bottom: 64px;">
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:28px;">
            <div>
                <h1 style="font-size:clamp(1.75rem, 3vw, 2.2rem); font-weight:800; margin:0 0 4px;">Shopping Cart</h1>
                <p style="margin:0; color:var(--bm-muted);">{{ $cart['count'] }} {{ $cart['count'] === 1 ? 'item' : 'items' }} in your bag</p>
            </div>
            <a href="{{ route('shop.index') }}" class="bm-back-link" style="margin:0;">&larr; Continue Shopping</a>
        </div>

        @if(session('shop_success'))
            <div class="alert-success" style="margin-bottom: 20px;">{{ session('shop_success') }}</div>
        @endif
        @if(session('shop_error'))
            <div class="alert-error" style="margin-bottom: 20px;">{{ session('shop_error') }}</div>
        @endif

        @if($cart['count'] === 0)
            <div class="bm-panel" style="text-align:center; padding:64px 24px; margin-bottom:44px;">
                <h2 style="margin:0 0 8px;">Your cart is empty</h2>
                <p style="color:var(--bm-muted); margin:0 0 24px;">Explore our AI smart pet collars, breakaway cat straps, and multi-pet packs.</p>
                <a href="{{ route('shop.index') }}" class="bm-btn bm-btn--amber">Browse KovuPet Shop &rarr;</a>
            </div>
        @else
            <div class="bm-split-layout">
                {{-- LEFT: CART ITEMS --}}
                <div class="bm-panel">
                    <div class="bm-panel-head">
                        <h2>Cart Items ({{ $cart['count'] }})</h2>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="bm-btn bm-btn--ghost" style="color:#DC2626; font-size:0.84rem;">Clear All</button>
                        </form>
                    </div>

                    @foreach($cart['items'] as $item)
                        <div class="bm-cart-row">
                            <a href="{{ route('shop.product', $item['slug']) }}">
                                <img src="{{ asset(ltrim($item['image'], '/')) }}" alt="{{ $item['name'] }}" class="bm-cart-thumb" onerror="this.src='{{ asset('images/kovu-poster.jpg') }}'">
                            </a>

                            <div>
                                <a href="{{ route('shop.product', $item['slug']) }}" style="font-weight:700; color:var(--bm-ink); text-decoration:none; display:block; margin-bottom:4px;">{{ $item['name'] }}</a>
                                <div style="font-size:0.84rem; color:var(--bm-muted); margin-bottom:8px;">
                                    {{ $item['variant'] }} &middot; {{ $item['color'] }} &middot; ${{ number_format($item['unit_price'], 2) }} each
                                </div>

                                <div style="display:flex; align-items:center; gap:10px;">
                                    <form action="{{ route('cart.update') }}" method="POST" style="display:inline-flex; align-items:center;">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <div class="bm-qty-stepper">
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" aria-label="Decrease quantity">&minus;</button>
                                            <input type="text" value="{{ $item['quantity'] }}" readonly aria-label="Quantity">
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" aria-label="Increase quantity">+</button>
                                        </div>
                                    </form>

                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <button type="submit" class="bm-btn bm-btn--ghost" style="padding:8px; color:var(--bm-muted);" aria-label="Remove item" title="Remove">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div style="font-weight:800; font-size:1.05rem; color:var(--bm-ink); text-align:right;">
                                ${{ number_format($item['line_total'], 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- RIGHT: ORDER SUMMARY --}}
                <aside class="bm-panel" style="position:sticky; top:96px;">
                    <div class="bm-panel-head">
                        <h2>Order Summary</h2>
                    </div>

                    {{-- Promo Code --}}
                    <form action="{{ route('cart.promo') }}" method="POST" style="display:flex; gap:8px; margin-bottom:20px;">
                        @csrf
                        <input type="text" name="promo_code" class="bm-input" style="border-radius:999px; padding:9px 14px;" placeholder="Promo code (e.g. KOVU10)" value="{{ $cart['promo_code'] ?? '' }}">
                        <button type="submit" class="bm-btn bm-btn--outline" style="padding:9px 16px;">Apply</button>
                    </form>

                    <div class="bm-summary-line">
                        <span>Subtotal</span>
                        <strong style="color:var(--bm-ink);">${{ number_format($cart['subtotal'], 2) }}</strong>
                    </div>

                    @if($cart['discount'] > 0)
                        <div class="bm-summary-line" style="color:#059669;">
                            <span>Discount ({{ $cart['promo_code'] }})</span>
                            <strong>-${{ number_format($cart['discount'], 2) }}</strong>
                        </div>
                    @endif

                    <div class="bm-summary-line">
                        <span>Shipping</span>
                        <span class="bm-free-pill">Free</span>
                    </div>

                    <div class="bm-summary-line">
                        <span>Estimated Tax</span>
                        <strong style="color:var(--bm-ink);">${{ number_format($cart['tax'], 2) }}</strong>
                    </div>

                    <div class="bm-summary-total">
                        <span>Total</span>
                        <span class="bm-total-val">${{ number_format($cart['total'], 2) }}</span>
                    </div>

                    <div style="margin-top:20px;">
                        <a href="{{ route('checkout.index') }}" class="bm-btn bm-btn--amber bm-btn--full">Proceed to Checkout &rarr;</a>
                    </div>

                    <div class="bm-trust-list">
                        <div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span>Secure SSL encrypted checkout</span>
                        </div>
                        <div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                            <span>Free returns within 30 days</span>
                        </div>
                        <div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span>24/7 KovuPet customer support</span>
                        </div>
                    </div>
                </aside>
            </div>
        @endif

        {{-- BLOOM "YOU MIGHT ALSO LIKE" CARD --}}
        <div class="bm-panel" style="text-align:center; padding:34px 24px;">
            <h2 style="font-size:1.35rem; font-weight:800; margin:0 0 8px;">You might also like</h2>
            <p style="color:var(--bm-muted); margin:0 0 20px;">Add a spare breakaway cat strap, waterproof dog strap, or fast charging dock to your order.</p>
            <a href="{{ route('shop.index') }}" class="bm-btn bm-btn--outline">Browse Products</a>
        </div>
    </div>
</div>
@endsection

