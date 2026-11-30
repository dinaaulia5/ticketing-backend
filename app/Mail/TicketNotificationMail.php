<?php

namespace App\Mail;

use App\Models\Ticket\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public string $subjectText,
        public string $headline,
        public string $messageText,
        public ?string $notes = null,
        public ?string $recipientName = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Helpdesk IT] {$this->subjectText}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-notification',
            with: [
                'ticket' => $this->ticket,
                'headline' => $this->headline,
                'messageText' => $this->messageText,
                'notes' => $this->notes,
                'recipientName' => $this->recipientName,
                'ticketUrl' => url("/tickets/{$this->ticket->id}"),
            ],
        );
    }
}
