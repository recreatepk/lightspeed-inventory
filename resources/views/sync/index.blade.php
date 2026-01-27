@extends('layouts.admin')

@section('title', 'Sync Status')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Sync Status</h1>
        <p class="text-sm text-slate-500">UI-only page (Lightspeed OAuth + jobs will connect later).</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="text-xs font-semibold text-slate-500">OAuth Connection</div>
        <div class="mt-2 text-sm font-semibold">
            @if($status['oauth_connected'])
                <x-badge variant="ok">Connected</x-badge>
            @else
                <x-badge variant="out">Not connected</x-badge>
            @endif
        </div>
        <div class="mt-2 text-xs text-slate-500">
            Later: store tokens securely, refresh automatically.
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="text-xs font-semibold text-slate-500">Last Full Sync</div>
        <div class="mt-2 text-2xl font-semibold tracking-tight">{{ $status['last_full_sync'] }}</div>
        <div class="mt-1 text-xs text-slate-500">Products + Outlets + Inventory</div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="text-xs font-semibold text-slate-500">Queue</div>
        <div class="mt-2 text-2xl font-semibold tracking-tight">{{ $status['job_queue'] }}</div>
        <div class="mt-1 text-xs text-slate-500">Later: Horizon / queue worker</div>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <div class="text-sm font-semibold">Recent Sync Runs (Placeholder)</div>
        <div class="text-xs text-slate-500">Later: store run logs and show results/errors.</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Time</th>
                    <th class="text-left px-5 py-3 font-semibold">Type</th>
                    <th class="text-left px-5 py-3 font-semibold">Result</th>
                    <th class="text-left px-5 py-3 font-semibold">Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recentRuns as $r)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-slate-700">{{ $r['time'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $r['type'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $r['result'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $r['notes'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
