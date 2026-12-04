@extends('layouts.checker')

@section('title', 'Stock Adjustments')
@section('heading', 'Stock Adjustments')
@section('subheading', 'Record inventory losses and maintain accurate stock.')

@section('content')
<main class="page-shell mx-auto grid max-w-[1300px] gap-5 p-4 sm:p-6 lg:grid-cols-[minmax(0,1.2fr)_340px] lg:p-8">
    <div class="no-print lg:col-span-2 flex justify-end">
        @include('partials.export-menu', ['target' => '#adjustmentPrintArea', 'label' => 'Print Form'])
    </div>
    <section class="soft-card overflow-hidden" id="adjustmentPrintArea" data-export-name="Stock-Adjustment-Form">
        <div class="border-b border-slate-100 px-5 py-5">
            <p class="section-kicker">Loss Entry</p>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Deduct damaged or lost stock</h2>
        </div>

        <form method="POST" action="{{ route('checker.adjustments.store') }}" class="space-y-5 p-5 sm:p-6" id="adjustmentForm">
            @csrf
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Product</span>
                <select id="adjustProduct" name="product_id" required
                    class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500">
                    <option value="">Select product</option>
                    @foreach ($products as $product)
                        <option value="{{ $product['product_id'] }}" data-product='@json($product)'>
                            {{ $product['name'] }}
                        </option>
                    @endforeach
                </select>
            </label>

            <div class="grid gap-4 sm:grid-cols-[1fr_160px]">
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Quantity to deduct</span>
                    <input id="adjustQty" type="number" min="1" name="quantity" value="1" required
                        class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    <small class="mt-1 block text-[11px] text-slate-400">Cannot exceed current stock.</small>
                </label>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Units available</p>
                    <strong id="availableStock" class="mt-1 block text-2xl text-slate-900">0</strong>
                </div>
            </div>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Reason</span>
                <select id="adjustReason" name="reason" required class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm">
                    <option value="damaged">Damaged</option>
                    <option value="expired">Expired</option>
                    <option value="spilled">Spilled</option>
                </select>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Note</span>
                <textarea name="note" rows="3" placeholder="Add details about what happened..."
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50"></textarea>
            </label>

            <input type="hidden" name="adjustment_date" value="{{ now()->toDateString() }}" />

            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-900">
                <strong class="block">FIFO deduction and accounting impact</strong>
                <p class="mt-1 text-xs leading-5 text-amber-800/90">
                    Deducted from the oldest batch first. The value of the loss will be recorded against inventory cost.
                </p>
            </div>

            <div class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Oldest Active Batch</p>
                    <strong id="batchName" class="mt-1 block text-sm text-slate-800">—</strong>
                    <small id="batchDate" class="text-xs text-slate-400"></small>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Dealer's Price</p>
                    <strong id="fifoCost" class="mt-1 block text-sm text-slate-800">₱0.00</strong>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Estimated Value Lost</p>
                    <strong id="lossValue" class="mt-1 block text-sm text-red-600">₱0.00</strong>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="reset" class="btn btn-ghost">Clear</button>
                <button type="submit" class="btn btn-rose">
                    <i data-lucide="triangle-alert" class="h-4 w-4"></i>
                    Record Adjustment
                </button>
            </div>
        </form>
    </section>

    <aside class="space-y-5">
        <section class="soft-card p-5">
            <p class="section-kicker">Live Preview</p>
            <div class="mt-4 flex items-center gap-3">
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-agri-50 text-agri-700">
                    <i data-lucide="package" class="h-6 w-6"></i>
                </span>
                <div>
                    <strong id="previewName" class="block text-sm text-slate-900">Select a product</strong>
                    <small id="previewDesc" class="text-xs text-slate-500">Adjustment summary</small>
                </div>
            </div>
            <div class="mt-5">
                <div class="mb-2 flex items-center justify-between text-xs font-bold text-slate-500">
                    <span>Current stock</span>
                    <span id="previewCurrent">0</span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                    <div id="previewBar" class="h-full rounded-full bg-agri-500 transition-all" style="width: 0%"></div>
                </div>
                <p class="mt-4 text-sm text-slate-600">After adjustment: <strong id="previewAfter" class="text-slate-900">0 units</strong></p>
            </div>
            <div class="mt-5 space-y-2 rounded-xl bg-slate-50 px-4 py-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Quantity deducted</span><strong id="previewQty" class="text-red-600">-0</strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Reason</span><strong id="previewReason">Damaged</strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Value lost</span><strong id="previewLoss">₱0.00</strong></div>
            </div>
        </section>

        <div class="no-print flex justify-end px-5 pt-4">
            @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
        </div>
        <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Checker-Adjustments">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="text-sm font-extrabold text-slate-900">Recent adjustments</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($adjustments->take(5) as $adjustment)
                    <div class="px-5 py-4">
                        <strong class="block text-sm text-slate-800">{{ $adjustment->product?->name }}</strong>
                        <p class="mt-1 text-xs text-slate-500">
                            -{{ $adjustment->quantity }} · {{ ucfirst($adjustment->reason) }} · ₱{{ number_format((float) $adjustment->loss_value, 2) }}
                        </p>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-xs text-slate-500">No adjustments yet.</div>
                @endforelse
            </div>
        </section>
    </aside>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const peso = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', minimumFractionDigits: 2 });
    const productSelect = document.getElementById('adjustProduct');
    const qty = document.getElementById('adjustQty');
    const reason = document.getElementById('adjustReason');
    let selected = null;

    function refresh() {
        const option = productSelect.options[productSelect.selectedIndex];
        selected = option?.dataset?.product ? JSON.parse(option.dataset.product) : null;
        const quantity = Number(qty.value) || 0;
        const stock = selected ? Number(selected.stock) : 0;
        const cost = selected ? Number(selected.fifo_cost) : 0;
        const loss = quantity * cost;
        const after = Math.max(stock - quantity, 0);

        document.getElementById('availableStock').textContent = stock;
        document.getElementById('batchName').textContent = selected?.batch_name || '—';
        document.getElementById('batchDate').textContent = selected?.batch_date || '';
        document.getElementById('fifoCost').textContent = peso.format(cost);
        document.getElementById('lossValue').textContent = peso.format(loss);

        document.getElementById('previewName').textContent = selected?.name || 'Select a product';
        document.getElementById('previewDesc').textContent = selected?.description || 'Adjustment summary';
        document.getElementById('previewCurrent').textContent = stock;
        document.getElementById('previewAfter').textContent = after + ' units';
        document.getElementById('previewQty').textContent = '-' + quantity;
        document.getElementById('previewReason').textContent = reason.options[reason.selectedIndex].text;
        document.getElementById('previewLoss').textContent = peso.format(loss);
        document.getElementById('previewBar').style.width = stock > 0 ? Math.min((after / stock) * 100, 100) + '%' : '0%';

        qty.max = stock || '';
    }

    productSelect.addEventListener('change', refresh);
    qty.addEventListener('input', refresh);
    reason.addEventListener('change', refresh);
    refresh();
})();
</script>
@endpush
