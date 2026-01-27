<?php

namespace App\Http\Controllers;

class SyncStatusController extends Controller
{
    public function index()
    {
        $status = [
            'oauth_connected' => false,
            'last_full_sync' => '—',
            'last_incremental_sync' => '—',
            'job_queue' => 'Not configured',
        ];

        $recentRuns = [
            ['time' => '—', 'type' => 'Products', 'result' => '—', 'notes' => 'UI-only placeholder'],
            ['time' => '—', 'type' => 'Inventory', 'result' => '—', 'notes' => 'UI-only placeholder'],
        ];

        return view('sync.index', compact('status', 'recentRuns'));
    }
}
