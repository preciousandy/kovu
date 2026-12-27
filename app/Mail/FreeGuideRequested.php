<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FreeGuideRequested extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[KovuPet Free Guide Lead] ' . $this->data['first_name'] . ' & ' . $this->data['pet_name'],
            replyTo: [
                new Address($this->data['email'], $this->data['first_name']),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.guide-lead',
            with: [
                'firstName' => $this->data['first_name'],
                'petName' => $this->data['pet_name'],
                'email' => $this->data['email'],
                'goal' => $this->data['goal'],
            ],
        );
    }
}

