@extends('layouts.app')

@section('title', 'Contact KOVU — Support, Sizing & Pre-Order Inquiries')

@section('content')
    {{-- 1. WARM HERO SPLIT (SpiritDog Contact Architecture) --}}
    <section class="hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">/</span>
                <span>Contact Us</span>
            </nav>

            <div class="hero-grid">
                <div>
                    <span class="eyebrow">WE'D LOVE TO HEAR FROM YOU</span>
                    <h1>Reach <span class="wavy">our team!</span></h1>
                    <p>Have a question about collar sizing, multi-dog discounts, trainer clinics, or your order? Our human support team replies within 1 business day.</p>

                    <div class="btn-group">
                        <a href="mailto:hello@kovu.com" class="btn btn--primary">Email hello@kovu.com &rarr;</a>
                        <a href="tel:+447301546119" class="btn btn--outline">+44 7301546119</a>
                    </div>
                </div>

                <div class="circle-portrait-wrap">
                    <div class="blob-peach" style="width: 300px; height: 300px;"></div>
                    <div class="circle-portrait" style="width: 340px; height: 340px;">
                        <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="Happy Golden Retriever wearing KOVU smart collar">
                    </div>

                    <div class="floating-pill floating-pill--bottom">
                        <span class="floating-pill__dot"></span>
                        <div>
                            <strong>Fast Friendly Replies</strong>
                            <span>Mon–Fri · 9am–6pm EST</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. 3-COLUMN CONTACT METHOD CARDS --}}
    <section class="section section--tint">
        <div class="container">
            <div class="contact-methods">
                <div class="method-card">
                    <span class="story-tag">SOCIAL MEDIA</span>
                    <h3>Follow KOVU</h3>
                    <p style="margin: 0;">
                        Instagram: <a href="https://instagram.com/kovu_005" target="_blank" rel="noopener noreferrer" style="color: var(--kv-ember); font-weight: 700;">@kovu_005</a><br>
                        TikTok: <a href="https://www.tiktok.com/@Kovu_005" target="_blank" rel="noopener noreferrer" style="color: var(--kv-ember); font-weight: 700;">@Kovu_005</a>
                    </p>
                </div>

                <div class="method-card">
                    <span class="story-tag">EMAIL US</span>
                    <h3><a href="mailto:hello@kovu.com">hello@kovu.com</a></h3>
                    <p style="margin: 0;">For sizing help, pre-orders, trainer partnerships, and press inquiries. Replies within 24 hours.</p>
                </div>

                <div class="method-card">
                    <span class="story-tag">PHONE SUPPORT</span>
                    <h3><a href="tel:+447301546119">+44 7301546119</a></h3>
                    <p style="margin: 0;">Call or message a KOVU care specialist directly for sizing, orders, and support.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. WORKING CONTACT FORM --}}
    <section class="section" id="contact-form">
        <div class="container">
            <div class="contact-form-card">
                <div class="center" style="margin-bottom: 28px;">
                    <span class="eyebrow">SEND A MESSAGE</span>
                    <h2>Tell us about you &amp; your dog.</h2>
                </div>

                @if(session('contact_success'))
                    <div class="alert-success">{{ session('contact_success') }}</div>
                @endif

                @if($errors->any() && old('form_type') === 'contact')
                    <div class="alert-error">
                        Please check your details and enter a message of at least 10 characters.
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}#contact-form" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="contact">

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
                        <div class="field-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" autocomplete="name" class="field-input" placeholder="Alex Rivera" value="{{ old('name') }}" required>
                        </div>

                        <div class="field-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" autocomplete="email" class="field-input" placeholder="alex@example.com" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="topic">How can we help?</label>
                        <select id="topic" name="topic" class="field-input" required>
                            <option value="Order & Pre-Order Inquiry" {{ request('kit') ? 'selected' : '' }}>Order / Pre-Order KOVU Collar</option>
                            <option value="Collar Sizing Help">Collar Sizing &amp; Breed Fit</option>
                            <option value="Trainer or Vet Clinic Bundle">Trainer / Vet Clinic Partnership</option>
                            <option value="Returns & 30-Day Guarantee">Returns &amp; 30-Day Guarantee</option>
                            <option value="General Question">General Question</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" class="field-input" placeholder="Share your dog's breed, weight, or any questions you have..." required>{{ old('message') ?: (request('kit') ? 'Hi KOVU team, I would like to order the ' . request('kit') . ' kit for my dog!' : '') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn--primary" style="width: 100%;">Send Message &rarr;</button>
                </form>
            </div>
        </div>
    </section>

    {{-- 4. HOW WE CAN HELP (4 Triage Cards like SpiritDog Contact Page) --}}
    <section class="section section--tint">
        <div class="container">
            <div class="center center-narrow">
                <span class="eyebrow">HOW WE CAN HELP</span>
                <h2>Quick answers before you write.</h2>
            </div>

            <div class="story-grid">
                <div class="story-card">
                    <span class="story-tag">SIZING</span>
                    <h3>Unsure between Small, Medium, or Large?</h3>
                    <p style="margin: 0;">Send us your dog's neck measurement and weight — we'll recommend the exact strap size, and free size exchanges are always included.</p>
                </div>

                <div class="story-card">
                    <span class="story-tag">MULTI-DOG HOMES</span>
                    <h3>Have 2 or more dogs?</h3>
                    <p style="margin: 0;">One KOVU account tracks up to 5 dogs simultaneously with individual emotion baselines and side-by-side daily timelines.</p>
                </div>

                <div class="story-card">
                    <span class="story-tag">TRAINERS &amp; VETS</span>
                    <h3>Running a clinic or training practice?</h3>
                    <p style="margin: 0;">Ask about our Trainer &amp; Vet Bundle with multi-client dashboards and downloadable emotion trend reports.</p>
                </div>

                <div class="story-card">
                    <span class="story-tag">GUARANTEE</span>
                    <h3>Need a return or warranty exchange?</h3>
                    <p style="margin: 0;">Every KOVU Smart Collar is covered by our 30-day money-back guarantee and 1-year hardware replacement warranty.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

