<?php

namespace App\Http\Controllers;

use App\Support\DemoData\InventoryDemo;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        // Get demo data (centralized)
        $branches = InventoryDemo::branches();
        $items = InventoryDemo::items(); // Collection

        // Filters (UI only)
        $q = trim((string) $request->query('q', ''));
        $branch = (string) $request->query('branch', '');
        $status = (string) $request->query('status', ''); // low | out | ok

        // 🔐 Force branch for non-super-admin users
        if (auth()->check() && !auth()->user()->isSuperAdmin()) {
            $branch = auth()->user()->branch_id ?? $branch;
        }

        if ($q !== '') {
            $items = $items->filter(fn ($row) =>
                str_contains(strtolower($row['name']), strtolower($q)) ||
                str_contains(strtolower($row['sku']), strtolower($q)) ||
                str_contains(strtolower($row['category']), strtolower($q))
            );
        }

        if ($branch !== '') {
            $items = $items->where('branch_id', $branch);
        }

        if ($status !== '') {
            $items = $items->filter(function ($row) use ($status) {
                $isOut = $row['stock'] <= 0;
                $isLow = $row['stock'] > 0 && $row['stock'] <= $row['reorder'];

                return match ($status) {
                    'out' => $isOut,
                    'low' => $isLow,
                    'ok'  => !$isOut && !$isLow,
                    default => true,
                };
            });
        }

        // Stats for header chips (based on full dataset, not filtered)
        $all = InventoryDemo::items();
        $stats = [
            'total' => $all->count(),
            'low'   => $all->filter(fn ($r) => $r['stock'] > 0 && $r['stock'] <= $r['reorder'])->count(),
            'out'   => $all->filter(fn ($r) => $r['stock'] <= 0)->count(),
        ];

        // -----------------------------
        // Excel-like Grid (branch columns)
        // -----------------------------
        $allGridRows = InventoryDemo::items(); // full dataset for grid (not filtered)

        // If non-super-admin: grid should also be branch-scoped (shows only their branch)
        $gridBranches = $branches;
        if (auth()->check() && !auth()->user()->isSuperAdmin()) {
            $gridBranches = collect($branches)
                ->filter(fn ($b) => (string)$b['id'] === (string)($branch !== '' ? $branch : (auth()->user()->branch_id ?? '')))
                ->values()
                ->all();
        }

        // Group by product (sku is safest unique key for demo)
        $gridProducts = $allGridRows
            ->groupBy(fn ($r) => $r['sku'])
            ->map(function ($rows, $sku) use ($gridBranches) {
                $first = $rows->first();

                // stock_by_branch keyed by branch id
                $stockByBranch = [];
                foreach ($gridBranches as $b) {
                    $bid = (string) $b['id'];
                    $match = $rows->firstWhere('branch_id', $bid);
                    $stockByBranch[$bid] = (int) ($match['stock'] ?? 0);
                }

                $total = array_sum($stockByBranch);

                return [
                    'id' => $first['id'],
                    'name' => $first['name'],
                    'sku' => $sku,
                    'category' => $first['category'],
                    'reorder' => (int) $first['reorder'],
                    'price' => (int) $first['price'],
                    'stock_by_branch' => $stockByBranch,
                    'total' => $total,
                ];
            })
            ->values();

        // Branch totals across all products
        $branchTotals = [];
        foreach ($gridBranches as $b) {
            $bid = (string) $b['id'];
            $branchTotals[$bid] = (int) $gridProducts->sum(fn ($p) => $p['stock_by_branch'][$bid] ?? 0);
        }

        $grandTotal = (int) array_sum($branchTotals);


        return view('inventory.index', [
            'branches' => $branches,
            'items' => $items->values(),
            'filters' => compact('q', 'branch', 'status'),
            'stats' => $stats,

            'gridBranches' => $gridBranches,
            'gridProducts' => $gridProducts,
            'branchTotals' => $branchTotals,
            'grandTotal' => $grandTotal,
        ]);
    }

    public function updateStock(Request $request)
    {
        // Dummy handler (later: save to DB + queue sync job)
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
            'branch_id' => ['required', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        return redirect()
            ->route('inventory.index')
            ->with(
                'success',
                "Dummy update applied: Item #{$data['item_id']} stock set to {$data['stock']} (branch: {$data['branch_id']})."
            );
    }

    public function adjustStock(Request $request)
    {
        // Dummy handler (later: write stock_adjustments table + sync to Lightspeed)
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
            'branch_id' => ['required', 'string'],
            'type' => ['required', 'in:discard,shrinkage,damage,count_adjustment'],
            'qty' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:200'],
        ]);

        return redirect()
            ->route('inventory.index')
            ->with(
                'success',
                "Dummy adjustment applied: {$data['type']} -{$data['qty']} units for Item #{$data['item_id']} (branch: {$data['branch_id']}). Reason: {$data['reason']}"
            );
    }

    public function transferStock(Request $request)
    {
        $data = $request->validate([
            'sku' => ['required', 'string'],
            'from_branch_id' => ['required', 'string'],
            'to_branch_id' => ['required', 'string', 'different:from_branch_id'],
            'qty' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        // Dummy: later we will enforce available stock and persist in DB/session
        return redirect()
            ->route('inventory.index')
            ->with('success', "Dummy transfer created: {$data['qty']} units of {$data['sku']} from {$data['from_branch_id']} → {$data['to_branch_id']}.");
    }

}
