<?php

namespace Tests\Feature;

use App\Mail\OrderPlacedMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ShopTest extends TestCase
{
    public function test_shop_page_loads_with_search_and_category_filters(): void
    {
        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('Shop KovuPet')
            ->assertSee('KovuPet Smart Collar — Dog Edition')
            ->assertSee('KovuPet Smart Collar — Cat Breakaway')
            ->assertSee('Add to Cart');

        $this->get('/shop?category=Straps+%26+Sizing&q=Breakaway')
            ->assertStatus(200)
            ->assertSee('Feline Breakaway Safety Strap');
    }

    public function test_product_detail_page_loads(): void
    {
        $this->get('/shop/product/kovupet-smart-collar-dog')
            ->assertStatus(200)
            ->assertSee('KovuPet Smart Collar — Dog Edition')
            ->assertSee('Buy Now')
            ->assertSee('Related Products');
    }

    public function test_cart_add_update_promo_and_checkout_flow(): void
    {
        Mail::fake();

        // Add product via AJAX
        $addResponse = $this->postJson('/cart/add', [
            'product_id' => 1,
            'quantity' => 2,
            'variant' => 'Medium Dog (22–55 lbs)',
            'color' => 'Matte Obsidian',
        ]);

        $addResponse->assertStatus(200)
            ->assertJsonPath('cart.count', 2)
            ->assertJsonPath('cart.subtotal', 378);

        // Apply promo code KOVU10
        $this->post('/cart/promo', ['promo_code' => 'KOVU10'])
            ->assertRedirect();

        // Cart page shows item and discount
        $this->get('/cart')
            ->assertStatus(200)
            ->assertSee('KovuPet Smart Collar — Dog Edition')
            ->assertSee('KOVU10')
            ->assertSee('Proceed to Checkout');

        // Checkout page loads
        $this->get('/checkout')
            ->assertStatus(200)
            ->assertSee('Complete Order');

        // Place order
        $orderRes = $this->post('/checkout', [
            'first_name' => 'Alex',
            'last_name' => 'Rivera',
            'email' => 'alex@example.com',
            'phone' => '+44 7301546119',
            'address' => '221B Baker Street',
            'city' => 'London',
            'state' => 'Greater London',
            'postal_code' => 'NW1 6XE',
            'country' => 'United Kingdom',
            'shipping_method' => 'standard',
            'payment_method' => 'card',
        ]);

        $orderRes->assertRedirect();
        $location = $orderRes->headers->get('Location');
        $this->assertStringContainsString('/checkout/confirmation/KP-', (string) $location);

        // Confirmation page renders receipt
        $this->get($location)
            ->assertStatus(200)
            ->assertSee('Order Confirmed')
            ->assertSee('Alex');

        Mail::assertSent(OrderPlacedMail::class, 2);
    }

    public function test_wishlist_toggle_works(): void
    {
        $this->postJson('/wishlist/toggle', ['product_id' => 2])
            ->assertStatus(200)
            ->assertJson(['saved' => true, 'count' => 1]);

        $this->postJson('/wishlist/toggle', ['product_id' => 2])
            ->assertStatus(200)
            ->assertJson(['saved' => false, 'count' => 0]);
    }
}

