<?php

namespace App\Http\Controllers;

use App\Support\DemoData\AlertsDemo;
use App\Support\DemoData\InventoryDemo;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        // Branch dropdown options (same as Inventory)
        $branches = InventoryDemo::branches();

        // Alerts (dummy)
        $alerts = AlertsDemo::alerts(); // Collection

        // Filters
        $branch = (string) $request->query('branch', '');
        $severity = (string) $request->query('severity', ''); // low | out

        if ($branch !== '') {
            $alerts = $alerts->where('branch_id', $branch);
        }

        if ($severity !== '') {
            $alerts = $alerts->where('severity', $severity);
        }

        // Stats (based on filtered set)
        $stats = [
            'total' => $alerts->count(),
            'low'   => $alerts->where('severity', 'low')->count(),
            'out'   => $alerts->where('severity', 'out')->count(),
        ];

        return view('alerts.index', [
            'branches' => $branches,
            'alerts' => $alerts->values(),
            'filters' => compact('branch', 'severity'),
            'stats' => $stats,
        ]);
    }
}
