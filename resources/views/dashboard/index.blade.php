@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Dashboard</h1>
        <p class="text-sm text-slate-500">Overview of inventory health (dummy data).</p>
    </div>

    <div class="text-xs text-slate-500">
        Last refresh: {{ now()->format('d M Y, H:i') }}
    </div>
</div>



<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-kpi-card label="Total Products" :value="$kpis['total_products']" hint="All branches" />
    <x-kpi-card label="Total Stock Units" :value="$kpis['total_stock']" hint="Sum across branches" />
    <x-kpi-card label="Low Stock SKUs" :value="$kpis['low_stock']" hint="At/under reorder point" />
    <x-kpi-card label="Out of Stock" :value="$kpis['out_of_stock']" hint="Immediate action needed" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <div>
                <div class="text-sm font-semibold">Stock by Branch</div>
                <div class="text-xs text-slate-500">Dummy chart (Chart.js)</div>
            </div>
        </div>
        <canvas id="branchChart" height="120"></canvas>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="text-sm font-semibold mb-3">Low Stock (Preview)</div>

        <div class="space-y-3">
            @foreach($lowStockItems as $row)
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-sm font-medium">{{ $row['product'] }}</div>
                        <div class="text-xs text-slate-500">{{ $row['branch'] }} • {{ $row['sku'] }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-rose-600">{{ $row['stock'] }}</div>
                        <div class="text-xs text-slate-500">reorder {{ $row['reorder'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <a href="{{ route('alerts.index') }}" class="inline-flex mt-4 text-sm font-medium text-slate-900 hover:underline">
            View all alerts →
        </a>
    </div>
</div>

<div class="mt-6 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <div class="text-sm font-semibold">Low Stock Table</div>
        <div class="text-xs text-slate-500">Dummy table (will be driven by DB later).</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Product</th>
                    <th class="text-left px-5 py-3 font-semibold">SKU</th>
                    <th class="text-left px-5 py-3 font-semibold">Branch</th>
                    <th class="text-right px-5 py-3 font-semibold">Stock</th>
                    <th class="text-right px-5 py-3 font-semibold">Reorder</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($lowStockItems as $row)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">{{ $row['product'] }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $row['sku'] }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $row['branch'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-rose-600">{{ $row['stock'] }}</td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $row['reorder'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mb-6 mt-6">
    @include('partials.inventory-grid', [
        'title' => 'Inventory Grid (Stock In Hand)',
        'subtitle' => 'Excel-style view directly on dashboard (dummy data).',
        'gridBranches' => $gridBranches,
        'gridProducts' => $gridProducts,
        'branchTotals' => $branchTotals,
        'grandTotal' => $grandTotal,
    ])
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('branchChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($branchChart['labels']) !!},
            datasets: [{
                label: 'Stock',
                data: {!! json_encode($branchChart['values']) !!},
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endsection
