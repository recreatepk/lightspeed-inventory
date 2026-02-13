@extends('layouts.admin')

@section('title', 'Forecast')

@section('content')
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Forecast</h1>
        <p class="text-sm text-slate-500">Week-wise / month-wise forecasting (dummy consumption rates). Stock in hand only.</p>
    </div>

    <div class="flex items-center gap-2">
        <x-badge variant="default">Rows: {{ $summary['rows'] }}</x-badge>
        <x-badge variant="low">Stockout in horizon: {{ $summary['stockout_soon'] }}</x-badge>
        <x-badge variant="default">Suggested units: {{ $summary['suggested_total'] }}</x-badge>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('forecast.index') }}" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-6 gap-4">

        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Branch</label>
            <select name="branch" class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" @disabled(!auth()->user()?->isSuperAdmin())>
                <option value="">All branches</option>
                @foreach($branches as $b)
                    <option value="{{ $b['id'] }}" @selected($filters['branch'] === (string)$b['id'])>{{ $b['name'] }}</option>
                @endforeach
            </select>
            @if(!auth()->user()?->isSuperAdmin())
                <div class="text-xs text-slate-500 mt-1">Branch locked for your role.</div>
            @endif
        </div>

        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Timeframe</label>
            <select name="mode" class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900">
                <option value="week" @selected($filters['mode'] === 'week')>Week-wise</option>
                <option value="month" @selected($filters['mode'] === 'month')>Month-wise</option>
            </select>
        </div>

        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Horizon</label>
            <input
                type="number"
                name="horizon"
                min="1"
                max="{{ $filters['mode'] === 'month' ? 12 : 16 }}"
                value="{{ $filters['horizon'] }}"
                class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"
            />
            <div class="text-xs text-slate-500 mt-1">
                Forecast next {{ $filters['horizon'] }} {{ $periodLabel }}(s).
            </div>
        </div>

        <div class="md:col-span-12 flex items-center justify-between">
            <div class="text-xs text-slate-500">
                Showing {{ $forecastRows->count() }} rows
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('forecast.index') }}" class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                    Reset
                </a>
                <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                    Apply
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Table -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold">Forecast Table</div>
            <div class="text-xs text-slate-500">Suggested order qty is a dummy calculation for demo purposes.</div>
        </div>

        <a href="{{ route('inventory.index') }}" class="text-sm font-medium text-slate-900 hover:underline">
            View inventory →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Product</th>
                    <th class="text-left px-5 py-3 font-semibold">SKU</th>
                    <th class="text-left px-5 py-3 font-semibold">Branch</th>
                    <th class="text-right px-5 py-3 font-semibold">Stock in hand</th>
                    <th class="text-right px-5 py-3 font-semibold">Reorder</th>
                    <th class="text-right px-5 py-3 font-semibold">Usage / {{ $periodLabel }}</th>
                    <th class="text-right px-5 py-3 font-semibold">Stockout in</th>
                    <th class="text-right px-5 py-3 font-semibold">Suggested order</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($forecastRows as $row)
                    @php
                        $variant = $row['severity'] === 'out' ? 'out' : ($row['severity'] === 'low' ? 'low' : 'ok');
                        $label = $row['severity'] === 'out' ? 'OUT' : ($row['severity'] === 'low' ? 'RISK' : 'OK');
                    @endphp

                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="font-medium">{{ $row['name'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                <x-badge :variant="$variant">{{ $label }}</x-badge>
                                <span class="ml-2 text-slate-400">{{ $row['category'] }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['sku'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['branch'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold {{ $row['severity'] === 'out' ? 'text-rose-700' : ($row['severity'] === 'low' ? 'text-amber-800' : 'text-slate-900') }}">
                            {{ $row['stock'] }}
                        </td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $row['reorder'] }}</td>
                        <td class="px-5 py-3 text-right text-slate-700">{{ $row['rate'] }}</td>
                        <td class="px-5 py-3 text-right text-slate-700">
                            @if($row['stockout_in'] === null)
                                <span class="text-slate-400">—</span>
                            @else
                                {{ $row['stockout_in'] }} {{ $periodLabel }}(s)
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right font-semibold">
                            {{ $row['suggested'] }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500" colspan="8">
                            No forecast rows available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
