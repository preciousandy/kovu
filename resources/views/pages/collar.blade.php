@extends('layouts.app')

@section('title', 'KovuPet Smart Collar Kits — Built for Dogs & Cats | kovupet.com')

@section('content')
    {{-- 1. DARK FULL-WIDTH HERO WITH ANCHOR FILTER PILLS (SpiritDog Catalog Architecture) --}}
    <section class="dark-hero">
        <div class="container">
            <span class="eyebrow" style="color: #F2B33D;">KOVUPET SMART PET COLLAR</span>
            <h1>9 Emotions. 1 Smart Collar. Built for Dogs &amp; Cats.</h1>
            <p>Choose the KovuPet kit that fits your household. Every collar includes all 9 AI emotion models, cat breakaway or dog strap options, real-time mobile insights, waterproof durability, and our 30-day money-back guarantee.</p>

            <div style="font-weight: 700; color: #F2B33D; font-size: 0.95rem; margin-bottom: 12px;">
                Jump straight to your kit:
            </div>
            <div class="anchor-pills">
                <a href="#kovu-collar" class="anchor-pill">KovuPet Smart Pet Collar</a>
                <a href="#kovu-pro-bundle" class="anchor-pill">Collar + 1-Year Pro AI</a>
                <a href="#family-pack" class="anchor-pill">Dog &amp; Cat Multi-Pet Pack</a>
                <a href="#clinic-bundle" class="anchor-pill">Vet &amp; Behaviourist Bundle</a>
                <a href="#specs" class="anchor-pill">Hardware Specs</a>
            </div>
        </div>
    </section>

    {{-- 2. STACKED PACKAGE CARDS (Best for / Includes / Outcome Triad) --}}
    <section class="section section--tint">
        <div class="container">
            <div class="catalog-stack">
                @foreach($packages as $pkg)
                    <article class="catalog-card" id="{{ $pkg['id'] }}">
                        <div class="catalog-card__img">
                            <img src="{{ asset(ltrim($pkg['image'], '/')) }}" alt="{{ $pkg['title'] }}" onerror="this.src='{{ asset('images/kovu-poster.jpg') }}'">
                        </div>

                        <div>
                            <span class="guarantee-pill">30-DAY MONEY BACK GUARANTEE &middot; {{ $pkg['tag'] }}</span>
                            <h2 style="font-size: clamp(1.6rem, 2.5vw, 2.15rem); margin-bottom: 12px;">{{ $pkg['title'] }}</h2>
                            <p>{{ $pkg['summary'] }}</p>

                            <ul class="triad-list">
                                <li><strong>Best for:</strong> {{ $pkg['best_for'] }}</li>
                                <li><strong>Includes:</strong> {{ $pkg['includes'] }}</li>
                                <li><strong>Outcome:</strong> {{ $pkg['outcome'] }}</li>
                            </ul>

                            <div class="btn-group">
                                <a href="{{ route('contact') }}?kit={{ $pkg['id'] }}" class="btn btn--primary">Order {{ $pkg['title'] }} &rarr;</a>
                                <a href="{{ route('emotions') }}" class="btn btn--outline">See 9 Emotions</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. HARDWARE SPECS (White bg) --}}
    <section class="section" id="specs">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">ENGINEERED FOR COMFORT</span>
                <h2>Feather-light hardware built for dogs &amp; cats.</h2>
                <p>Designed to sit comfortably on cats and small dogs from 6 lbs up to large dogs over 140 lbs, with a quick-release breakaway buckle for cats.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card">
                    <span class="story-tag">BATTERY</span>
                    <h3>2–3 days active AI battery</h3>
                    <p style="margin: 0;">Continuous real-time biometric &amp; emotion sensing with a magnetic snap-on fast charger that restores 80% power in 45 minutes.</p>
                </div>
                <div class="pillar-card">
                    <span class="story-tag">DURABILITY</span>
                    <h3>IP68 waterproof &amp; mud-proof</h3>
                    <p style="margin: 0;">Sealed matte-black housing with breathable ballistic nylon strap handles swims, rainstorms, snow, and trail runs.</p>
                </div>
                <div class="pillar-card">
                    <span class="story-tag">BIOMETRICS</span>
                    <h3>Heart rate &amp; body temp</h3>
                    <p style="margin: 0;">Tracks heart-rate variability, body temperature, activity analysis, and 9 AI emotions — synced straight to iOS &amp; Android.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. DARK BY THE NUMBERS STRIP --}}
    <section class="section section--dark">
        <div class="container">
            <div class="center" style="margin-bottom: 36px;">
                <span class="eyebrow" style="color: #F2B33D;">BY THE NUMBERS</span>
                <h2>Built for accuracy you can trust.</h2>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card__num">90–95%</div>
                    <div class="stat-card__label">Emotion prediction confidence</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__num">38g</div>
                    <div class="stat-card__label">Ultra-light sensor module</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__num">30 Days</div>
                    <div class="stat-card__label">Risk-free home trial</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. BOTTOM CTA --}}
    <section class="section center">
        <div class="container">
            <div class="cta-banner">
                <h2>Not sure which size or kit fits your dog or cat?</h2>
                <p class="center-narrow" style="margin-bottom: 26px;">Reach out to our care team or check our FAQ for dog &amp; cat sizing charts, breakaway straps, and multi-pet bundles.</p>
                <div class="btn-group btn-group--center">
                    <a href="{{ route('faq') }}" class="btn btn--primary">Read the FAQ &rarr;</a>
                    <a href="{{ route('contact') }}" class="btn btn--outline-white">Ask Our Team</a>
                </div>
            </div>
        </div>
    </section>
@endsection

