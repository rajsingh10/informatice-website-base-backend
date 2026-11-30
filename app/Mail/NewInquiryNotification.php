<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Module 11: Contact Page API - Admin Email Notification
 */
class NewInquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        $sender = $this->inquiry->name ?: 'Website Visitor';
        $service = $this->inquiry->serviceInterested ? " [{$this->inquiry->serviceInterested}]" : '';

        $replyTo = ! empty($this->inquiry->email) ? [$this->inquiry->email] : [];

        $fromAddress = config('mail.from.address') ?: 'info@draeshafertility.com';
        $fromName = config('mail.from.name');
        if (! $fromName || strtolower(trim($fromName)) === 'laravel') {
            $fromName = 'Draesha';
        }

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: "New Contact Inquiry from {$sender}{$service}",
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-inquiry',
        );
    }
}

