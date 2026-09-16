<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public bool $isAdmin;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, bool $isAdmin = true)
    {
        // Ensure relationships are loaded
        if (!$order->relationLoaded('items')) {
            $order->load('items.product');
        }

        $this->order = $order;
        $this->isAdmin = $isAdmin;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $siteName = config('app.name', 'Gifts & Wraps');

        if ($this->isAdmin) {
            $subject = "🛍️ New Order Received: #{$this->order->order_number} (₹{$this->order->total_amount})";
        } else {
            $subject = "✨ Your Order Confirmation: #{$this->order->order_number} - {$siteName}";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order_notification',
            with: [
                'order' => $this->order,
                'isAdmin' => $this->isAdmin,
                'items' => $this->order->items,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
