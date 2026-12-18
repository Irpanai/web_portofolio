<?php

namespace App\Mail;

use App\Models\PortfolioInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PortfolioInquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Portfolio Inquiry] '.$this->inquiry->name.' — '.($this->inquiry->category ?: 'General'),
            replyTo: [$this->inquiry->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-inquiry',
        );
    }
}
