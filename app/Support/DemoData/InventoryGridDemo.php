<?php

namespace App\Support\DemoData;

class InventoryGridDemo
{
    /**
     * Build Excel-like grid data from InventoryDemo::items()
     * Returns: gridBranches, gridProducts, branchTotals, grandTotal
     */
    public static function build(?string $forcedBranchId = null): array
    {
        $branches = InventoryDemo::branches();
        $rows = InventoryDemo::items();

        // If branch is forced (branch user), show only that branch column
        $gridBranches = $branches;
        if ($forcedBranchId !== null && $forcedBranchId !== '') {
            $gridBranches = collect($branches)
                ->filter(fn ($b) => (string) $b['id'] === (string) $forcedBranchId)
                ->values()
                ->all();
        }

        // Group rows by SKU (product)
        $gridProducts = $rows
            ->groupBy(fn ($r) => $r['sku'])
            ->map(function ($rowsBySku, $sku) use ($gridBranches) {
                $first = $rowsBySku->first();

                $stockByBranch = [];
                foreach ($gridBranches as $b) {
                    $bid = (string) $b['id'];
                    $match = $rowsBySku->firstWhere('branch_id', $bid);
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
        foreach ($gridBranches as $b) {
            $bid = (string) $b['id'];
            $branchTotals[$bid] = (int) $gridProducts->sum(fn ($p) => $p['stock_by_branch'][$bid] ?? 0);
        }

        return [
            'gridBranches' => $gridBranches,
            'gridProducts' => $gridProducts,
            'branchTotals' => $branchTotals,
            'grandTotal' => (int) array_sum($branchTotals),
        ];
    }
}
