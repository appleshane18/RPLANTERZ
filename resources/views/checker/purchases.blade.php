@extends('layouts.checker')

@section('title', 'Supplier Purchases')
@section('heading', 'Supplier Purchases')
@section('subheading', 'Record restocks, create FIFO batches, and post inventory journals.')

@section('content')
<main class="page-shell mx-auto max-w-[1200px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#purchasePrintArea', 'label' => 'Print Form'])
    </div>
    <section class="soft-card overflow-hidden">
        <div id="purchasePrintArea" data-export-name="Purchase-Form">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="section-kicker">New Stock Receipt</p>
                <h2 class="mt-1 text-xl font-extrabold text-slate-900">Add Purchase</h2>
                <p class="mt-1 text-sm text-slate-500">Saving creates a FIFO batch and posts Dr Inventory / Cr Cash or Accounts Payable.</p>
            </div>
            <span class="chip chip-green">
                <i data-lucide="truck" class="h-4 w-4"></i>
                {{ $branch?->branch_name ?? 'Branch' }} receiving
            </span>
        </div>

        <form method="POST" action="{{ route('checker.purchases.store') }}" class="space-y-5 p-5 sm:p-6" id="purchaseForm">
            @csrf
            <div class="grid gap-4 lg:grid-cols-6">
                <label class="block lg:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Supplier name</span>
                    <input name="supplier_name" required value="{{ old('supplier_name') }}"
                        class="field @error('supplier_name') border-red-400 @enderror" />
                    @error('supplier_name') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Batch name <span class="font-normal text-slate-400">(optional)</span></span>
                    <input name="batch_name" value="{{ old('batch_name') }}" placeholder="Auto: PO-YYYYMMDD-HHMMSS"
                        class="field @error('batch_name') border-red-400 @enderror" />
                    @error('batch_name') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Payment</span>
                    <select name="payment_method" required class="field @error('payment_method') border-red-400 @enderror">
                        <option value="cash" @selected(old('payment_method', 'cash') === 'cash')>Cash (credit Cash)</option>
                        <option value="credit" @selected(old('payment_method') === 'credit')>On account (credit AP)</option>
                    </select>
                    @error('payment_method') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block lg:col-span-3">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Product</span>
                    <select id="purchaseProduct" name="product_id" required
                        class="field @error('product_id') border-red-400 @enderror">
                        <option value="">Select product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product['product_id'] }}"
                                data-product='@json($product)'
                                @selected(old('product_id') == $product['product_id'])>
                                {{ $product['name'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Quantity</span>
                    <input id="purchaseQty" type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required
                        class="field @error('quantity') border-red-400 @enderror" />
                    @error('quantity') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Dealer's price per unit</span>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-500">₱</span>
                        <input id="purchaseCost" type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost') }}" required
                            class="field pl-9 font-bold @error('unit_cost') border-red-400 @enderror" />
                    </div>
                    @error('unit_cost') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Date received</span>
                    <input type="date" name="date_received" value="{{ old('date_received', now()->toDateString()) }}" required
                        class="field @error('date_received') border-red-400 @enderror" />
                    @error('date_received') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block lg:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Expiry date <span class="font-normal text-slate-400">(optional)</span></span>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                        class="field @error('expiry_date') border-red-400 @enderror" />
                    @error('expiry_date') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </label>
            </div>

            <div id="productSummary" class="hidden rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-white text-agri-700 shadow-sm">
                            <i data-lucide="package" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <strong id="summaryName" class="block text-sm text-slate-900"></strong>
                            <small id="summaryDesc" class="text-xs text-slate-500"></small>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-4 text-right">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Current Dealer</p>
                            <strong id="summaryCost" class="mt-1 block text-sm text-slate-800"></strong>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Current Selling</p>
                            <strong id="summarySell" class="mt-1 block text-sm text-slate-800"></strong>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Purchase Total</p>
                            <strong id="summaryTotal" class="mt-1 block text-sm text-agri-700"></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div id="priceChangeBox" class="hidden rounded-2xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-sm font-extrabold text-amber-900">Dealer's price changed. Update the selling price?</p>
                <div class="mt-4 space-y-3">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-amber-200 bg-white p-3">
                        <input type="radio" name="price_update_mode" value="markup" class="mt-1 accent-agri-500" @checked(old('price_update_mode', 'markup') === 'markup') />
                        <span>
                            <strong class="block text-sm text-slate-800">Apply markup %</strong>
                            <small id="markupOptionText" class="text-xs text-slate-500"></small>
                        </span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-amber-200 bg-white p-3">
                        <input type="radio" name="price_update_mode" value="manual" class="mt-1 accent-agri-500" @checked(old('price_update_mode') === 'manual') />
                        <span class="flex-1">
                            <strong class="block text-sm text-slate-800">Enter new selling price</strong>
                            <input type="number" step="0.01" min="0" name="new_selling_price" id="manualSell"
                                value="{{ old('new_selling_price') }}"
                                class="mt-2 h-10 w-full rounded-lg border border-slate-300 px-3 text-sm" />
                        </span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-amber-200 bg-white p-3">
                        <input type="radio" name="price_update_mode" value="keep" class="mt-1 accent-agri-500" @checked(old('price_update_mode') === 'keep') />
                        <span>
                            <strong class="block text-sm text-slate-800">Keep current</strong>
                            <small id="keepOptionText" class="text-xs text-slate-500"></small>
                        </span>
                    </label>
                </div>
                <p id="resultingSell" class="mt-3 text-sm font-semibold text-amber-900"></p>
            </div>

            <div class="no-print flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="flex items-center gap-2 text-xs text-slate-500">
                    <i data-lucide="info" class="h-4 w-4 text-agri-600"></i>
                    Cash pays from Cash (1010). On account credits Accounts Payable (2020).
                </p>
                <button type="submit"
                    class="btn btn-primary">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Save Purchase & Create Batch
                </button>
            </div>
        </form>
        </div>
    </section>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Checker-Purchases">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Batch History</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Recent purchases</h2>
        </div>
        <div class="table-scroll-hint overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Batch</th>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Supplier</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-right">Received</th>
                        <th class="px-5 py-4 text-right">Remaining</th>
                        <th class="px-5 py-4 text-right">Unit Cost</th>
                        <th class="px-5 py-4 text-right">Total</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($batches as $batch)
                        @php
                            $pay = strtolower((string) ($batch->payment_method ?? 'cash'));
                            $total = (float) $batch->unit_cost * (int) $batch->quantity_received;
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $batch->batch_name }}</td>
                            <td class="px-5 py-4">{{ $batch->product?->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $batch->supplier_name }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'chip',
                                    'chip-green' => $pay === 'cash',
                                    'chip-amber' => $pay === 'credit',
                                ])>{{ $pay === 'credit' ? 'On account' : 'Cash' }}</span>
                            </td>
                            <td class="px-5 py-4 text-right">{{ $batch->quantity_received }}</td>
                            <td class="px-5 py-4 text-right font-extrabold">{{ $batch->quantity_remaining }}</td>
                            <td class="px-5 py-4 text-right">₱{{ number_format((float) $batch->unit_cost, 2) }}</td>
                            <td class="px-5 py-4 text-right font-semibold">₱{{ number_format($total, 2) }}</td>
                            <td class="px-5 py-4 text-slate-500">{{ optional($batch->date_received)->format('M d, Y') }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('documents.purchases', $batch) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="px-5 py-14 text-center text-slate-500">No purchases yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $batches->links() }}</div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const peso = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', minimumFractionDigits: 2 });
    const productSelect = document.getElementById('purchaseProduct');
    const qty = document.getElementById('purchaseQty');
    const cost = document.getElementById('purchaseCost');
    const summary = document.getElementById('productSummary');
    const priceBox = document.getElementById('priceChangeBox');
    let selected = null;
    let lastProductId = null;

    function currentProduct() {
        const option = productSelect.options[productSelect.selectedIndex];
        if (!option || !option.dataset.product) return null;
        return JSON.parse(option.dataset.product);
    }

    function resultingSell() {
        if (!selected) return 0;
        const mode = document.querySelector('input[name="price_update_mode"]:checked')?.value || 'keep';
        const unitCost = Number(cost.value) || 0;
        if (mode === 'markup') return unitCost * (1 + (Number(selected.markup_percentage) || 0) / 100);
        if (mode === 'manual') return Number(document.getElementById('manualSell').value) || 0;
        return Number(selected.selling_price) || 0;
    }

    function refresh() {
        selected = currentProduct();
        if (!selected) {
            summary.classList.add('hidden');
            priceBox.classList.add('hidden');
            lastProductId = null;
            return;
        }

        // Always reset dealer cost when the selected product changes.
        if (lastProductId !== selected.product_id) {
            cost.value = selected.cost_price;
            lastProductId = selected.product_id;
        }

        summary.classList.remove('hidden');
        document.getElementById('summaryName').textContent = selected.name;
        document.getElementById('summaryDesc').textContent =
            (selected.description || selected.unit) + ' · Stock: ' + (selected.stock || 0);
        document.getElementById('summaryCost').textContent = peso.format(selected.cost_price);
        document.getElementById('summarySell').textContent = peso.format(selected.selling_price);
        document.getElementById('summaryTotal').textContent = peso.format((Number(qty.value) || 0) * (Number(cost.value) || 0));

        const changed = Math.abs((Number(cost.value) || 0) - Number(selected.cost_price)) > 0.0001;
        priceBox.classList.toggle('hidden', !changed);
        if (changed) {
            const markupSell = (Number(cost.value) || 0) * (1 + (Number(selected.markup_percentage) || 0) / 100);
            document.getElementById('markupOptionText').textContent =
                'Keep ' + (selected.markup_percentage || 0) + '% markup · ' + peso.format(markupSell);
            document.getElementById('keepOptionText').textContent =
                'Continue selling at ' + peso.format(selected.selling_price);
            document.getElementById('resultingSell').textContent =
                'Resulting selling price: ' + peso.format(resultingSell());
        }
        if (window.lucide) lucide.createIcons();
    }

    productSelect.addEventListener('change', refresh);
    qty.addEventListener('input', refresh);
    cost.addEventListener('input', refresh);
    document.querySelectorAll('input[name="price_update_mode"]').forEach(function (el) {
        el.addEventListener('change', refresh);
    });
    document.getElementById('manualSell').addEventListener('input', refresh);
    refresh();
})();
</script>
@endpush
