<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KovuPet — AI Smart Pet Collar for Dogs & Cats | kovupet.com')</title>
    <meta name="description" content="@yield('meta_description', 'KovuPet (kovupet.com) uses AI to decode your pet\'s body language — built especially for dogs and cats — across 9 distinct emotions in real time.')">

    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=3">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=3">
    <meta name="theme-color" content="#1B2430">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kovu.css') }}?v={{ filemtime(public_path('css/kovu.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ filemtime(public_path('css/shop.css')) }}">
    <style>
        /* Critical inline styles so preloader & logos never render unstyled even under aggressive CDN caching */
        .kovu-preloader{position:fixed;inset:0;z-index:9999;background:#1B2430;display:flex;align-items:center;justify-content:center;padding:24px;opacity:1;visibility:visible;transition:opacity .55s cubic-bezier(.22,1,.36,1),visibility .55s cubic-bezier(.22,1,.36,1),transform .55s cubic-bezier(.22,1,.36,1)}
        .kovu-preloader.is-hidden{opacity:0;visibility:hidden;transform:scale(1.03);pointer-events:none}
        .kovu-preloader__logo{width:min(280px,70vw);height:auto;display:block}
        .brand-logo__img{height:48px;max-height:48px;width:auto;display:block;object-fit:contain}
        .brand-logo__img--footer{height:56px;max-height:56px}
    </style>
</head>
<body>
    {{-- KovuPet Brand Preloader --}}
    <div class="kovu-preloader" id="kovuPreloader" role="status" aria-label="Loading KovuPet">
        <div class="kovu-preloader__glow" aria-hidden="true"></div>
        <div class="kovu-preloader__inner">
            <img src="{{ asset('images/kovu-logo-preloader.png') }}?v={{ filemtime(public_path('images/kovu-logo-preloader.png')) }}" alt="KovuPet — They Show It. We Know It." class="kovu-preloader__logo">
            <div class="kovu-preloader__bar" aria-hidden="true">
                <div class="kovu-preloader__bar-fill"></div>
            </div>
        </div>
    </div>

    {{-- Sticky White Header (SpiritDog Architecture) --}}
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-logo" aria-label="KovuPet Home">
                <img src="{{ asset('images/kovu-logo-light.png') }}?v={{ filemtime(public_path('images/kovu-logo-light.png')) }}" alt="KovuPet — They Show It. We Know It." class="brand-logo__img">
            </a>

            <nav class="main-nav" aria-label="Main Navigation">
                <div class="nav-item">
                    <a href="{{ route('shop.index') }}" class="nav-link {{ request()->routeIs('shop.*', 'cart.*', 'checkout.*') ? 'is-active' : '' }}">
                        Shop
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('collar') }}" class="nav-link {{ request()->routeIs('collar') ? 'is-active' : '' }}">
                        Smart Collar
                        <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </a>
                    <div class="nav-dropdown">
                        <a href="{{ route('collar') }}">All Pet Collar Kits</a>
                        <a href="{{ route('collar') }}#kovu-collar">KovuPet Smart Pet Collar</a>
                        <a href="{{ route('collar') }}#kovu-pro-bundle">Collar + 1-Year Pro AI</a>
                        <a href="{{ route('collar') }}#family-pack">Dog &amp; Cat Multi-Pet Pack</a>
                        <a href="{{ route('collar') }}#clinic-bundle">Vet &amp; Behaviourist Bundle</a>
                    </div>
                </div>

                <div class="nav-item">
                    <a href="{{ route('emotions') }}" class="nav-link {{ request()->routeIs('emotions') ? 'is-active' : '' }}">
                        9 Emotions
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about', 'contact') ? 'is-active' : '' }}">
                        About Us
                        <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </a>
                    <div class="nav-dropdown">
                        <a href="{{ route('about') }}">Our Story &amp; Science</a>
                        <a href="{{ route('faq') }}">Frequently Asked Questions</a>
                        <a href="{{ route('home') }}#reviews">Owner Testimonials</a>
                        <a href="{{ route('contact') }}">Contact KovuPet</a>
                    </div>
                </div>

                <div class="nav-item">
                    <a href="{{ route('faq') }}" class="nav-link {{ request()->routeIs('faq') ? 'is-active' : '' }}">
                        FAQ
                    </a>
                </div>
            </nav>

            @php $headerCartCount = collect(session('kovupet_cart', []))->sum('quantity'); @endphp
            <div class="header-actions">
                <a href="{{ route('cart.index') }}" class="header-cart-btn {{ request()->routeIs('shop.index') ? 'js-open-cart-drawer' : '' }}" aria-label="Shopping Cart">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    <span class="header-cart-badge js-cart-count">{{ $headerCartCount }}</span>
                </a>
                <a href="{{ route('shop.index') }}" class="btn btn--primary btn--sm">Order KovuPet</a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu" aria-expanded="false">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile Drawer --}}
    <div class="mobile-drawer" id="mobileDrawer">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('shop.index') }}">Shop KovuPet</a>
        <a href="{{ route('cart.index') }}">Shopping Cart ({{ $headerCartCount }})</a>
        <a href="{{ route('collar') }}">Smart Collar Kits</a>
        <a href="{{ route('emotions') }}">9 Decoded Emotions</a>
        <a href="{{ route('about') }}">About KovuPet</a>
        <a href="{{ route('faq') }}">Frequently Asked Questions</a>
        <a href="{{ route('contact') }}">Contact Us</a>
        <div style="margin-top: 18px;">
            <a href="{{ route('collar') }}" class="btn btn--primary" style="width: 100%; border: none; color: #fff;">Order KovuPet Collar &rarr;</a>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    {{-- Deep Slate-Navy Footer (SpiritDog Architecture) --}}
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="{{ route('home') }}" class="brand-logo brand-logo--white" style="margin-bottom: 16px;" aria-label="KovuPet Home">
                        <img src="{{ asset('images/kovu-logo-dark.png') }}?v={{ filemtime(public_path('images/kovu-logo-dark.png')) }}" alt="KovuPet — They Show It. We Know It." class="brand-logo__img brand-logo__img--footer">
                    </a>
                    <p style="font-size: 0.94rem; color: rgba(255,255,255,0.75); max-width: 300px;">
                        <strong style="color: #F2B33D;">UNDERSTAND. PROTECT. CONNECT.</strong><br>
                        AI that cares — decoding your pet's body language (especially dogs &amp; cats) across 9 real-time emotions to protect their well-being.
                    </p>
                    <div class="social-row">
                        <a href="https://instagram.com/kovupet_005" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="KovuPet Instagram (@kovupet_005)" title="Instagram: @kovupet_005">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@kovupet_005" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="KovuPet TikTok (@kovupet_005)" title="TikTok: @kovupet_005">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52V6.83a4.84 4.84 0 0 1-1-.14z"/></svg>
                        </a>
                        <a href="https://facebook.com/kovupet_005" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="KovuPet Facebook (kovupet_005)" title="Facebook: kovupet_005">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Explore</h4>
                    <ul>
                        <li><a href="{{ route('shop.index') }}">Shop KovuPet Devices</a></li>
                        <li><a href="{{ route('collar') }}">KovuPet Smart Collar</a></li>
                        <li><a href="{{ route('emotions') }}">9 Decoded Emotions</a></li>
                        <li><a href="{{ route('home') }}#free-guide">Free Pet Body Language Guide</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>About KovuPet</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">Our Story &amp; Science</a></li>
                        <li><a href="{{ route('home') }}#reviews">Customer Stories</a></li>
                        <li><a href="{{ route('faq') }}">Frequently Asked Questions</a></li>
                        <li><a href="{{ route('contact') }}">Contact Support</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul>
                        <li><a href="mailto:info@kovupet.com">info@kovupet.com</a></li>
                        <li><a href="tel:+447301546119">+44 7301546119</a></li>
                        <li><a href="https://instagram.com/kovupet_005" target="_blank" rel="noopener noreferrer">Instagram: @kovupet_005</a></li>
                        <li><a href="https://www.tiktok.com/@kovupet_005" target="_blank" rel="noopener noreferrer">TikTok: @kovupet_005</a></li>
                        <li><a href="https://facebook.com/kovupet_005" target="_blank" rel="noopener noreferrer">Facebook: kovupet_005</a></li>
                        <li style="color: #F2B33D; font-weight: 700; font-size: 0.9rem;">kovupet.com</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} KovuPet (kovupet.com). All rights reserved.</span>
                <div class="footer-legal">
                    <a href="{{ route('faq') }}">30-Day Guarantee</a>
                    <a href="{{ route('faq') }}">Privacy Policy</a>
                    <a href="{{ route('faq') }}">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/kovu.js') }}?v={{ filemtime(public_path('js/kovu.js')) }}"></script>
    <script>
        /* Safety fallback: ensure preloader always dismisses even if external JS is delayed */
        setTimeout(function(){var p=document.getElementById('kovuPreloader');if(p&&!p.classList.contains('is-hidden')){p.classList.add('is-hidden');setTimeout(function(){if(p&&p.parentNode)p.parentNode.removeChild(p);},600);}},2600);
    </script>
</body>
</html>

