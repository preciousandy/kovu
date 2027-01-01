@extends('layouts.app')

@section('title', 'Order Confirmed ' . $order['order_number'] . ' — KovuPet Shop | kovupet.com')

@section('content')
<div class="bloom-page">
    <div class="bloom-container" style="padding: 52px 0 76px; max-width: 780px;">
        <div class="bm-panel" style="text-align:center; padding:42px 32px; margin-bottom:26px;">
            <div style="width:64px; height:64px; border-radius:50%; background:var(--bm-amber-tint); color:var(--bm-amber-hover); display:inline-flex; align-items:center; justify-content:center; margin-bottom:18px;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div style="font-size:0.82rem; font-weight:800; letter-spacing:0.08em; text-transform:uppercase; color:var(--bm-amber-hover); margin-bottom:6px;">Order Confirmed</div>
            <h1 style="font-size:clamp(1.75rem, 3.2vw, 2.3rem); font-weight:800; margin:0 0 10px; color:var(--bm-ink);">Thank you, {{ $order['customer']['first_name'] }}!</h1>
            <p style="color:var(--bm-muted); max-width:520px; margin:0 auto 18px;">
                Your KovuPet order <strong>{{ $order['order_number'] }}</strong> was placed on {{ $order['placed_at'] }}. We've sent a confirmation receipt to <strong>{{ $order['customer']['email'] }}</strong>.
            </p>
            <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:12px;">
                <a href="{{ route('shop.index') }}" class="bm-btn bm-btn--amber">Continue Shopping &rarr;</a>
                <a href="{{ route('home') }}" class="bm-btn bm-btn--outline">Back to Home</a>
            </div>
        </div>

        <div class="bm-panel">
            <div class="bm-panel-head">
                <h2>Order Receipt &middot; {{ $order['order_number'] }}</h2>
                <span class="bm-free-pill">Confirmed</span>
            </div>

            @foreach($order['items'] as $item)
                <div class="bm-cart-row" style="grid-template-columns: 64px minmax(0,1fr) auto;">
                    <img src="{{ asset(ltrim($item['image'], '/')) }}" alt="{{ $item['name'] }}" class="bm-cart-thumb" style="width:64px; height:64px;" onerror="this.src='{{ asset('images/kovu-poster.jpg') }}'">
                    <div>
                        <strong style="display:block; color:var(--bm-ink);">{{ $item['name'] }}</strong>
                        <span style="font-size:0.84rem; color:var(--bm-muted);">{{ $item['variant'] }} &middot; {{ $item['color'] }} &times; {{ $item['quantity'] }}</span>
                    </div>
                    <strong style="color:var(--bm-ink);">${{ number_format($item['line_total'], 2) }}</strong>
                </div>
            @endforeach

            <div class="bm-divider"></div>

            <div class="bm-form-grid" style="margin-bottom:18px;">
                <div>
                    <strong style="display:block; font-size:0.86rem; margin-bottom:4px;">Shipping To</strong>
                    <div style="font-size:0.88rem; color:var(--bm-muted-2); line-height:1.55;">
                        {{ $order['customer']['first_name'] }} {{ $order['customer']['last_name'] }}<br>
                        {{ $order['customer']['address'] }} {{ $order['customer']['apartment'] ?? '' }}<br>
                        {{ $order['customer']['city'] }}, {{ $order['customer']['state'] }} {{ $order['customer']['postal_code'] }}<br>
                        {{ $order['customer']['country'] }}
                    </div>
                </div>
                <div>
                    <div class="bm-summary-line">
                        <span>Subtotal</span>
                        <strong>${{ number_format($order['subtotal'], 2) }}</strong>
                    </div>
                    @if($order['discount'] > 0)
                        <div class="bm-summary-line" style="color:#059669;">
                            <span>Promo ({{ $order['promo_code'] }})</span>
                            <strong>-${{ number_format($order['discount'], 2) }}</strong>
                        </div>
                    @endif
                    <div class="bm-summary-line">
                        <span>Shipping</span>
                        <strong>{{ $order['shipping'] > 0 ? '$' . number_format($order['shipping'], 2) : 'Free' }}</strong>
                    </div>
                    <div class="bm-summary-line">
                        <span>Tax</span>
                        <strong>${{ number_format($order['tax'], 2) }}</strong>
                    </div>
                    <div class="bm-summary-total">
                        <span>Total Paid</span>
                        <span class="bm-total-val">${{ number_format($order['total'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

