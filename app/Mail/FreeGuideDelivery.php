<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FreeGuideDelivery extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;
    public array $emotions;

    public function __construct(array $data, array $emotions)
    {
        $this->data = $data;
        $this->emotions = $emotions;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Free 9-Emotions Pet Body Language Guide for ' . $this->data['pet_name'] . ' — KovuPet',
            replyTo: [
                new Address('info@kovupet.com', 'KovuPet Team'),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.guide-delivery',
            with: [
                'firstName' => $this->data['first_name'],
                'petName' => $this->data['pet_name'],
                'goal' => $this->data['goal'],
                'emotions' => $this->emotions,
            ],
        );
    }
}

