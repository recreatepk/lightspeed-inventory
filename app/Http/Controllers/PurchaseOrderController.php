<?php

namespace App\Http\Controllers;

use App\Support\DemoData\InventoryDemo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseOrderController extends Controller
{
    private function weeklyRateBySku(): array
    {
        return [
            'SKU-10021' => 6,
            'SKU-30110' => 4,
            'SKU-55102' => 3,
            'SKU-77801' => 1,
            'SKU-90011' => 5,
        ];
    }

    private function getPos(): array
    {
        return session()->get('demo_pos', []);
    }

    private function savePos(array $pos): void
    {
        session()->put('demo_pos', $pos);
    }

    public function index()
    {
        $pos = collect($this->getPos())
            ->sortByDesc(fn ($po) => $po['created_at'])
            ->values()
            ->all();

        return view('po.index', ['pos' => $pos]);
    }

    public function create(Request $request)
    {
        $branches = InventoryDemo::branches();
        $rows = InventoryDemo::items();

        // Inputs
        $branch = (string) $request->query('branch', '');
        $mode = (string) $request->query('mode', 'week'); // week | month
        $horizon = (int) $request->query('horizon', $mode === 'month' ? 6 : 8);

        $mode = in_array($mode, ['week', 'month'], true) ? $mode : 'week';
        $horizon = max(1, min($horizon, $mode === 'month' ? 12 : 16));
        $multiplier = $mode === 'month' ? 4 : 1;

        // 🔐 Branch restriction
        if (auth()->check() && !auth()->user()->isSuperAdmin()) {
            $branch = (string) (auth()->user()->branch_id ?? $branch);
        }

        if ($branch !== '') {
            $rows = $rows->where('branch_id', $branch);
        }

        $rates = $this->weeklyRateBySku();

        // Suggest PO lines: items that are low/out OR forecasted to require order qty > 0
        $suggested = $rows->map(function ($r) use ($rates, $multiplier, $horizon) {
            $sku = (string) $r['sku'];
            $stock = (int) $r['stock'];
            $reorder = (int) $r['reorder'];
            $rate = (int) round(((int)($rates[$sku] ?? 2)) * $multiplier);

            $target = ($rate * $horizon) + $reorder;
            $suggestedQty = max(0, $target - $stock);

            $isOut = $stock <= 0;
            $isLow = $stock > 0 && $stock <= $reorder;
            $shouldSuggest = $suggestedQty > 0 || $isOut || $isLow;

            return [
                'id' => $r['id'],
                'sku' => $sku,
                'name' => $r['name'],
                'category' => $r['category'],
                'branch' => $r['branch'],
                'branch_id' => $r['branch_id'],
                'stock' => $stock,
                'reorder' => $reorder,
                'rate' => $rate,
                'suggested' => $suggestedQty,
                'price' => (int) $r['price'], // for demo, treat as unit cost
                'include' => $shouldSuggest,
            ];
        })
        ->filter(fn ($x) => $x['include'])
        ->sortBy(function ($x) {
            // OUT first, then LOW, then highest suggested
            $isOut = $x['stock'] <= 0;
            $isLow = $x['stock'] > 0 && $x['stock'] <= $x['reorder'];
            $rank = $isOut ? 0 : ($isLow ? 1 : 2);
            return $rank * 100000 + (100000 - (int)$x['suggested']);
        })
        ->values();

        $filters = compact('branch', 'mode', 'horizon');

        return view('po.create', [
            'branches' => $branches,
            'filters' => $filters,
            'modeLabel' => $mode === 'month' ? 'month' : 'week',
            'suggested' => $suggested,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:400'],
            'items' => ['required', 'array'],
            'items.*.sku' => ['required', 'string'],
            'items.*.name' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:0'],
            'items.*.unit_cost' => ['required', 'integer', 'min:0'],
        ]);

        $items = collect($data['items'])
            ->filter(fn ($i) => (int)$i['qty'] > 0)
            ->values()
            ->all();

        if (count($items) === 0) {
            return back()->withErrors(['items' => 'Please enter at least one item quantity to create a PO.'])->withInput();
        }

        $poId = (string) Str::uuid();

        $total = 0;
        foreach ($items as $i) {
            $total += ((int)$i['qty']) * ((int)$i['unit_cost']);
        }

        $pos = $this->getPos();
        $pos[$poId] = [
            'id' => $poId,
            'created_at' => now()->toDateTimeString(),
            'branch_id' => (string) ($data['branch_id'] ?? ''),
            'notes' => (string) ($data['notes'] ?? ''),
            'items' => $items,
            'total' => $total,
            'status' => 'Draft',
        ];
        $this->savePos($pos);

        return redirect()->route('po.show', $poId)->with('success', 'PO draft created (dummy).');
    }

    public function show(string $po)
    {
        $pos = $this->getPos();

        if (!isset($pos[$po])) {
            abort(404);
        }

        $poData = $pos[$po];

        return view('po.show', ['po' => $poData]);
    }

    public function removeItem(Request $request, string $po)
    {
        $data = $request->validate([
            'sku' => ['required', 'string'],
        ]);

        $pos = $this->getPos();
        if (!isset($pos[$po])) abort(404);

        $poData = $pos[$po];
        $poData['items'] = array_values(array_filter($poData['items'], fn ($i) => (string)$i['sku'] !== (string)$data['sku']));

        $poData['total'] = 0;
        foreach ($poData['items'] as $i) {
            $poData['total'] += ((int)$i['qty']) * ((int)$i['unit_cost']);
        }

        $pos[$po] = $poData;
        $this->savePos($pos);

        return back()->with('success', 'Item removed from PO (dummy).');
    }

    public function delete(Request $request, string $po)
    {
        $pos = $this->getPos();
        unset($pos[$po]);
        $this->savePos($pos);

        return redirect()->route('po.index')->with('success', 'PO discarded (dummy).');
    }
}
