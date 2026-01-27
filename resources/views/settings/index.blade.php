@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Settings</h1>
        <p class="text-sm text-slate-500">UI-only stubs for demo. Will be stored in DB later.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Company Profile -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="text-sm font-semibold">Company Profile</div>
        <div class="text-xs text-slate-500 mb-4">Basic info for invoices/reports (placeholder).</div>

        <form method="POST" action="{{ route('settings.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Company Name</label>
                <input name="company_name" value="{{ old('company_name', $settings['company_name']) }}"
                       class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Phone</label>
                    <input name="company_phone" value="{{ old('company_phone', $settings['company_phone']) }}"
                           class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                    <input name="company_email" value="{{ old('company_email', $settings['company_email']) }}"
                           class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Default Low Stock Threshold</label>
                <input type="number" name="default_low_stock_threshold"
                       value="{{ old('default_low_stock_threshold', $settings['default_low_stock_threshold']) }}"
                       class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" />
                <div class="text-xs text-slate-500 mt-1">
                    Used when SKU-specific reorder point is not set (placeholder rule).
                </div>
            </div>

            <div class="flex justify-end">
                <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                    Save (Dummy)
                </button>
            </div>
        </form>
    </div>

    <!-- Roles policy -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
        <div class="text-sm font-semibold">Roles Policy (Preview)</div>
        <div class="text-xs text-slate-500 mb-4">Later enforced via middleware/policies.</div>

        <div class="space-y-3">
            @foreach($settings['role_policy'] as $role => $desc)
                <div>
                    <div class="text-sm font-semibold">{{ str_replace('_', ' ', $role) }}</div>
                    <div class="text-xs text-slate-500">{{ $desc }}</div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 text-xs text-slate-500">
            Next: add Auth + role-based navigation.
        </div>
    </div>
</div>
@endsection
