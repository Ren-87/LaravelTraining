<?php

use Illuminate\Support\Facades\Config;

test('webhook accepts request with valid HMAC signature', function () {
    $payload = [
        'order_id' => 'ORD-1001',
        'status' => 'shipped',
    ];

    $body = json_encode($payload);

    $secret = 'week7-webhook-secret-2026';

    Config::set('app.webhook_secret', $secret);

    $signature = hash_hmac('sha256', $body, $secret);

    $response = $this
        ->withHeader('X-Webhook-Signature', $signature)
        ->postJson('/api/v1/webhooks/order-status', $payload);

    $response->assertStatus(200);

    $response->assertJson([
        'message' => 'Order status webhook received successfully',
    ]);
});

test('webhook rejects request with invalid HMAC signature', function () {
    $payload = [
        'order_id' => 'ORD-1001',
        'status' => 'shipped',
    ];

    Config::set('app.webhook_secret', 'week7-webhook-secret-2026');

    $response = $this
        ->withHeader('X-Webhook-Signature', 'invalid-signature')
        ->postJson('/api/v1/webhooks/order-status', $payload);

    $response->assertStatus(401);

    $response->assertJson([
        'message' => 'Invalid webhook signature',
    ]);
});

test('webhook rejects request without signature', function () {
    $payload = [
        'order_id' => 'ORD-1001',
        'status' => 'shipped',
    ];

    Config::set('app.webhook_secret', 'week7-webhook-secret-2026');

    $response = $this->postJson(
        '/api/v1/webhooks/order-status',
        $payload
    );

    $response->assertStatus(401);

    $response->assertJson([
        'message' => 'Missing webhook signature',
    ]);
});