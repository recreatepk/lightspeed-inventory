@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Purchase Orders</h1>
        <p class="text-sm text-slate-500">Draft PO generation (dummy). Later: save to DB + supplier workflow.</p>
    </div>

    <a href="{{ route('po.create') }}" class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
        Create PO
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <div class="text-sm font-semibold">POs</div>
        <div class="text-xs text-slate-500">Stored in session (demo).</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Created</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Items</th>
                    <th class="text-right px-5 py-3 font-semibold">Total</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pos as $po)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-slate-700">
                            <div class="font-medium">{{ \Carbon\Carbon::parse($po['created_at'])->format('d M Y, H:i') }}</div>
                            <div class="text-xs text-slate-500">{{ $po['id'] }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <x-badge variant="default">{{ $po['status'] }}</x-badge>
                        </td>
                        <td class="px-5 py-3 text-right text-slate-700">{{ count($po['items']) }}</td>
                        <td class="px-5 py-3 text-right font-semibold">PKR {{ number_format($po['total']) }}</td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('po.show', $po['id']) }}" class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                                    View
                                </a>
                                <form method="POST" action="{{ route('po.delete', $po['id']) }}">
                                    @csrf
                                    <button class="px-3 py-2 text-sm rounded-xl border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100">
                                        Discard
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-slate-500" colspan="5">
                            No purchase orders yet. Click “Create PO”.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
