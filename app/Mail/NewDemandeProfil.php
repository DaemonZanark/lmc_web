<?php

namespace App\Mail;

use App\Models\DemandesProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Env;

class NewDemandeProfil extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public DemandesProfile $demande;
    public function __construct(DemandesProfile $demande)
    {
        $this->demande = $demande;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                $this->demande->user->email,
                $this->demande->user->first_name . ' ' . $this->demande->user->last_name
            ),
            subject: 'Nouvelle demande de profil - ' . ucfirst($this->demande->type_profil),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new_demande_profil',
            with: [ 'demande' => $this->demande]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
