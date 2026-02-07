<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * ব্লেড ফাইলে এই ভেরিয়েবলটি সরাসরি ব্যবহার করা যাবে।
     */
    public $replyMessage;

    /**
     * Create a new message instance.
     */
    public function __construct($replyMessage)
    {
        // return ব্যবহার করবেন না, শুধু ভ্যালু সেট করবেন।
        $this->replyMessage = $replyMessage;
    }

    /**
     * মেইলের খাম বা এনভেলাপ (সাবজেক্ট নির্ধারণ)।
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reply to Your Inquiry',
        );
    }

    /**
     * মেইলের কন্টেন্ট বা বডি।
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.reply',
            with: [
                'replyMessage' => $this->replyMessage,
            ],
        );
    }
}