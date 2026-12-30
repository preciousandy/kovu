<?php

namespace Tests\Feature;

use Tests\TestCase;

class KovuPagesTest extends TestCase
{
    public function test_all_kovu_pages_load_successfully(): void
    {
        foreach (['/', '/about', '/collar', '/emotions', '/faq', '/contact'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('+44 7301546119');
            $response->assertSee('kovupet_005');
            $response->assertDontSee('kovu_005');
            $response->assertDontSee('KOVU ');
            $response->assertDontSee('$199');
            $response->assertDontSee('$279');
        }
    }

    public function test_home_and_collar_include_cat_and_dog_imagery(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('/images/kovu-cat.jpg')
            ->assertSee('/images/kovu-dog-cat.jpg');

        $this->get('/collar')
            ->assertStatus(200)
            ->assertSee('/images/kovu-cat.jpg')
            ->assertSee('/images/kovu-dog-cat.jpg');
    }

    public function test_free_guide_form_submits_successfully(): void
    {
        $response = $this->post('/guide-signup', [
            'first_name' => 'Sam',
            'pet_name' => 'Mochi',
            'email' => 'sam@example.com',
            'goal' => 'Understand daily emotions',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('lead_success');
    }

    public function test_contact_form_submits_successfully(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'topic' => 'Dog & Cat Collar Sizing Help',
            'message' => 'Hi KovuPet, I have both a tabby cat and a golden retriever.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('contact_success');
    }
}
