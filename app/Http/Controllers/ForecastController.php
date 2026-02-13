<?php

namespace App\Http\Controllers;

use App\Support\DemoData\InventoryDemo;
use Illuminate\Http\Request;

class ForecastController extends Controller
{
    public function index(Request $request)
    {
        $branches = InventoryDemo::branches();
        $rows = InventoryDemo::items(); // product+branch rows (stock in hand)

        // Filters
        $branch = (string) $request->query('branch', '');
        $mode = (string) $request->query('mode', 'week'); // week | month
        $horizon = (int) $request->query('horizon', $mode === 'month' ? 6 : 8);

        $mode = in_array($mode, ['week', 'month'], true) ? $mode : 'week';
        $horizon = max(1, min($horizon, $mode === 'month' ? 12 : 16)); // keep sane for demo

        // 🔐 Branch restriction for non-super-admin
        if (auth()->check() && !auth()->user()->isSuperAdmin()) {
            $branch = (string) (auth()->user()->branch_id ?? $branch);
        }

        if ($branch !== '') {
            $rows = $rows->where('branch_id', $branch);
        }

        // Dummy usage rates per SKU (units per week)
        // Later: compute from Lightspeed sales history.
        $weeklyRateBySku = [
            'SKU-10021' => 6,  // USB-C Cable 1m
            'SKU-30110' => 4,  // Wireless Mouse
            'SKU-55102' => 3,  // Thermal Paper Roll
            'SKU-77801' => 1,  // Barcode Scanner
            'SKU-90011' => 5,  // A4 Printer Paper (500)
        ];

        // Convert to monthly rate if needed (simple demo conversion)
        $periodLabel = $mode === 'month' ? 'month' : 'week';
        $multiplier = $mode === 'month' ? 4 : 1; // 1 month ~ 4 weeks (demo)

        $forecastRows = $rows
            ->map(function ($r) use ($weeklyRateBySku, $multiplier, $mode, $horizon) {
                $sku = (string) $r['sku'];
                $stock = (int) $r['stock'];
                $reorder = (int) $r['reorder'];

                $weeklyRate = (int) ($weeklyRateBySku[$sku] ?? 2);
                $rate = max(0, (int) round($weeklyRate * $multiplier)); // per selected period

                // Stockout period (1..horizon) or null if not within horizon
                $stockoutIn = null;
                if ($rate > 0) {
                    for ($t = 1; $t <= $horizon; $t++) {
                        $projected = $stock - ($rate * $t);
                        if ($projected <= 0) {
                            $stockoutIn = $t;
                            break;
                        }
                    }
                } else {
                    // No consumption rate => won't stock out
                    $stockoutIn = null;
                }

                // Suggested order qty:
                // cover horizon consumption + keep buffer to reorder point
                $target = ($rate * $horizon) + $reorder;
                $suggested = max(0, $target - $stock);

                // Severity (for badges)
                $isOutNow = $stock <= 0;
                $isLowNow = $stock > 0 && $stock <= $reorder;
                $isStockoutSoon = $stockoutIn !== null && $stockoutIn <= max(2, (int) ceil($horizon / 3));

                $severity = $isOutNow ? 'out' : ($isLowNow || $isStockoutSoon ? 'low' : 'ok');

                return [
                    'id' => $r['id'],
                    'name' => $r['name'],
                    'sku' => $sku,
                    'category' => $r['category'],
                    'branch' => $r['branch'],
                    'branch_id' => $r['branch_id'],
                    'stock' => $stock,
                    'reorder' => $reorder,
                    'rate' => $rate,
                    'stockout_in' => $stockoutIn,
                    'suggested' => $suggested,
                    'severity' => $severity,
                ];
            })
            ->sortBy(function ($x) {
                // Sort: OUT first, then LOW, then OK; within that, lower stock first
                $rank = ['out' => 0, 'low' => 1, 'ok' => 2];
                return ($rank[$x['severity']] ?? 9) * 100000 + $x['stock'];
            })
            ->values();

        // KPI summary for this forecast view (filtered)
        $summary = [
            'rows' => $forecastRows->count(),
            'stockout_soon' => $forecastRows->filter(fn ($r) => $r['stockout_in'] !== null)->count(),
            'suggested_total' => (int) $forecastRows->sum('suggested'),
        ];

        return view('forecast.index', [
            'branches' => $branches,
            'filters' => compact('branch', 'mode', 'horizon'),
            'periodLabel' => $periodLabel,
            'forecastRows' => $forecastRows,
            'summary' => $summary,
        ]);
    }
}
