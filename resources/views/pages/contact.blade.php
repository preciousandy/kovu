@extends('layouts.app')

@section('title', 'Contact KovuPet — Support, Sizing & Pre-Order Inquiries | kovupet.com')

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
                    <p>Have a question about dog or cat collar sizing, breakaway straps, multi-pet packs, vet clinics, or your order? Our human support team replies within 1 business day.</p>

                    <div class="btn-group">
                        <a href="mailto:info@kovupet.com" class="btn btn--primary">Email info@kovupet.com &rarr;</a>
                        <a href="tel:+447301546119" class="btn btn--outline">+44 7301546119</a>
                    </div>
                </div>

                <div class="circle-portrait-wrap">
                    <div class="blob-peach" style="width: 300px; height: 300px;"></div>
                    <div class="circle-portrait" style="width: 340px; height: 340px;">
                        <img src="{{ asset('img/5807837047933309626.jpg') }}" alt="Happy Golden Retriever wearing KovuPet smart collar">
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
                    <h3>Follow KovuPet</h3>
                    <div style="display: grid; gap: 10px; margin-top: 8px;">
                        <a href="https://instagram.com/kovupet_005" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 9px; color: var(--kv-ink); font-weight: 700;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E8722A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            <span>@kovupet_005</span>
                        </a>
                        <a href="https://www.tiktok.com/@kovupet_005" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 9px; color: var(--kv-ink); font-weight: 700;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#E8722A" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52V6.83a4.84 4.84 0 0 1-1-.14z"/></svg>
                            <span>@kovupet_005</span>
                        </a>
                        <a href="https://facebook.com/kovupet_005" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 9px; color: var(--kv-ink); font-weight: 700;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#E8722A" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                            <span>kovupet_005</span>
                        </a>
                    </div>
                </div>

                <div class="method-card">
                    <span class="story-tag">EMAIL US</span>
                    <h3><a href="mailto:info@kovupet.com">info@kovupet.com</a></h3>
                    <p style="margin: 0;">For sizing help, pre-orders, trainer partnerships, and press inquiries. Replies within 24 hours.</p>
                </div>

                <div class="method-card">
                    <span class="story-tag">PHONE SUPPORT</span>
                    <h3><a href="tel:+447301546119">+44 7301546119</a></h3>
                    <p style="margin: 0;">Call or message a KovuPet care specialist directly for sizing, orders, and support.</p>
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
                    <h2>Tell us about you &amp; your pets.</h2>
                </div>

                @if(session('contact_success'))
                    <div class="alert-success">{{ session('contact_success') }}</div>
                @endif

                @if(session('contact_error'))
                    <div class="alert-error">{{ session('contact_error') }}</div>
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
                            <option value="Order & Pre-Order Inquiry" {{ request('kit') ? 'selected' : '' }}>Order / Pre-Order KovuPet Collar</option>
                            <option value="Dog & Cat Collar Sizing Help">Dog &amp; Cat Collar Sizing Help</option>
                            <option value="Vet or Behaviourist Clinic Bundle">Vet / Behaviourist Clinic Partnership</option>
                            <option value="Returns & 30-Day Guarantee">Returns &amp; 30-Day Guarantee</option>
                            <option value="General Question">General Question</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" class="field-input" placeholder="Share your dog or cat's breed, weight, or any questions you have..." required>{{ old('message') ?: (request('kit') ? 'Hi KovuPet team, I would like to order the ' . request('kit') . ' kit for my pet!' : '') }}</textarea>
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
                    <h3>Unsure between Cat Breakaway or Dog S/M/L?</h3>
                    <p style="margin: 0;">Send us your dog or cat's neck measurement and weight — we'll recommend the exact strap size, and free size exchanges are always included.</p>
                </div>

                <div class="story-card">
                    <span class="story-tag">MULTI-PET HOMES</span>
                    <h3>Have dogs, cats, or both?</h3>
                    <p style="margin: 0;">One KovuPet account tracks up to 5 pets simultaneously with species-tuned dog &amp; cat emotion baselines and side-by-side daily timelines.</p>
                </div>

                <div class="story-card">
                    <span class="story-tag">TRAINERS &amp; VETS</span>
                    <h3>Running a clinic or training practice?</h3>
                    <p style="margin: 0;">Ask about our Trainer &amp; Vet Bundle with multi-client dashboards and downloadable emotion trend reports.</p>
                </div>

                <div class="story-card">
                    <span class="story-tag">GUARANTEE</span>
                    <h3>Need a return or warranty exchange?</h3>
                    <p style="margin: 0;">Every KovuPet Smart Collar is covered by our 30-day money-back guarantee and 1-year hardware replacement warranty.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

