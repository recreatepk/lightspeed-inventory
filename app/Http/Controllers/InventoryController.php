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

        return view('inventory.index', [
            'branches' => $branches,
            'items' => $items->values(),
            'filters' => compact('q', 'branch', 'status'),
            'stats' => $stats,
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
}
