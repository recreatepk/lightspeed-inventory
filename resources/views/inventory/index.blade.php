@extends('layouts.admin')

@section('title', 'Inventory')

@section('content')
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold">Inventory</h1>
        <p class="text-sm text-slate-500">UI-first listing with filters and dummy stock updates.</p>
    </div>

    <div class="flex items-center gap-2">
        <x-badge variant="default">Total: {{ $stats['total'] }}</x-badge>
        <x-badge variant="low">Low: {{ $stats['low'] }}</x-badge>
        <x-badge variant="out">Out: {{ $stats['out'] }}</x-badge>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('inventory.index') }}" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-6">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Search</label>
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] }}"
                placeholder="Search by SKU, product name, category…"
                class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"
            />
        </div>

        <div class="md:col-span-3">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Branch</label>
            <select name="branch" class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900">
                <option value="">All branches</option>
                @foreach($branches as $b)
                    <option value="{{ $b['id'] }}" @selected($filters['branch'] === $b['id'])>{{ $b['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-3">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900">
                <option value="">All</option>
                <option value="ok"  @selected($filters['status'] === 'ok')>OK</option>
                <option value="low" @selected($filters['status'] === 'low')>Low</option>
                <option value="out" @selected($filters['status'] === 'out')>Out of stock</option>
            </select>
        </div>

        <div class="md:col-span-12 flex items-center justify-between">
            <div class="text-xs text-slate-500">
                Showing {{ $items->count() }} items
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('inventory.index') }}" class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50">
                    Reset
                </a>
                <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                    Apply
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Inventory Grid (Excel-like) -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold">Inventory Grid (Stock In Hand)</div>
            <div class="text-xs text-slate-500">
                Excel-style view: products as rows, branches as columns.
            </div>
        </div>

        <div class="text-xs text-slate-500">
            Showing {{ count($gridProducts) }} products • {{ count($gridBranches) }} branches
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-max w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold sticky left-0 bg-slate-50 z-10 w-[260px]">Product</th>
                    <th class="text-left px-5 py-3 font-semibold sticky left-[260px] bg-slate-50 z-10 w-[160px]">SKU</th>

                    @foreach($gridBranches as $b)
                        <th class="text-right px-5 py-3 font-semibold whitespace-nowrap">
                            {{ $b['name'] }}
                        </th>
                    @endforeach

                    <th class="text-right px-5 py-3 font-semibold">Total</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($gridProducts as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 sticky left-0 bg-white z-10">
                            <div class="font-medium">{{ $p['name'] }}</div>
                            <div class="text-xs text-slate-500">{{ $p['category'] }} • reorder {{ $p['reorder'] }}</div>
                        </td>

                        <td class="px-5 py-3 text-slate-700 sticky left-[260px] bg-white z-10">
                            {{ $p['sku'] }}
                        </td>

                        @foreach($gridBranches as $b)
                            @php
                                $bid = (string)$b['id'];
                                $stock = (int)($p['stock_by_branch'][$bid] ?? 0);
                                $isOut = $stock <= 0;
                                $isLow = $stock > 0 && $stock <= (int)$p['reorder'];

                                $cellClass = $isOut
                                    ? 'text-rose-700 bg-rose-50'
                                    : ($isLow ? 'text-amber-800 bg-amber-50' : 'text-slate-900');
                            @endphp

                            <td class="px-5 py-3 text-right font-semibold {{ $cellClass }}">
                                {{ $stock }}
                            </td>
                        @endforeach

                        <td class="px-5 py-3 text-right font-semibold text-slate-900">
                            {{ $p['total'] }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + count($gridBranches) }}" class="px-5 py-8 text-center text-slate-500">
                            No products to display.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            <tfoot class="bg-slate-50 border-t border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold sticky left-0 bg-slate-50 z-10" colspan="2">
                        Total stock per branch
                    </th>

                    @foreach($gridBranches as $b)
                        @php $bid = (string)$b['id']; @endphp
                        <th class="text-right px-5 py-3 font-semibold">
                            {{ $branchTotals[$bid] ?? 0 }}
                        </th>
                    @endforeach

                    <th class="text-right px-5 py-3 font-semibold">
                        {{ $grandTotal ?? 0 }}
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Table -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold">Inventory Listing</div>
            <div class="text-xs text-slate-500">Dummy rows; later will come from DB + Lightspeed sync.</div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Product</th>
                    <th class="text-left px-5 py-3 font-semibold">SKU</th>
                    <th class="text-left px-5 py-3 font-semibold">Category</th>
                    <th class="text-left px-5 py-3 font-semibold">Branch</th>
                    <th class="text-right px-5 py-3 font-semibold">Stock</th>
                    <th class="text-right px-5 py-3 font-semibold">Reorder</th>
                    <th class="text-right px-5 py-3 font-semibold">Price</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($items as $row)
                    @php
                        $isOut = $row['stock'] <= 0;
                        $isLow = $row['stock'] > 0 && $row['stock'] <= $row['reorder'];
                        $variant = $isOut ? 'out' : ($isLow ? 'low' : 'ok');
                        $label = $isOut ? 'OUT' : ($isLow ? 'LOW' : 'OK');
                    @endphp

                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="font-medium">{{ $row['name'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                <x-badge :variant="$variant">{{ $label }}</x-badge>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['sku'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['category'] }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $row['branch'] }}</td>
                        <td class="px-5 py-3 text-right font-semibold {{ $variant === 'out' ? 'text-rose-700' : ($variant === 'low' ? 'text-amber-700' : 'text-slate-900') }}">
                            {{ $row['stock'] }}
                        </td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $row['reorder'] }}</td>
                        <td class="px-5 py-3 text-right text-slate-700">PKR {{ number_format($row['price']) }}</td>
                        <td class="px-5 py-3">
                            <!-- <div class="flex justify-end">
                                <button
                                    type="button"
                                    class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50"
                                    data-open-stock-modal="1"
                                    data-item-id="{{ $row['id'] }}"
                                    data-branch-id="{{ $row['branch_id'] }}"
                                    data-product="{{ $row['name'] }}"
                                    data-sku="{{ $row['sku'] }}"
                                    data-stock="{{ $row['stock'] }}"
                                    data-reorder="{{ $row['reorder'] }}"
                                >
                                    Update stock
                                </button>
                            </div> -->
                            <div class="flex justify-end gap-2">
                                <button
                                    type="button"
                                    class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50"
                                    data-open-stock-modal="1"
                                    data-item-id="{{ $row['id'] }}"
                                    data-branch-id="{{ $row['branch_id'] }}"
                                    data-product="{{ $row['name'] }}"
                                    data-sku="{{ $row['sku'] }}"
                                    data-stock="{{ $row['stock'] }}"
                                    data-reorder="{{ $row['reorder'] }}"
                                >
                                    Update
                                </button>

                                <button
                                    type="button"
                                    class="px-3 py-2 text-sm rounded-xl border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100"
                                    data-open-adjust-modal="1"
                                    data-item-id="{{ $row['id'] }}"
                                    data-branch-id="{{ $row['branch_id'] }}"
                                    data-product="{{ $row['name'] }}"
                                    data-sku="{{ $row['sku'] }}"
                                    data-stock="{{ $row['stock'] }}"
                                    data-reorder="{{ $row['reorder'] }}"
                                >
                                    Discard
                                </button>

                                <button
                                    type="button"
                                    class="px-3 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50"
                                    data-open-transfer-modal="1"
                                    data-sku="{{ $row['sku'] }}"
                                    data-product="{{ $row['name'] }}"
                                    data-from-branch-id="{{ $row['branch_id'] }}"
                                    data-from-branch-name="{{ $row['branch'] }}"
                                    data-stock="{{ $row['stock'] }}"
                                    >
                                    Transfer
                                    </button>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500" colspan="8">
                            No items match your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Stock Update Modal -->
<div id="stockModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40" data-close-stock-modal="1"></div>

    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex items-start justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold">Update Stock (Dummy)</div>
                    <div class="text-xs text-slate-500" id="modalSubtitle">—</div>
                </div>
                <button class="px-3 py-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm" data-close-stock-modal="1">
                    Close
                </button>
            </div>

            <form method="POST" action="{{ route('inventory.updateStock') }}" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="item_id" id="modalItemId">
                <input type="hidden" name="branch_id" id="modalBranchId">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Current Stock</label>
                        <input type="text" id="modalCurrentStock" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-700" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">New Stock</label>
                        <input
                            type="number"
                            name="stock"
                            id="modalNewStock"
                            min="0"
                            required
                            class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"
                        />
                        <div class="text-xs text-slate-500 mt-1" id="modalHint">—</div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Reason (optional)</label>
                    <input
                        type="text"
                        name="reason"
                        maxlength="200"
                        placeholder="e.g., physical count adjustment"
                        class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"
                    />
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="px-4 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50" data-close-stock-modal="1">
                        Cancel
                    </button>
                    <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-black hover:bg-slate-800">
                        Apply (Dummy)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Stock Adjust/Discard Modal -->
<div id="adjustModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40" data-close-adjust-modal="1"></div>

    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex items-start justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold">Discard / Adjust Stock (Dummy)</div>
                    <div class="text-xs text-slate-500" id="adjustSubtitle">—</div>
                </div>
                <button class="px-3 py-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm" data-close-adjust-modal="1">
                    Close
                </button>
            </div>

            <form method="POST" action="{{ route('inventory.adjustStock') }}" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="item_id" id="adjustItemId">
                <input type="hidden" name="branch_id" id="adjustBranchId">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Current Stock</label>
                        <input type="text" id="adjustCurrentStock" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-700" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Remove Qty</label>
                        <input
                            type="number"
                            name="qty"
                            id="adjustQty"
                            min="1"
                            required
                            class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"
                        />
                        <div class="text-xs text-slate-500 mt-1" id="adjustHint">—</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Adjustment Type</label>
                        <select name="type" class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" required>
                            <option value="discard">Discard</option>
                            <option value="damage">Damaged</option>
                            <option value="shrinkage">Shrinkage</option>
                            <option value="count_adjustment">Count Adjustment</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Reason</label>
                        <input
                            type="text"
                            name="reason"
                            maxlength="200"
                            required
                            placeholder="e.g., damaged in transit"
                            class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900"
                        />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="px-4 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50" data-close-adjust-modal="1">
                        Cancel
                    </button>
                    <button class="px-4 py-2 text-sm rounded-xl bg-rose-600 text-white hover:bg-rose-700">
                        Apply Discard (Dummy)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Transfer Stock Modal -->
<div id="transferModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40" data-close-transfer-modal="1"></div>

    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex items-start justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold">Transfer Stock (Dummy)</div>
                    <div class="text-xs text-slate-500" id="transferSubtitle">—</div>
                </div>
                <button class="px-3 py-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm" data-close-transfer-modal="1">
                    Close
                </button>
            </div>

            <form method="POST" action="{{ route('inventory.transfer') }}" class="p-5 space-y-4">
                @csrf

                <input type="hidden" name="sku" id="transferSku">
                <input type="hidden" name="from_branch_id" id="transferFromBranchId">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">From Branch</label>
                        <input type="text" id="transferFromBranchName" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-700" />
                        <div class="text-xs text-slate-500 mt-1" id="transferAvailable">—</div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">To Branch</label>
                        <select name="to_branch_id" id="transferToBranchId" required class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900">
                            <option value="">Select branch</option>
                            @foreach($branches as $b)
                                <option value="{{ $b['id'] }}">{{ $b['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Transfer Qty</label>
                        <input type="number" name="qty" id="transferQty" min="1" required
                               class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" />
                        <div class="text-xs text-slate-500 mt-1" id="transferHint">—</div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Reason (optional)</label>
                        <input type="text" name="reason" maxlength="200" placeholder="e.g., rebalance stock"
                               class="w-full rounded-xl border-slate-300 focus:border-slate-900 focus:ring-slate-900" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="px-4 py-2 text-sm rounded-xl border border-slate-300 bg-white hover:bg-slate-50" data-close-transfer-modal="1">
                        Cancel
                    </button>
                    <button class="px-4 py-2 text-sm rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                        Apply Transfer (Dummy)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Stock modal elements
    const modal = document.getElementById('stockModal');
    const subtitle = document.getElementById('modalSubtitle');
    const itemId = document.getElementById('modalItemId');
    const branchId = document.getElementById('modalBranchId');
    const currentStock = document.getElementById('modalCurrentStock');
    const newStock = document.getElementById('modalNewStock');
    const hint = document.getElementById('modalHint');

    // Adjust modal elements
    const adjustModal = document.getElementById('adjustModal');
    const adjustSubtitle = document.getElementById('adjustSubtitle');
    const adjustItemId = document.getElementById('adjustItemId');
    const adjustBranchId = document.getElementById('adjustBranchId');
    const adjustCurrentStock = document.getElementById('adjustCurrentStock');
    const adjustQty = document.getElementById('adjustQty');
    const adjustHint = document.getElementById('adjustHint');

    // Transfer modal elements
    const transferModal = document.getElementById('transferModal');
    const transferSubtitle = document.getElementById('transferSubtitle');
    const transferSku = document.getElementById('transferSku');
    const transferFromBranchId = document.getElementById('transferFromBranchId');
    const transferFromBranchName = document.getElementById('transferFromBranchName');
    const transferAvailable = document.getElementById('transferAvailable');
    const transferQty = document.getElementById('transferQty');
    const transferHint = document.getElementById('transferHint');
    const transferToBranchId = document.getElementById('transferToBranchId');

    function closeModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function closeAdjustModal() {
        if (!adjustModal) return;
        adjustModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function closeTransferModal() {
        if (!transferModal) return;
        transferModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function closeAllModals() {
        closeModal();
        closeAdjustModal();
        closeTransferModal();
    }

    function openModalFromButton(btn) {
        if (!modal) return;
        closeAllModals();

        const product = btn.dataset.product;
        const sku = btn.dataset.sku;
        const stock = btn.dataset.stock;
        const reorder = btn.dataset.reorder;

        subtitle.textContent = `${product} • ${sku}`;
        itemId.value = btn.dataset.itemId;
        branchId.value = btn.dataset.branchId;
        currentStock.value = stock;
        newStock.value = stock;

        const s = parseInt(stock, 10);
        const r = parseInt(reorder, 10);
        if (s <= 0) hint.textContent = `Status: OUT (reorder point: ${r})`;
        else if (s <= r) hint.textContent = `Status: LOW (reorder point: ${r})`;
        else hint.textContent = `Status: OK (reorder point: ${r})`;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setTimeout(() => newStock?.focus(), 50);
    }

    function openAdjustModalFromButton(btn) {
        if (!adjustModal) return;
        closeAllModals();

        const product = btn.dataset.product;
        const sku = btn.dataset.sku;
        const stock = parseInt(btn.dataset.stock, 10);

        adjustSubtitle.textContent = `${product} • ${sku}`;
        adjustItemId.value = btn.dataset.itemId;
        adjustBranchId.value = btn.dataset.branchId;
        adjustCurrentStock.value = stock;
        adjustQty.value = 1;

        adjustHint.textContent = stock <= 0
            ? 'Current stock is already 0. Discard will still log (dummy).'
            : 'This will reduce stock in hand (dummy).';

        adjustModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setTimeout(() => adjustQty?.focus(), 50);
    }

    function openTransferModalFromButton(btn) {
        if (!transferModal) return;
        closeAllModals();

        const product = btn.dataset.product;
        const sku = btn.dataset.sku;
        const fromBranchId = btn.dataset.fromBranchId;
        const fromBranchName = btn.dataset.fromBranchName;
        const stock = parseInt(btn.dataset.stock, 10);

        transferSubtitle.textContent = `${product} • ${sku}`;
        transferSku.value = sku;
        transferFromBranchId.value = fromBranchId;
        transferFromBranchName.value = fromBranchName;

        // Reset "to" selection
        if (transferToBranchId) {
            transferToBranchId.value = '';
            // Disable selecting the same branch as "to"
            [...transferToBranchId.options].forEach(opt => {
                opt.disabled = opt.value && opt.value === fromBranchId;
            });
        }

        transferAvailable.textContent = `Available in from-branch: ${stock}`;

        // Limit qty to available stock (UX only; backend should validate later)
        transferQty.value = 1;
        transferQty.max = Math.max(0, stock);

        transferHint.textContent = stock <= 0
            ? 'No stock available to transfer.'
            : `Max transferable: ${stock}`;

        transferModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setTimeout(() => transferQty?.focus(), 50);
    }

    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-open-stock-modal]');
        if (openBtn) return openModalFromButton(openBtn);

        const adjustBtn = e.target.closest('[data-open-adjust-modal]');
        if (adjustBtn) return openAdjustModalFromButton(adjustBtn);

        const transferBtn = e.target.closest('[data-open-transfer-modal]');
        if (transferBtn) return openTransferModalFromButton(transferBtn);

        if (e.target.closest('[data-close-stock-modal]')) closeModal();
        if (e.target.closest('[data-close-adjust-modal]')) closeAdjustModal();
        if (e.target.closest('[data-close-transfer-modal]')) closeTransferModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllModals();
    });
</script>
   
@endsection
