<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketMail extends Mailable
{
    public $ticket;
    public $qr;

    public function __construct($ticket, $qr)
    {
        $this->ticket = $ticket;
        $this->qr = $qr;
    }

    public function build()
    {
        $pdf = Pdf::loadView('tickets.pdf', [
            'ticket' => $this->ticket,
            'qr' => $this->qr
        ]);

        return $this->subject('Tiket Konser Anda 🎫')
            ->view('emails.ticket')
            ->attachData($pdf->output(), 'tiket-' . $this->ticket->qr_code . '.pdf');
    }
}
