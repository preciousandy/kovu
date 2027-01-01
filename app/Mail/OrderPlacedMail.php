<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPlacedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $order,
        public bool $isAdminCopy = false
    ) {}

    public function envelope(): Envelope
    {
        $prefix = $this->isAdminCopy ? '[KovuPet New Order] ' : 'Your KovuPet Order Confirmation — ';

        return new Envelope(
            subject: $prefix . $this->order['order_number'],
            replyTo: [
                new Address('info@kovupet.com', 'KovuPet Shop Support'),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
            with: [
                'order' => $this->order,
                'isAdminCopy' => $this->isAdminCopy,
            ],
        );
    }
}

