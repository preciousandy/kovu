@extends('layouts.app')

@section('title', 'About KOVU — Our Story, Mission & Canine AI Science')

@section('content')
    {{-- 1. WARM HERO SPLIT (SpiritDog About Page Architecture) --}}
    <section class="hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">/</span>
                <span>About Us</span>
            </nav>

            <div class="hero-grid">
                <div>
                    <span class="eyebrow">OUR MISSION</span>
                    <h1>We're <span class="wavy">KOVU</span> — giving every dog a voice through AI.</h1>
                    <p class="hero-subheadline">Understand. Protect. Connect.</p>
                    <p>KOVU was founded by canine behaviourists, veterinary researchers, and AI engineers who believed dog parents shouldn't have to guess when their best friend is anxious, overwhelmed, or ready to play.</p>

                    <div class="badge-2x2">
                        <div class="mini-badge">
                            <span class="mini-badge__icon">&#10003;</span>
                            <span>9 Validated Emotions</span>
                        </div>
                        <div class="mini-badge">
                            <span class="mini-badge__icon">&#10003;</span>
                            <span>90%–95% AI Confidence</span>
                        </div>
                        <div class="mini-badge">
                            <span class="mini-badge__icon">&#10003;</span>
                            <span>Vet &amp; Ethologist Backed</span>
                        </div>
                        <div class="mini-badge">
                            <span class="mini-badge__icon">&#10003;</span>
                            <span>100% Force-Free Tech</span>
                        </div>
                    </div>

                    <div class="btn-group">
                        <a href="{{ route('collar') }}" class="btn btn--primary">Explore KOVU Collar &rarr;</a>
                        <a href="{{ route('home') }}#reviews" class="btn btn--outline">Read Owner Stories</a>
                    </div>

                    <div class="trust-line">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                        <span>Zero shocks, zero vibrations — pure passive biometric listening</span>
                    </div>
                </div>

                <div class="circle-portrait-wrap">
                    <div class="blob-peach" style="width: 310px; height: 310px; top: 0; right: 20px;"></div>
                    <div class="circle-portrait">
                        <img src="{{ asset('img/5807837047933309629.jpg') }}" alt="Walking with Golden Retriever wearing KOVU Smart Collar" style="object-position: 82% center;">
                    </div>

                    <div class="floating-pill floating-pill--top">
                        <div>
                            <strong>AI That Cares</strong>
                            <span>Built with canine ethologists</span>
                        </div>
                    </div>

                    <div class="floating-pill floating-pill--bottom">
                        <div>
                            <strong>50,000+ Hours</strong>
                            <span>Annotated dog body language</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. FOUNDER QUOTE BLOCK --}}
    <section class="section" style="padding: 64px 0;">
        <div class="container">
            <div class="quote-block">
                <blockquote>
                    "Dogs never hide how they feel — they show it in every shift of weight, breath, and posture. We built KOVU so every loving owner can finally read those signals in real time."
                </blockquote>
                <cite>The KOVU Founding Team &mdash; Canine AI &amp; Ethology Lab</cite>
            </div>
        </div>
    </section>

    {{-- 3. OUR STORY (4-Card Milestone Grid) --}}
    <section class="section section--tint">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">OUR STORY</span>
                <h2>From rescue dog guesswork to real-time clarity.</h2>
                <p>Every feature inside the KOVU Smart Collar was shaped by real dogs, real shelters, and peer-reviewed behavioural science.</p>
            </div>

            <div class="story-grid">
                <article class="story-card">
                    <span class="story-tag">THE SPARK</span>
                    <h3>Born from a misunderstood rescue</h3>
                    <p style="margin-bottom: 0;">Our namesake dog, Kovu, was a sensitive rescue who went from calm to overwhelmed in seconds. We realized his body was warning us long before he barked — we just couldn't see it fast enough.</p>
                </article>

                <article class="story-card">
                    <span class="story-tag">ETHOLOGY + AI</span>
                    <h3>50,000+ hours of canine behaviour data</h3>
                    <p style="margin-bottom: 0;">We partnered with certified animal behaviourists to pair multi-axis motion, posture, and heart-rate variability readings with frame-by-frame emotion annotations across 60+ breeds.</p>
                </article>

                <article class="story-card">
                    <span class="story-tag">9 EMOTIONS</span>
                    <h3>Precision beyond simple step counts</h3>
                    <p style="margin-bottom: 0;">Instead of vague "active vs. resting" bars, KOVU distinguishes subtle states like <em>Please</em>, <em>De-Stress</em>, <em>Alert</em>, <em>Defensive</em>, and <em>Needs Space</em> at 90%–95% confidence.</p>
                </article>

                <article class="story-card">
                    <span class="story-tag">SCIENCE-LED</span>
                    <h3>Zero aversive hardware — ever</h3>
                    <p style="margin-bottom: 0;">KOVU is 100% passive and humane. No shocks, no buzzes, no corrections — just gentle, feather-light sensing designed to deepen trust between you and your dog.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. ADVISORY BOARD / EXPERTS (Monogram Avatars like SpiritDog Mentors) --}}
    <section class="section">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">WHO SHAPED KOVU</span>
                <h2>Guided by veterinary &amp; AI leaders.</h2>
                <p>Our models are continuously validated by board-certified clinicians, positive trainers, and machine-learning scientists.</p>
            </div>

            <div class="advisors-grid">
                <div class="advisor-card">
                    <div class="monogram">ER</div>
                    <div>
                        <h3 style="margin-bottom: 4px; font-size: 1.18rem;">Dr. Elena Rostova, DVM</h3>
                        <p style="margin: 0; font-size: 0.94rem;">Veterinary Behaviourist &amp; Fear-Free Clinical Advisor specializing in canine stress physiology.</p>
                    </div>
                </div>

                <div class="advisor-card">
                    <div class="monogram">DK</div>
                    <div>
                        <h3 style="margin-bottom: 4px; font-size: 1.18rem;">David Kowalski, PhD</h3>
                        <p style="margin: 0; font-size: 0.94rem;">Lead Biometric AI Architect with 14 years in wearable sensor fusion and low-power neural networks.</p>
                    </div>
                </div>

                <div class="advisor-card">
                    <div class="monogram">SM</div>
                    <div>
                        <h3 style="margin-bottom: 4px; font-size: 1.18rem;">Sofia Morales, CPDT-KA</h3>
                        <p style="margin: 0; font-size: 0.94rem;">Force-free reactivity specialist advising on real-world walk triggers and decompression plans.</p>
                    </div>
                </div>

                <div class="advisor-card">
                    <div class="monogram">JT</div>
                    <div>
                        <h3 style="margin-bottom: 4px; font-size: 1.18rem;">Dr. James Takahashi</h3>
                        <p style="margin: 0; font-size: 0.94rem;">Canine Ethology Researcher focused on cross-breed body language and social communication.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. OUR PHILOSOPHY (3-Column Pillar Cards) --}}
    <section class="section section--tint center">
        <div class="container">
            <div class="center-narrow">
                <span class="eyebrow">OUR PHILOSOPHY</span>
                <h2>Understand. Protect. Connect.</h2>
                <p>Three commitments guide every line of code and every collar we ship.</p>
            </div>

            <div class="pillars-grid" style="text-align: left;">
                <article class="pillar-card">
                    <span class="story-tag">01 · UNDERSTAND</span>
                    <h3>Listen before reacting</h3>
                    <p style="margin: 0;">Behaviour is communication. When you know your dog feels scared or needs space, frustration turns into empathy immediately.</p>
                </article>

                <article class="pillar-card">
                    <span class="story-tag">02 · PROTECT</span>
                    <h3>Prevent stress early</h3>
                    <p style="margin: 0;">Real-time alerts and wellness trend charts help you spot hidden anxiety, overstimulation, or health shifts before they escalate.</p>
                </article>

                <article class="pillar-card">
                    <span class="story-tag">03 · CONNECT</span>
                    <h3>Build a lifelong bond</h3>
                    <p style="margin: 0;">Celebrate more joyful <em>Let's Play</em>, <em>I Like You</em>, and <em>Comfortable</em> moments every single day with science-backed clarity.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 6. PRESS LOGOS + BOTTOM CTA --}}
    <section class="section center">
        <div class="container">
            <h2 style="font-size: 1.65rem;">Recognized by pet &amp; tech press</h2>
            <div class="press-logos" style="margin-bottom: 48px;">
                <span class="press-logo">TechCrunch</span>
                <span class="press-logo">WIRED</span>
                <span class="press-logo">PetMD</span>
                <span class="press-logo">Modern Dog</span>
                <span class="press-logo">Fast Company</span>
            </div>

            <div class="gallery-grid" style="margin-bottom: 56px;">
                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309630.jpg') }}" alt="KOVU Global Campaign Reveal">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Global Movement</strong>
                        <span>Bringing canine emotional AI to every dog parent</span>
                    </figcaption>
                </figure>
                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309628.jpg') }}" alt="KOVU Smart Collar on Golden Retriever">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Precision Hardware</strong>
                        <span>Heart rate, body temp &amp; AI emotion sensing</span>
                    </figcaption>
                </figure>
                <figure class="gallery-card" style="margin: 0;">
                    <div class="gallery-card__media">
                        <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="KOVU App Wellness Tracking">
                    </div>
                    <figcaption class="gallery-card__caption">
                        <strong>Connected Everyday Care</strong>
                        <span>Because their lives matter too</span>
                    </figcaption>
                </figure>
            </div>

            <div class="cta-banner">
                <h2>Ready to hear what your dog is telling you?</h2>
                <p class="center-narrow" style="margin-bottom: 28px;">Try KOVU risk-free for 30 days and experience real-time emotional clarity on your very next walk.</p>
                <div class="btn-group btn-group--center">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Explore KOVU Kits &rarr;</a>
                    <a href="{{ route('contact') }}" class="btn btn--outline-white">Contact Our Team</a>
                </div>
            </div>
        </div>
    </section>
@endsection

