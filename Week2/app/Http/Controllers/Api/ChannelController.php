<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChannelController extends Controller
{
    /**
     * Mock Channel A
     */
    public function channelA(Request $request)
    {
        return response()->json([
            'success' => true,
            'channel' => 'Channel A',
            'data' => [
                'product_name' => $request->input('name'),
                'product_price' => $request->input('price'),
            ],
        ], 200);
    }

    /**
     * Mock Channel B
     */
    public function channelB(Request $request)
    {
        return response()->json([
            'status' => 'accepted',
            'platform' => 'Channel B',
            'product' => [
                'title' => $request->input('name'),
                'price' => $request->input('price'),
                'available' => true,
            ],
        ], 200);
    }
}