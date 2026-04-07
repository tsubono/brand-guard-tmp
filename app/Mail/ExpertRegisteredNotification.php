<?php

namespace App\Mail;

use App\Models\ExpertUser;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExpertRegisteredNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ExpertUser $expertUser
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【'.config('app.name').'】弁理士登録が完了しました',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.expert-registered',
        );
    }
}
