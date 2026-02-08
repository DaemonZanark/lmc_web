<?php

namespace App\Mail;

use FontLib\Table\Type\name;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class ConfirmationPaiementMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $user,
        public $reservations,
        public $pdfContent
    ) {}

    public function envelope()
    {
        return new Envelope(
            from: 'lmc-festival.billet@festival-calesong-192-168-101-20.traefik.me',
            subject: 'Confirmation de votre commande - Festivale Cale Son',
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.confirmation-paiement',
            with: [
                'user'         => $this->user,
                'reservations' => $this->reservations,
            ],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn() => $this->pdfContent, 'billets.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
