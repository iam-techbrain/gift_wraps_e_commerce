<?php

namespace App\Services;

use App\Mail\OrderNotificationMail;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderMailService
{
    /**
     * Send order notifications to admin and customer.
     *
     * @param Order $order
     * @return bool
     */
    public static function sendOrderNotification(Order $order): bool
    {
        try {
            // Prevent duplicate mail dispatches within a 5-minute window for the same order
            $cacheKey = "order_notification_sent_{$order->id}";
            if (Cache::has($cacheKey)) {
                Log::info("Order notification already sent for Order #{$order->order_number}");
                return true;
            }

            // Ensure order relationships are loaded
            $order->loadMissing('items.product');

            // 1. Send Admin Notification
            $adminEmailRaw = env('ADMIN_ORDER_NOTIFICATION_EMAIL', config('mail.from.address'));
            
            if (!empty($adminEmailRaw)) {
                $adminEmails = array_filter(array_map('trim', explode(',', $adminEmailRaw)));
                if (!empty($adminEmails)) {
                    Mail::to($adminEmails)->send(new OrderNotificationMail($order, true));
                    Log::info("Admin order notification email sent successfully to " . implode(', ', $adminEmails) . " for Order #{$order->order_number}");
                }
            }

            // 2. Send Customer Confirmation Email (if customer_email is available)
            if (!empty($order->customer_email) && filter_var($order->customer_email, FILTER_VALIDATE_EMAIL)) {
                Mail::to($order->customer_email)->send(new OrderNotificationMail($order, false));
                Log::info("Customer order confirmation email sent successfully to {$order->customer_email} for Order #{$order->order_number}");
            }

            // Mark as sent for 1 hour to prevent duplicate emails from webhooks/redirects
            Cache::put($cacheKey, true, now()->addHour());

            return true;
        } catch (\Throwable $e) {
            // Log full details without breaking user checkout experience
            Log::error("Failed to send order email notification for Order #{$order->order_number}: " . $e->getMessage(), [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Send a test email to verify SMTP configuration.
     *
     * @param string $recipient
     * @return array
     */
    public static function sendTestMail(string $recipient): array
    {
        try {
            Mail::raw("🎉 Congratulations! Your Gifts & Wraps email setup is working perfectly.\n\nSent at: " . now()->toDateTimeString(), function ($message) use ($recipient) {
                $message->to($recipient)
                    ->subject("✅ Test Email from Gifts & Wraps Store");
            });

            return [
                'success' => true,
                'message' => "Test email sent successfully to {$recipient}",
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => "SMTP Error: " . $e->getMessage(),
            ];
        }
    }
}
