<?php

namespace App\Mail;

use App\Models\PortfolioInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PortfolioInquiry $inquiry,
        public string $replySubject,
        public string $replyBody,
        public string $senderName = 'Muhammad Irfan Akbar, S.Tr.Kom.'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->replySubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry-reply',
        );
    }
}
