@extends('layouts.admin')

@section('title', 'Create PO')

@section('content')
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Create Purchase Order</h1>
        <p class="text-sm text-slate-500">Auto-suggested items based on low stock + forecast horizon (dummy).</p>
    </div>
</div>

<form method="GET" action="{{ route('po.create') }}" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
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
            <div class="text-xs text-slate-500 mt-1">Next {{ $filters['horizon'] }} {{ $modeLabel }}(s).</div>
        </div>

        <div class="md:col-span-12 flex items-center justify-end gap-2">
            <a href="{{ route('po.create') }}" class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                Reset
            </a>
            <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                Refresh suggestions
            </button>
        </div>
    </div>
</form>

<form method="POST" action="{{ route('po.store') }}" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    @csrf
    <input type="hidden" name="branch_id" value="{{ $filters['branch'] }}"/>

    <div class="p-5 border-b border-slate-200">
        <div class="text-sm font-semibold">Suggested PO Lines</div>
        <div class="text-xs text-slate-500">Enter quantities (0 removes the line from draft).</div>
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
                    <th class="text-right px-5 py-3 font-semibold">Suggested</th>
                    <th class="text-right px-5 py-3 font-semibold">Qty</th>
                    <th class="text-right px-5 py-3 font-semibold">Unit cost</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($suggested as $idx => $row)
                    @php
                        $isOut = $row['stock'] <= 0;
                        $isLow = $row['stock'] > 0 && $row['stock'] <= $row['reorder'];
                        $variant = $isOut ? 'out' : ($isLow ? 'low' : 'ok');
                        $label = $isOut ? 'OUT' : ($isLow ? 'LOW' : 'OK');
                    @endphp

                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="font-medium">{{ $row['name'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5"><x-badge :variant="$variant">{{ $label }}</x-badge></div>

                            <input type="hidden" name="items[{{ $idx }}][sku]" value="{{ $row['sku'] }}">
                            <input type="hidden" name="items[{{ $idx }}][name]" value="{{ $row['name'] }}">
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['sku'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['branch'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold">{{ $row['stock'] }}</td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $row['reorder'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $row['suggested'] }}</td>

                        <td class="px-5 py-3 text-right">
                            <input
                                type="number"
                                min="0"
                                name="items[{{ $idx }}][qty]"
                                value="{{ $row['suggested'] }}"
                                class="w-24 rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900 text-right"
                            />
                        </td>

                        <td class="px-5 py-3 text-right">
                            <input
                                type="number"
                                min="0"
                                name="items[{{ $idx }}][unit_cost]"
                                value="{{ $row['price'] }}"
                                class="w-28 rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900 text-right"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-slate-500" colspan="8">
                            No suggested items for this selection.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-5 border-t border-slate-200 space-y-3">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Notes (optional)</label>
            <input name="notes" maxlength="400" placeholder="e.g., urgent replenishment for weekend"
                   class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"/>
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('po.index') }}" class="px-4 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                Cancel
            </a>
            <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                Save Draft (Dummy)
            </button>
        </div>
    </div>
</form>
@endsection
