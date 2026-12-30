@extends('layouts.app')

@section('title', 'Frequently Asked Questions — KovuPet Smart Collar | kovupet.com')

@section('content')
    {{-- 1. WARM HERO SPLIT (SpiritDog FAQ Architecture) --}}
    <section class="hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">/</span>
                <span>Frequently Asked Questions</span>
            </nav>

            <div class="hero-grid">
                <div>
                    <span class="eyebrow">BEFORE YOU START</span>
                    <h1>Frequently asked <span class="wavy">questions.</span></h1>
                    <p>Everything you need to know about KovuPet's 9-emotion AI accuracy for dogs and cats, breakaway cat safety straps, collar sizing, battery life, IP68 waterproofing, and our 30-day guarantee.</p>

                    <div class="btn-group">
                        <a href="{{ route('collar') }}" class="btn btn--primary">Explore KovuPet Kits &rarr;</a>
                        <a href="{{ route('contact') }}" class="btn btn--outline">Ask a Question</a>
                    </div>
                </div>

                <div class="hero-visual" style="min-height: 350px;">
                    <div class="blob-mint"></div>
                    <div class="photo-frame" style="width: 86%; max-width: 410px; transform: rotate(-1.5deg);">
                        <img src="{{ asset('img/5807837047933309628.jpg') }}" alt="KovuPet Smart Collar on Golden Retriever">
                    </div>

                    <div class="floating-pill floating-pill--bottom">
                        <span class="floating-pill__dot"></span>
                        <div>
                            <strong>30 Days</strong>
                            <span>Money-back guarantee</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TWO-COLUMN FAQ BODY (Sticky Sidebar + Accordion) --}}
    <section class="section">
        <div class="container faq-layout">
            <aside class="faq-sidebar">
                <span class="eyebrow">NEED MORE HELP?</span>
                <h3>Still have questions?</h3>
                <p style="font-size: 0.95rem;">Our pet-loving support team responds within 1 business day — whether you're picking a dog or cat size or setting up a multi-pet household.</p>
                <a href="{{ route('contact') }}" class="btn btn--primary" style="width: 100%; margin-top: 8px;">Contact KovuPet &rarr;</a>
            </aside>

            <div class="accordion">
                <div class="accordion-item is-open">
                    <button type="button" class="accordion-trigger">
                        <span>Does KovuPet work for cats as well as dogs?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        Yes! KovuPet is built for pets — especially dogs and cats. Our app lets you select a canine or feline AI profile so the collar decodes species-specific cues (like feline slow blinks, crouched stress, and purring rest alongside canine play bows, ear posture, and tail cadence). For cats, we include an ultra-lightweight safety breakaway strap.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>How accurately does KovuPet decode my pet's 9 emotions?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        KovuPet achieves 90%–95% validated confidence across all 9 emotions (Please, Let's Play, I Like You, Scared, Alert, Defensive, De-Stress, Comfortable, and Needs Space). During the first 48 hours, KovuPet also calibrates to your individual dog or cat's resting heart rate and gait for even sharper personal accuracy.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>Does the collar ever shock, vibrate, or emit unpleasant sounds?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        Never. KovuPet is 100% passive, humane, and force-free. It contains only gentle biometric and motion sensors that listen to your pet's body language — zero shocks, zero buzzes, and zero aversive corrections.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>What pet sizes and breeds does KovuPet fit?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        KovuPet comes in four adjustable strap options — Cat Breakaway (6–20 lbs with quick-release safety clasp), Small Dog (8–22 lbs), Medium Dog (22–55 lbs), and Large Dog (55–140+ lbs). The ultra-light sensor pod sits comfortably on both short-haired and thick-coated cats and dogs.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>Is the KovuPet Smart Collar waterproof and durable for rough play?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        Yes! KovuPet is rated IP68 waterproof and dustproof, meaning it easily handles rain, mud, swimming, and energetic dog-park wrestling.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>How long does the battery last, and how does it charge?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        A single charge delivers 2–3 days of continuous real-time AI emotion, heart-rate, and body-temperature tracking. The included magnetic fast charger snaps right onto the collar and reaches 80% charge in 45 minutes.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>Do I need a subscription to use the KovuPet app?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        Live emotion tracking and Today's Summary are included with every KovuPet Smart Collar. Optional KovuPet Pro AI unlocks multi-month behavioural trend heatmaps and vet-ready PDF reports.
                    </div>
                </div>

                <div class="accordion-item">
                    <button type="button" class="accordion-trigger">
                        <span>How does the 30-day money-back guarantee work?</span>
                        <span class="accordion-icon">+</span>
                    </button>
                    <div class="accordion-body">
                        Try KovuPet at home for 30 full days. If you or your pet aren't completely delighted, simply email info@kovupet.com for a prepaid return label and a full 100% refund.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. BOTTOM CTA --}}
    <section class="section section--tint center">
        <div class="container">
            <div class="cta-banner">
                <h2>Ready to try KovuPet risk-free?</h2>
                <p class="center-narrow" style="margin-bottom: 26px;">Backed by our 30-day money-back guarantee and 1-year hardware warranty.</p>
                <div class="btn-group btn-group--center">
                    <a href="{{ route('collar') }}" class="btn btn--primary">Order KovuPet Collar &rarr;</a>
                    <a href="{{ route('emotions') }}" class="btn btn--outline-white">Explore 9 Emotions</a>
                </div>
            </div>
        </div>
    </section>
@endsection

