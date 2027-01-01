<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlacedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ShopController extends Controller
{
    public const PROMO_CODES = [
        'KOVU10' => 0.10,
        'WELCOME15' => 0.15,
        'PETLOVE20' => 0.20,
    ];

    public static function catalog(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'kovupet-smart-collar-dog',
                'name' => 'KovuPet Smart Collar — Dog Edition',
                'category' => 'Smart Collars',
                'pet_type' => 'Dogs',
                'price' => 189.00,
                'compare_price' => 219.00,
                'rating' => 4.9,
                'reviews_count' => 214,
                'badge' => 'Best Seller',
                'stock_status' => 'In Stock',
                'sku' => 'KP-COL-DOG-01',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-1',
                'short_description' => 'Flagship AI smart collar for dogs with 9-emotion real-time decoding, heart-rate & body-temp sensing, and IP68 waterproofing.',
                'description' => 'Engineered specifically for dogs from 8 to 140+ lbs, the KovuPet Smart Collar fuses 9-axis posture kinematics with biometric heart-rate variability to translate your dog\'s subtle body language into 9 clear emotional states in real time. Includes magnetic fast charger, free iOS & Android app, and a 3-month Pro AI trial.',
                'variants' => ['Small Dog (8–22 lbs)', 'Medium Dog (22–55 lbs)', 'Large Dog (55–140+ lbs)'],
                'colors' => ['Matte Obsidian', 'Warm Amber', 'Spruce Green'],
                'specs' => [
                    'Battery Life' => '2–3 days continuous AI sensing (80% charge in 45 min)',
                    'Water Resistance' => 'IP68 waterproof & dustproof (swim & mud ready)',
                    'Sensor Weight' => '38g ultra-light ergonomic pod',
                    'AI Emotions' => '9 validated canine states (90%–95% confidence)',
                    'Warranty' => '30-day money-back guarantee + 1-year warranty',
                ],
            ],
            [
                'id' => 2,
                'slug' => 'kovupet-smart-collar-cat',
                'name' => 'KovuPet Smart Collar — Cat Breakaway',
                'category' => 'Smart Collars',
                'pet_type' => 'Cats',
                'price' => 179.00,
                'compare_price' => null,
                'rating' => 4.9,
                'reviews_count' => 148,
                'badge' => 'Feline Safe',
                'stock_status' => 'In Stock',
                'sku' => 'KP-COL-CAT-02',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-2',
                'short_description' => 'Feather-light cat smart collar with quick-release breakaway safety clasp and feline-tuned 9-emotion AI.',
                'description' => 'Cats hide stress better than almost any companion animal. Our Cat Breakaway edition pairs a feather-light biometric sensor with a safety-tested quick-release strap and species-tuned feline AI that detects slow blinks, crouched stress, purring comfort, and territory tension.',
                'variants' => ['Cat Breakaway (6–12 lbs)', 'Cat Breakaway Large (12–20 lbs)'],
                'colors' => ['Matte Obsidian', 'Soft Sand', 'Warm Amber'],
                'specs' => [
                    'Safety Clasp' => 'Quick-release feline breakaway buckle',
                    'Weight' => 'Ultra-light feline-balanced sensor module',
                    'Battery Life' => '2–3 days active tracking with magnetic charger',
                    'AI Profile' => 'Dedicated Feline Ethology Model (9 emotions)',
                    'Warranty' => '30-day money-back guarantee + 1-year warranty',
                ],
            ],
            [
                'id' => 3,
                'slug' => 'kovupet-collar-pro-bundle',
                'name' => 'KovuPet Collar + 1-Year Pro AI',
                'category' => 'Smart Collars',
                'pet_type' => 'Dogs & Cats',
                'price' => 249.00,
                'compare_price' => 289.00,
                'rating' => 5.0,
                'reviews_count' => 182,
                'badge' => 'Best Value',
                'stock_status' => 'In Stock',
                'sku' => 'KP-PRO-BND-03',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-3',
                'short_description' => 'Flagship KovuPet Smart Collar paired with 12 months of Pro AI trend heatmaps and vet-ready PDF wellness reports.',
                'description' => 'Unlock the full power of longitudinal pet wellness. Pair your choice of Dog or Cat Breakaway collar with a full year of KovuPet Pro AI — including trigger heatmaps, anxiety trend alerts, multi-month mood history, and one-tap PDF reports for your veterinarian.',
                'variants' => ['Cat Breakaway (6–20 lbs)', 'Small Dog (8–22 lbs)', 'Medium Dog (22–55 lbs)', 'Large Dog (55–140+ lbs)'],
                'colors' => ['Matte Obsidian', 'Warm Amber'],
                'specs' => [
                    'Hardware' => '1× KovuPet Smart Collar + Magnetic Charger',
                    'Software' => '12 months KovuPet Pro AI Analytics included',
                    'Vet Exports' => 'Unlimited PDF & CSV wellness trend reports',
                    'Support' => 'Priority pet-care specialist support',
                    'Warranty' => '30-day money-back guarantee + 1-year warranty',
                ],
            ],
            [
                'id' => 4,
                'slug' => 'multi-pet-family-pack',
                'name' => 'Dog & Cat Multi-Pet Pack (2 Collars)',
                'category' => 'Multi-Pet Bundles',
                'pet_type' => 'Dogs & Cats',
                'price' => 339.00,
                'compare_price' => 378.00,
                'rating' => 4.9,
                'reviews_count' => 96,
                'badge' => 'Save $39',
                'stock_status' => 'In Stock',
                'sku' => 'KP-FAM-2PK-04',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-4',
                'short_description' => 'Track two pets side by side in one unified KovuPet dashboard — mix & match any dog and cat sizes.',
                'description' => 'Perfect for multi-pet households introducing a new pet or balancing play energy at home. Includes 2 KovuPet Smart Collars (any combination of Cat Breakaway and Dog S/M/L straps), a dual magnetic charging dock, and shared family app access.',
                'variants' => ['1 Dog + 1 Cat', '2 Dogs (Any Sizes)', '2 Cats (Breakaway)'],
                'colors' => ['Matte Obsidian', 'Obsidian + Amber'],
                'specs' => [
                    'Collars Included' => '2× KovuPet Smart Collars (mix & match)',
                    'Charging' => 'Dual magnetic fast-charging dock included',
                    'Dashboard' => 'Side-by-side multi-pet emotion timeline',
                    'Family Sharing' => 'Up to 4 family member logins included',
                    'Warranty' => '30-day money-back guarantee + 1-year warranty',
                ],
            ],
            [
                'id' => 5,
                'slug' => 'vet-behaviourist-clinic-bundle',
                'name' => 'KovuPet Vet & Behaviourist Bundle (3 Collars)',
                'category' => 'Multi-Pet Bundles',
                'pet_type' => 'Dogs & Cats',
                'price' => 499.00,
                'compare_price' => 567.00,
                'rating' => 5.0,
                'reviews_count' => 43,
                'badge' => 'Clinic Pro',
                'stock_status' => 'In Stock',
                'sku' => 'KP-CLN-3PK-05',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-5',
                'short_description' => 'Clinical-grade 3-collar kit for veterinarians, fear-free clinics, and certified behaviourists with CSV/PDF exports.',
                'description' => 'Built for veterinary clinics, certified animal behaviourists, and fear-free boarding facilities. Monitor multiple canine and feline patients with multi-patient Pro dashboards, downloadable clinical PDFs, and dedicated team onboarding.',
                'variants' => ['Mixed Clinic Kit (2 Dog + 1 Cat)', 'Canine Practice (3 Dog)', 'Feline Practice (3 Cat)'],
                'colors' => ['Matte Obsidian'],
                'specs' => [
                    'Collars Included' => '3× KovuPet Smart Collars + extra straps',
                    'Dashboard' => 'Multi-patient Pro Clinic Dashboard',
                    'Data Exports' => 'Clinical CSV & PDF biometric behaviour reports',
                    'Onboarding' => 'Dedicated 1-on-1 team onboarding session',
                    'Warranty' => '2-year commercial hardware replacement plan',
                ],
            ],
            [
                'id' => 6,
                'slug' => 'adventure-waterproof-dog-strap',
                'name' => 'Adventure Waterproof Dog Strap',
                'category' => 'Straps & Sizing',
                'pet_type' => 'Dogs',
                'price' => 34.00,
                'compare_price' => null,
                'rating' => 4.8,
                'reviews_count' => 89,
                'badge' => null,
                'stock_status' => 'In Stock',
                'sku' => 'KP-STR-DOG-06',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-6',
                'short_description' => 'Breathable ballistic nylon replacement strap with reflective stitching for trails, rain, and rough play.',
                'description' => 'Swap your KovuPet sensor pod in seconds onto a fresh, odor-resistant ballistic nylon strap. Built with 360-degree reflective weave for low-light walks and stainless-steel hardware that resists saltwater and mud.',
                'variants' => ['Small Dog (8–22 lbs)', 'Medium Dog (22–55 lbs)', 'Large Dog (55–140+ lbs)'],
                'colors' => ['Warm Amber', 'Matte Obsidian', 'Spruce Green'],
                'specs' => [
                    'Material' => 'Breathable waterproof ballistic nylon',
                    'Visibility' => 'Reflective night-walk stitching',
                    'Compatibility' => 'Fits all KovuPet Smart Collar sensor pods',
                    'Care' => 'Rinse clean & air dry in minutes',
                ],
            ],
            [
                'id' => 7,
                'slug' => 'feline-breakaway-safety-strap',
                'name' => 'Feline Breakaway Safety Strap',
                'category' => 'Straps & Sizing',
                'pet_type' => 'Cats',
                'price' => 29.00,
                'compare_price' => null,
                'rating' => 4.9,
                'reviews_count' => 74,
                'badge' => null,
                'stock_status' => 'In Stock',
                'sku' => 'KP-STR-CAT-07',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-7',
                'short_description' => 'Ultra-soft velvet-lined cat strap engineered with a calibrated quick-release breakaway buckle.',
                'description' => 'Designed for indoor and outdoor cats who love climbing and exploring. Soft anti-chafe lining keeps sensitive feline necks comfortable all day while the calibrated breakaway clasp releases cleanly if snagged.',
                'variants' => ['Cat Standard (6–12 lbs)', 'Cat Large (12–20 lbs)'],
                'colors' => ['Soft Sand', 'Warm Amber', 'Matte Obsidian'],
                'specs' => [
                    'Clasp' => 'Calibrated quick-release safety buckle',
                    'Lining' => 'Hypoallergenic soft-touch inner weave',
                    'Weight' => '11g feather-light strap',
                    'Compatibility' => 'Fits all KovuPet Smart Collar sensor pods',
                ],
            ],
            [
                'id' => 8,
                'slug' => 'magnetic-fast-charging-dock',
                'name' => 'Magnetic Fast Charging Dock',
                'category' => 'Accessories & AI',
                'pet_type' => 'Dogs & Cats',
                'price' => 39.00,
                'compare_price' => 49.00,
                'rating' => 4.8,
                'reviews_count' => 61,
                'badge' => 'New',
                'stock_status' => 'In Stock',
                'sku' => 'KP-ACC-CHG-08',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-8',
                'short_description' => 'Snap-on USB-C magnetic desk & travel dock — restores 80% KovuPet battery in 45 minutes.',
                'description' => 'Keep an extra charger by the front door, in your travel bag, or at the office. Weighted non-slip base with soft amber LED charge indicator and braided USB-C cable.',
                'variants' => ['Single Collar Dock', 'Dual Collar Dock (+$15)'],
                'colors' => ['Matte Obsidian'],
                'specs' => [
                    'Charge Speed' => '0% to 80% in 45 minutes',
                    'Connector' => 'Braided USB-C cable (1.5m included)',
                    'Indicator' => 'Subtle warm amber charging LED',
                    'Compatibility' => 'All KovuPet Smart Collar generations',
                ],
            ],
            [
                'id' => 9,
                'slug' => 'kovupet-pro-ai-annual-pass',
                'name' => 'KovuPet Pro AI — 1-Year Membership',
                'category' => 'Accessories & AI',
                'pet_type' => 'Dogs & Cats',
                'price' => 79.00,
                'compare_price' => 96.00,
                'rating' => 4.9,
                'reviews_count' => 119,
                'badge' => 'Digital Pass',
                'stock_status' => 'In Stock',
                'sku' => 'KP-SUB-PRO-09',
                'image' => '/images/kovu-collar-product.jpg',
                'view_style' => 'bm-style-9',
                'short_description' => '12 months of deep behavioural heatmaps, separation anxiety alerts, and shareable vet PDF reports.',
                'description' => 'Upgrade any existing KovuPet Smart Collar with 12 full months of KovuPet Pro AI. Track long-term anxiety triggers, compare weekly comfort scores, receive smart early-warning alerts, and export clinical summaries for your vet.',
                'variants' => ['1 Pet Annual Pass', 'Multi-Pet (Up to 5 Pets)'],
                'colors' => ['Digital Activation'],
                'specs' => [
                    'Delivery' => 'Instant digital activation code via email',
                    'History' => 'Unlimited 12-month emotion & biometric archive',
                    'Reports' => 'One-click vet-ready PDF wellness exports',
                    'Alerts' => 'Custom stress & separation-anxiety notifications',
                ],
            ],
        ];
    }

    public static function categories(): array
    {
        return ['All', 'Smart Collars', 'Multi-Pet Bundles', 'Straps & Sizing', 'Accessories & AI'];
    }

    public static function findProductById(int $id): ?array
    {
        foreach (self::catalog() as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }

    public static function findProductBySlug(string $slug): ?array
    {
        foreach (self::catalog() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function getCartSummary(): array
    {
        $raw = session('kovupet_cart', []);
        $items = [];
        $subtotal = 0.0;
        $totalQty = 0;

        foreach ($raw as $key => $entry) {
            $product = self::findProductById((int) ($entry['product_id'] ?? 0));
            if (!$product) {
                continue;
            }
            $qty = max(1, (int) ($entry['quantity'] ?? 1));
            $unitPrice = (float) $product['price'];
            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal += $lineTotal;
            $totalQty += $qty;

            $items[] = [
                'key' => $key,
                'product_id' => $product['id'],
                'slug' => $product['slug'],
                'name' => $product['name'],
                'category' => $product['category'],
                'image' => $product['image'],
                'variant' => $entry['variant'] ?? ($product['variants'][0] ?? 'Standard'),
                'color' => $entry['color'] ?? ($product['colors'][0] ?? 'Matte Obsidian'),
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        $promoCode = session('kovupet_promo');
        $discountRate = ($promoCode && isset(self::PROMO_CODES[$promoCode])) ? self::PROMO_CODES[$promoCode] : 0.0;
        $discount = round($subtotal * $discountRate, 2);
        $taxable = max(0, $subtotal - $discount);
        $shipping = 0.0; // Free standard shipping
        $tax = round($taxable * 0.08, 2);
        $total = round($taxable + $shipping + $tax, 2);

        return [
            'items' => $items,
            'count' => $totalQty,
            'subtotal' => round($subtotal, 2),
            'promo_code' => $discountRate > 0 ? $promoCode : null,
            'discount_rate' => $discountRate,
            'discount' => $discount,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total,
        ];
    }

    public function index(Request $request)
    {
        $products = self::catalog();
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', 'All');
        $pet = (string) $request->query('pet', 'All');
        $sort = (string) $request->query('sort', 'featured');

        $filtered = array_values(array_filter($products, function ($p) use ($search, $category, $pet) {
            if ($category !== '' && $category !== 'All' && $p['category'] !== $category) {
                return false;
            }
            if ($pet !== '' && $pet !== 'All') {
                if ($pet === 'Dogs' && !str_contains($p['pet_type'], 'Dogs')) {
                    return false;
                }
                if ($pet === 'Cats' && !str_contains($p['pet_type'], 'Cats')) {
                    return false;
                }
            }
            if ($search !== '') {
                $haystack = strtolower($p['name'] . ' ' . $p['category'] . ' ' . $p['short_description'] . ' ' . $p['pet_type']);
                if (!str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }
            return true;
        }));

        if ($sort === 'price_asc') {
            usort($filtered, fn ($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'price_desc') {
            usort($filtered, fn ($a, $b) => $b['price'] <=> $a['price']);
        } elseif ($sort === 'rating') {
            usort($filtered, fn ($a, $b) => [$b['rating'], $b['reviews_count']] <=> [$a['rating'], $a['reviews_count']]);
        }

        return view('pages.shop', [
            'products' => $filtered,
            'allProducts' => $products,
            'categories' => self::categories(),
            'activeCategory' => $category,
            'activePet' => $pet,
            'activeSort' => $sort,
            'searchQuery' => $search,
            'wishlist' => session('kovupet_wishlist', []),
            'cart' => self::getCartSummary(),
        ]);
    }

    public function show(string $slug)
    {
        $product = self::findProductBySlug($slug);
        if (!$product) {
            abort(404);
        }

        $related = array_values(array_filter(
            self::catalog(),
            fn ($item) => $item['id'] !== $product['id']
        ));
        $related = array_slice($related, 0, 4);

        return view('pages.product', [
            'product' => $product,
            'related' => $related,
            'wishlist' => session('kovupet_wishlist', []),
            'cart' => self::getCartSummary(),
        ]);
    }

    public function cart()
    {
        return view('pages.cart', [
            'cart' => self::getCartSummary(),
            'recommended' => array_slice(self::catalog(), 0, 4),
        ]);
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1|max:20',
            'variant' => 'nullable|string|max:120',
            'color' => 'nullable|string|max:80',
            'buy_now' => 'nullable|boolean',
        ]);

        $product = self::findProductById((int) $validated['product_id']);
        if (!$product) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Product not found.'], 404);
            }
            return back()->with('shop_error', 'Product not found.');
        }

        $variant = $validated['variant'] ?: ($product['variants'][0] ?? 'Standard');
        $color = $validated['color'] ?: ($product['colors'][0] ?? 'Matte Obsidian');
        $qty = (int) ($validated['quantity'] ?? 1);
        $key = $product['id'] . '|' . Str::slug($variant) . '|' . Str::slug($color);

        $cart = session('kovupet_cart', []);
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = min(20, $cart[$key]['quantity'] + $qty);
        } else {
            $cart[$key] = [
                'product_id' => $product['id'],
                'variant' => $variant,
                'color' => $color,
                'quantity' => $qty,
            ];
        }
        session(['kovupet_cart' => $cart]);

        $summary = self::getCartSummary();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $product['name'] . ' added to your cart.',
                'cart' => $summary,
            ]);
        }

        if (!empty($validated['buy_now'])) {
            return redirect()->route('checkout.index');
        }

        return back()->with('shop_success', $product['name'] . ' added to your cart.');
    }

    public function updateCart(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string',
            'quantity' => 'required|integer|min:0|max:20',
        ]);

        $cart = session('kovupet_cart', []);
        if (isset($cart[$validated['key']])) {
            if ((int) $validated['quantity'] <= 0) {
                unset($cart[$validated['key']]);
            } else {
                $cart[$validated['key']]['quantity'] = (int) $validated['quantity'];
            }
            session(['kovupet_cart' => $cart]);
        }

        $summary = self::getCartSummary();

        if ($request->expectsJson()) {
            return response()->json(['cart' => $summary]);
        }

        return redirect()->route('cart.index');
    }

    public function removeFromCart(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string',
        ]);

        $cart = session('kovupet_cart', []);
        unset($cart[$validated['key']]);
        session(['kovupet_cart' => $cart]);

        $summary = self::getCartSummary();

        if ($request->expectsJson()) {
            return response()->json(['cart' => $summary]);
        }

        return redirect()->route('cart.index')->with('shop_success', 'Item removed from cart.');
    }

    public function clearCart(Request $request)
    {
        session()->forget(['kovupet_cart', 'kovupet_promo']);

        if ($request->expectsJson()) {
            return response()->json(['cart' => self::getCartSummary()]);
        }

        return redirect()->route('cart.index')->with('shop_success', 'Your cart has been cleared.');
    }

    public function applyPromo(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('promo_code', '')));

        if ($code === '') {
            session()->forget('kovupet_promo');
            return back()->with('shop_success', 'Promo code removed.');
        }

        if (!isset(self::PROMO_CODES[$code])) {
            return back()->with('shop_error', 'Invalid promo code. Try KOVU10 for 10% off.');
        }

        session(['kovupet_promo' => $code]);
        $pct = (int) round(self::PROMO_CODES[$code] * 100);
        return back()->with('shop_success', "Promo code {$code} applied ({$pct}% off)!");
    }

    public function toggleWishlist(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
        ]);

        $id = (int) $validated['product_id'];
        $wishlist = session('kovupet_wishlist', []);

        if (in_array($id, $wishlist, true)) {
            $wishlist = array_values(array_diff($wishlist, [$id]));
            $saved = false;
        } else {
            $wishlist[] = $id;
            $saved = true;
        }

        session(['kovupet_wishlist' => $wishlist]);

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => $saved,
                'wishlist' => $wishlist,
                'count' => count($wishlist),
            ]);
        }

        return back();
    }

    public function checkout()
    {
        $cart = self::getCartSummary();
        if ($cart['count'] === 0) {
            return redirect()->route('shop.index')->with('shop_error', 'Your cart is empty. Add a KovuPet device to proceed to checkout.');
        }

        return view('pages.checkout', [
            'cart' => $cart,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $cart = self::getCartSummary();
        if ($cart['count'] === 0) {
            return redirect()->route('shop.index')->with('shop_error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:40',
            'address' => 'required|string|max:200',
            'apartment' => 'nullable|string|max:80',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:30',
            'country' => 'required|string|max:80',
            'shipping_method' => 'required|in:standard,express',
            'payment_method' => 'required|in:card,apple_pay,paypal',
            'pet_notes' => 'nullable|string|max:500',
        ]);

        $shippingCost = $validated['shipping_method'] === 'express' ? 14.00 : 0.00;
        $taxable = max(0, $cart['subtotal'] - $cart['discount']);
        $total = round($taxable + $shippingCost + $cart['tax'], 2);

        $orderNumber = 'KP-' . date('Y') . '-' . strtoupper(Str::random(6));
        $order = [
            'order_number' => $orderNumber,
            'placed_at' => now()->format('F j, Y \a\t g:i A'),
            'customer' => $validated,
            'items' => $cart['items'],
            'subtotal' => $cart['subtotal'],
            'promo_code' => $cart['promo_code'],
            'discount' => $cart['discount'],
            'shipping' => $shippingCost,
            'tax' => $cart['tax'],
            'total' => $total,
        ];

        $orders = session('kovupet_orders', []);
        $orders[$orderNumber] = $order;
        session(['kovupet_orders' => $orders]);

        // Clear cart after order placement
        session()->forget(['kovupet_cart', 'kovupet_promo']);

        // Send confirmation emails safely (never block order completion if SMTP is offline)
        try {
            Mail::to('info@kovupet.com')->send(new OrderPlacedMail($order, true));
            Mail::to($validated['email'])->send(new OrderPlacedMail($order, false));
        } catch (Throwable $e) {
            Log::warning('Order confirmation email could not be sent: ' . $e->getMessage());
        }

        return redirect()->route('checkout.confirmation', ['orderNumber' => $orderNumber]);
    }

    public function confirmation(string $orderNumber)
    {
        $orders = session('kovupet_orders', []);
        $order = $orders[$orderNumber] ?? null;

        if (!$order) {
            return redirect()->route('shop.index')->with('shop_error', 'Order not found.');
        }

        return view('pages.order-confirmation', [
            'order' => $order,
        ]);
    }
}

