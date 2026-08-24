<?php

test('webhook accepts valid order status update', function () {
    $response = $this->postJson('/api/v1/webhooks/order-status', [
        'order_id' => 'ORD-1001',
        'status' => 'shipped',
    ]);

    $response->assertStatus(200);

    $response->assertJson([
        'message' => 'Order status webhook received successfully',
        'data' => [
            'order_id' => 'ORD-1001',
            'status' => 'shipped',
        ],
    ]);
});

test('webhook rejects request with missing status', function () {
    $response = $this->postJson('/api/v1/webhooks/order-status', [
        'order_id' => 'ORD-1001',
    ]);

    $response->assertStatus(422);

    $response->assertJsonValidationErrors([
        'status',
    ]);
});