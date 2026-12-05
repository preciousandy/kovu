@extends('layouts.app')

@section('title', 'KOVU — They Show It. We Know It. | AI Smart Dog Collar')

@section('content')
    {{-- 1. HERO SECTION (Warm Biscuit -> White Gradient, 2-Col Split) --}}
    <section class="hero" id="heroSlider">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">UNDERSTAND. PROTECT. CONNECT.</span>
                <h1>They show it. We <span class="wavy">know</span> it.</h1>
                <p class="hero-subheadline">9 emotions. 1 smart collar. 100% KOVU.</p>

                <div class="hero-rotator" aria-live="polite">
                    <span id="heroRotatorText">Wish you knew if your dog is stressed, anxious, or just excited?</span>
                    <span class="rotator-cursor" aria-hidden="true"></span>
                </div>

                <div class="btn-group">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Order KOVU Collar &rarr;</a>
                    <a href="{{ route('emotions') }}" class="btn btn--outline">Explore 9 Emotions</a>
                </div>

                <div class="trust-line">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                    <span>30-day money-back guarantee &amp; 1-year hardware warranty</span>
                </div>

                <div class="hero-dots" role="tablist" aria-label="Hero highlights">
                    <button class="hero-dot is-active" aria-label="Slide 1"></button>
                    <button class="hero-dot" aria-label="Slide 2"></button>
                    <button class="hero-dot" aria-label="Slide 3"></button>
                    <button class="hero-dot" aria-label="Slide 4"></button>
                </div>
            </div>

            <div class="hero-visual">
                <div class="blob-peach"></div>
                <div class="blob-mint"></div>

                <div class="photo-frame photo-frame--primary">
                    <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="Golden Retriever wearing KOVU AI Smart Collar with live mobile app">
                </div>

                <div class="photo-frame photo-frame--secondary">
                    <img src="{{ asset('img/5807837047933309625.jpg') }}" alt="KOVU Smart Collar hardware close-up">
                </div>

                <div class="floating-pill floating-pill--top">
                    <span class="floating-pill__dot"></span>
                    <div>
                        <strong>Let's Play · 94%</strong>
                        <span>Live AI Confidence</span>
                    </div>
                </div>

                <div class="floating-pill floating-pill--bottom">
                    <div>
                        <strong>9 Decoded Emotions</strong>
                        <span>Real-time collar sensors</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. INTRO & INTERACTIVE LIVE SHOWCASE (White bg) --}}
    <section class="section center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">WELCOME TO KOVU</span>
                <h2>Understand your dog like <span class="wavy">never before.</span></h2>
                <p>KOVU uses AI and biometric motion sensors to decode your dog's body language and tell you how they feel with accurate, real-time predictions straight on your phone.</p>
            </div>

            <div class="showcase-card">
                <div>
                    <span class="eyebrow" style="color: #F2B33D;">INTERACTIVE PREVIEW</span>
                    <h3 style="color: #FFFFFF; font-size: 1.85rem; margin-bottom: 12px;">Tap any emotion to see what KOVU detects</h3>
                    <p style="color: rgba(255,255,255,0.8); margin-bottom: 18px;">
                        Every subtle shift in posture, heart-rate variability, and movement cadence is analysed on-collar and translated into clear, actionable guidance.
                    </p>

                    <div class="showcase-controls">
                        @foreach($emotions as $index => $emotion)
                            <button
                                type="button"
                                class="emotion-chip {{ $index === 1 ? 'is-active' : '' }}"
                                data-title="{{ ucwords(strtolower($emotion['name'])) }}"
                                data-confidence="{{ $emotion['confidence'] }}"
                                data-note="{{ $emotion['note'] }}"
                            >
                                {{ $emotion['name'] }}
                            </button>
                        @endforeach
                    </div>

                    <p id="phoneEmotionNote" style="margin-top: 20px; font-size: 0.95rem; color: rgba(255,255,255,0.86); background: rgba(255,255,255,0.06); padding: 14px 16px; border-radius: 14px; border-left: 3px solid #E8722A;">
                        {{ $emotions[1]['note'] }}
                    </p>
                </div>

                <div class="phone-mock">
                    <div class="phone-mock__header">
                        <strong style="font-family: var(--kv-font-display); color: #fff; letter-spacing: 0.05em;">KOVU APP</strong>
                        <span class="phone-status">Collar Online</span>
                    </div>

                    <div class="phone-current">
                        <div class="phone-current__label">CURRENT EMOTION</div>
                        <div class="phone-current__title" id="phoneEmotionTitle">Let's Play</div>
                        <div class="phone-current__conf" id="phoneEmotionConf">94% Confidence</div>
                    </div>

                    <div style="font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.55); margin-bottom: 12px;">
                        TODAY'S SUMMARY
                    </div>

                    <div class="summary-row">
                        <span>Playful</span>
                        <div class="summary-bar"><div class="summary-bar__fill" style="width: 72%; background: #E8722A;"></div></div>
                        <span style="text-align: right;">2h 45m</span>
                    </div>
                    <div class="summary-row">
                        <span>Alert</span>
                        <div class="summary-bar"><div class="summary-bar__fill" style="width: 34%; background: #F2B33D;"></div></div>
                        <span style="text-align: right;">1h 10m</span>
                    </div>
                    <div class="summary-row">
                        <span>Relaxed</span>
                        <div class="summary-bar"><div class="summary-bar__fill" style="width: 84%; background: #3A86C8;"></div></div>
                        <span style="text-align: right;">3h 20m</span>
                    </div>
                    <div class="summary-row" style="margin-bottom: 0;">
                        <span>Anxious</span>
                        <div class="summary-bar"><div class="summary-bar__fill" style="width: 14%; background: #D9534F;"></div></div>
                        <span style="text-align: right;">25m</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PAIN-POINT EMPATHY CHECKLIST (Warm Biscuit bg) --}}
    <section class="section section--tint center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">WHY DOG PARENTS SWITCH TO KOVU</span>
                <h2>Do any of these statements sound like you?</h2>
            </div>

            <div class="pain-grid">
                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>You sometimes can't tell whether your dog is genuinely relaxed or quietly overwhelmed at the park or around guests.</p>
                </div>

                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>Your dog's reactivity feels sudden — and you wish you had a 30-second heads-up before they get defensive or bark.</p>
                </div>

                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>You worry about separation anxiety while you're at work and want objective proof that your pup is calm and comfortable.</p>
                </div>

                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>You want to stop guessing and give your vet or trainer real behavioural and wellness data you can act on together.</p>
                </div>
            </div>

            <div class="center-narrow">
                <h3>You're not alone!</h3>
                <p>Dogs communicate constantly through micro-postures and physiological shifts. KOVU translates those signals into plain English so you can respond with confidence.</p>
                <div style="margin-top: 24px;">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Understand your dog today &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. 9 EMOTIONS GRID (White bg) --}}
    <section class="section center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">9 EMOTIONS · 1 SMART COLLAR · 100% KOVU</span>
                <h2>Accurate predictions for every <span class="wavy">feeling.</span></h2>
                <p>Trained on thousands of hours of canine ethology data, KOVU identifies 9 distinct emotional states with 90%–95% confidence.</p>
            </div>

            <div class="emotions-grid">
                @foreach($emotions as $emotion)
                    <article class="emotion-card">
                        <div>
                            <div class="emotion-card__top">
                                <span class="emotion-card__name">{{ $emotion['name'] }}</span>
                                <span class="emotion-badge emotion-badge--{{ $emotion['tone'] }}">{{ $emotion['confidence'] }} CONFIDENCE</span>
                            </div>
                            <p style="font-weight: 700; color: var(--kv-ink); margin-bottom: 6px; font-size: 0.96rem;">{{ $emotion['subtitle'] }}</p>
                            <p class="emotion-card__cue">{{ $emotion['note'] }}</p>
                        </div>
                        <div class="emotion-card__meter" aria-label="{{ $emotion['confidence'] }} confidence">
                            <div class="emotion-card__meter-fill" style="width: {{ $emotion['percent'] }}%;"></div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div style="margin-top: 38px;">
                <a href="{{ route('emotions') }}" class="btn btn--outline">See how KOVU AI decodes each emotion &rarr;</a>
            </div>
        </div>
    </section>

    {{-- 5. VALUE PROPS + SPRUCE GREEN GUARANTEE SPLIT (Warm Biscuit bg) --}}
    <section class="section section--tint">
        <div class="container split-grid">
            <div>
                <span class="eyebrow">REAL-TIME INSIGHTS. STRONGER BOND.</span>
                <h2>AI that cares is the <span class="wavy">future</span> of dog wellness.</h2>
                <p>Traditional activity trackers only count steps. KOVU combines biometric sensing with canine body-language AI to protect your dog's emotional and physical well-being.</p>

                <div class="feature-list">
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Real-time emotion tracking</strong>
                            <span>Instant live alerts when your dog shifts into Alert, Scared, Defensive, or Needs Space.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>AI-powered accuracy</strong>
                            <span>90%–95% validated prediction confidence across breeds, ages, and daily environments.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Personalised insights</strong>
                            <span>Learns your individual dog's baseline within 48 hours for tailored recommendations.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Health &amp; wellness monitoring</strong>
                            <span>Tracks resting heart rhythm, sleep quality, decompression time, and stress load.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Activity &amp; behaviour trends</strong>
                            <span>Daily and weekly reports you can share directly with your vet or positive trainer.</span>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="guarantee-card">
                <div class="guarantee-card__icon">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <h3>30-day money back guarantee</h3>
                <p>Try the KOVU Smart Collar on your daily walks, at home, and during training. If you don't feel closer and more tuned in to your dog within 30 days, return it for a full refund — no hoops, no hassle.</p>
                <a href="{{ route('collar') }}" class="btn btn--outline-white">Explore KOVU Kits &rarr;</a>
            </aside>
        </div>
    </section>

    {{-- 6. DARK SOCIAL PROOF STATS BAND (#232E3A) --}}
    <section class="section section--dark">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card__icon">&#9733;</div>
                    <div class="stat-card__num">93%+</div>
                    <div class="stat-card__label">Average AI prediction confidence</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon">&#9829;</div>
                    <div class="stat-card__num">9</div>
                    <div class="stat-card__label">Distinct decoded canine emotions</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon">&#9201;</div>
                    <div class="stat-card__num">24/7</div>
                    <div class="stat-card__label">Real-time emotion &amp; wellness tracking</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. FEATURED KITS 2x2 GRID (Warm Biscuit bg) --}}
    <section class="section section--tint" id="kits">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">START TODAY</span>
                <h2>Most popular KOVU kits.</h2>
                <p>Waterproof (IP67), feather-light, and ready for small, medium, and large dogs. Every kit ships free with our 30-day guarantee.</p>
            </div>

            <div class="kits-grid">
                @foreach($packages as $pkg)
                    <article class="kit-card">
                        <div class="kit-card__media">
                            <img src="{{ asset(ltrim($pkg['image'], '/')) }}" alt="{{ $pkg['title'] }}" onerror="this.src='{{ asset('images/kovu-poster.jpg') }}'">
                            <span class="price-badge">{{ $pkg['price'] }}</span>
                        </div>
                        <div class="kit-card__body">
                            <span class="kit-card__tag">{{ $pkg['tag'] }}</span>
                            <h3>{{ $pkg['title'] }}</h3>
                            <p style="font-size: 0.96rem; margin-bottom: 10px;">{{ $pkg['summary'] }}</p>
                            <a href="{{ route('collar') }}#{{ $pkg['id'] }}" class="kit-card__link">Learn More &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. TESTIMONIALS & REAL RESULTS (White bg) --}}
    <section class="section center" id="reviews">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">REAL RESULTS</span>
                <h2>You can be your dog's best advocate with KOVU.</h2>
                <p>See how dog parents, rescue adopters, and positive trainers use KOVU every day.</p>
                <div class="rating-pill">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span>4.9 / 5.0 from verified KOVU dog parents</span>
                </div>
            </div>

            <div class="reviews-track" id="reviewsTrack">
                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Caught my shepherd's stress before he barked"</h3>
                    <p class="review-card__text">KOVU flagged 'Needs Space' 20 seconds before Max used to lunge on leash. Crossing the street early completely transformed our evening walks.</p>
                    <div class="review-card__author">Hannah M. &middot; German Shepherd parent</div>
                </article>

                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Peace of mind while I'm at the office"</h3>
                    <p class="review-card__text">Checking Today's Summary and seeing 4 hours of 'Comfortable' and zero 'Scared' spikes after we adjusted her morning routine was worth every penny.</p>
                    <div class="review-card__author">Daniel R. &middot; Golden Retriever parent</div>
                </article>

                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Our trainer loves the weekly emotion reports"</h3>
                    <p class="review-card__text">Instead of guessing what triggered our rescue pup, we brought KOVU's behaviour trend chart to our sessions. Progress doubled in three weeks.</p>
                    <div class="review-card__author">Priya K. &middot; Rescue Mix parent</div>
                </article>

                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Lightweight, durable, and spot-on accuracy"</h3>
                    <p class="review-card__text">The collar survived muddy hikes and rainstorms without a scratch, and the 'Let's Play' vs 'Alert' distinction is uncannily accurate.</p>
                    <div class="review-card__author">Marcus T. &middot; Australian Shepherd parent</div>
                </article>
            </div>

            <div class="carousel-controls">
                <button class="carousel-btn" id="reviewsPrev" aria-label="Previous review">&larr;</button>
                <button class="carousel-btn" id="reviewsNext" aria-label="Next review">&rarr;</button>
            </div>
        </div>
    </section>

    {{-- 9. INTERACTIVE VALUE CALCULATOR (Warm Biscuit bg) --}}
    <section class="section section--tint" id="calculator">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">DO THE MATH</span>
                <h2>Wondering if a KOVU Smart Collar is worth it?</h2>
                <p>Compare the annual cost of trial-and-error behaviour consultations against 24/7 AI emotional insights with KOVU.</p>
            </div>

            <div class="calc-card">
                <div class="calc-form">
                    <div class="field-group">
                        <label for="calcDogs">How many dogs do you have?</label>
                        <select id="calcDogs" class="field-input">
                            <option value="1" selected>1 Dog</option>
                            <option value="2">2 Dogs</option>
                            <option value="3">3 Dogs</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="calcSessions">Private behaviour / vet stress visits per year</label>
                        <input id="calcSessions" type="number" min="1" max="50" value="8" class="field-input">
                    </div>

                    <div class="field-group">
                        <label for="calcRate">Average cost per session ($)</label>
                        <input id="calcRate" type="number" min="40" max="400" value="115" class="field-input">
                    </div>

                    <button type="button" id="calcSubmit" class="btn btn--primary" style="width: 100%;">Calculate Savings &rarr;</button>
                </div>

                <div class="calc-results">
                    <h3>Estimated Annual Value</h3>
                    <table class="calc-table">
                        <tr>
                            <td>Traditional trial-and-error visits</td>
                            <td id="resTraditional">$920</td>
                        </tr>
                        <tr>
                            <td>KOVU Smart Collar (one-time)</td>
                            <td id="resKovu">$199</td>
                        </tr>
                    </table>

                    <div class="calc-highlight">
                        <div class="calc-box">
                            <span>Estimated Savings</span>
                            <strong id="resSaved">$721</strong>
                        </div>
                        <div class="calc-box">
                            <span>Time Saved</span>
                            <strong id="resHours">16 hrs/yr</strong>
                        </div>
                    </div>

                    <a href="{{ route('collar') }}" class="btn btn--primary" style="width: 100%;">Get Started with KOVU &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. KOVU IN ACTION VISUAL GALLERY (All 6 Brand Visuals) --}}
    <section class="section center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">JOIN THE KOVU MOVEMENT</span>
                <h2>Because their lives <span class="wavy">matter</span> too.</h2>
                <p>Explore the KOVU Smart Collar, live mobile app, and the 9-emotion AI experience built for dogs and the people who love them.</p>
            </div>

            <div class="gallery-grid">
                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309625.jpg') }}" alt="KOVU Next-Gen AI Smart Collar">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Next-Gen AI Smart Collar</strong>
                        <span>IP68 waterproof &middot; Heart rate &amp; body temp tracking</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="KOVU App & Golden Retriever">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Live Mobile Wellness App</strong>
                        <span>Monitor health, steps, location &amp; daily mood</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309627.jpg') }}" alt="9 Emotions 1 Smart Collar">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>9 Emotions. 1 Smart Collar.</strong>
                        <span>90%–95% validated canine emotion predictions</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309628.jpg') }}" alt="Every Emotion Tells a Story">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Every Emotion Tells a Story</strong>
                        <span>Respond with care, empathy &amp; the right attention</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309629.jpg') }}" alt="Walks with KOVU Smart Collar">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Stronger Bond on Every Walk</strong>
                        <span>Understand their world outdoors and at home</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309630.jpg') }}" alt="KOVU Global Launch Banner">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>They Show It. We Know It.</strong>
                        <span>Trusted by dog parents across the globe</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 11. PRESS LOGOS BAR (Warm Biscuit bg) --}}
    <section class="section section--tint center" style="padding: 68px 0;">
        <div class="container">
            <h2 style="font-size: 1.65rem; margin-bottom: 8px;">As featured in:</h2>
            <div class="press-logos">
                <span class="press-logo">TechCrunch</span>
                <span class="press-logo">WIRED</span>
                <span class="press-logo">PetMD</span>
                <span class="press-logo">Modern Dog</span>
                <span class="press-logo">Fast Company</span>
                <span class="press-logo">The Bark</span>
            </div>
        </div>
    </section>

    {{-- 11. LEAD CAPTURE / FREE GUIDE CTA BANNER --}}
    <section class="section" id="free-guide" style="padding-top: 12px;">
        <div class="container">
            <div class="cta-banner center">
                <span class="eyebrow" style="color: #F2B33D;">100% FREE · INSTANT DOWNLOAD</span>
                <h2>Get the FREE 9-Emotions Body Language Guide</h2>
                <p class="center-narrow">Learn the visual cues behind all 9 canine emotions — plus receive $25 off your first KOVU Smart Collar. No spam, unsubscribe anytime.</p>

                @if(session('lead_success'))
                    <div class="alert-success" style="max-width: 760px; margin: 22px auto 0; text-align: left;">
                        {{ session('lead_success') }}
                    </div>
                @endif

                @if($errors->any() && old('form_type') === 'lead')
                    <div class="alert-error" style="max-width: 760px; margin: 22px auto 0; text-align: left;">
                        Please fill in all fields with a valid email address.
                    </div>
                @endif

                <form action="{{ route('lead.submit') }}#free-guide" method="POST" class="lead-form-grid">
                    @csrf
                    <input type="hidden" name="form_type" value="lead">
                    <input type="text" name="first_name" autocomplete="given-name" class="field-input" placeholder="Your First Name" value="{{ old('first_name') }}" required>
                    <input type="text" name="dog_name" autocomplete="off" class="field-input" placeholder="Your Dog's Name" value="{{ old('dog_name') }}" required>
                    <input type="email" name="email" autocomplete="email" class="field-input" placeholder="Email Address" value="{{ old('email') }}" required>
                    <select name="goal" class="field-input" required>
                        <option value="Understand daily emotions">Goal: Daily Emotions</option>
                        <option value="Reduce anxiety & stress">Goal: Reduce Anxiety</option>
                        <option value="Manage leash reactivity">Goal: Leash Reactivity</option>
                        <option value="Track health & wellness">Goal: Health &amp; Wellness</option>
                    </select>
                    <div style="grid-column: 1 / -1; margin-top: 8px;">
                        <button type="submit" class="btn btn--primary">Send My Free Guide &amp; $25 Code &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

