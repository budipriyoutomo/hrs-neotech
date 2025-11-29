<?php

namespace App\Mail;

use Illuminate\Bus\Queueable; 
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class SalarySlipMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public $slip;
    /**
     * Create a new message instance.
     */
    public function __construct($slip)
    { 
        $this->slip = $slip;
    }

    public function build()
    {

        $pdf = Pdf::loadView('pdf.slip', ['slip' => $this->slip])->output();

        return $this->subject('Slip Gaji ' . $this->slip->periode_formatted)
                    ->view('emails.slip')
                    ->with(['slip' => $this->slip])
                    ->attachData($pdf, 'Slip-Gaji-' . str_replace(' ', '-', $this->slip->periode_formatted) . '.pdf', [
                        'mime' => 'application/pdf',
                    ]);
     }
}
