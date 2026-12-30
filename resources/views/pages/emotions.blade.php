@extends('layouts.app')

@section('title', '9 Decoded Pet Emotions for Dogs & Cats — KovuPet AI | kovupet.com')

@section('content')
    {{-- 1. WARM HERO SPLIT --}}
    <section class="hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">/</span>
                <span>9 Emotions</span>
            </nav>

            <div class="hero-grid">
                <div>
                    <span class="eyebrow">9 EMOTIONS · 1 SMART COLLAR · DOGS &amp; CATS</span>
                    <h1>Every subtle signal, <span class="wavy">decoded</span> in real time.</h1>
                    <p class="hero-subheadline">From dog play bows to cat slow blinks and early stress cues.</p>
                    <p>KovuPet fuses 9-axis posture kinematics, movement cadence, and biometric heart-rate variability to classify 9 core canine and feline emotional states with 90%–95% confidence.</p>

                    <div class="btn-group">
                        <a href="{{ route('collar') }}" class="btn btn--primary">Order KovuPet Collar &rarr;</a>
                        <a href="#all-emotions" class="btn btn--outline">Browse All 9 Emotions</a>
                    </div>
                </div>

                <div class="hero-visual" style="min-height: 360px;">
                    <div class="blob-peach"></div>
                    <div class="photo-frame" style="width: 92%; max-width: 440px; transform: rotate(1.5deg);">
                        <img src="{{ asset('img/5807837047933309627.jpg') }}" alt="KovuPet 9 Emotions Smart Collar Poster">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. ALL 9 EMOTIONS DEEP-DIVE GRID --}}
    <section class="section section--tint center" id="all-emotions">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">THE KOVUPET EMOTION SPECTRUM</span>
                <h2>The 9 emotions KovuPet recognizes.</h2>
                <p>Each prediction comes with a live confidence percentage and practical tips tailored to your dog or cat's current state.</p>
            </div>

            <div class="emotions-grid">
                @foreach($emotions as $emotion)
                    <article class="emotion-card">
                        <div>
                            <div class="emotion-card__top">
                                <span class="emotion-card__name">{{ $emotion['name'] }}</span>
                                <span class="emotion-badge emotion-badge--{{ $emotion['tone'] }}">{{ $emotion['confidence'] }} CONFIDENCE</span>
                            </div>
                            <p style="font-weight: 700; color: var(--kv-ink); margin-bottom: 8px;">{{ $emotion['subtitle'] }}</p>
                            <p class="emotion-card__cue">{{ $emotion['note'] }}</p>
                        </div>
                        <div class="emotion-card__meter">
                            <div class="emotion-card__meter-fill" style="width: {{ $emotion['percent'] }}%;"></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. HOW THE AI WORKS (3-Step Flow) --}}
    <section class="section">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">HOW IT WORKS</span>
                <h2>From collar sensor to phone insight in under 1 second.</h2>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card">
                    <span class="story-tag">STEP 01 · SENSE</span>
                    <h3>Passive biometric capture</h3>
                    <p style="margin: 0;">Micro-accelerometers, gyroscopes, and optical pulse sensors read your dog or cat's posture shifts, body temperature, and heart-rate variability gently through the fur.</p>
                </div>

                <div class="pillar-card">
                    <span class="story-tag">STEP 02 · DECODE</span>
                    <h3>On-collar AI classification</h3>
                    <p style="margin: 0;">Our species-tuned neural model compares live movement and autonomic signatures against 50,000+ hours of ethologist-labelled canine and feline states.</p>
                </div>

                <div class="pillar-card">
                    <span class="story-tag">STEP 03 · GUIDE</span>
                    <h3>Actionable app insights</h3>
                    <p style="margin: 0;">See your pet's Current Emotion, Today's Summary breakdown, and personalised tips to support calm, happy days for dogs and cats alike.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. BOTTOM CTA --}}
    <section class="section center" style="padding-top: 10px;">
        <div class="container">
            <div class="cta-banner">
                <h2>Ready to unlock all 9 emotions?</h2>
                <p class="center-narrow" style="margin-bottom: 26px;">Every KovuPet Smart Collar comes with our 30-day money-back guarantee and free mobile app.</p>
                <div class="btn-group btn-group--center">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Choose Your KovuPet Kit &rarr;</a>
                    <a href="{{ route('faq') }}" class="btn btn--outline-white">Have Questions? Read FAQ</a>
                </div>
            </div>
        </div>
    </section>
@endsection

