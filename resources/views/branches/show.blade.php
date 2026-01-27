@extends('layouts.admin')

@section('title', 'Branch - ' . $branchInfo['name'])

@section('content')
<div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">{{ $branchInfo['name'] }}</h1>
        <p class="text-sm text-slate-500">{{ $branchInfo['city'] }} • Manager: {{ $branchInfo['manager'] }}</p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('branches.index') }}" class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
            ← Back
        </a>
        <a href="{{ route('inventory.index', ['branch' => $branchInfo['id']]) }}" class="px-3 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
            View in Inventory
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-kpi-card label="Products" :value="$kpis['products']" hint="Dummy count" />
    <x-kpi-card label="Stock Units" :value="$kpis['stock_units']" hint="Dummy total units" />
    <x-kpi-card label="Low Stock" :value="$kpis['low_stock']" hint="At/under reorder point" />
    <x-kpi-card label="Out of Stock" :value="$kpis['out_of_stock']" hint="Immediate action needed" />
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <div class="text-sm font-semibold">Stock by Branch (Dummy)</div>
        <div class="text-xs text-slate-500">Later: inventory levels filtered by outlet.</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Product</th>
                    <th class="text-left px-5 py-3 font-semibold">SKU</th>
                    <th class="text-left px-5 py-3 font-semibold">Category</th>
                    <th class="text-right px-5 py-3 font-semibold">Stock</th>
                    <th class="text-right px-5 py-3 font-semibold">Reorder</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($items as $row)
                    @php
                        $isOut = $row['stock'] <= 0;
                        $isLow = $row['stock'] > 0 && $row['stock'] <= $row['reorder'];
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium">{{ $row['name'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['sku'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['category'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold {{ $isOut ? 'text-rose-700' : ($isLow ? 'text-amber-700' : 'text-slate-900') }}">
                            {{ $row['stock'] }}
                        </td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $row['reorder'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
