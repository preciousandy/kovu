@extends('layouts.app')

@section('title', 'Checkout — KovuPet Shop | kovupet.com')

@section('content')
<div class="bloom-page">
    <div class="bloom-container" style="padding-top: 32px; padding-bottom: 68px;">
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:26px;">
            <div>
                <a href="{{ route('cart.index') }}" class="bm-back-link" style="margin:0 0 8px;">&larr; Back to Cart</a>
                <h1 style="font-size:clamp(1.75rem, 3vw, 2.2rem); font-weight:800; margin:0;">Checkout</h1>
            </div>
            <div style="display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:999px; background:var(--bm-amber-tint-soft); border:1px solid var(--bm-amber-tint); font-size:0.84rem; font-weight:700; color:var(--bm-ink);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>256-bit SSL Secure Checkout</span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-error" style="margin-bottom:20px;">
                <strong>Please complete all required checkout fields:</strong>
                <ul style="margin:8px 0 0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.place') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="bm-split-layout">
                {{-- LEFT COLUMN: SHIPPING & PAYMENT --}}
                <div style="display:grid; gap:22px;">
                    {{-- 1. Contact Information --}}
                    <div class="bm-panel">
                        <div class="bm-panel-head">
                            <h2>1. Contact Information</h2>
                        </div>
                        <div class="bm-form-grid">
                            <div class="bm-field">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" class="bm-input" value="{{ old('first_name') }}" placeholder="Alex" required>
                            </div>
                            <div class="bm-field">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="bm-input" value="{{ old('last_name') }}" placeholder="Rivera" required>
                            </div>
                            <div class="bm-field">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="bm-input" value="{{ old('email') }}" placeholder="alex@example.com" required>
                            </div>
                            <div class="bm-field">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="bm-input" value="{{ old('phone') }}" placeholder="+44 7301 546119" required>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Shipping Address --}}
                    <div class="bm-panel">
                        <div class="bm-panel-head">
                            <h2>2. Shipping Address</h2>
                        </div>
                        <div class="bm-field">
                            <label for="address">Street Address</label>
                            <input type="text" id="address" name="address" class="bm-input" value="{{ old('address') }}" placeholder="221B Baker Street" required>
                        </div>
                        <div class="bm-field">
                            <label for="apartment">Apartment, suite, etc. (optional)</label>
                            <input type="text" id="apartment" name="apartment" class="bm-input" value="{{ old('apartment') }}" placeholder="Flat 4B">
                        </div>
                        <div class="bm-form-grid">
                            <div class="bm-field">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" class="bm-input" value="{{ old('city') }}" placeholder="London" required>
                            </div>
                            <div class="bm-field">
                                <label for="state">State / County</label>
                                <input type="text" id="state" name="state" class="bm-input" value="{{ old('state') }}" placeholder="Greater London" required>
                            </div>
                            <div class="bm-field">
                                <label for="postal_code">ZIP / Postal Code</label>
                                <input type="text" id="postal_code" name="postal_code" class="bm-input" value="{{ old('postal_code') }}" placeholder="NW1 6XE" required>
                            </div>
                            <div class="bm-field">
                                <label for="country">Country</label>
                                <select id="country" name="country" class="bm-input" required>
                                    @foreach(['United Kingdom', 'United States', 'Canada', 'Australia', 'Germany', 'France', 'Other'] as $c)
                                        <option value="{{ $c }}" {{ old('country', 'United Kingdom') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="bm-field" style="margin-bottom:0;">
                            <label for="pet_notes">Pet Breed / Sizing Note (optional)</label>
                            <input type="text" id="pet_notes" name="pet_notes" class="bm-input" value="{{ old('pet_notes') }}" placeholder="e.g. Golden Retriever 65 lbs & Tabby Cat 10 lbs">
                        </div>
                    </div>

                    {{-- 3. Shipping Method --}}
                    <div class="bm-panel">
                        <div class="bm-panel-head">
                            <h2>3. Shipping Method</h2>
                        </div>
                        <label class="bm-radio-card">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <input type="radio" name="shipping_method" value="standard" data-shipping-cost="0" {{ old('shipping_method', 'standard') === 'standard' ? 'checked' : '' }}>
                                <div>
                                    <strong style="display:block; color:var(--bm-ink);">Standard Tracked Shipping</strong>
                                    <span style="font-size:0.84rem; color:var(--bm-muted);">3–5 business days with full tracking</span>
                                </div>
                            </div>
                            <span class="bm-free-pill">Free</span>
                        </label>

                        <label class="bm-radio-card" style="margin-bottom:0;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <input type="radio" name="shipping_method" value="express" data-shipping-cost="14" {{ old('shipping_method') === 'express' ? 'checked' : '' }}>
                                <div>
                                    <strong style="display:block; color:var(--bm-ink);">Express Priority Delivery</strong>
                                    <span style="font-size:0.84rem; color:var(--bm-muted);">1–2 business days priority courier</span>
                                </div>
                            </div>
                            <strong style="color:var(--bm-ink);">$14.00</strong>
                        </label>
                    </div>

                    {{-- 4. Payment Method --}}
                    <div class="bm-panel">
                        <div class="bm-panel-head">
                            <h2>4. Payment Method</h2>
                        </div>

                        <label class="bm-radio-card">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <input type="radio" name="payment_method" value="card" {{ old('payment_method', 'card') === 'card' ? 'checked' : '' }}>
                                <strong>Credit or Debit Card</strong>
                            </div>
                            <span style="font-size:0.8rem; color:var(--bm-muted); font-weight:700;">VISA &middot; MC &middot; AMEX</span>
                        </label>

                        <div id="cardFieldsBox" style="padding:14px 16px; border-radius:14px; background:var(--bm-subtle); border:1px solid var(--bm-border-light); margin-bottom:12px;">
                            <div class="bm-field">
                                <label for="card_holder">Name on Card</label>
                                <input type="text" id="card_holder" class="bm-input" placeholder="Alex Rivera" autocomplete="cc-name">
                            </div>
                            <div class="bm-field">
                                <label for="card_number">Card Number</label>
                                <input type="text" id="card_number" class="bm-input" placeholder="4242 •••• •••• 4242" maxlength="19" autocomplete="cc-number">
                            </div>
                            <div class="bm-form-grid">
                                <div class="bm-field" style="margin-bottom:0;">
                                    <label for="card_exp">Expiry Date</label>
                                    <input type="text" id="card_exp" class="bm-input" placeholder="MM / YY" maxlength="7" autocomplete="cc-exp">
                                </div>
                                <div class="bm-field" style="margin-bottom:0;">
                                    <label for="card_cvc">CVC</label>
                                    <input type="text" id="card_cvc" class="bm-input" placeholder="123" maxlength="4" autocomplete="cc-csc">
                                </div>
                            </div>
                            <p style="margin:10px 0 0; font-size:0.78rem; color:var(--bm-muted);">Order reservation checkout: card details are never stored on our servers.</p>
                        </div>

                        <label class="bm-radio-card">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <input type="radio" name="payment_method" value="apple_pay" {{ old('payment_method') === 'apple_pay' ? 'checked' : '' }}>
                                <strong>Apple Pay</strong>
                            </div>
                            <span style="font-size:0.82rem; color:var(--bm-muted);">Express Pay</span>
                        </label>

                        <label class="bm-radio-card" style="margin-bottom:0;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <input type="radio" name="payment_method" value="paypal" {{ old('payment_method') === 'paypal' ? 'checked' : '' }}>
                                <strong>PayPal</strong>
                            </div>
                            <span style="font-size:0.82rem; color:var(--bm-muted);">Fast &amp; Buyer Protected</span>
                        </label>
                    </div>
                </div>

                {{-- RIGHT COLUMN: STICKY ORDER SUMMARY --}}
                <aside class="bm-panel" style="position:sticky; top:96px;">
                    <div class="bm-panel-head">
                        <h2>Order Summary ({{ $cart['count'] }})</h2>
                    </div>

                    <div style="display:grid; gap:14px; margin-bottom:20px; max-height:300px; overflow-y:auto;">
                        @foreach($cart['items'] as $item)
                            <div style="display:flex; align-items:center; gap:12px;">
                                <img src="{{ asset(ltrim($item['image'], '/')) }}" alt="{{ $item['name'] }}" style="width:56px; height:56px; border-radius:10px; object-fit:cover; border:1px solid var(--bm-border-light);" onerror="this.src='{{ asset('images/kovu-poster.jpg') }}'">
                                <div style="flex:1; min-width:0;">
                                    <div style="font-size:0.88rem; font-weight:700; color:var(--bm-ink);">{{ $item['name'] }}</div>
                                    <div style="font-size:0.78rem; color:var(--bm-muted);">{{ $item['variant'] }} &times; {{ $item['quantity'] }}</div>
                                </div>
                                <strong style="font-size:0.9rem; color:var(--bm-ink);">${{ number_format($item['line_total'], 2) }}</strong>
                            </div>
                        @endforeach
                    </div>

                    <div class="bm-divider" style="margin:16px 0;"></div>

                    <div class="bm-summary-line">
                        <span>Subtotal</span>
                        <strong style="color:var(--bm-ink);">${{ number_format($cart['subtotal'], 2) }}</strong>
                    </div>

                    @if($cart['discount'] > 0)
                        <div class="bm-summary-line" style="color:#059669;">
                            <span>Promo ({{ $cart['promo_code'] }})</span>
                            <strong>-${{ number_format($cart['discount'], 2) }}</strong>
                        </div>
                    @endif

                    <div class="bm-summary-line">
                        <span>Shipping</span>
                        <span id="checkoutShippingLabel" class="bm-free-pill">Free</span>
                    </div>

                    <div class="bm-summary-line">
                        <span>Estimated Tax</span>
                        <strong style="color:var(--bm-ink);">${{ number_format($cart['tax'], 2) }}</strong>
                    </div>

                    <div class="bm-summary-total">
                        <span>Total</span>
                        <span class="bm-total-val" id="checkoutTotalValue" data-base-total="{{ $cart['total'] }}">${{ number_format($cart['total'], 2) }}</span>
                    </div>

                    <div style="margin-top:20px;">
                        <button type="submit" class="bm-btn bm-btn--amber bm-btn--full">Complete Order &rarr;</button>
                    </div>

                    <div class="bm-trust-list">
                        <div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            <span>30-day money-back guarantee &amp; 1-year warranty</span>
                        </div>
                        <div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span>Instant order confirmation to your email</span>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var totalEl = document.getElementById('checkoutTotalValue');
    var shipLabel = document.getElementById('checkoutShippingLabel');
    var baseTotal = parseFloat(totalEl ? totalEl.dataset.baseTotal : '0');

    document.querySelectorAll('input[name="shipping_method"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var cost = parseFloat(this.dataset.shippingCost || '0');
            if (shipLabel) {
                shipLabel.textContent = cost > 0 ? '$' + cost.toFixed(2) : 'Free';
            }
            if (totalEl) {
                totalEl.textContent = '$' + (baseTotal + cost).toFixed(2);
            }
        });
    });

    var cardBox = document.getElementById('cardFieldsBox');
    document.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (cardBox) {
                cardBox.style.display = this.value === 'card' ? 'block' : 'none';
            }
        });
    });
});
</script>
@endsection

