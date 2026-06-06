<?php

namespace App\Mail;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Subscription $subscription,
        public readonly string $invoiceType,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->invoiceType === 'paid'
            ? 'Pembayaran Berhasil — '.$this->subscription->invoice_number
            : 'Invoice Pembayaran — '.$this->subscription->invoice_number;

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.invoice');
    }

    public function attachments(): array
    {
        return [];
    }
}
