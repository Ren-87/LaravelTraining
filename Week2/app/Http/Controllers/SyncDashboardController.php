<?php

namespace App\Http\Controllers;

use App\Models\SyncStatus;
use Illuminate\View\View;

class SyncDashboardController extends Controller
{
    public function index(): View
    {
        $syncStatuses = SyncStatus::with('product')
            ->orderBy('product_id')
            ->orderBy('channel')
            ->get();

        return view('sync-dashboard', [
            'syncStatuses' => $syncStatuses,
        ]);
    }
}