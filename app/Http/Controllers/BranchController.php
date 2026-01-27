<?php

namespace App\Http\Controllers;

use App\Support\DemoData\BranchesDemo;
use App\Support\DemoData\InventoryDemo;

class BranchController extends Controller
{
    public function index()
    {
        $branches = BranchesDemo::all();

         // 🔐 Restrict branches for non-super-admin users
        if (auth()->check() && !auth()->user()->isSuperAdmin()) {
            $branches = array_values(
                array_filter(
                    $branches,
                    fn ($branch) => $branch['id'] === auth()->user()->branch_id
                )
            );
        }

        return view('branches.index', compact('branches'));
    }

    public function show(string $branch)
    {
        $branchInfo = BranchesDemo::find($branch);
        abort_unless($branchInfo, 404);

        // Branch stock rows from demo inventory
        $items = InventoryDemo::items()
            ->where('branch_id', $branch)
            ->values();

        // KPIs derived from branch items
        $kpis = [
            'products' => $items->count(),
            'stock_units' => $items->sum('stock'),
            'low_stock' => $items->filter(fn ($r) => $r['stock'] > 0 && $r['stock'] <= $r['reorder'])->count(),
            'out_of_stock' => $items->filter(fn ($r) => $r['stock'] <= 0)->count(),
        ];

        return view('branches.show', compact('branchInfo', 'items', 'kpis'));
    }
}
