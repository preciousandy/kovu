<?php

namespace Tests\Feature;

use App\Mail\ContactFormSubmitted;
use App\Mail\FreeGuideDelivery;
use App\Mail\FreeGuideRequested;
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

    public function test_free_guide_form_notifies_info_kovupet_and_delivers_guide(): void
    {
        Mail::fake();

        $response = $this->post(route('lead.submit'), [
            'first_name' => 'Sarah',
            'pet_name' => 'Mochi',
            'email' => 'sarah@example.com',
            'goal' => 'Understand daily emotions',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('lead_success');

        Mail::assertSent(FreeGuideRequested::class, function (FreeGuideRequested $mail) {
            return $mail->hasTo('info@kovupet.com')
                && $mail->hasReplyTo('sarah@example.com', 'Sarah');
        });

        Mail::assertSent(FreeGuideDelivery::class, function (FreeGuideDelivery $mail) {
            return $mail->hasTo('sarah@example.com')
                && $mail->hasReplyTo('info@kovupet.com', 'KovuPet Team');
        });
    }
}

