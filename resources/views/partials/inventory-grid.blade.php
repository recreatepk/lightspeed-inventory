<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold">{{ $title ?? 'Inventory Grid (Stock In Hand)' }}</div>
            <div class="text-xs text-slate-500">
                {{ $subtitle ?? 'Excel-style view: products as rows, branches as columns.' }}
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
