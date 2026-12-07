@extends('layouts.cashier')

@section('title', 'Point of Sale')
@section('heading', 'Point of Sale')
@section('subheading', 'Process customer purchases with live inventory.')

@push('head')
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5d1; border-radius: 999px; }
    .scanner-grid {
        background-image:
            linear-gradient(rgba(46, 125, 50, 0.035) 1px, transparent 1px),
            linear-gradient(90deg, rgba(46, 125, 50, 0.035) 1px, transparent 1px);
        background-size: 28px 28px;
    }
    #barcodeReader {
        width: 100%;
        overflow: hidden;
        border-radius: 0.75rem;
        background: #0f172a;
    }
    #barcodeReader video {
        width: 100% !important;
        border-radius: 0.75rem;
        object-fit: cover;
    }
    #barcodeReader img {
        max-width: 100%;
        border-radius: 0.75rem;
        object-fit: contain;
        background: #0f172a;
    }
</style>
@endpush

@section('content')
<section id="offlineBanner"
    class="hidden min-h-[58px] items-center gap-3 border-b border-amber-200 bg-amber-50 px-4 text-amber-800 sm:px-6 lg:px-8">
    <span class="grid h-9 w-9 flex-none place-items-center rounded-full bg-amber-100">
        <i data-lucide="refresh-cw" class="h-5 w-5"></i>
    </span>
    <p class="text-xs font-semibold sm:text-sm">
        <strong>You are offline.</strong>
        Sales and receipts are generated on this device, then synced when you reconnect.
    </p>
</section>

<main class="page-shell has-mobile-cart-bar p-4 sm:p-6">
    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.45fr)_minmax(min(100%,440px),1fr)]">
        <section class="soft-card p-4 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="section-kicker">Product Entry</p>
                    <h2 class="mt-2 text-lg font-extrabold text-slate-900 sm:text-xl">Scan or search a product</h2>
                </div>
                <span id="productCatalogCount" class="chip chip-slate shrink-0">
                    0 products
                </span>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 bg-[#f8faf8] p-3 sm:mt-6 sm:p-4">
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <span class="chip chip-green">In-app camera scanner</span>
                    <span id="usbScannerStatus" class="chip chip-slate">
                        USB scanner optional
                    </span>
                </div>

                <div class="scanner-grid relative flex min-h-[140px] flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-agri-200 bg-white px-4 py-5 text-center sm:min-h-[240px]">
                    <span class="absolute left-5 top-5 hidden h-8 w-8 border-l-2 border-t-2 border-agri-700 sm:block"></span>
                    <span class="absolute right-5 top-5 hidden h-8 w-8 border-r-2 border-t-2 border-agri-700 sm:block"></span>
                    <span class="absolute bottom-5 left-5 hidden h-8 w-8 border-b-2 border-l-2 border-agri-700 sm:block"></span>
                    <span class="absolute bottom-5 right-5 hidden h-8 w-8 border-b-2 border-r-2 border-agri-700 sm:block"></span>

                    <span class="grid h-12 w-12 place-items-center rounded-full bg-agri-50 text-agri-600 sm:h-16 sm:w-16">
                        <i data-lucide="camera" class="h-6 w-6 sm:h-8 sm:w-8"></i>
                    </span>
                    <h3 class="mt-3 text-base font-bold text-slate-800 sm:mt-5 sm:text-lg">Scan with camera</h3>
                    <p class="mt-2 hidden max-w-md text-sm text-slate-500 sm:block">
                        Use your laptop webcam or phone camera to scan product barcodes. Works on desktop and mobile browsers.
                    </p>
                </div>

                <button id="openScannerButton" type="button"
                    class="btn btn-primary mt-4 w-full">
                    <i data-lucide="camera" class="h-5 w-5"></i>
                    Open Camera Scanner
                </button>

                <p class="mt-3 text-center text-[11px] text-slate-400">
                    USB handheld scanners still work if plugged in — keep the search box focused and scan.
                </p>
            </div>

            <div id="posBarcodeWarning" class="mt-4 hidden rounded-xl border-2 border-red-300 bg-red-50 px-4 py-3 text-red-800 shadow-sm" role="alert">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-red-100 text-red-600">
                        <i data-lucide="shield-alert" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold uppercase tracking-wide text-red-700">Unregistered barcode</p>
                        <p id="posBarcodeWarningText" class="mt-1 text-sm font-semibold leading-5"></p>
                        <p class="mt-1 text-xs font-medium text-red-600/90">Ask Checker to register this product first. It will not be added to the cart.</p>
                    </div>
                    <button type="button" id="posBarcodeWarningClose" class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-red-500 hover:bg-red-100" aria-label="Dismiss warning">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <div class="my-6 flex items-center gap-4">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span class="text-xs font-bold uppercase text-slate-400">or</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <form id="productSearchForm">
                <label for="productSearch" class="mb-2 block text-sm font-bold text-slate-700">
                    Search or enter barcode manually
                </label>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <i data-lucide="search"
                            class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i>
                        <input id="productSearch" type="text" autofocus
                            placeholder="Product name or barcode"
                            class="field pl-12" />
                    </div>
                    <button type="submit" class="btn btn-sky">
                        Add Product
                    </button>
                </div>
                <p id="searchFeedback" class="mt-2 text-xs text-slate-400">
                    Press Enter to add the exact barcode match. USB scanners type into this field automatically.
                </p>
            </form>

            <div class="mt-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-700">Quick products</h3>
                    <span class="text-xs text-slate-400">In-stock items</span>
                </div>
                <div id="quickProducts" class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3"></div>
            </div>
        </section>

        <aside id="posCart" class="soft-card overflow-hidden xl:sticky xl:top-[108px]">
            <div class="flex min-h-[86px] flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-4 sm:px-5">
                <div>
                    <p class="section-kicker">Current Sale</p>
                    <div class="mt-2 flex items-center gap-2">
                        <h2 class="text-xl font-extrabold text-slate-900">Cart</h2>
                        <span id="cartCount" class="chip chip-green">0</span>
                    </div>
                </div>
                <button id="clearCartButton" type="button" class="btn btn-sm btn-rose">
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                    Clear Cart
                </button>
            </div>

            <div id="cartItems" class="custom-scrollbar max-h-[min(430px,50dvh)] divide-y divide-slate-200 overflow-y-auto"></div>

            <div id="emptyCart" class="flex min-h-[180px] flex-col items-center justify-center p-6 text-center sm:min-h-[260px] sm:p-8">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-slate-100 text-slate-400 sm:h-16 sm:w-16">
                    <i data-lucide="shopping-cart" class="h-7 w-7 sm:h-8 sm:w-8"></i>
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-700 sm:text-lg">Your cart is empty</h3>
                <p class="mt-2 text-sm text-slate-500">Scan or search for a product to begin a sale.</p>
            </div>

            <div class="border-t border-slate-200 bg-[#fbfcfb] p-4 sm:p-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.12em] text-agri-700">Total Amount Due</p>
                        <strong id="totalAmount" class="mt-2 block text-2xl font-extrabold text-[#064d2a] sm:text-3xl">₱0.00</strong>
                    </div>
                    <span id="totalItems" class="text-xs font-semibold text-slate-400">0 items</span>
                </div>

                <div class="mt-5">
                    <p class="mb-2 text-sm font-bold text-slate-700">Payment type</p>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" data-payment="cash"
                            class="payment-button flex h-12 items-center justify-center gap-2 rounded-lg border-2 border-agri-500 bg-agri-50 text-sm font-bold text-agri-700">
                            <i data-lucide="philippine-peso" class="h-5 w-5"></i>
                            Cash
                        </button>
                        <button type="button" data-payment="account"
                            class="payment-button flex h-12 items-center justify-center gap-2 rounded-lg border-2 border-slate-200 bg-white text-sm font-bold text-slate-600">
                            <i data-lucide="user-round" class="h-5 w-5"></i>
                            On Account
                        </button>
                    </div>
                </div>

                <div id="cashPaymentFields" class="mt-5">
                    <label for="cashTendered" class="mb-2 block text-sm font-bold text-slate-700">Cash Tendered</label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-500">₱</span>
                            <input id="cashTendered" type="number" min="0" step="0.01" value="0"
                                class="h-12 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-4 text-sm font-bold outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                        </div>
                        <div class="flex h-12 items-center justify-between rounded-lg bg-agri-50 px-4">
                            <span class="text-xs font-semibold text-slate-500">Change</span>
                            <strong id="changeAmount" class="text-sm text-agri-700">₱0.00</strong>
                        </div>
                    </div>
                    <p id="cashWarning" class="mt-2 hidden text-xs font-semibold text-red-600">
                        The cash tendered is less than the total amount due.
                    </p>
                </div>

                <div id="accountPaymentFields" class="mt-5 hidden">
                    <label for="customerName" class="mb-2 block text-sm font-bold text-slate-700">Customer account</label>
                    <input id="customerName" type="text" placeholder="Customer full name"
                        class="h-12 w-full rounded-lg border border-slate-300 bg-white px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    <input id="customerContact" type="text" placeholder="Contact number (optional)"
                        class="mt-3 h-12 w-full rounded-lg border border-slate-300 bg-white px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                </div>

                <button id="confirmSaleButton" type="button" disabled
                    class="btn btn-primary mt-5 w-full disabled:cursor-not-allowed disabled:opacity-50">
                    Confirm Sale
                    <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </button>
                <p id="saleStatusHint" class="mt-3 text-center text-[11px] text-slate-400">
                    Connected to live inventory for {{ $branch?->branch_name ?? 'your branch' }}.
                </p>
            </div>
        </aside>
    </div>
</main>

<div class="mobile-cart-bar" id="mobileCartBar">
    <div class="min-w-0">
        <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-agri-700">Cart total</p>
        <strong id="mobileCartTotal" class="block truncate text-lg font-extrabold text-[#064d2a]">₱0.00</strong>
        <p id="mobileCartMeta" class="text-[11px] font-semibold text-slate-500">0 items</p>
    </div>
    <button type="button" id="mobileCartJump" class="btn btn-primary shrink-0 px-4">
        View Cart
    </button>
</div>

<div id="scannerModal"
    class="fixed inset-0 z-[75] hidden items-end justify-center bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-4">
    <div class="max-h-[min(92dvh,100%)] w-full max-w-xl overflow-y-auto rounded-t-2xl bg-white p-5 shadow-2xl sm:rounded-2xl sm:p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">Barcode Scanner</p>
                <h2 class="mt-1 text-xl font-extrabold text-slate-900">Camera scan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Point the camera at a printed barcode, or upload a barcode photo.
                </p>
            </div>
            <button id="closeScannerButton" type="button" aria-label="Close scanner"
                class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-600">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto]">
            <label class="block">
                <span class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-500">Camera</span>
                <select id="cameraSelect"
                    class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-agri-500">
                    <option value="">Detecting cameras...</option>
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button id="startCameraButton" type="button" class="btn btn-primary flex-1 sm:flex-none">
                    Start
                </button>
                <button id="stopCameraButton" type="button" class="btn btn-ghost flex-1 sm:flex-none" disabled>
                    Stop
                </button>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            <label class="btn btn-outline-agri btn-sm cursor-pointer">
                <i data-lucide="image" class="h-4 w-4"></i>
                Scan barcode photo
                <input id="barcodeImageInput" type="file" accept="image/*" capture="environment" class="hidden" />
            </label>
            <span class="text-xs text-slate-400">Works with screenshots or phone pictures of labels.</span>
        </div>

        <div id="scannerViewport" class="mt-4 overflow-hidden rounded-xl border-2 border-slate-200 bg-slate-900 transition">
            <div id="barcodeReader" class="min-h-[200px] max-h-[50dvh] sm:min-h-[280px] sm:max-h-none"></div>
        </div>

        <div id="scannerAlert" class="mt-3 hidden rounded-xl border-2 border-red-300 bg-red-50 px-4 py-3 text-red-800" role="alert">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-red-100 text-red-600">
                    <i data-lucide="shield-alert" class="h-4 w-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold uppercase tracking-wide text-red-700">Warning</p>
                    <p id="scannerAlertText" class="mt-1 text-sm font-semibold leading-5">Barcode warning</p>
                </div>
            </div>
        </div>

        <p id="scannerStatus" class="mt-3 text-sm font-semibold text-slate-500">
            Camera is idle. Tap Start to begin scanning.
        </p>
        <p class="mt-2 text-xs text-slate-400">
            Only registered product barcodes are accepted. Use a clear CODE128/EAN label, rear camera on phones, or upload a barcode photo. HTTPS/localhost required for camera access.
        </p>
    </div>
</div>

<div id="successModal" class="fixed inset-0 z-[80] hidden items-end justify-center bg-slate-950/60 p-0 backdrop-blur-sm sm:items-center sm:p-4">
    <div class="max-h-[min(92dvh,100%)] w-full max-w-md overflow-y-auto rounded-t-2xl bg-white p-6 text-center shadow-2xl sm:rounded-2xl sm:p-8">
        <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-green-50 text-green-600">
            <i data-lucide="circle-check" class="h-11 w-11"></i>
        </span>
        <h2 class="mt-5 text-2xl font-extrabold text-slate-900">Sale Completed</h2>
        <p id="successMessage" class="mt-2 text-sm leading-6 text-slate-500">
            The transaction was saved successfully.
        </p>
        <p id="receiptNumber" class="mt-3 text-xs font-bold text-slate-500"></p>
        <strong id="receiptTotal" class="mt-5 block text-2xl text-agri-700">₱0.00</strong>
        <div class="mt-6 flex flex-col gap-3">
            <button id="printReceiptButton" type="button" class="btn btn-primary hidden w-full">
                <i data-lucide="printer" class="h-4 w-4"></i>
                Print Receipt
            </button>
            <a id="viewReceiptButton" href="#" class="btn btn-outline-agri hidden w-full" target="_blank" rel="noopener">View Receipt</a>
            <button id="viewOfflineReceiptButton" type="button" class="btn btn-outline-agri hidden w-full">
                <i data-lucide="file-text" class="h-4 w-4"></i>
                View Offline Receipt
            </button>
            <button id="newSaleButton" type="button" class="btn btn-sky w-full">
                Start New Sale
            </button>
        </div>
        <p id="printReceiptHint" class="mt-3 hidden text-xs font-semibold text-slate-500">
            Print dialog opens automatically after a confirmed sale.
        </p>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const routes = {
        products: @json(route('cashier.products')),
        search: @json(route('cashier.products.search')),
        storeSale: @json(route('cashier.sales.store')),
        syncSales: @json(route('cashier.sales.sync')),
        saleReceipt: @json(url('/documents/sales')),
    };

    let products = @json($products);
    let cart = [];
    let selectedPaymentType = 'cash';
    let isSubmitting = false;
    let html5QrCode = null;
    let isScannerRunning = false;
    let lastScannedCode = '';
    let lastScannedAt = 0;
    let isResolvingScan = false;
    let usbInputBuffer = '';
    let usbInputStartedAt = 0;
    let noBarcodeTimer = null;
    let lastBarcodeSeenAt = 0;
    let lastOfflineReceipt = null;

    const pesoFormatter = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
    });

    const ui = {
        offlineBanner: document.getElementById('offlineBanner'),
        productCatalogCount: document.getElementById('productCatalogCount'),
        quickProducts: document.getElementById('quickProducts'),
        productSearchForm: document.getElementById('productSearchForm'),
        productSearch: document.getElementById('productSearch'),
        searchFeedback: document.getElementById('searchFeedback'),
        cartItems: document.getElementById('cartItems'),
        emptyCart: document.getElementById('emptyCart'),
        cartCount: document.getElementById('cartCount'),
        totalItems: document.getElementById('totalItems'),
        totalAmount: document.getElementById('totalAmount'),
        mobileCartTotal: document.getElementById('mobileCartTotal'),
        mobileCartMeta: document.getElementById('mobileCartMeta'),
        mobileCartJump: document.getElementById('mobileCartJump'),
        posCart: document.getElementById('posCart'),
        cashTendered: document.getElementById('cashTendered'),
        changeAmount: document.getElementById('changeAmount'),
        cashWarning: document.getElementById('cashWarning'),
        clearCartButton: document.getElementById('clearCartButton'),
        confirmSaleButton: document.getElementById('confirmSaleButton'),
        cashPaymentFields: document.getElementById('cashPaymentFields'),
        accountPaymentFields: document.getElementById('accountPaymentFields'),
        customerName: document.getElementById('customerName'),
        customerContact: document.getElementById('customerContact'),
        successModal: document.getElementById('successModal'),
        successMessage: document.getElementById('successMessage'),
        receiptNumber: document.getElementById('receiptNumber'),
        receiptTotal: document.getElementById('receiptTotal'),
        viewReceiptButton: document.getElementById('viewReceiptButton'),
        printReceiptButton: document.getElementById('printReceiptButton'),
        printReceiptHint: document.getElementById('printReceiptHint'),
        viewOfflineReceiptButton: document.getElementById('viewOfflineReceiptButton'),
        saleStatusHint: document.getElementById('saleStatusHint'),
        openScannerButton: document.getElementById('openScannerButton'),
        closeScannerButton: document.getElementById('closeScannerButton'),
        scannerModal: document.getElementById('scannerModal'),
        cameraSelect: document.getElementById('cameraSelect'),
        startCameraButton: document.getElementById('startCameraButton'),
        barcodeImageInput: document.getElementById('barcodeImageInput'),
        stopCameraButton: document.getElementById('stopCameraButton'),
        scannerStatus: document.getElementById('scannerStatus'),
        scannerAlert: document.getElementById('scannerAlert'),
        scannerAlertText: document.getElementById('scannerAlertText'),
        scannerViewport: document.getElementById('scannerViewport'),
        posBarcodeWarning: document.getElementById('posBarcodeWarning'),
        posBarcodeWarningText: document.getElementById('posBarcodeWarningText'),
        posBarcodeWarningClose: document.getElementById('posBarcodeWarningClose'),
        usbScannerStatus: document.getElementById('usbScannerStatus'),
    };

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    }

    function refreshIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    function productMap() {
        const map = {};
        products.forEach(function (product) {
            map[String(product.product_id)] = product;
        });
        return map;
    }

    function setProducts(nextProducts) {
        products = Array.isArray(nextProducts) ? nextProducts : [];
        ui.productCatalogCount.textContent = products.length + ' products';
        renderQuickProducts();
        if (typeof cacheProductsForOffline === 'function') {
            cacheProductsForOffline(products).catch(function () {});
        }
    }

    function renderQuickProducts() {
        const inStock = products.filter(function (product) {
            return Number(product.stock) > 0;
        }).slice(0, 9);

        if (inStock.length === 0) {
            ui.quickProducts.innerHTML = `
                <div class="sm:col-span-2 lg:col-span-3 rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                    ${products.length ? 'No in-stock products available for this branch.' : 'Loading products…'}
                </div>
            `;
            return;
        }

        ui.quickProducts.innerHTML = inStock.map(function (product) {
            return `
                <button type="button" data-product-id="${product.product_id}"
                    class="quick-product rounded-xl border border-slate-200 p-4 text-left transition hover:border-agri-300 hover:bg-agri-50">
                    <strong class="block text-sm text-slate-800">${escapeHtml(product.name)}</strong>
                    <span class="mt-1 block text-xs text-slate-500">${escapeHtml(product.description || product.unit || '')}</span>
                    <span class="mt-3 block text-sm font-extrabold text-agri-700">${pesoFormatter.format(product.price)}</span>
                    <span class="mt-1 block text-[11px] ${product.lowStock ? 'text-amber-600 font-bold' : 'text-slate-400'}">
                        Stock: ${Number(product.stock)}
                    </span>
                </button>
            `;
        }).join('');

        refreshIcons();
    }

    function calculateTotal() {
        return cart.reduce(function (total, item) {
            return total + item.price * item.quantity;
        }, 0);
    }

    function calculateTotalItems() {
        return cart.reduce(function (total, item) {
            return total + item.quantity;
        }, 0);
    }

    function updateConfirmButton() {
        const total = calculateTotal();
        const cash = Number(ui.cashTendered.value) || 0;

        if (isSubmitting || cart.length === 0) {
            ui.confirmSaleButton.disabled = true;
            return;
        }

        if (selectedPaymentType === 'cash' && cash < total) {
            ui.confirmSaleButton.disabled = true;
            return;
        }

        if (selectedPaymentType === 'account' && !ui.customerName.value.trim()) {
            ui.confirmSaleButton.disabled = true;
            return;
        }

        ui.confirmSaleButton.disabled = false;
    }

    function calculateChange() {
        const total = calculateTotal();
        const cash = Number(ui.cashTendered.value) || 0;
        const change = cash - total;

        ui.changeAmount.textContent = pesoFormatter.format(Math.max(change, 0));

        if (selectedPaymentType === 'cash' && cart.length > 0 && cash < total) {
            ui.cashWarning.classList.remove('hidden');
        } else {
            ui.cashWarning.classList.add('hidden');
        }

        updateConfirmButton();
    }

    function renderCart() {
        const total = calculateTotal();
        const itemCount = calculateTotalItems();

        ui.cartCount.textContent = itemCount;
        ui.totalItems.textContent = itemCount + (itemCount === 1 ? ' item' : ' items');
        ui.totalAmount.textContent = pesoFormatter.format(total);
        if (ui.mobileCartTotal) ui.mobileCartTotal.textContent = pesoFormatter.format(total);
        if (ui.mobileCartMeta) ui.mobileCartMeta.textContent = itemCount + (itemCount === 1 ? ' item' : ' items');
        ui.cartItems.innerHTML = '';

        if (cart.length === 0) {
            ui.cartItems.classList.add('hidden');
            ui.emptyCart.classList.remove('hidden');
            ui.emptyCart.classList.add('flex');
        } else {
            ui.cartItems.classList.remove('hidden');
            ui.emptyCart.classList.add('hidden');
            ui.emptyCart.classList.remove('flex');
        }

        cart.forEach(function (product) {
            const productTotal = product.price * product.quantity;
            const article = document.createElement('article');
            article.className = 'p-4 sm:p-5';
            article.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm font-extrabold text-slate-800 sm:text-base">${escapeHtml(product.name)}</strong>
                        <p class="mt-1 text-xs text-slate-500">${escapeHtml(product.description || '')}</p>
                        ${product.lowStock ? `<span class="mt-2 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">Low stock · ${product.stock} left</span>` : ''}
                    </div>
                    <button type="button" data-remove-id="${product.product_id}"
                        class="remove-product grid h-11 w-11 flex-none place-items-center rounded-full bg-slate-50 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <div class="mt-4 flex items-end justify-between gap-4">
                    <div class="flex h-11 items-center overflow-hidden rounded-lg border border-slate-300">
                        <button type="button" data-decrease-id="${product.product_id}"
                            class="decrease-quantity grid h-full w-11 place-items-center text-slate-600 transition hover:bg-slate-100">
                            <i data-lucide="minus" class="h-4 w-4"></i>
                        </button>
                        <span class="grid h-full min-w-11 place-items-center border-x border-slate-300 px-3 text-sm font-extrabold text-slate-800">${product.quantity}</span>
                        <button type="button" data-increase-id="${product.product_id}"
                            class="increase-quantity grid h-full w-11 place-items-center text-slate-600 transition hover:bg-slate-100">
                            <i data-lucide="plus" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <div class="text-right">
                        <small class="block text-[10px] text-slate-400">${pesoFormatter.format(product.price)} each</small>
                        <strong class="mt-1 block text-lg text-slate-900">${pesoFormatter.format(productTotal)}</strong>
                    </div>
                </div>
            `;
            ui.cartItems.appendChild(article);
        });

        refreshIcons();
        calculateChange();
    }

    function setFeedback(message, tone) {
        ui.searchFeedback.textContent = message;
        ui.searchFeedback.className =
            tone === 'error'
                ? 'mt-2 text-xs font-semibold text-red-600'
                : tone === 'warn'
                    ? 'mt-2 text-xs font-semibold text-amber-700'
                    : tone === 'success'
                        ? 'mt-2 text-xs font-semibold text-agri-700'
                        : 'mt-2 text-xs text-slate-400';
    }

    function setScannerStatus(message, tone) {
        ui.scannerStatus.textContent = message;
        ui.scannerStatus.className =
            tone === 'error'
                ? 'mt-3 text-sm font-semibold text-red-600'
                : tone === 'success'
                    ? 'mt-3 text-sm font-semibold text-agri-700'
                    : 'mt-3 text-sm font-semibold text-slate-500';
    }

    function showScannerAlert(message) {
        if (!ui.scannerAlert || !ui.scannerAlertText) return;
        ui.scannerAlertText.textContent = message;
        ui.scannerAlert.classList.remove('hidden');
        if (ui.scannerViewport) {
            ui.scannerViewport.classList.remove('border-slate-200', 'border-agri-400');
            ui.scannerViewport.classList.add('border-red-500');
        }
        refreshIcons();
    }

    function clearScannerAlert() {
        if (!ui.scannerAlert) return;
        ui.scannerAlert.classList.add('hidden');
        if (ui.scannerViewport) {
            ui.scannerViewport.classList.remove('border-red-500');
            ui.scannerViewport.classList.add('border-slate-200');
        }
    }

    function showUnregisteredBarcodeWarning(barcode) {
        const code = String(barcode || '').trim() || 'unknown';
        const message = 'Barcode seen but not registered: ' + code;

        showScannerAlert(message + '. Only products already in RPLANTERZ can be added to the cart.');
        setScannerStatus('Not registered — will not add to cart.', 'error');
        setFeedback(message, 'error');

        if (ui.posBarcodeWarning && ui.posBarcodeWarningText) {
            ui.posBarcodeWarningText.textContent = message;
            ui.posBarcodeWarning.classList.remove('hidden');
        }

        if (ui.productSearch) {
            ui.productSearch.classList.add('border-red-400', 'ring-2', 'ring-red-100');
            ui.productSearch.value = code;
        }

        refreshIcons();
    }

    function clearUnregisteredBarcodeWarning() {
        if (ui.posBarcodeWarning) {
            ui.posBarcodeWarning.classList.add('hidden');
        }
        if (ui.posBarcodeWarningText) {
            ui.posBarcodeWarningText.textContent = '';
        }
        if (ui.productSearch) {
            ui.productSearch.classList.remove('border-red-400', 'ring-2', 'ring-red-100');
        }
    }

    function markBarcodeSeen() {
        lastBarcodeSeenAt = Date.now();
        if (noBarcodeTimer) {
            clearTimeout(noBarcodeTimer);
            noBarcodeTimer = null;
        }
        scheduleNoBarcodeWatch();
    }

    function scheduleNoBarcodeWatch() {
        if (!isScannerRunning) return;
        if (noBarcodeTimer) clearTimeout(noBarcodeTimer);
        noBarcodeTimer = setTimeout(function () {
            if (!isScannerRunning) return;
            if (Date.now() - lastBarcodeSeenAt < 2800) {
                scheduleNoBarcodeWatch();
                return;
            }
            showScannerAlert('No barcode detected. Center a clear product barcode inside the frame.');
            setScannerStatus('Waiting for a readable barcode...', 'error');
            scheduleNoBarcodeWatch();
        }, 3200);
    }

    function stopNoBarcodeWatch() {
        if (noBarcodeTimer) {
            clearTimeout(noBarcodeTimer);
            noBarcodeTimer = null;
        }
    }

    function markUsbScannerActive() {
        ui.usbScannerStatus.textContent = 'USB scanner active';
        ui.usbScannerStatus.className =
            'rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wide text-emerald-700';
    }

    function upsertProduct(product) {
        const index = products.findIndex(function (row) {
            return String(row.product_id) === String(product.product_id);
        });

        if (index === -1) {
            products.push(product);
        } else {
            products[index] = product;
        }

        renderQuickProducts();
    }

    async function findProductByBarcodeExact(barcode) {
        const normalized = String(barcode || '').trim();
        if (!normalized) {
            return null;
        }

        const localExact = products.find(function (product) {
            return String(product.barcode || '') === normalized;
        });

        if (localExact) {
            return localExact;
        }

        if (!navigator.onLine) {
            return null;
        }

        const response = await fetch(
            routes.search + '?exact=1&q=' + encodeURIComponent(normalized),
            { headers: { 'Accept': 'application/json' } }
        );
        const data = await response.json().catch(function () { return {}; });
        const first = (data.products || [])[0] || null;

        if (first && String(first.barcode || '') === normalized) {
            upsertProduct(first);
            return first;
        }

        return null;
    }

    async function findProductByQuery(query) {
        const normalized = String(query || '').trim();
        if (!normalized) {
            return null;
        }

        // Prefer exact barcode first for typed / USB input
        const exactBarcode = await findProductByBarcodeExact(normalized);
        if (exactBarcode) {
            return exactBarcode;
        }

        const localFuzzy = products.find(function (product) {
            return product.name.toLowerCase().includes(normalized.toLowerCase());
        });

        if (localFuzzy) {
            return localFuzzy;
        }

        if (!navigator.onLine) {
            return null;
        }

        const response = await fetch(routes.search + '?q=' + encodeURIComponent(normalized), {
            headers: { 'Accept': 'application/json' },
        });
        const data = await response.json().catch(function () { return {}; });
        const first = (data.products || [])[0] || null;

        if (first) {
            upsertProduct(first);
        }

        return first;
    }

    function addProduct(productId) {
        const selected = productMap()[String(productId)];
        if (!selected) {
            setFeedback('Product was not found.', 'error');
            return false;
        }

        if (selected.stock <= 0) {
            setFeedback('Product is out of stock.', 'error');
            return false;
        }

        const existing = cart.find(function (item) {
            return String(item.product_id) === String(productId);
        });

        if (existing) {
            if (existing.quantity < existing.stock) {
                existing.quantity += 1;
            } else {
                setFeedback('Cannot exceed available stock.', 'warn');
                return false;
            }
        } else {
            cart.push({
                ...selected,
                quantity: 1,
            });
        }

        setFeedback('Added ' + selected.name + ' to cart.', 'success');
        renderCart();
        return true;
    }

    async function addProductFromCode(code, source) {
        const normalized = String(code || '').trim();
        if (!normalized) {
            if (source === 'camera') {
                showScannerAlert('No barcode detected. Hold a product barcode steadily in the frame.');
                setScannerStatus('Empty scan — no barcode value.', 'error');
            }
            return false;
        }

        const now = Date.now();
        if (
            normalized === lastScannedCode
            && now - lastScannedAt < 1800
        ) {
            return false;
        }

        if (isResolvingScan) {
            return false;
        }

        isResolvingScan = true;
        lastScannedCode = normalized;
        lastScannedAt = now;

        try {
            if (source === 'camera') {
                markBarcodeSeen();
                clearScannerAlert();
                setScannerStatus('Barcode seen: ' + normalized + ' — checking if registered...', null);
            }

            // If a barcode is seen: verify it is a registered product barcode first
            const product = source === 'camera' || source === 'usb'
                ? await findProductByBarcodeExact(normalized)
                : await findProductByQuery(normalized);

            if (!product) {
                if (source === 'camera' || source === 'usb') {
                    showUnregisteredBarcodeWarning(normalized);
                } else {
                    // Typed search that looks like a barcode but isn't registered
                    const looksLikeBarcode = /^[0-9A-Za-z\-]{6,}$/.test(normalized);
                    if (looksLikeBarcode) {
                        showUnregisteredBarcodeWarning(normalized);
                    } else {
                        clearUnregisteredBarcodeWarning();
                        setFeedback('No matching product was found.', 'error');
                    }
                }
                return false;
            }

            clearUnregisteredBarcodeWarning();
            clearScannerAlert();

            if (source === 'camera') {
                setScannerStatus('Registered barcode confirmed: ' + product.name + '. Adding to cart...', 'success');
            }

            const added = addProduct(product.product_id);
            if (added && source === 'camera') {
                if (ui.scannerViewport) {
                    ui.scannerViewport.classList.remove('border-red-500', 'border-slate-200');
                    ui.scannerViewport.classList.add('border-agri-400');
                }
                setScannerStatus('Registered ✓ Added ' + product.name + ' (' + normalized + ').', 'success');
            }

            return added;
        } catch (error) {
            if (source === 'camera') {
                showScannerAlert('Lookup failed. Check connection and try scanning again.');
                setScannerStatus('Lookup failed. Try again.', 'error');
            } else {
                setFeedback('Search failed. Try again.', 'error');
            }
            return false;
        } finally {
            isResolvingScan = false;
        }
    }

    function preferredCameraId(cameras) {
        const backCamera = cameras.find(function (camera) {
            return /back|rear|environment/i.test(camera.label || '');
        });

        return (backCamera || cameras[0] || {}).id || null;
    }

    function cameraSecureContextMessage() {
        if (window.isSecureContext) return null;
        return 'Camera needs HTTPS. Open the Cloudflare https:// link (bin\\start-https.bat), not http:// or a raw LAN IP.';
    }

    function loadScannerLibrary() {
        if (typeof Html5Qrcode !== 'undefined') {
            return Promise.resolve(true);
        }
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

    async function resetScannerInstance() {
        if (!html5QrCode) return;
        try { await html5QrCode.stop(); } catch (e) {}
        try { await html5QrCode.clear(); } catch (e) {}
        html5QrCode = null;
        isScannerRunning = false;
        const reader = document.getElementById('barcodeReader');
        if (reader) reader.innerHTML = '';
    }

    async function loadCameras() {
        const insecure = cameraSecureContextMessage();
        if (insecure) {
            ui.cameraSelect.innerHTML = '<option value="">HTTPS required</option>';
            showScannerAlert(insecure);
            setScannerStatus(insecure, 'error');
            return [];
        }

        try {
            await loadScannerLibrary();
        } catch (error) {
            setScannerStatus((error && error.message) || 'Scanner library failed to load.', 'error');
            return [];
        }

        if (typeof Html5Qrcode === 'undefined') {
            setScannerStatus('Scanner library failed to load.', 'error');
            return [];
        }

        try {
            // Unlock labels on some mobile browsers before enumerating devices.
            try {
                const warm = await navigator.mediaDevices.getUserMedia({
                    audio: false,
                    video: { facingMode: { ideal: 'environment' } },
                });
                warm.getTracks().forEach(function (track) { track.stop(); });
            } catch (e) {}

            const cameras = await Html5Qrcode.getCameras();
            ui.cameraSelect.innerHTML = '';

            if (!cameras.length) {
                ui.cameraSelect.innerHTML = '<option value="">No camera found</option>';
                setScannerStatus('No camera detected on this device.', 'error');
                return [];
            }

            cameras.forEach(function (camera, index) {
                const option = document.createElement('option');
                option.value = camera.id;
                option.textContent = camera.label || ('Camera ' + (index + 1));
                ui.cameraSelect.appendChild(option);
            });

            const preferred = preferredCameraId(cameras);
            if (preferred) {
                ui.cameraSelect.value = preferred;
            }

            setScannerStatus(cameras.length + ' camera(s) ready. Tap Start to scan.', 'success');
            return cameras;
        } catch (error) {
            ui.cameraSelect.innerHTML = '<option value="">Camera permission needed</option>';
            showScannerAlert('Allow camera access in the browser, then tap Start again.');
            setScannerStatus('Allow camera access to use the in-app scanner.', 'error');
            return [];
        }
    }

    async function stopCameraScanner() {
        if (!html5QrCode || !isScannerRunning) {
            ui.startCameraButton.disabled = false;
            ui.stopCameraButton.disabled = true;
            return;
        }

        try {
            await html5QrCode.stop();
            await html5QrCode.clear();
        } catch (error) {
            // Camera may already be stopped.
        }

        isScannerRunning = false;
        stopNoBarcodeWatch();
        ui.startCameraButton.disabled = false;
        ui.stopCameraButton.disabled = true;
        setScannerStatus('Camera stopped.', null);
    }

    async function startCameraScanner() {
        const insecure = cameraSecureContextMessage();
        if (insecure) {
            showScannerAlert(insecure);
            setScannerStatus(insecure, 'error');
            return;
        }

        try {
            await loadScannerLibrary();
        } catch (error) {
            setScannerStatus((error && error.message) || 'Scanner library failed to load.', 'error');
            return;
        }

        if (typeof Html5Qrcode === 'undefined') {
            setScannerStatus('Scanner library failed to load.', 'error');
            return;
        }

        if (isScannerRunning) {
            return;
        }

        if (!ui.cameraSelect.value) {
            const cameras = await loadCameras();
            if (!cameras.length) {
                return;
            }
        }

        const selectedCameraId = ui.cameraSelect.value || preferredCameraId(await Html5Qrcode.getCameras());

        ui.startCameraButton.disabled = true;
        setScannerStatus('Starting camera...', null);

        const scanConfig = {
            fps: 15,
            qrbox: function (viewfinderWidth, viewfinderHeight) {
                const width = Math.floor(Math.min(viewfinderWidth * 0.92, viewfinderWidth - 24));
                const height = Math.floor(Math.min(Math.max(140, viewfinderHeight * 0.55), viewfinderHeight - 24));
                return { width: Math.max(180, width), height: Math.max(120, height) };
            },
            aspectRatio: 1.777,
            disableFlip: false,
            experimentalFeatures: {
                useBarCodeDetectorIfSupported: true,
            },
        };

        if (typeof Html5QrcodeSupportedFormats !== 'undefined') {
            scanConfig.formatsToSupport = [
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E,
                Html5QrcodeSupportedFormats.CODE_39,
                Html5QrcodeSupportedFormats.CODE_93,
                Html5QrcodeSupportedFormats.ITF,
                Html5QrcodeSupportedFormats.QR_CODE,
            ];
        }

        const onScanSuccess = function (decodedText) {
            addProductFromCode(decodedText, 'camera');
        };

        const onScanFailure = function () {
            // Frame-level misses are normal; idle timer shows the red warning.
        };

        const cameraCandidates = [];
        if (selectedCameraId) cameraCandidates.push(selectedCameraId);
        cameraCandidates.push({ facingMode: 'environment' });
        cameraCandidates.push({ facingMode: 'user' });

        let lastError = null;
        for (let i = 0; i < cameraCandidates.length; i++) {
            await resetScannerInstance();
            html5QrCode = new Html5Qrcode('barcodeReader');
            try {
                await html5QrCode.start(
                    cameraCandidates[i],
                    scanConfig,
                    onScanSuccess,
                    onScanFailure
                );

                isScannerRunning = true;
                ui.stopCameraButton.disabled = false;
                clearScannerAlert();
                lastBarcodeSeenAt = Date.now();
                scheduleNoBarcodeWatch();
                setScannerStatus(
                    i === 0
                        ? 'Scanning... point at a printed barcode or barcode photo on screen.'
                        : 'Scanning with camera fallback... printed labels and photos supported.',
                    'success'
                );
                return;
            } catch (error) {
                lastError = error;
            }
        }

        await resetScannerInstance();
        ui.startCameraButton.disabled = false;
        ui.stopCameraButton.disabled = true;
        showScannerAlert('Unable to start camera. Allow camera permission, use the HTTPS link, then try again.');
        setScannerStatus(
            (lastError && lastError.message) || 'Unable to start camera. Check browser permissions.',
            'error'
        );
    }

    async function scanBarcodeImage(file) {
        if (!file) return;

        try {
            await loadScannerLibrary();
        } catch (error) {
            showScannerAlert((error && error.message) || 'Scanner library failed to load.');
            return;
        }

        if (typeof Html5Qrcode === 'undefined') {
            showScannerAlert('Scanner library failed to load.');
            return;
        }

        if (isScannerRunning) {
            await stopCameraScanner();
        }

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode('barcodeReader');
        }

        setScannerStatus('Reading barcode from photo...', null);
        clearScannerAlert();

        try {
            const decodedText = await html5QrCode.scanFile(file, true);
            lastBarcodeSeenAt = Date.now();
            setScannerStatus('Photo decoded: ' + decodedText, 'success');
            await addProductFromCode(decodedText, 'camera');
        } catch (error) {
            showScannerAlert('Could not read a barcode from that photo. Use a clearer, closer image of the label.');
            setScannerStatus((error && error.message) || 'Photo scan failed.', 'error');
        }
    }

    async function openScannerModal() {
        ui.scannerModal.classList.remove('hidden');
        ui.scannerModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        clearScannerAlert();
        refreshIcons();

        const cameras = await loadCameras();
        if (cameras.length) {
            await startCameraScanner();
        }
    }

    async function closeScannerModal() {
        await stopCameraScanner();
        clearScannerAlert();
        ui.scannerModal.classList.add('hidden');
        ui.scannerModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        ui.productSearch.focus();
    }

    function buildSalePayload() {
        return {
            items: cart.map(function (item) {
                const qty = Number(item.quantity) || 0;
                const price = Number(item.price) || 0;
                return {
                    product_id: item.product_id,
                    quantity: qty,
                    name: item.name,
                    barcode: item.barcode || null,
                    price: price,
                    line_total: qty * price,
                };
            }),
            payment_method: selectedPaymentType === 'account' ? 'credit' : 'cash',
            cash_tendered: selectedPaymentType === 'cash' ? Number(ui.cashTendered.value || 0) : 0,
            customer_name: ui.customerName.value.trim() || null,
            customer_contact: ui.customerContact.value.trim() || null,
            discount_amount: 0,
            total_amount: calculateTotal(),
        };
    }

    async function submitSaleOnline(payload) {
        const response = await fetch(routes.storeSale, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json().catch(function () { return {}; });

        if (!response.ok) {
            const message = data.message
                || (data.errors ? Object.values(data.errors).flat()[0] : null)
                || 'Unable to complete sale.';
            throw new Error(message);
        }

        return data;
    }

    async function syncPendingSales() {
        if (!navigator.onLine || typeof getPendingSalesForSync !== 'function') return;

        const pending = await getPendingSalesForSync();
        if (!pending.length) {
            if (window.refreshCashierPendingCount) window.refreshCashierPendingCount();
            return;
        }

        const response = await fetch(routes.syncSales, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ sales: pending }),
        });

        const data = await response.json().catch(function () { return {}; });
        if (!response.ok) return;

        const syncedUuids = (data.synced || []).map(function (item) {
            return item.client_uuid;
        });

        if (syncedUuids.length && typeof removeSyncedSales === 'function') {
            await removeSyncedSales(syncedUuids);
        }

        if (data.products) {
            setProducts(data.products);
        }

        if (window.refreshCashierPendingCount) {
            window.refreshCashierPendingCount();
        }
    }

    function receiptPrintUrl(transactionId) {
        return routes.saleReceipt + '/' + transactionId + '?print=1';
    }

    function openReceiptPrint(url) {
        if (!url || url === '#') return null;
        const win = window.open(url, '_blank', 'noopener,noreferrer');
        return win;
    }

    function buildOfflineReceipt(queued, cartSnapshot) {
        const items = (queued.items && queued.items.length)
            ? queued.items
            : (cartSnapshot || cart || []).map(function (item) {
                const qty = Number(item.quantity) || 0;
                const price = Number(item.price) || 0;
                return {
                    product_id: item.product_id,
                    name: item.name,
                    barcode: item.barcode || null,
                    quantity: qty,
                    price: price,
                    line_total: qty * price,
                };
            });

        const payload = {
            ...queued,
            items: items,
            payment_method: queued.payment_method || selectedPaymentType || 'cash',
            cash_tendered: Number(queued.cash_tendered || 0),
            customer_name: queued.customer_name || ui.customerName?.value || null,
            customer_contact: queued.customer_contact || ui.customerContact?.value || null,
            total_amount: queued.total_amount != null ? queued.total_amount : calculateTotal(),
        };

        lastOfflineReceipt = window.RplanterzOfflineReceipt
            ? window.RplanterzOfflineReceipt.normalizeSale(payload, window.RplanterzOfflineReceiptMeta)
            : payload;

        return lastOfflineReceipt;
    }

    function openOfflineReceiptWindow(shouldPrint) {
        if (!lastOfflineReceipt) {
            if (window.CashierDialog) {
                window.CashierDialog.alert({
                    title: 'Receipt unavailable',
                    message: 'Offline receipt is not ready yet.',
                    tone: 'amber',
                });
            }
            return null;
        }

        if (!window.RplanterzOfflineReceipt) {
            if (window.CashierDialog) {
                window.CashierDialog.alert({
                    title: 'Receipt unavailable',
                    message: 'Offline receipt viewer failed to load. Refresh the page and try again.',
                    tone: 'rose',
                });
            }
            return null;
        }

        return shouldPrint
            ? window.RplanterzOfflineReceipt.print(lastOfflineReceipt)
            : window.RplanterzOfflineReceipt.view(lastOfflineReceipt);
    }

    function printOfflineReceipt() {
        openOfflineReceiptWindow(true);
    }

    function viewOfflineReceipt() {
        openOfflineReceiptWindow(false);
    }

    function showSaleSuccess(options) {
        ui.successMessage.textContent = options.message;
        ui.receiptNumber.textContent = options.receiptLabel;
        ui.receiptTotal.textContent = options.totalLabel;

        ui.viewOfflineReceiptButton?.classList.add('hidden');

        if (options.receiptUrl) {
            ui.viewReceiptButton.href = options.receiptUrl;
            ui.viewReceiptButton.classList.remove('hidden');
            ui.printReceiptButton.classList.remove('hidden');
            ui.printReceiptButton.dataset.receiptUrl = options.printUrl || (options.receiptUrl + (options.receiptUrl.includes('?') ? '&' : '?') + 'print=1');
            ui.printReceiptButton.dataset.mode = 'online';
            if (ui.printReceiptHint) {
                ui.printReceiptHint.textContent = 'Receipt opened for viewing. Use Print Receipt when ready.';
                ui.printReceiptHint.classList.remove('hidden');
            }
        } else if (options.offline) {
            ui.viewReceiptButton.classList.add('hidden');
            ui.viewReceiptButton.removeAttribute('href');
            ui.viewOfflineReceiptButton?.classList.remove('hidden');
            ui.printReceiptButton.classList.remove('hidden');
            ui.printReceiptButton.dataset.mode = 'offline';
            ui.printReceiptButton.removeAttribute('data-receipt-url');
            if (ui.printReceiptHint) {
                ui.printReceiptHint.textContent = 'Offline receipt ready to view and print on this device.';
                ui.printReceiptHint.classList.remove('hidden');
            }
        } else {
            ui.viewReceiptButton.classList.add('hidden');
            ui.printReceiptButton.classList.add('hidden');
            ui.printReceiptHint?.classList.add('hidden');
        }

        ui.successModal.classList.remove('hidden');
        ui.successModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        refreshIcons();
    }

    function buildSaleConfirmDetails() {
        const total = calculateTotal();
        const items = calculateTotalItems();
        const payment = selectedPaymentType === 'cash' ? 'Cash' : 'Account / Credit';
        const cash = Number(ui.cashTendered.value) || 0;
        const change = selectedPaymentType === 'cash' ? Math.max(0, cash - total) : 0;
        const lines = cart.slice(0, 6).map(function (item) {
            return '<div class="flex items-start justify-between gap-3 py-1.5 border-b border-slate-200/70 last:border-0">'
                + '<span class="min-w-0"><strong class="block text-slate-800">' + escapeHtml(item.name) + '</strong>'
                + '<span class="text-xs text-slate-500">Qty ' + item.quantity + ' × ' + pesoFormatter.format(item.price) + '</span></span>'
                + '<strong class="whitespace-nowrap text-slate-800">' + pesoFormatter.format(item.price * item.quantity) + '</strong>'
                + '</div>';
        }).join('');
        const more = cart.length > 6
            ? '<p class="mt-2 text-xs font-semibold text-slate-500">+' + (cart.length - 6) + ' more line(s)</p>'
            : '';

        return ''
            + '<div class="space-y-1">' + lines + more + '</div>'
            + '<div class="mt-3 grid gap-2 rounded-xl border border-slate-200 bg-white p-3 text-xs">'
            + '<div class="flex justify-between"><span class="text-slate-500">Items</span><strong>' + items + '</strong></div>'
            + '<div class="flex justify-between"><span class="text-slate-500">Payment</span><strong>' + payment + '</strong></div>'
            + (selectedPaymentType === 'cash'
                ? '<div class="flex justify-between"><span class="text-slate-500">Cash tendered</span><strong>' + pesoFormatter.format(cash) + '</strong></div>'
                    + '<div class="flex justify-between"><span class="text-slate-500">Change</span><strong>' + pesoFormatter.format(change) + '</strong></div>'
                : '<div class="flex justify-between"><span class="text-slate-500">Customer</span><strong>' + escapeHtml(ui.customerName.value.trim() || '—') + '</strong></div>')
            + '<div class="flex justify-between border-t border-slate-100 pt-2 text-sm"><span class="font-bold text-slate-600">Total</span><strong class="text-agri-700">' + pesoFormatter.format(total) + '</strong></div>'
            + '</div>'
            + (!navigator.onLine
                ? '<p class="mt-3 text-xs font-bold text-amber-700">You are offline — this sale will queue for sync.</p>'
                : '');
    }

    async function askSaleConfirmation() {
        if (!window.CashierDialog) return true;
        return window.CashierDialog.confirm({
            title: 'Confirm sale?',
            message: 'Review the cart below, then confirm to complete this transaction.',
            details: buildSaleConfirmDetails(),
            confirmText: 'Confirm Sale',
            cancelText: 'Back',
            tone: 'agri',
        });
    }

    async function submitConfirmedSale() {
        if (ui.confirmSaleButton.disabled || isSubmitting) return;

        isSubmitting = true;
        updateConfirmButton();
        ui.confirmSaleButton.textContent = 'Saving...';

        const payload = buildSalePayload();
        const cartSnapshot = cart.map(function (item) { return { ...item }; });

        try {
            if (!navigator.onLine) {
                const queued = await queueOfflineSale({
                    ...payload,
                    total_amount: calculateTotal(),
                });

                const receipt = buildOfflineReceipt(queued, cartSnapshot);

                showSaleSuccess({
                    message: 'Offline sale saved. Receipt generated — opening viewer.',
                    receiptLabel: 'Offline receipt: ' + (receipt.display_receipt || queued.client_uuid),
                    totalLabel: pesoFormatter.format(Number(receipt.total_amount || 0)),
                    offline: true,
                });

                setTimeout(viewOfflineReceipt, 350);
                if (window.refreshCashierPendingCount) window.refreshCashierPendingCount();
            } else {
                const data = await submitSaleOnline(payload);
                if (data.products) setProducts(data.products);

                const receiptUrl = routes.saleReceipt + '/' + data.sale.transaction_id;
                const printUrl = receiptPrintUrl(data.sale.transaction_id);

                showSaleSuccess({
                    message: 'Sale confirmed. Opening receipt for viewing.',
                    receiptLabel: 'Receipt: ' + data.sale.receipt_number,
                    totalLabel: pesoFormatter.format(data.sale.total_amount),
                    receiptUrl: receiptUrl,
                    printUrl: printUrl,
                });

                setTimeout(function () {
                    openReceiptPrint(receiptUrl);
                }, 350);
            }
        } catch (error) {
            if (window.CashierDialog) {
                await window.CashierDialog.alert({
                    title: 'Sale failed',
                    message: error.message || 'Sale failed.',
                    tone: 'rose',
                    confirmText: 'OK',
                });
            }
        } finally {
            isSubmitting = false;
            ui.confirmSaleButton.innerHTML = 'Confirm Sale <i data-lucide="arrow-right" class="h-5 w-5"></i>';
            refreshIcons();
            updateConfirmButton();
        }
    }

    async function confirmSale() {
        if (ui.confirmSaleButton.disabled || isSubmitting) return;
        const approved = await askSaleConfirmation();
        if (!approved) return;
        await submitConfirmedSale();
    }

    function resetSale() {
        cart = [];
        ui.cashTendered.value = '0';
        ui.customerName.value = '';
        ui.customerContact.value = '';
        ui.successModal.classList.add('hidden');
        ui.successModal.classList.remove('flex');
        ui.viewReceiptButton.classList.add('hidden');
        ui.viewReceiptButton.removeAttribute('href');
        ui.viewOfflineReceiptButton?.classList.add('hidden');
        ui.printReceiptButton.classList.add('hidden');
        ui.printReceiptButton.removeAttribute('data-receipt-url');
        ui.printReceiptButton.removeAttribute('data-mode');
        ui.printReceiptHint?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        renderCart();
        ui.productSearch.focus();
    }

    ui.printReceiptButton?.addEventListener('click', function () {
        if (ui.printReceiptButton.dataset.mode === 'offline') {
            printOfflineReceipt();
            return;
        }
        const url = ui.printReceiptButton.dataset.receiptUrl
            || (ui.viewReceiptButton.getAttribute('href')
                ? ui.viewReceiptButton.getAttribute('href') + '?print=1'
                : null);
        openReceiptPrint(url);
    });

    ui.viewOfflineReceiptButton?.addEventListener('click', function () {
        viewOfflineReceipt();
    });

    function setOnlineUi(isOnline) {
        if (isOnline) {
            ui.offlineBanner.classList.add('hidden');
            ui.offlineBanner.classList.remove('flex');
            ui.saleStatusHint.textContent = 'Connected to live inventory.';
            syncPendingSales().catch(function () {});
        } else {
            ui.offlineBanner.classList.remove('hidden');
            ui.offlineBanner.classList.add('flex');
            ui.saleStatusHint.textContent = 'Offline mode: sales are queued on this device.';
        }
    }

    ui.cartItems.addEventListener('click', function (event) {
        const increase = event.target.closest('.increase-quantity');
        const decrease = event.target.closest('.decrease-quantity');
        const remove = event.target.closest('.remove-product');

        if (increase) {
            const item = cart.find(function (row) {
                return String(row.product_id) === String(increase.dataset.increaseId);
            });
            if (item && item.quantity < item.stock) {
                item.quantity += 1;
                renderCart();
            }
            return;
        }

        if (decrease) {
            const item = cart.find(function (row) {
                return String(row.product_id) === String(decrease.dataset.decreaseId);
            });
            if (!item) return;
            if (item.quantity > 1) {
                item.quantity -= 1;
            } else {
                cart = cart.filter(function (row) {
                    return String(row.product_id) !== String(item.product_id);
                });
            }
            renderCart();
            return;
        }

        if (remove) {
            cart = cart.filter(function (row) {
                return String(row.product_id) !== String(remove.dataset.removeId);
            });
            renderCart();
        }
    });

    ui.quickProducts.addEventListener('click', function (event) {
        const button = event.target.closest('.quick-product');
        if (!button) return;
        addProduct(button.dataset.productId);
    });

    ui.productSearchForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const query = ui.productSearch.value.trim();
        if (!query) {
            ui.productSearch.focus();
            return;
        }

        const elapsed = Date.now() - usbInputStartedAt;
        const looksLikeUsbScan =
            usbInputBuffer.length >= 6
            && elapsed > 0
            && elapsed < 120;

        if (looksLikeUsbScan) {
            markUsbScannerActive();
        }

        const added = await addProductFromCode(query, looksLikeUsbScan ? 'usb' : 'search');
        if (added) {
            ui.productSearch.value = '';
        }

        usbInputBuffer = '';
        usbInputStartedAt = 0;
    });

    ui.productSearch.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            return;
        }

        if (!usbInputStartedAt) {
            usbInputStartedAt = Date.now();
            usbInputBuffer = '';
        }

        if (event.key.length === 1) {
            usbInputBuffer += event.key;
        }
    });

    ui.openScannerButton.addEventListener('click', openScannerModal);
    ui.closeScannerButton.addEventListener('click', closeScannerModal);
    ui.startCameraButton.addEventListener('click', startCameraScanner);
    ui.barcodeImageInput?.addEventListener('change', async function (event) {
        const file = event.target.files && event.target.files[0];
        event.target.value = '';
        if (!file) return;
        await scanBarcodeImage(file);
    });
    ui.stopCameraButton.addEventListener('click', stopCameraScanner);
    ui.posBarcodeWarningClose?.addEventListener('click', clearUnregisteredBarcodeWarning);

    ui.scannerModal.addEventListener('click', function (event) {
        if (event.target === ui.scannerModal) {
            closeScannerModal();
        }
    });

    ui.cameraSelect.addEventListener('change', async function () {
        if (isScannerRunning) {
            await stopCameraScanner();
            await startCameraScanner();
        }
    });

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopCameraScanner();
        }
    });

    ui.mobileCartJump?.addEventListener('click', function () {
        ui.posCart?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    ui.clearCartButton.addEventListener('click', async function () {
        if (!cart.length) return;
        const approved = window.CashierDialog
            ? await window.CashierDialog.confirm({
                title: 'Clear cart?',
                message: 'Remove all products from the current sale?',
                confirmText: 'Clear Cart',
                cancelText: 'Keep Items',
                tone: 'rose',
            })
            : true;
        if (!approved) return;
        cart = [];
        renderCart();
    });

    ui.cashTendered.addEventListener('input', calculateChange);
    ui.customerName.addEventListener('input', updateConfirmButton);

    document.querySelectorAll('.payment-button').forEach(function (button) {
        button.addEventListener('click', function () {
            selectedPaymentType = button.dataset.payment;

            document.querySelectorAll('.payment-button').forEach(function (item) {
                item.classList.remove('border-agri-500', 'bg-agri-50', 'text-agri-700');
                item.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
            });

            button.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');
            button.classList.add('border-agri-500', 'bg-agri-50', 'text-agri-700');

            if (selectedPaymentType === 'cash') {
                ui.cashPaymentFields.classList.remove('hidden');
                ui.accountPaymentFields.classList.add('hidden');
            } else {
                ui.cashPaymentFields.classList.add('hidden');
                ui.accountPaymentFields.classList.remove('hidden');
            }

            calculateChange();
        });
    });

    ui.confirmSaleButton.addEventListener('click', confirmSale);
    document.getElementById('newSaleButton').addEventListener('click', resetSale);

    window.addEventListener('online', function () { setOnlineUi(true); });
    window.addEventListener('offline', function () { setOnlineUi(false); });

    async function loadCatalog() {
        ui.productCatalogCount.textContent = products.length ? (products.length + ' products') : 'Loading…';
        if (!products.length) {
            renderQuickProducts();
        }

        const offlineApi = window.RplanterzOffline || {};
        const readOffline = typeof getOfflineProducts === 'function'
            ? getOfflineProducts
            : offlineApi.getOfflineProducts;

        if (typeof readOffline === 'function' && !products.length) {
            try {
                const offlineProducts = await readOffline();
                if (offlineProducts.length) setProducts(offlineProducts);
            } catch (e) {}
        }

        if (!navigator.onLine) {
            if (!products.length) {
                ui.productCatalogCount.textContent = '0 products';
                renderQuickProducts();
            }
            return;
        }

        try {
            const response = await fetch(routes.products, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            const data = await response.json().catch(function () { return {}; });
            if (response.ok && Array.isArray(data.products)) {
                setProducts(data.products);
            } else if (!products.length) {
                ui.productCatalogCount.textContent = '0 products';
                renderQuickProducts();
            }
        } catch (e) {
            if (!products.length) {
                ui.productCatalogCount.textContent = '0 products';
                renderQuickProducts();
            }
        }
    }

    setProducts(products);
    renderCart();
    setOnlineUi(navigator.onLine);
    loadCatalog();
})();
</script>
@endpush
