<?php
namespace App\Mail;

use App\Models\FormationSession;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SessionReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public FormationSession $session) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Rappel : Votre session commence bientôt');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.session-reminder');
    }
}
