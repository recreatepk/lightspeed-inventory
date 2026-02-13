@extends('layouts.admin')

@section('title', 'PO Draft')

@section('content')
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">PO Draft</h1>
        <p class="text-sm text-slate-500">Dummy draft stored in session.</p>
        <div class="text-xs text-slate-500 mt-1">{{ $po['id'] }}</div>
    </div>

    <div class="flex items-center gap-2">
        <x-badge variant="default">{{ $po['status'] }}</x-badge>

        <form method="POST" action="{{ route('po.delete', $po['id']) }}">
            @csrf
            <button class="px-3 py-2 text-sm rounded-xl border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100">
                Discard PO
            </button>
        </form>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold">Line Items</div>
            <div class="text-xs text-slate-500">Remove items or keep as draft.</div>
        </div>
        <div class="text-sm font-semibold">Total: PKR {{ number_format($po['total']) }}</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">SKU</th>
                    <th class="text-left px-5 py-3 font-semibold">Product</th>
                    <th class="text-right px-5 py-3 font-semibold">Qty</th>
                    <th class="text-right px-5 py-3 font-semibold">Unit cost</th>
                    <th class="text-right px-5 py-3 font-semibold">Line total</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($po['items'] as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-slate-700">{{ $item['sku'] }}</td>
                        <td class="px-5 py-3 font-medium">{{ $item['name'] }}</td>
                        <td class="px-5 py-3 text-right">{{ $item['qty'] }}</td>
                        <td class="px-5 py-3 text-right">PKR {{ number_format($item['unit_cost']) }}</td>
                        <td class="px-5 py-3 text-right font-semibold">
                            PKR {{ number_format(((int)$item['qty']) * ((int)$item['unit_cost'])) }}
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end">
                                <form method="POST" action="{{ route('po.removeItem', $po['id']) }}">
                                    @csrf
                                    <input type="hidden" name="sku" value="{{ $item['sku'] }}">
                                    <button class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if(count($po['items']) === 0)
                    <tr>
                        <td class="px-5 py-10 text-center text-slate-500" colspan="6">
                            No items left in this PO.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="p-5 border-t border-slate-200">
        <div class="text-xs text-slate-500">Notes</div>
        <div class="text-sm">{{ $po['notes'] !== '' ? $po['notes'] : '—' }}</div>

        <div class="mt-4 flex items-center justify-end gap-2">
            <a href="{{ route('po.index') }}" class="px-4 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                Back to POs
            </a>
            <a href="{{ route('po.create') }}" class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                Create another PO
            </a>
        </div>
    </div>
</div>
@endsection
