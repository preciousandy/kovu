<?php

namespace Tests\Feature;

use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_form_sends_email_to_info_kovupet(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.submit'), [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'topic' => 'Order & Pre-Order Inquiry',
            'message' => 'Hi KovuPet team, I would like to pre-order two collars for my dog and cat.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('contact_success');

        Mail::assertSent(ContactFormSubmitted::class, function (ContactFormSubmitted $mail) {
            return $mail->hasTo('info@kovupet.com')
                && $mail->hasReplyTo('alex@example.com', 'Alex Rivera');
        });
    }
}

