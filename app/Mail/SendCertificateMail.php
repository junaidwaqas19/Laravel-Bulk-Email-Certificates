<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;
// use PDF;



class SendCertificateMail extends Mailable
{
    use Queueable, SerializesModels;
     public $mailData;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailData)
    {

        $this->mailData = $mailData;

    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: $this->mailData['title'],
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {

            return new Content(
                view: 'mail.send_certificate',
                with: $this->mailData,
            );

    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        // dd($this->mailData['pdf']);

        return [
            Attachment::fromData(fn () => $this->mailData['pdf']->output(), 'pdf.certificate')
            ->withMime('application/pdf'),
        ];
    }
}
