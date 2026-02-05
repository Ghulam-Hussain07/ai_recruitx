<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Invitation;

class CompanyInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

   public $invitation;
    public $inviteLink;


    /**
     * Create a new message instance.
     */
     public function __construct(Invitation $invitation)
    {
        $this->invitation = $invitation;
        $this->inviteLink = url("/invite/{$invitation->token}");
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invitation to join {$this->invitation->company->name}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.company_invitation',
            with: [
                'company' => $this->invitation->company,
                'inviteLink' => $this->inviteLink,
                'role' => $this->invitation->role,
            ]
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
