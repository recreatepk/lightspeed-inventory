<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        // Dummy settings (later: read from DB)
        $settings = [
            'company_name' => 'Demo Retail Pvt Ltd',
            'company_phone' => '+92 300 0000000',
            'company_email' => 'demo@company.com',
            'default_low_stock_threshold' => 10, // fallback rule
            'role_policy' => [
                'super_admin' => 'All branches + all settings',
                'branch_admin' => 'Only assigned branch + limited settings',
                'staff' => 'Read-only + stock adjustments (optional)',
            ],
        ];

        return view('settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        // UI-only validation (no persistence yet)
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:100'],
            'company_phone' => ['nullable', 'string', 'max:30'],
            'company_email' => ['nullable', 'email', 'max:100'],
            'default_low_stock_threshold' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        return redirect()
            ->route('settings.index')
            ->with('success', 'Settings saved (dummy). Later this will persist in DB.');
    }
}
