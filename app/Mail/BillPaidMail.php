<?php

namespace App\Mail;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BillPaidMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bill;

    public function __construct(Bill $bill)
    {
        $this->bill = $bill;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bill Payment Received - ' . $this->bill->billCategory->name
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bill-paid',
        );
    }
}
