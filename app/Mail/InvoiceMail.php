<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    // public প্রপার্টি সরাসরি ব্লেড ফাইলে পাওয়া যায়
    public $item;

    /**
     * Create a new message instance.
     */
    public function __construct($request)
    {
        // এখানে return হবে না, শুধু অ্যাসাইন হবে
        $this->item = $request;
    }

    /**
     * মেইলের সাবজেক্ট এবং সেটিংস সেট করা
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Payment Invoice - Zibonshathi',
        );
    }

    /**
     * মেইল বডি বা ভিউ ফাইল সেট করা
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.invoice',
            with: [
                'item' => $this->item,
            ],
        );
    }
}