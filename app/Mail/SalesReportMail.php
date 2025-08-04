<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailables\Attachment;

class SalesReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $sales;
    public $tenantName;

    /**
     * Create a new message instance.
     */
    public function __construct($sales, $tenantName)
    {
        $this->sales = $sales;
        $this->tenantName = $tenantName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Sales Report for ' . $this->tenantName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.sales_report', // A simple message to show in email body
            with: [
                'tenantName' => $this->tenantName,
                'sales' => $this->sales,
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
    $pdf = Pdf::loadView('pdf.sales_report', [
        'sales' => $this->sales,
        'tenantName' => $this->tenantName,
    ]);

    return [
        Attachment::fromData(fn () => $pdf->output(), 'sales_report.pdf')
            ->withMime('application/pdf')
    ];
}

}
