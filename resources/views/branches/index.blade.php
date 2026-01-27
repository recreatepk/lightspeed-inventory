@extends('layouts.admin')

@section('title', 'Branches')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Branches</h1>
        <p class="text-sm text-slate-500">Branch list (dummy data) for workflow validation.</p>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <div class="text-sm font-semibold">All Branches</div>
        <div class="text-xs text-slate-500">Later: comes from Lightspeed outlets.</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Branch</th>
                    <th class="text-left px-5 py-3 font-semibold">City</th>
                    <th class="text-left px-5 py-3 font-semibold">Manager</th>
                    <th class="text-right px-5 py-3 font-semibold">Products</th>
                    <th class="text-right px-5 py-3 font-semibold">Low</th>
                    <th class="text-right px-5 py-3 font-semibold">Out</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($branches as $b)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="font-medium">{{ $b['name'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $b['status'] }}</div>
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ $b['city'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $b['manager'] }}</td>
                        <td class="px-5 py-3 text-right text-slate-700">{{ $b['products'] }}</td>
                        <td class="px-5 py-3 text-right text-amber-700 font-semibold">{{ $b['low_stock'] }}</td>
                        <td class="px-5 py-3 text-right text-rose-700 font-semibold">{{ $b['out_of_stock'] }}</td>
                        <td class="px-5 py-3 text-right">
                            <a
                                href="{{ route('branches.show', $b['id']) }}"
                                class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50"
                            >
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@section('scripts')