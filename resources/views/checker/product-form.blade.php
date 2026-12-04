@extends('layouts.checker')

@php
    $isEdit = $mode === 'edit';
    $title = $isEdit ? 'Edit Product' : 'Add Product';
    $cost = old('cost_price', $product?->cost_price ?? 0);
    $markup = old('markup_percentage', $product?->markup_percentage ?? 20);
    $selling = old('selling_price', $product?->selling_price ?? 0);
    $method = old('pricing_method', 'markup');
@endphp

@section('title', $title)
@section('breadcrumb', 'Products > '.$title)
@section('heading', $title)
@section('subheading', 'Update product information for your assigned branch.')

@section('content')
<main class="page-shell mx-auto max-w-[980px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>

    <form method="POST"
        action="{{ $isEdit ? route('checker.products.update', $product) : route('checker.products.store') }}"
        class="soft-card overflow-hidden" id="productForm">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div id="exportableDocument" data-export-name="Product-Form-{{ $isEdit ? ('PRD-'.str_pad($product->product_id, 5, '0', STR_PAD_LEFT)) : 'New' }}">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="section-kicker">Product Record</p>
                <h2 class="mt-1 text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Update product information' : 'Create a new product' }}</h2>
            </div>
            @if ($isEdit)
                <span class="rounded-full bg-slate-100 px-4 py-2 text-xs font-bold text-slate-600">
                    Product ID: PRD-{{ str_pad($product->product_id, 5, '0', STR_PAD_LEFT) }}
                </span>
            @endif
        </div>

        <div class="space-y-6 p-5 sm:p-6">
            <section class="rounded-2xl border border-slate-200 bg-[#fbfcfb] p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-agri-500 text-xs font-extrabold text-white">1</span>
                    <h3 class="text-base font-extrabold text-slate-900">Basic Information</h3>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block sm:col-span-2">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Product Name</span>
                        <input name="name" value="{{ old('name', $product?->name) }}" required
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Category</span>
                        <select name="category" required class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(old('category', $product?->category) === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Branch</span>
                        <input value="{{ $branch?->branch_name }}" readonly
                            class="h-12 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 text-sm text-slate-500" />
                        <small class="mt-1 block text-[11px] text-slate-400">Locked to your assigned Checker branch.</small>
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Product description / package size</span>
                        <input name="description" value="{{ old('description', $product?->description) }}"
                            placeholder="e.g. 50 kg bag"
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Unit of measure</span>
                        <input name="unit_of_measure" value="{{ old('unit_of_measure', $product?->unit_of_measure ?? 'bag') }}" required
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-[#fbfcfb] p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-agri-500 text-xs font-extrabold text-white">2</span>
                    <h3 class="text-base font-extrabold text-slate-900">Pricing</h3>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Dealer's Price</span>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-500">₱</span>
                            <input id="costPrice" type="number" step="0.01" min="0" name="cost_price" value="{{ $cost }}" required
                                class="h-12 w-full rounded-lg border border-slate-300 pl-9 pr-4 text-sm font-bold outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                        </div>
                    </label>
                    <div>
                        <span class="mb-2 block text-sm font-bold text-slate-700">Pricing Method</span>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="pricing-method flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold">
                                <input type="radio" name="pricing_method" value="markup" class="accent-agri-500" @checked($method === 'markup') />
                                Markup %
                            </label>
                            <label class="pricing-method flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 px-3 py-3 text-sm font-bold">
                                <input type="radio" name="pricing_method" value="direct" class="accent-agri-500" @checked($method === 'direct') />
                                Direct selling price
                            </label>
                        </div>
                    </div>
                    <label id="markupField" class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Markup %</span>
                        <input id="markupPercent" type="number" step="0.01" min="0" name="markup_percentage" value="{{ $markup }}"
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>
                    <label id="directField" class="block hidden">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Selling price</span>
                        <input id="sellingPriceInput" type="number" step="0.01" min="0" name="selling_price" value="{{ $selling }}"
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>
                    <div class="sm:col-span-2 rounded-xl border border-agri-100 bg-agri-50 px-4 py-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-agri-700">Computed Selling Price</p>
                        <strong id="computedSelling" class="mt-2 block text-2xl font-extrabold text-agri-800">₱0.00</strong>
                        <small id="pricingHint" class="mt-1 block text-xs text-agri-700/80">Dealer's price + markup</small>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-[#fbfcfb] p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-agri-500 text-xs font-extrabold text-white">3</span>
                    <h3 class="text-base font-extrabold text-slate-900">Barcode</h3>
                </div>
                <div class="grid gap-4">
                    <button id="openProductScanner" type="button"
                        class="flex min-h-[120px] flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-agri-200 bg-white px-4 text-center transition hover:border-agri-400 hover:bg-agri-50">
                        <span class="grid h-12 w-12 place-items-center rounded-full bg-agri-50 text-agri-700">
                            <i data-lucide="camera" class="h-6 w-6"></i>
                        </span>
                        <strong class="text-sm text-slate-800">Scan existing manufacturer barcode</strong>
                        <span class="text-xs text-slate-500">Use this device's camera</span>
                    </button>
                    <div class="flex items-center gap-4">
                        <span class="h-px flex-1 bg-slate-200"></span>
                        <span class="text-xs font-bold uppercase text-slate-400">or</span>
                        <span class="h-px flex-1 bg-slate-200"></span>
                    </div>
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Barcode number</span>
                        <input id="barcodeInput" name="barcode" value="{{ old('barcode', $product?->barcode) }}"
                            placeholder="Leave blank to auto-generate on save"
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 font-mono text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                        <small class="mt-1 block text-[11px] text-slate-400">If no code is scanned, the system generates one automatically.</small>
                    </label>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-[#fbfcfb] p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-agri-500 text-xs font-extrabold text-white">4</span>
                    <h3 class="text-base font-extrabold text-slate-900">Stock</h3>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    @unless ($isEdit)
                        <label class="block">
                            <span class="mb-2 block text-sm font-bold text-slate-700">Initial quantity</span>
                            <input id="initialQty" type="number" min="0" name="initial_quantity" value="{{ old('initial_quantity', 0) }}"
                                class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                        </label>
                    @else
                        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                            <p class="text-xs font-bold uppercase text-slate-400">Current branch stock</p>
                            <strong class="mt-1 block text-2xl text-slate-900">{{ (int) ($inventory?->quantity ?? 0) }}</strong>
                        </div>
                    @endunless
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Reorder level</span>
                        <input type="number" min="0" name="reorder_level" value="{{ old('reorder_level', $inventory?->reorder_level ?? 10) }}"
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>
                    <div class="sm:col-span-2 rounded-xl border border-agri-100 bg-agri-50 px-4 py-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-agri-700">
                            {{ $isEdit ? 'Branch stock snapshot' : 'Initial stock batch preview' }}
                        </p>
                        <p id="stockPreview" class="mt-2 text-sm text-agri-800">—</p>
                    </div>
                </div>
            </section>
        </div>

        </div>

        <div class="no-print flex flex-col gap-3 border-t border-slate-100 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="flex items-center gap-2 text-xs text-slate-500">
                <i data-lucide="info" class="h-4 w-4 text-agri-600"></i>
                Product changes are recorded under {{ $currentUser->name }}'s account.
            </p>
            <div class="flex gap-3">
                <a href="{{ route('checker.products.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Save Product
                </button>
            </div>
        </div>
    </form>
</main>

<div id="productScannerModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
    <div class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Scan barcode</h3>
                <p class="mt-1 text-sm text-slate-500">Use webcam or phone camera.</p>
            </div>
            <button id="closeProductScanner" type="button" class="grid h-9 w-9 place-items-center rounded-full bg-slate-100">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
        <div id="productBarcodeReader" class="mt-4 min-h-[260px] overflow-hidden rounded-xl bg-slate-900"></div>
        <p id="productScannerStatus" class="mt-3 text-sm text-slate-500">Camera idle.</p>
    </div>
</div>
@endsection

@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@push('scripts')
<script>
(function () {
    const peso = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', minimumFractionDigits: 2 });
    const cost = document.getElementById('costPrice');
    const markup = document.getElementById('markupPercent');
    const sellingInput = document.getElementById('sellingPriceInput');
    const computed = document.getElementById('computedSelling');
    const hint = document.getElementById('pricingHint');
    const markupField = document.getElementById('markupField');
    const directField = document.getElementById('directField');
    const initialQty = document.getElementById('initialQty');
    const stockPreview = document.getElementById('stockPreview');
    const methods = document.querySelectorAll('input[name="pricing_method"]');

    function method() {
        return document.querySelector('input[name="pricing_method"]:checked')?.value || 'markup';
    }

    function refreshPricingUi() {
        const isMarkup = method() === 'markup';
        methods.forEach(function (input) {
            const card = input.closest('label');
            if (!card) return;
            if (input.checked) {
                card.classList.add('border-agri-500', 'bg-agri-50', 'text-agri-700');
                card.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');
            } else {
                card.classList.remove('border-agri-500', 'bg-agri-50', 'text-agri-700');
                card.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
            }
        });
        markupField.classList.toggle('hidden', !isMarkup);
        directField.classList.toggle('hidden', isMarkup);
        recalculate();
    }

    function recalculate() {
        const costValue = Number(cost.value) || 0;
        let selling = 0;
        if (method() === 'markup') {
            const markupValue = Number(markup.value) || 0;
            selling = costValue * (1 + markupValue / 100);
            hint.textContent = "Dealer's price + " + markupValue + "% markup";
        } else {
            selling = Number(sellingInput.value) || 0;
            hint.textContent = 'Direct selling price entered manually';
        }
        computed.textContent = peso.format(selling);
        if (stockPreview && initialQty) {
            const qty = Number(initialQty.value) || 0;
            stockPreview.textContent = qty + ' units at ' + peso.format(costValue) + ' each = ' + peso.format(qty * costValue);
        } else if (stockPreview) {
            stockPreview.textContent = 'Current stock stays managed through purchases, adjustments, and transfers.';
        }
    }

    methods.forEach(function (input) { input.addEventListener('change', refreshPricingUi); });
    [cost, markup, sellingInput, initialQty].forEach(function (el) {
        el?.addEventListener('input', recalculate);
    });
    refreshPricingUi();

    let scanner = null;
    const modal = document.getElementById('productScannerModal');
    const status = document.getElementById('productScannerStatus');
    const barcodeInput = document.getElementById('barcodeInput');

    async function stopScanner() {
        if (!scanner) return;
        try { await scanner.stop(); await scanner.clear(); } catch (e) {}
        scanner = null;
    }

    document.getElementById('openProductScanner')?.addEventListener('click', async function () {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        status.textContent = 'Starting camera...';
        if (typeof Html5Qrcode === 'undefined') {
            status.textContent = 'Scanner library failed to load.';
            return;
        }
        scanner = new Html5Qrcode('productBarcodeReader');
        try {
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 250, height: 120 } },
                function (decoded) {
                    barcodeInput.value = decoded;
                    status.textContent = 'Captured: ' + decoded;
                    stopScanner().then(function () {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    });
                },
                function () {}
            );
            status.textContent = 'Point camera at the barcode.';
        } catch (error) {
            status.textContent = 'Unable to start camera. Check permissions.';
        }
    });

    document.getElementById('closeProductScanner')?.addEventListener('click', async function () {
        await stopScanner();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });
})();
</script>
@endpush
