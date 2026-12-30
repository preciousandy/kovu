@extends('layouts.app')

@section('title', 'KovuPet — They Show It. We Know It. | AI Smart Pet Collar for Dogs & Cats')

@section('content')
    {{-- 1. HERO SECTION (Warm Biscuit -> White Gradient, 2-Col Split) --}}
    <section class="hero" id="heroSlider">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">UNDERSTAND. PROTECT. CONNECT. &middot; FOR DOGS &amp; CATS</span>
                <h1>They show it. We <span class="wavy">know</span> it.</h1>
                <p class="hero-subheadline">9 emotions. 1 smart pet collar — built especially for dogs &amp; cats.</p>

                <div class="hero-rotator" aria-live="polite">
                    <span id="heroRotatorText">Wish you knew if your dog or cat is stressed, anxious, or just excited?</span>
                    <span class="rotator-cursor" aria-hidden="true"></span>
                </div>

                <div class="btn-group">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Order KovuPet Collar &rarr;</a>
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
                    <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="Golden Retriever wearing KovuPet AI Smart Pet Collar with live mobile app">
                </div>

                <div class="photo-frame photo-frame--secondary">
                    <img src="{{ asset('images/kovu-cat.jpg') }}" alt="Affectionate cat wearing KovuPet AI Smart Pet Collar" onerror="this.src='{{ asset('img/5807837047933309625.jpg') }}'">
                </div>

                <div class="floating-pill floating-pill--top">
                    <span class="floating-pill__dot"></span>
                    <div>
                        <strong>Let's Play · 94%</strong>
                        <span>Live Dog &amp; Cat AI</span>
                    </div>
                </div>

                <div class="floating-pill floating-pill--bottom">
                    <div>
                        <strong>Dogs &amp; Cats</strong>
                        <span>9 real-time pet emotions</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. INTRO & INTERACTIVE LIVE SHOWCASE (White bg) --}}
    <section class="section center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">WELCOME TO KOVUPET</span>
                <h2>Understand your pet like <span class="wavy">never before.</span></h2>
                <p>KovuPet uses AI and biometric motion sensors to decode your pet's body language — specially tuned for dogs and cats — telling you how they feel in real time straight on your phone.</p>
            </div>

            <div class="showcase-card">
                <div>
                    <span class="eyebrow" style="color: #F2B33D;">INTERACTIVE PREVIEW</span>
                    <h3 style="color: #FFFFFF; font-size: 1.85rem; margin-bottom: 12px;">Tap any emotion to see what KovuPet detects</h3>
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
                        <strong style="font-family: var(--kv-font-display); color: #fff; letter-spacing: 0.05em;">KOVUPET APP</strong>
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
                <span class="eyebrow">WHY PET PARENTS SWITCH TO KOVUPET</span>
                <h2>Do any of these statements sound like you?</h2>
            </div>

            <div class="pain-grid">
                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>You can't always tell whether your cat is quietly stressed and hiding — or whether your dog is genuinely relaxed around guests.</p>
                </div>

                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>Your pet's reactions feel sudden — and you wish you had a 30-second heads-up before your dog barks or your cat swats and retreats.</p>
                </div>

                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>You worry about separation anxiety while you're at work and want objective proof that your dog or cat is calm and comfortable.</p>
                </div>

                <div class="pain-card">
                    <div class="pain-card__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    </div>
                    <p>You want to stop guessing and give your vet or behaviourist real daily wellness and emotional data for your pets.</p>
                </div>
            </div>

            <div class="center-narrow">
                <h3>You're not alone!</h3>
                <p>Dogs and cats communicate constantly through micro-postures and physiological shifts. KovuPet translates those signals into plain English so you can respond with confidence.</p>
                <div style="margin-top: 24px;">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Understand your pet today &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. 9 EMOTIONS GRID (White bg) --}}
    <section class="section center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">9 EMOTIONS · 1 SMART COLLAR · DOGS &amp; CATS</span>
                <h2>Accurate predictions for every <span class="wavy">feeling.</span></h2>
                <p>Trained on thousands of hours of canine and feline ethology data, KovuPet identifies 9 distinct pet emotional states with 90%–95% confidence.</p>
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
                <a href="{{ route('emotions') }}" class="btn btn--outline">See how KovuPet AI decodes each emotion &rarr;</a>
            </div>
        </div>
    </section>

    {{-- 5. VALUE PROPS + SPRUCE GREEN GUARANTEE SPLIT (Warm Biscuit bg) --}}
    <section class="section section--tint">
        <div class="container split-grid">
            <div>
                <span class="eyebrow">REAL-TIME INSIGHTS. STRONGER BOND.</span>
                <h2>AI that cares is the <span class="wavy">future</span> of pet wellness.</h2>
                <p>Traditional activity trackers only count steps. KovuPet combines biometric sensing with canine &amp; feline body-language AI to protect your pet's emotional and physical well-being.</p>

                <div class="feature-list">
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Real-time emotion tracking</strong>
                            <span>Instant live alerts when your dog or cat shifts into Alert, Scared, Defensive, or Needs Space.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>AI-powered accuracy</strong>
                            <span>90%–95% validated prediction confidence across dog &amp; cat breeds, ages, and daily environments.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Personalised insights</strong>
                            <span>Learns your individual pet's baseline within 48 hours for tailored recommendations.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Health &amp; wellness monitoring</strong>
                            <span>Tracks resting heart rhythm, body temperature, sleep quality, and stress load.</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-row__icon">&#10003;</div>
                        <div>
                            <strong>Activity &amp; behaviour trends</strong>
                            <span>Daily and weekly reports you can share directly with your vet or pet behaviourist.</span>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="guarantee-card">
                <div class="guarantee-card__icon">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <h3>30-day money back guarantee</h3>
                <p>Try the KovuPet Smart Collar with your dog or cat at home, on walks, and during play. If you don't feel closer and more tuned in to your pet within 30 days, return it for a full refund — no hoops, no hassle.</p>
                <a href="{{ route('collar') }}" class="btn btn--outline-white">Explore KovuPet Kits &rarr;</a>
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
                    <div class="stat-card__label">Decoded dog &amp; cat emotions</div>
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
                <h2>Most popular KovuPet kits.</h2>
                <p>Waterproof (IP68), feather-light, and available in cat breakaway and dog S/M/L sizes. Every kit ships with our 30-day guarantee.</p>
            </div>

            <div class="kits-grid">
                @foreach($packages as $pkg)
                    <article class="kit-card">
                        <div class="kit-card__media">
                            <img src="{{ asset(ltrim($pkg['image'], '/')) }}" alt="{{ $pkg['title'] }}" onerror="this.src='{{ asset('images/kovu-poster.jpg') }}'">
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
                <h2>You can be your pet's best advocate with KovuPet.</h2>
                <p>See how dog parents, cat lovers, and multi-pet households use KovuPet every day.</p>
                <div class="rating-pill">
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span>4.9 / 5.0 from verified KovuPet pet parents</span>
                </div>
            </div>

            <div class="reviews-track" id="reviewsTrack">
                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Caught my shepherd's stress before he barked"</h3>
                    <p class="review-card__text">KovuPet flagged 'Needs Space' 20 seconds before Max used to lunge on leash. Crossing the street early completely transformed our evening walks.</p>
                    <div class="review-card__author">Hannah M. &middot; German Shepherd parent</div>
                </article>

                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Finally knew why my cat was hiding"</h3>
                    <p class="review-card__text">Cats hide stress so well, but KovuPet showed Mochi's 'Scared' and 'Alert' spikes whenever construction started outside. Moving her perch brought her right back to 'Comfortable'.</p>
                    <div class="review-card__author">Claire B. &middot; Ginger Tabby parent</div>
                </article>

                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Peace of mind for both our dog and cat"</h3>
                    <p class="review-card__text">Introducing a rescue dog to our resident cat was stressful until we got the Multi-Pet Pack. Seeing both moods side by side helped us build calm routines fast.</p>
                    <div class="review-card__author">Daniel R. &middot; Golden Retriever &amp; Cat parent</div>
                </article>

                <article class="review-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <h3>"Our vet loves the weekly wellness reports"</h3>
                    <p class="review-card__text">Bringing KovuPet's heart-rate, body-temp, and emotion trend chart to our checkup made diagnosing our senior cat's discomfort effortless.</p>
                    <div class="review-card__author">Priya K. &middot; Multi-Pet Household</div>
                </article>
            </div>

            <div class="carousel-controls">
                <button class="carousel-btn" id="reviewsPrev" aria-label="Previous review">&larr;</button>
                <button class="carousel-btn" id="reviewsNext" aria-label="Next review">&rarr;</button>
            </div>
        </div>
    </section>

    {{-- 9. KOVUPET IN ACTION VISUAL GALLERY (All 6 Brand Visuals) --}}
    <section class="section section--tint center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">JOIN THE KOVUPET MOVEMENT</span>
                <h2>Because their lives <span class="wavy">matter</span> too.</h2>
                <p>Explore the KovuPet Smart Collar, live mobile app, and the 9-emotion AI experience built for pets — especially dogs and cats.</p>
            </div>

            <div class="gallery-grid">
                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('images/kovu-cat.jpg') }}" alt="Cat wearing KovuPet AI Smart Pet Collar" onerror="this.src='{{ asset('img/5807837047933309625.jpg') }}'">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Designed for Cats Too</strong>
                        <span>Feather-light breakaway collar for subtle feline cues</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('images/kovu-dog-cat.jpg') }}" alt="Dog and Cat wearing KovuPet Smart Pet Collars together" onerror="this.src='{{ asset('img/5807837047933309626.jpg') }}'">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Harmony for Dogs &amp; Cats</strong>
                        <span>Track multi-pet moods side by side in one app</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309625.jpg') }}" alt="KovuPet Next-Gen AI Smart Collar">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Next-Gen AI Smart Collar</strong>
                        <span>IP68 waterproof &middot; Heart rate &amp; body temp tracking</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="KovuPet App & Golden Retriever">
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
                        <span>90%–95% validated pet emotion predictions</span>
                    </figcaption>
                </figure>

                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309630.jpg') }}" alt="KovuPet Global Launch Banner">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>They Show It. We Know It.</strong>
                        <span>Trusted by dog &amp; cat parents across the globe</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 10. PRESS LOGOS BAR (White bg) --}}
    <section class="section center" style="padding: 68px 0;">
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
                <h2>Get the FREE 9-Emotions Pet Body Language Guide</h2>
                <p class="center-narrow">Learn the visual cues behind all 9 emotions in dogs and cats, plus get early access to KovuPet Smart Collar updates. No spam, unsubscribe anytime.</p>

                @if(session('lead_success'))
                    <div class="alert-success" style="max-width: 760px; margin: 22px auto 0; text-align: left;">
                        {{ session('lead_success') }}
                    </div>
                @endif

                @if(session('lead_error'))
                    <div class="alert-error" style="max-width: 760px; margin: 22px auto 0; text-align: left;">
                        {{ session('lead_error') }}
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
                    <input type="text" name="pet_name" autocomplete="off" class="field-input" placeholder="Your Pet's Name (Dog or Cat)" value="{{ old('pet_name') }}" required>
                    <input type="email" name="email" autocomplete="email" class="field-input" placeholder="Email Address" value="{{ old('email') }}" required>
                    <select name="goal" class="field-input" required>
                        <option value="Understand daily emotions">Goal: Daily Dog &amp; Cat Emotions</option>
                        <option value="Reduce anxiety & stress">Goal: Reduce Pet Anxiety &amp; Stress</option>
                        <option value="Multi-pet dog & cat harmony">Goal: Dog &amp; Cat Harmony</option>
                        <option value="Track health & wellness">Goal: Health &amp; Wellness</option>
                    </select>
                    <div style="grid-column: 1 / -1; margin-top: 8px;">
                        <button type="submit" class="btn btn--primary">Send My Free Guide &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

