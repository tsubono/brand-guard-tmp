<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChatMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Application $application,
        public string $chatUrl,
        public string $senderDescription,
        public ?string $messagePreview = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '新しいチャットメッセージが届きました',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.chat-message',
        );
    }
}
