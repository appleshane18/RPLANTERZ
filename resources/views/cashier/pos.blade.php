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
        display: none !important;
    }
</style>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@section('content')
<section id="offlineBanner"
    class="hidden min-h-[58px] items-center gap-3 border-b border-amber-200 bg-amber-50 px-4 text-amber-800 sm:px-6 lg:px-8">
    <span class="grid h-9 w-9 flex-none place-items-center rounded-full bg-amber-100">
        <i data-lucide="refresh-cw" class="h-5 w-5"></i>
    </span>
    <p class="text-xs font-semibold sm:text-sm">
        <strong>You are offline.</strong>
        Sales will be saved on this device and synced automatically.
    </p>
</section>

<main class="page-shell p-4 sm:p-6">
    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.45fr)_minmax(440px,1fr)]">
        <section class="soft-card p-5 sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="section-kicker">Product Entry</p>
                    <h2 class="mt-2 text-xl font-extrabold text-slate-900">Scan or search a product</h2>
                </div>
                <span id="productCatalogCount" class="chip chip-slate">
                    0 products
                </span>
            </div>

            <div class="mt-6 rounded-xl border border-slate-200 bg-[#f8faf8] p-4">
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <span class="chip chip-green">In-app camera scanner</span>
                    <span id="usbScannerStatus" class="chip chip-slate">
                        USB scanner optional
                    </span>
                </div>

                <div class="scanner-grid relative flex min-h-[240px] flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-agri-200 bg-white px-4 text-center">
                    <span class="absolute left-5 top-5 h-8 w-8 border-l-2 border-t-2 border-agri-700"></span>
                    <span class="absolute right-5 top-5 h-8 w-8 border-r-2 border-t-2 border-agri-700"></span>
                    <span class="absolute bottom-5 left-5 h-8 w-8 border-b-2 border-l-2 border-agri-700"></span>
                    <span class="absolute bottom-5 right-5 h-8 w-8 border-b-2 border-r-2 border-agri-700"></span>

                    <span class="grid h-16 w-16 place-items-center rounded-full bg-agri-50 text-agri-600">
                        <i data-lucide="camera" class="h-8 w-8"></i>
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-slate-800">Scan with camera</h3>
                    <p class="mt-2 max-w-md text-sm text-slate-500">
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

        <aside class="soft-card overflow-hidden xl:sticky xl:top-[108px]">
            <div class="flex min-h-[86px] items-center justify-between border-b border-slate-200 px-5">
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

            <div id="cartItems" class="custom-scrollbar max-h-[430px] divide-y divide-slate-200 overflow-y-auto"></div>

            <div id="emptyCart" class="flex min-h-[260px] flex-col items-center justify-center p-8 text-center">
                <span class="grid h-16 w-16 place-items-center rounded-full bg-slate-100 text-slate-400">
                    <i data-lucide="shopping-cart" class="h-8 w-8"></i>
                </span>
                <h3 class="mt-4 text-lg font-bold text-slate-700">Your cart is empty</h3>
                <p class="mt-2 text-sm text-slate-500">Scan or search for a product to begin a sale.</p>
            </div>

            <div class="border-t border-slate-200 bg-[#fbfcfb] p-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.12em] text-agri-700">Total Amount Due</p>
                        <strong id="totalAmount" class="mt-2 block text-3xl font-extrabold text-[#064d2a]">₱0.00</strong>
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

<div id="scannerModal"
    class="fixed inset-0 z-[75] hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
    <div class="w-full max-w-xl rounded-2xl bg-white p-5 shadow-2xl sm:p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">Barcode Scanner</p>
                <h2 class="mt-1 text-xl font-extrabold text-slate-900">Camera scan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Point your webcam or phone camera at the product barcode.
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

        <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-900">
            <div id="barcodeReader" class="min-h-[280px]"></div>
        </div>

        <p id="scannerStatus" class="mt-3 text-sm font-semibold text-slate-500">
            Camera is idle. Tap Start to begin scanning.
        </p>
        <p class="mt-2 text-xs text-slate-400">
            Tip: on phones, choose the rear camera for better barcode focus. HTTPS/localhost is required for camera access.
        </p>
    </div>
</div>

<div id="successModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 text-center shadow-2xl">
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
            <a id="viewReceiptButton" href="#" class="btn btn-outline-agri hidden w-full" target="_blank" rel="noopener">View / Print Receipt</a>
            <button id="printReceiptButton" type="button" class="btn btn-primary hidden w-full">
                <i data-lucide="printer" class="h-4 w-4"></i>
                Print Receipt
            </button>
            <button id="newSaleButton" type="button" class="btn btn-sky w-full">
                Start New Sale
            </button>
        </div>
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
        saleStatusHint: document.getElementById('saleStatusHint'),
        openScannerButton: document.getElementById('openScannerButton'),
        closeScannerButton: document.getElementById('closeScannerButton'),
        scannerModal: document.getElementById('scannerModal'),
        cameraSelect: document.getElementById('cameraSelect'),
        startCameraButton: document.getElementById('startCameraButton'),
        stopCameraButton: document.getElementById('stopCameraButton'),
        scannerStatus: document.getElementById('scannerStatus'),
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
            return product.stock > 0;
        }).slice(0, 9);

        if (inStock.length === 0) {
            ui.quickProducts.innerHTML = `
                <div class="sm:col-span-2 lg:col-span-3 rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                    No in-stock products available for this branch.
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
                        Stock: ${product.stock}
                    </span>
                </button>
            `;
        }).join('');

        lucide.createIcons();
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
            article.className = 'p-5';
            article.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm font-extrabold text-slate-800 sm:text-base">${escapeHtml(product.name)}</strong>
                        <p class="mt-1 text-xs text-slate-500">${escapeHtml(product.description || '')}</p>
                        ${product.lowStock ? `<span class="mt-2 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">Low stock · ${product.stock} left</span>` : ''}
                    </div>
                    <button type="button" data-remove-id="${product.product_id}"
                        class="remove-product grid h-8 w-8 flex-none place-items-center rounded-full bg-slate-50 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <div class="mt-4 flex items-end justify-between gap-4">
                    <div class="flex h-10 items-center overflow-hidden rounded-lg border border-slate-300">
                        <button type="button" data-decrease-id="${product.product_id}"
                            class="decrease-quantity grid h-full w-10 place-items-center text-slate-600 transition hover:bg-slate-100">
                            <i data-lucide="minus" class="h-4 w-4"></i>
                        </button>
                        <span class="grid h-full min-w-11 place-items-center border-x border-slate-300 px-3 text-sm font-extrabold text-slate-800">${product.quantity}</span>
                        <button type="button" data-increase-id="${product.product_id}"
                            class="increase-quantity grid h-full w-10 place-items-center text-slate-600 transition hover:bg-slate-100">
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

        lucide.createIcons();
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

    async function findProductByQuery(query) {
        const normalized = String(query || '').trim();
        if (!normalized) {
            return null;
        }

        const localExact = products.find(function (product) {
            return String(product.barcode) === normalized
                || String(product.product_id) === normalized;
        });

        if (localExact) {
            return localExact;
        }

        const localFuzzy = products.find(function (product) {
            return product.name.toLowerCase().includes(normalized.toLowerCase())
                || String(product.barcode || '').includes(normalized);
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
                setScannerStatus('Barcode detected: ' + normalized + '. Looking up...', 'success');
            }

            const product = await findProductByQuery(normalized);
            if (!product) {
                if (source === 'camera') {
                    setScannerStatus('No product found for barcode ' + normalized + '.', 'error');
                } else {
                    setFeedback('No matching product was found.', 'error');
                }
                return false;
            }

            const added = addProduct(product.product_id);
            if (added && source === 'camera') {
                setScannerStatus('Added ' + product.name + '. Keep scanning or close the camera.', 'success');
            }

            return added;
        } catch (error) {
            if (source === 'camera') {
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

    async function loadCameras() {
        if (typeof Html5Qrcode === 'undefined') {
            setScannerStatus('Scanner library failed to load.', 'error');
            return [];
        }

        try {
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
        ui.startCameraButton.disabled = false;
        ui.stopCameraButton.disabled = true;
        setScannerStatus('Camera stopped.', null);
    }

    async function startCameraScanner() {
        if (typeof Html5Qrcode === 'undefined') {
            setScannerStatus('Scanner library failed to load.', 'error');
            return;
        }

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode('barcodeReader');
        }

        if (isScannerRunning) {
            return;
        }

        const cameraId = ui.cameraSelect.value;
        if (!cameraId) {
            const cameras = await loadCameras();
            if (!cameras.length) {
                return;
            }
        }

        const selectedCameraId = ui.cameraSelect.value || preferredCameraId(await Html5Qrcode.getCameras());
        if (!selectedCameraId) {
            setScannerStatus('Select a camera first.', 'error');
            return;
        }

        ui.startCameraButton.disabled = true;
        setScannerStatus('Starting camera...', null);

        const scanConfig = {
            fps: 10,
            qrbox: function (viewfinderWidth, viewfinderHeight) {
                const width = Math.floor(viewfinderWidth * 0.85);
                const height = Math.floor(Math.min(180, viewfinderHeight * 0.45));
                return { width: width, height: height };
            },
            aspectRatio: 1.777,
        };

        if (typeof Html5QrcodeSupportedFormats !== 'undefined') {
            scanConfig.formatsToSupport = [
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E,
                Html5QrcodeSupportedFormats.CODE_128,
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
            // Ignore frame-level "not found" noise.
        };

        try {
            await html5QrCode.start(
                selectedCameraId,
                scanConfig,
                onScanSuccess,
                onScanFailure
            );

            isScannerRunning = true;
            ui.stopCameraButton.disabled = false;
            setScannerStatus('Scanning... point the camera at a barcode.', 'success');
        } catch (firstError) {
            try {
                // Mobile fallback if device IDs are unstable.
                await html5QrCode.start(
                    { facingMode: 'environment' },
                    scanConfig,
                    onScanSuccess,
                    onScanFailure
                );

                isScannerRunning = true;
                ui.stopCameraButton.disabled = false;
                setScannerStatus('Scanning with rear camera...', 'success');
            } catch (error) {
                ui.startCameraButton.disabled = false;
                ui.stopCameraButton.disabled = true;
                setScannerStatus(
                    (error && error.message)
                        || (firstError && firstError.message)
                        || 'Unable to start camera. Check browser permissions.',
                    'error'
                );
            }
        }
    }

    async function openScannerModal() {
        ui.scannerModal.classList.remove('hidden');
        ui.scannerModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        lucide.createIcons();

        const cameras = await loadCameras();
        if (cameras.length) {
            await startCameraScanner();
        }
    }

    async function closeScannerModal() {
        await stopCameraScanner();
        ui.scannerModal.classList.add('hidden');
        ui.scannerModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        ui.productSearch.focus();
    }

    function buildSalePayload() {
        return {
            items: cart.map(function (item) {
                return {
                    product_id: item.product_id,
                    quantity: item.quantity,
                };
            }),
            payment_method: selectedPaymentType === 'account' ? 'credit' : 'cash',
            cash_tendered: selectedPaymentType === 'cash' ? Number(ui.cashTendered.value || 0) : 0,
            customer_name: ui.customerName.value.trim() || null,
            customer_contact: ui.customerContact.value.trim() || null,
            discount_amount: 0,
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
        if (!navigator.onLine || typeof getPendingSales !== 'function') return;

        const pending = await getPendingSales();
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

    async function confirmSale() {
        if (ui.confirmSaleButton.disabled || isSubmitting) return;

        isSubmitting = true;
        updateConfirmButton();
        ui.confirmSaleButton.textContent = 'Saving...';

        const payload = buildSalePayload();

        try {
            if (!navigator.onLine) {
                const queued = await queueOfflineSale({
                    ...payload,
                    total_amount: calculateTotal(),
                });

                ui.successMessage.textContent = 'Sale saved on this device. It will sync when you are online.';
                ui.receiptNumber.textContent = 'Queued: ' + queued.client_uuid;
                ui.receiptTotal.textContent = pesoFormatter.format(calculateTotal());
                ui.viewReceiptButton.classList.add('hidden');
                ui.viewReceiptButton.removeAttribute('href');
                ui.printReceiptButton.classList.add('hidden');
                ui.successModal.classList.remove('hidden');
                ui.successModal.classList.add('flex');
                if (window.refreshCashierPendingCount) window.refreshCashierPendingCount();
            } else {
                const data = await submitSaleOnline(payload);
                if (data.products) setProducts(data.products);

                ui.successMessage.textContent = 'The transaction was saved and inventory was updated.';
                ui.receiptNumber.textContent = 'Receipt: ' + data.sale.receipt_number;
                ui.receiptTotal.textContent = pesoFormatter.format(data.sale.total_amount);
                ui.viewReceiptButton.href = routes.saleReceipt + '/' + data.sale.transaction_id;
                ui.viewReceiptButton.classList.remove('hidden');
                ui.printReceiptButton.classList.remove('hidden');
                ui.printReceiptButton.dataset.receiptUrl = routes.saleReceipt + '/' + data.sale.transaction_id;
                ui.successModal.classList.remove('hidden');
                ui.successModal.classList.add('flex');
            }

            document.body.classList.add('overflow-hidden');
        } catch (error) {
            window.alert(error.message || 'Sale failed.');
        } finally {
            isSubmitting = false;
            ui.confirmSaleButton.innerHTML = 'Confirm Sale <i data-lucide="arrow-right" class="h-5 w-5"></i>';
            lucide.createIcons();
            updateConfirmButton();
        }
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
        ui.printReceiptButton.classList.add('hidden');
        ui.printReceiptButton.removeAttribute('data-receipt-url');
        document.body.classList.remove('overflow-hidden');
        renderCart();
        ui.productSearch.focus();
    }

    ui.printReceiptButton?.addEventListener('click', function () {
        const url = ui.printReceiptButton.dataset.receiptUrl || ui.viewReceiptButton.getAttribute('href');
        if (!url || url === '#') return;
        window.open(url, '_blank', 'noopener');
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
        if (
            usbInputBuffer.length >= 6
            && elapsed > 0
            && elapsed < 120
        ) {
            markUsbScannerActive();
        }

        const added = await addProductFromCode(query, 'search');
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
    ui.stopCameraButton.addEventListener('click', stopCameraScanner);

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

    ui.clearCartButton.addEventListener('click', function () {
        if (!cart.length) return;
        if (window.confirm('Remove all products from the cart?')) {
            cart = [];
            renderCart();
        }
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

    setProducts(products);
    renderCart();
    setOnlineUi(navigator.onLine);

    if (!products.length && typeof getOfflineProducts === 'function') {
        getOfflineProducts().then(function (offlineProducts) {
            if (offlineProducts.length) setProducts(offlineProducts);
        }).catch(function () {});
    }
})();
</script>
@endpush
