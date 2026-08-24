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