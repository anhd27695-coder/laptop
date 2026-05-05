<?php

namespace App\Mail;

use App\Models\NewsletterSubscription;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $subject;
    public $emailContent;
    public $subscriber;
    public $unsubscribeUrl;
    public $newProducts;
    public $popularProducts;

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $content, NewsletterSubscription $subscriber)
    {
        $this->subject = $subject;
        $this->emailContent = $content;
        $this->subscriber = $subscriber;
        $this->unsubscribeUrl = $subscriber->unsubscribe_url;
        
        // Get 4 newest products
        $this->newProducts = Product::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
        
        // Get 4 popular products (by review count or sales)
        $this->popularProducts = Product::where('is_active', true)
            ->orderBy('review_count', 'desc')
            ->take(4)
            ->get();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '💻 NextTech Newsletter - ' . $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter',
            with: [
                'subject' => $this->subject,
                'content' => $this->emailContent,
                'subscriber' => $this->subscriber,
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'newProducts' => $this->newProducts,
                'popularProducts' => $this->popularProducts,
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
        return [];
    }
}
