<?php

namespace Tests\Feature;

use Tests\TestCase;

class RazorpayTest extends TestCase
{
    public function test_create_order_requires_minimum_100_paise(): void
    {
        $response = $this->postJson('/api/create-order', [
            'amount' => 50, // Less than 100 paise
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['amount']);
    }

    public function test_verify_payment_requires_all_fields(): void
    {
        $response = $this->postJson('/api/verify-payment', [
            'razorpay_order_id' => 'order_123',
            // Missing payment_id and signature
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'message' => 'Missing required payment verification fields.',
        ]);
    }

    public function test_verify_payment_rejects_invalid_signature(): void
    {
        $response = $this->postJson('/api/verify-payment', [
            'razorpay_order_id' => 'order_test_123',
            'razorpay_payment_id' => 'pay_test_456',
            'razorpay_signature' => 'invalid_signature_hash',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'message' => 'Signature mismatch. Payment verification failed.',
        ]);
    }

    public function test_verify_payment_succeeds_with_valid_hmac_signature(): void
    {
        $secret = config('services.razorpay.secret');
        $orderId = 'order_test_valid_123';
        $paymentId = 'pay_test_valid_456';
        $validSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

        $response = $this->postJson('/api/verify-payment', [
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $validSignature,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Payment signature verified successfully.',
            'order_id' => $orderId,
            'payment_id' => $paymentId,
        ]);
    }

    public function test_razorpay_checkout_page_loads(): void
    {
        $response = $this->get('/razorpay-checkout');

        $response->assertStatus(200);
        $response->assertSee('Razorpay Standard Checkout');
        $response->assertSee('checkout.razorpay.com/v1/checkout.js');
    }
}
