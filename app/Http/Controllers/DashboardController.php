<?php

namespace App\Http\Controllers;

use App\Support\DemoData\InventoryDemo;

class DashboardController extends Controller
{
    public function index()
    {
        // Single source of truth for demo: same data as Inventory page
        $items = InventoryDemo::items();     // Collection of product+branch rows
        $branches = InventoryDemo::branches(); // [{id,name}, ...]

        // Group rows by product (SKU)
        $bySku = $items->groupBy('sku');

        // KPIs (Stock In Hand only)
        $kpis = [
            // unique products
            'total_products' => $bySku->count(),

            // sum of on-hand stock across all branches
            'total_stock' => (int) $items->sum('stock'),

            // count unique products that are low in ANY branch
            'low_stock' => (int) $bySku->filter(function ($rows) {
                return $rows->contains(fn ($r) => $r['stock'] > 0 && $r['stock'] <= $r['reorder']);
            })->count(),

            // count unique products that are OUT in ALL branches
            'out_of_stock' => (int) $bySku->filter(function ($rows) {
                return $rows->every(fn ($r) => $r['stock'] <= 0);
            })->count(),
        ];

        // Chart: Stock by Branch (sum stock in hand per branch)
        $branchChart = [
            'labels' => collect($branches)->pluck('name')->values()->all(),
            'values' => collect($branches)->map(function ($b) use ($items) {
                return (int) $items->where('branch_id', (string) $b['id'])->sum('stock');
            })->values()->all(),
        ];

        // Low Stock Items (top 5 rows where stock <= reorder, stock > 0)
        $lowStockItems = $items
            ->filter(fn ($r) => $r['stock'] > 0 && $r['stock'] <= $r['reorder'])
            ->sortBy('stock')
            ->take(5)
            ->map(fn ($r) => [
                'sku' => $r['sku'],
                'product' => $r['name'],
                'branch' => $r['branch'],
                'stock' => (int) $r['stock'],
                'reorder' => (int) $r['reorder'],
            ])
            ->values()
            ->all();

        // -----------------------------
        // Excel-like Grid data (same structure as Inventory page)
        // -----------------------------
        $gridProducts = $items
            ->groupBy(fn ($r) => $r['sku'])
            ->map(function ($rows, $sku) use ($branches) {
                $first = $rows->first();

                $stockByBranch = [];
                foreach ($branches as $b) {
                    $bid = (string) $b['id'];
                    $match = $rows->firstWhere('branch_id', $bid);
                    $stockByBranch[$bid] = (int) ($match['stock'] ?? 0);
                }

                return [
                    'id' => $first['id'],
                    'name' => $first['name'],
                    'sku' => $sku,
                    'category' => $first['category'],
                    'reorder' => (int) $first['reorder'],
                    'price' => (int) $first['price'],
                    'stock_by_branch' => $stockByBranch,
                    'total' => array_sum($stockByBranch),
                ];
            })
            ->values();

        $branchTotals = [];
        foreach ($branches as $b) {
            $bid = (string) $b['id'];
            $branchTotals[$bid] = (int) $gridProducts->sum(fn ($p) => $p['stock_by_branch'][$bid] ?? 0);
        }

        $grandTotal = (int) array_sum($branchTotals);

        $gridBranches = $branches;


        return view('dashboard.index', compact(
            'kpis',
            'branchChart',
            'lowStockItems',
            'gridBranches',
            'gridProducts',
            'branchTotals',
            'grandTotal'
        ));

    }
}
