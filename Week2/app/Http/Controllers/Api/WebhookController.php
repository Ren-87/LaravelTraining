<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Receive order status updates from the mock platform.
     */
    public function orderStatus(Request $request)
    {
        $signature = $request->header('X-Webhook-Signature');

        if (! $signature) {
            return response()->json([
                'message' => 'Missing webhook signature',
            ], 401);
        }

        $secret = config('app.webhook_secret');

        $expectedSignature = hash_hmac(
            'sha256',
            $request->getContent(),
            $secret
        );

        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'message' => 'Invalid webhook signature',
            ], 401);
        }

        $validated = $request->validate([
            'order_id' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);

        Log::info('Order status webhook received', [
            'order_id' => $validated['order_id'],
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Order status webhook received successfully',
            'data' => $validated,
        ], 200);
    }
}