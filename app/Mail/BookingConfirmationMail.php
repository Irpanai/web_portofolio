<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $clientName,
        public string $day,
        public string $slot,
        public int $duration,
        public string $channel,
        public string $agenda,
        public string $icsContent,
        public string $hostName = 'Muhammad Irfan Akbar, S.Tr.Kom.'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Call Confirmed: {$this->day} ({$this->slot}) — {$this->hostName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-confirmation',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->icsContent, 'call-booking.ics')
                ->withMime('text/calendar; charset=UTF-8'),
        ];
    }
}
