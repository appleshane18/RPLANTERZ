@extends('layouts.owner')

@php
    $isEdit = $mode === 'edit';
    $title = $isEdit ? 'Edit Product' : 'Add Product';
    $cost = old('cost_price', $product?->cost_price ?? 0);
    $markup = old('markup_percentage', $product?->markup_percentage ?? 20);
    $selling = old('selling_price', $product?->selling_price ?? 0);
    $method = old('pricing_method', 'markup');
@endphp

@section('title', $title)
@section('heading', $title)
@section('subheading', 'Manage product details and opening stock per branch.')

@section('content')
<main class="page-shell mx-auto max-w-[980px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>

    <form method="POST"
        action="{{ $isEdit ? route('owner.products.update', $product) : route('owner.products.store') }}"
        class="soft-card overflow-hidden" id="productForm">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div id="exportableDocument" data-export-name="Owner-Product-Form-{{ $isEdit ? ('PRD-'.str_pad($product->product_id, 5, '0', STR_PAD_LEFT)) : 'New' }}">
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
                        @error('name') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Category</span>
                        <input list="ownerProductCategories" name="category" value="{{ old('category', $product?->category) }}" required
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                        <datalist id="ownerProductCategories">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}"></option>
                            @endforeach
                        </datalist>
                        @error('category') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-sm font-bold text-slate-700">Branch</span>
                        @if ($isEdit)
                            <select id="ownerBranchSelect" name="branch_id" required
                                class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50">
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->branch_id }}" @selected((int) $selectedBranchId === (int) $branch->branch_id)>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="mt-1 block text-[11px] text-slate-400">Changing branch reloads stock for that location.</small>
                        @else
                            <select name="branch_id" required
                                class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50">
                                <option value="">Select branch</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->branch_id }}" @selected((string) old('branch_id', $selectedBranchId) === (string) $branch->branch_id)>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="mt-1 block text-[11px] text-slate-400">Opening stock is applied to the selected branch.</small>
                        @endif
                        @error('branch_id') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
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
                            class="h-12 w-full rounded-lg border border-slate-300 px-4 font-mono text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50 @error('barcode') border-red-400 @enderror" />
                        <p id="barcodeLiveStatus" class="mt-2 hidden text-xs font-semibold"></p>
                        @error('barcode')
                            <p class="mt-2 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                        <small class="mt-1 block text-[11px] text-slate-400">Each barcode must be unique. Blank = auto-generate.</small>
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
                            <p class="text-xs font-bold uppercase text-slate-400">Selected branch stock</p>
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
                <a href="{{ route('owner.products.index') }}" class="btn btn-ghost">Cancel</a>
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
        <div id="productBarcodeReader" class="mt-4 min-h-[260px] overflow-hidden rounded-xl border-2 border-slate-700 bg-slate-900"></div>
        <div id="productScannerAlert" class="mt-3 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700" role="alert"></div>
        <p id="productScannerStatus" class="mt-3 text-sm text-slate-500">Camera idle.</p>
    </div>
</div>
@endsection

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
    const branchSelect = document.getElementById('ownerBranchSelect');

    if (branchSelect) {
        branchSelect.addEventListener('change', function () {
            const url = new URL(window.location.href);
            url.searchParams.set('branch_id', branchSelect.value);
            window.location.href = url.toString();
        });
    }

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
    let noBarcodeTimer = null;
    let lastSeenAt = 0;
    let checkingBarcode = false;
    const modal = document.getElementById('productScannerModal');
    const status = document.getElementById('productScannerStatus');
    const alertBox = document.getElementById('productScannerAlert');
    const barcodeInput = document.getElementById('barcodeInput');
    const liveStatus = document.getElementById('barcodeLiveStatus');
    const reader = document.getElementById('productBarcodeReader');
    const barcodeCheckUrl = @json(route('owner.products.barcode-check'));
    const excludeId = @json($product?->product_id);

    function showAlert(message) {
        if (!alertBox) return;
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');
        reader?.classList.remove('border-slate-700', 'border-agri-400');
        reader?.classList.add('border-red-500');
    }

    function clearAlert() {
        if (!alertBox) return;
        alertBox.classList.add('hidden');
        alertBox.textContent = '';
        reader?.classList.remove('border-red-500');
        reader?.classList.add('border-slate-700');
    }

    function setLiveStatus(message, tone) {
        if (!liveStatus) return;
        if (!message) {
            liveStatus.classList.add('hidden');
            liveStatus.textContent = '';
            return;
        }
        liveStatus.classList.remove('hidden', 'text-red-600', 'text-agri-700', 'text-amber-700');
        liveStatus.classList.add(
            tone === 'error' ? 'text-red-600' : tone === 'success' ? 'text-agri-700' : 'text-amber-700'
        );
        liveStatus.textContent = message;
    }

    async function checkBarcodeAvailability(barcode) {
        const code = String(barcode || '').trim();
        if (!code) {
            setLiveStatus('', null);
            return true;
        }

        const params = new URLSearchParams({ barcode: code });
        if (excludeId) params.set('exclude_id', String(excludeId));

        const response = await fetch(barcodeCheckUrl + '?' + params.toString(), {
            headers: { Accept: 'application/json' },
        });
        const data = await response.json().catch(function () { return {}; });

        if (data.available) {
            setLiveStatus('Barcode available for registration.', 'success');
            return true;
        }

        const name = data.product?.name || 'another product';
        setLiveStatus('Already registered to "' + name + '". Choose a different barcode.', 'error');
        return false;
    }

    async function stopScanner() {
        if (noBarcodeTimer) {
            clearTimeout(noBarcodeTimer);
            noBarcodeTimer = null;
        }
        if (!scanner) {
            if (reader) reader.innerHTML = '';
            return;
        }
        try { await scanner.stop(); } catch (e) {}
        try { await scanner.clear(); } catch (e) {}
        scanner = null;
        if (reader) reader.innerHTML = '';
    }

    function watchNoBarcode() {
        if (noBarcodeTimer) clearTimeout(noBarcodeTimer);
        noBarcodeTimer = setTimeout(function () {
            if (!scanner) return;
            if (Date.now() - lastSeenAt < 2800) {
                watchNoBarcode();
                return;
            }
            showAlert('No barcode detected. Center a clear barcode inside the frame.');
            status.textContent = 'Waiting for a readable barcode...';
            status.className = 'mt-3 text-sm font-semibold text-red-600';
            watchNoBarcode();
        }, 3200);
    }

    function loadScannerLibrary() {
        if (typeof Html5Qrcode !== 'undefined') return Promise.resolve(true);
        if (window.__html5QrLoading) return window.__html5QrLoading;
        window.__html5QrLoading = new Promise(function (resolve, reject) {
            const script = document.createElement('script');
            script.src = @json(asset('vendor/html5-qrcode.min.js'));
            script.async = true;
            script.onload = function () { resolve(true); };
            script.onerror = function () { reject(new Error('Scanner library failed to load.')); };
            document.head.appendChild(script);
        });
        return window.__html5QrLoading;
    }

    async function resolveCameraConfig() {
        try {
            const warm = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: { facingMode: { ideal: 'environment' } },
            });
            warm.getTracks().forEach(function (track) { track.stop(); });
        } catch (e) {}

        try {
            const cameras = await Html5Qrcode.getCameras();
            const back = cameras.find(function (camera) {
                return /back|rear|environment/i.test(camera.label || '');
            });
            if (back?.id) return back.id;
            if (cameras[0]?.id) return cameras[0].id;
        } catch (e) {}

        return { facingMode: 'environment' };
    }

    document.getElementById('openProductScanner')?.addEventListener('click', async function () {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        clearAlert();
        status.className = 'mt-3 text-sm text-slate-500';
        status.textContent = 'Starting camera...';

        if (!window.isSecureContext) {
            showAlert('Camera needs HTTPS. Open the Cloudflare https:// link from bin\\start-https.bat.');
            status.textContent = 'HTTPS required for camera.';
            status.className = 'mt-3 text-sm font-semibold text-red-600';
            return;
        }

        try {
            await loadScannerLibrary();
        } catch (error) {
            showAlert((error && error.message) || 'Scanner library failed to load.');
            status.textContent = 'Scanner library failed to load.';
            status.className = 'mt-3 text-sm font-semibold text-red-600';
            return;
        }
        if (typeof Html5Qrcode === 'undefined') {
            showAlert('Scanner library failed to load.');
            status.textContent = 'Scanner library failed to load.';
            status.className = 'mt-3 text-sm font-semibold text-red-600';
            return;
        }

        await stopScanner();
        const cameraConfig = await resolveCameraConfig();
        const candidates = [cameraConfig, { facingMode: 'environment' }, { facingMode: 'user' }];
        const onDecoded = async function (decoded) {
            if (checkingBarcode) return;
            checkingBarcode = true;
            lastSeenAt = Date.now();
            clearAlert();
            status.textContent = 'Captured: ' + decoded + '. Checking if already registered...';
            try {
                const available = await checkBarcodeAvailability(decoded);
                if (!available) {
                    showAlert('This barcode is already registered. You cannot reuse it for a new product.');
                    status.textContent = 'Duplicate barcode — pick another code.';
                    status.className = 'mt-3 text-sm font-semibold text-red-600';
                    checkingBarcode = false;
                    return;
                }
                barcodeInput.value = decoded;
                status.textContent = 'Barcode ready: ' + decoded;
                status.className = 'mt-3 text-sm font-semibold text-agri-700';
                await stopScanner();
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            } catch (e) {
                showAlert('Could not verify barcode. Try again.');
                status.className = 'mt-3 text-sm font-semibold text-red-600';
            } finally {
                checkingBarcode = false;
            }
        };

        let started = false;
        for (let i = 0; i < candidates.length; i++) {
            await stopScanner();
            scanner = new Html5Qrcode('productBarcodeReader');
            try {
                await scanner.start(
                    candidates[i],
                    { fps: 10, qrbox: { width: 250, height: 120 } },
                    onDecoded,
                    function () {}
                );
                started = true;
                lastSeenAt = Date.now();
                watchNoBarcode();
                status.textContent = 'Point camera at the barcode.';
                status.className = 'mt-3 text-sm font-semibold text-agri-700';
                break;
            } catch (error) {
                started = false;
            }
        }

        if (!started) {
            await stopScanner();
            showAlert('Unable to start camera. Allow permission and use the HTTPS link.');
            status.textContent = 'Unable to start camera. Check permissions.';
            status.className = 'mt-3 text-sm font-semibold text-red-600';
        }
    });

    document.getElementById('closeProductScanner')?.addEventListener('click', async function () {
        await stopScanner();
        clearAlert();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    let typingTimer = null;
    barcodeInput?.addEventListener('input', function () {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(function () {
            checkBarcodeAvailability(barcodeInput.value).catch(function () {});
        }, 350);
    });

    if (barcodeInput?.value) {
        checkBarcodeAvailability(barcodeInput.value).catch(function () {});
    }
})();
</script>
@endpush
