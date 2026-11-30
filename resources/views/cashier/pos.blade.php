<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Point of Sale | RPLANTERZ</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        agri: {
                            50: "#edf8ef",
                            100: "#d8efdc",
                            200: "#b5dfbd",
                            500: "#2e7d32",
                            600: "#24813a",
                            700: "#176b31",
                            800: "#104c29",
                            900: "#0a3820",
                        },
                    },

                    boxShadow: {
                        card: "0 5px 22px rgba(26, 61, 37, 0.07)",
                        sidebar: "8px 0 28px rgba(7, 39, 22, 0.14)",
                    },
                },
            },
        };
    </script>

    <style>
        body {
            min-width: 320px;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5d1;
            border-radius: 999px;
        }

        .sidebar-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 999px;
        }

        .scanner-grid {
            background-image:
                linear-gradient(rgba(46, 125, 50, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(46, 125, 50, 0.035) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>

<body class="bg-[#f3f6f3] font-sans text-slate-800">
    @php
        $currentUser = auth()->user();
        $displayName = $currentUser?->name ?? 'Maria Cruz';
        $displayRole = ucfirst(strtolower($currentUser?->role ?? 'Cashier'));
        $initials =
            collect(explode(' ', trim($displayName)))
                ->filter()
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->take(2)
                ->implode('') ?:
            'MC';
    @endphp

    <div class="min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <button id="sidebarBackdrop" type="button" aria-label="Close sidebar"
            class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></button>

        <!-- Sidebar -->
        <aside id="sidebar"
            class="sidebar-scrollbar fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col overflow-y-auto bg-[#0e472a] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">
            <!-- Brand -->
            <div class="flex min-h-[84px] items-center gap-3 border-b border-white/10 px-5">
                <span class="grid h-11 w-11 flex-none place-items-center rounded-full bg-white/10 text-[#8cda9a]">
                    <i data-lucide="leaf" class="h-7 w-7"></i>
                </span>

                <span>
                    <strong class="block text-lg font-extrabold tracking-[0.05em]">
                        RPLANTERZ
                    </strong>

                    <small class="mt-1 block text-[11px] text-white/60">
                        RBS Planterz Agri-Supply
                    </small>
                </span>

                <button id="closeSidebar" type="button" aria-label="Close sidebar"
                    class="ml-auto grid h-9 w-9 place-items-center rounded-lg text-white/70 hover:bg-white/10 hover:text-white lg:hidden">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Cashier Menu -->
            <nav class="flex-1 px-3 pb-6 pt-7">
                <p class="mb-3 px-3 text-[11px] font-extrabold tracking-[0.15em] text-[#85bd91]">
                    CASHIER MENU
                </p>

                <a href="{{ route('cashier.pos') }}"
                    class="flex min-h-12 items-center gap-3 rounded-lg bg-[#2e7d32] px-4 text-sm font-bold text-white">
                    <i data-lucide="credit-card" class="h-5 w-5"></i>
                    Point of Sale
                </a>

                <a href="#"
                    class="mt-2 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="history" class="h-5 w-5"></i>
                    Sales History
                </a>

                <a href="#"
                    class="mt-1 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="rotate-ccw" class="h-5 w-5"></i>
                    Refunds
                </a>

                <a href="#"
                    class="mt-1 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="philippine-peso" class="h-5 w-5"></i>
                    Expenses
                </a>

                <a href="#"
                    class="mt-1 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="clock-3" class="h-5 w-5"></i>
                    Daily Gross Profit
                </a>

                <a href="#"
                    class="mt-1 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                    Pending Sync

                    <span
                        class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                        3
                    </span>
                </a>

                <a href="#"
                    class="mt-1 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="message-square-text" class="h-5 w-5"></i>
                    Notifications

                    <span
                        class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                        5
                    </span>
                </a>
            </nav>

            <!-- Offline Status -->
            <div class="p-4">
                <div class="rounded-xl border border-white/20 bg-white/5 p-4">
                    <div class="flex items-center gap-3">
                        <span class="relative flex h-3 w-3">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-50"></span>

                            <span class="relative inline-flex h-3 w-3 rounded-full bg-amber-400"></span>
                        </span>

                        <span>
                            <strong class="block text-sm">
                                Working offline
                            </strong>

                            <small class="mt-1 block text-[11px] text-white/55">
                                3 sales waiting to sync
                            </small>
                        </span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Application -->
        <div class="min-h-screen lg:ml-[270px]">

            <!-- Header -->
            <header
                class="sticky top-0 z-30 flex min-h-[84px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button id="openSidebar" type="button" aria-label="Open sidebar"
                    class="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-slate-700 lg:hidden">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">
                        Point of Sale
                    </h1>

                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                        Process customer purchases.
                    </p>
                </div>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">
                    <span class="hidden rounded-full bg-agri-50 px-4 py-2 text-xs font-bold text-agri-700 md:block">
                        Kabacan Branch
                    </span>

                    <span
                        class="hidden items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700 sm:flex">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Offline · 3 pending sync
                    </span>

                    <button type="button" aria-label="Notifications"
                        class="relative grid h-10 w-10 place-items-center rounded-full border border-slate-200 text-slate-600">
                        <i data-lucide="bell" class="h-5 w-5"></i>

                        <span
                            class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white">
                            5
                        </span>
                    </button>

                    <div class="flex items-center gap-3 rounded-lg">
                        <span
                            class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">
                            {{ $initials }}
                        </span>

                        <span class="hidden text-left sm:block">
                            <strong class="block text-xs text-slate-800">
                                {{ $displayName }}
                            </strong>

                            <small class="mt-1 block text-[10px] text-slate-500">
                                {{ $displayRole }}
                            </small>
                        </span>
                    </div>

                    <button id="cashierLogoutButton" type="button"
                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                            Log Out
                    </button>
                </div>
            </header>

            @if (session('success'))
                <div
                    class="mx-4 mt-4 rounded-xl border border-green-300 bg-green-50 px-4 py-3 text-xs font-semibold text-green-700 sm:mx-6 sm:text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Offline Warning -->
            <section
                class="flex min-h-[58px] items-center gap-3 border-b border-amber-200 bg-amber-50 px-4 text-amber-800 sm:px-6 lg:px-8">
                <span class="grid h-9 w-9 flex-none place-items-center rounded-full bg-amber-100">
                    <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                </span>

                <p class="text-xs font-semibold sm:text-sm">
                    <strong>You are offline.</strong>
                    Sales will be saved on this device and synced automatically.
                </p>

                <small class="ml-auto hidden text-xs text-amber-700 md:block">
                    Last online: 10:42 AM
                </small>
            </section>

            <!-- POS Workspace -->
            <main class="p-4 sm:p-6">

                <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.45fr)_minmax(440px,1fr)]">

                    <!-- Product Entry Panel -->
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:p-6">
                        <!-- Heading -->
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.15em] text-agri-600">
                                    Product Entry
                                </p>

                                <h2 class="mt-2 text-xl font-extrabold text-slate-900">
                                    Scan or search a product
                                </h2>
                            </div>

                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">
                                1,248 products
                            </span>
                        </div>

                        <!-- Scanner -->
                        <div class="mt-6 rounded-xl border border-slate-200 bg-[#f8faf8] p-4">
                            <div
                                class="scanner-grid relative flex min-h-[300px] flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-agri-200 bg-white">
                                <!-- Scanner Corners -->
                                <span
                                    class="absolute left-5 top-5 h-8 w-8 border-l-2 border-t-2 border-agri-700"></span>

                                <span
                                    class="absolute right-5 top-5 h-8 w-8 border-r-2 border-t-2 border-agri-700"></span>

                                <span
                                    class="absolute bottom-5 left-5 h-8 w-8 border-b-2 border-l-2 border-agri-700"></span>

                                <span
                                    class="absolute bottom-5 right-5 h-8 w-8 border-b-2 border-r-2 border-agri-700"></span>

                                <span class="grid h-16 w-16 place-items-center rounded-full bg-agri-50 text-agri-600">
                                    <i data-lucide="camera" class="h-8 w-8"></i>
                                </span>

                                <h3 class="mt-5 text-lg font-bold text-slate-800">
                                    Camera barcode scanner
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Use your device camera to scan a product barcode.
                                </p>
                            </div>

                            <button id="startScanner" type="button"
                                class="mt-4 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-agri-500 text-sm font-bold text-white transition hover:bg-agri-600">
                                <i data-lucide="camera" class="h-5 w-5"></i>
                                Start Scan
                            </button>
                        </div>

                        <!-- Divider -->
                        <div class="my-6 flex items-center gap-4">
                            <span class="h-px flex-1 bg-slate-200"></span>

                            <span class="text-xs font-bold uppercase text-slate-400">
                                or
                            </span>

                            <span class="h-px flex-1 bg-slate-200"></span>
                        </div>

                        <!-- Product Search -->
                        <form id="productSearchForm">
                            <label for="productSearch" class="mb-2 block text-sm font-bold text-slate-700">
                                Search or enter barcode manually
                            </label>

                            <div class="flex flex-col gap-3 sm:flex-row">
                                <div class="relative flex-1">
                                    <i data-lucide="search"
                                        class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i>

                                    <input id="productSearch" type="text" placeholder="Product name or barcode"
                                        class="h-12 w-full rounded-lg border border-slate-300 bg-white pl-12 pr-4 text-sm outline-none transition focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                                </div>

                                <button type="submit"
                                    class="h-12 rounded-lg bg-agri-100 px-6 text-sm font-bold text-agri-800 transition hover:bg-agri-200">
                                    Add Product
                                </button>
                            </div>

                            <p class="mt-2 text-xs text-slate-400">
                                Press Enter to add the exact barcode match.
                            </p>
                        </form>

                        <!-- Demo Products -->
                        <div class="mt-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-700">
                                    Quick products
                                </h3>

                                <span class="text-xs text-slate-400">
                                    Select to add
                                </span>
                            </div>

                            <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <button type="button" data-product-id="fertilizer"
                                    class="quick-product rounded-xl border border-slate-200 p-4 text-left transition hover:border-agri-300 hover:bg-agri-50">
                                    <strong class="block text-sm text-slate-800">
                                        Complete Fertilizer
                                    </strong>

                                    <span class="mt-1 block text-xs text-slate-500">
                                        14-14-14 · 50 kg
                                    </span>

                                    <span class="mt-3 block text-sm font-extrabold text-agri-700">
                                        ₱1,680.00
                                    </span>
                                </button>

                                <button type="button" data-product-id="corn"
                                    class="quick-product rounded-xl border border-slate-200 p-4 text-left transition hover:border-agri-300 hover:bg-agri-50">
                                    <strong class="block text-sm text-slate-800">
                                        Hybrid Corn Seeds
                                    </strong>

                                    <span class="mt-1 block text-xs text-slate-500">
                                        5 kg pack
                                    </span>

                                    <span class="mt-3 block text-sm font-extrabold text-agri-700">
                                        ₱1,250.00
                                    </span>
                                </button>

                                <button type="button" data-product-id="herbicide"
                                    class="quick-product rounded-xl border border-slate-200 p-4 text-left transition hover:border-agri-300 hover:bg-agri-50">
                                    <strong class="block text-sm text-slate-800">
                                        Herbicide 480SL
                                    </strong>

                                    <span class="mt-1 block text-xs text-slate-500">
                                        1 liter bottle
                                    </span>

                                    <span class="mt-3 block text-sm font-extrabold text-agri-700">
                                        ₱385.00
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Quick Tip -->
                        <div class="mt-6 border-l-4 border-agri-500 bg-[#f4f8f4] p-4">
                            <strong class="block text-sm text-slate-700">
                                Quick tip
                            </strong>

                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                You can use a USB barcode scanner at any time. Keep this
                                field selected and scan the product.
                            </p>
                        </div>
                    </section>

                    <!-- Cart Panel -->
                    <aside
                        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card xl:sticky xl:top-[108px]">
                        <!-- Cart Header -->
                        <div class="flex min-h-[86px] items-center justify-between border-b border-slate-200 px-5">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.15em] text-agri-600">
                                    Current Sale
                                </p>

                                <div class="mt-2 flex items-center gap-2">
                                    <h2 class="text-xl font-extrabold text-slate-900">
                                        Cart
                                    </h2>

                                    <span id="cartCount"
                                        class="grid h-7 min-w-7 place-items-center rounded-full bg-agri-50 px-2 text-xs font-extrabold text-agri-700">
                                        0
                                    </span>
                                </div>
                            </div>

                            <button id="clearCartButton" type="button"
                                class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                Clear Cart
                            </button>
                        </div>

                        <!-- Cart Items -->
                        <div id="cartItems"
                            class="custom-scrollbar max-h-[430px] divide-y divide-slate-200 overflow-y-auto"></div>

                        <!-- Empty Cart -->
                        <div id="emptyCart"
                            class="hidden min-h-[260px] flex-col items-center justify-center p-8 text-center">
                            <span class="grid h-16 w-16 place-items-center rounded-full bg-slate-100 text-slate-400">
                                <i data-lucide="shopping-cart" class="h-8 w-8"></i>
                            </span>

                            <h3 class="mt-4 text-lg font-bold text-slate-700">
                                Your cart is empty
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                Scan or search for a product to begin a sale.
                            </p>
                        </div>

                        <!-- Payment Area -->
                        <div class="border-t border-slate-200 bg-[#fbfcfb] p-5">

                            <!-- Total -->
                            <div class="flex items-end justify-between gap-4">
                                <div>
                                    <p class="text-xs font-extrabold uppercase tracking-[0.12em] text-agri-700">
                                        Total Amount Due
                                    </p>

                                    <strong id="totalAmount"
                                        class="mt-2 block text-3xl font-extrabold text-[#064d2a]">
                                        ₱0.00
                                    </strong>
                                </div>

                                <span id="totalItems" class="text-xs font-semibold text-slate-400">
                                    0 items
                                </span>
                            </div>

                            <!-- Payment Type -->
                            <div class="mt-5">
                                <p class="mb-2 text-sm font-bold text-slate-700">
                                    Payment type
                                </p>

                                <div class="grid grid-cols-2 gap-3">
                                    <button id="cashPaymentButton" type="button"
                                        class="payment-button flex h-12 items-center justify-center gap-2 rounded-lg border-2 border-agri-500 bg-agri-50 text-sm font-bold text-agri-700"
                                        data-payment="cash">
                                        <i data-lucide="philippine-peso" class="h-5 w-5"></i>
                                        Cash
                                    </button>

                                    <button id="accountPaymentButton" type="button"
                                        class="payment-button flex h-12 items-center justify-center gap-2 rounded-lg border-2 border-slate-200 bg-white text-sm font-bold text-slate-600"
                                        data-payment="account">
                                        <i data-lucide="user-round" class="h-5 w-5"></i>
                                        On Account
                                    </button>
                                </div>
                            </div>

                            <!-- Cash Payment Fields -->
                            <div id="cashPaymentFields" class="mt-5">
                                <label for="cashTendered" class="mb-2 block text-sm font-bold text-slate-700">
                                    Cash Tendered
                                </label>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="relative">
                                        <span
                                            class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-500">
                                            ₱
                                        </span>

                                        <input id="cashTendered" type="number" min="0" step="0.01"
                                            value="6000"
                                            class="h-12 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-4 text-sm font-bold outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                                    </div>

                                    <div class="flex h-12 items-center justify-between rounded-lg bg-agri-50 px-4">
                                        <span class="text-xs font-semibold text-slate-500">
                                            Change
                                        </span>

                                        <strong id="changeAmount" class="text-sm text-agri-700">
                                            ₱0.00
                                        </strong>
                                    </div>
                                </div>

                                <p id="cashWarning" class="mt-2 hidden text-xs font-semibold text-red-600">
                                    The cash tendered is less than the total amount due.
                                </p>
                            </div>

                            <!-- Account Payment Fields -->
                            <div id="accountPaymentFields" class="mt-5 hidden">
                                <label for="customerName" class="mb-2 block text-sm font-bold text-slate-700">
                                    Customer account
                                </label>

                                <div class="relative">
                                    <i data-lucide="user-round"
                                        class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i>

                                    <input id="customerName" type="text" placeholder="Search customer name"
                                        class="h-12 w-full rounded-lg border border-slate-300 bg-white pl-12 pr-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                                </div>
                            </div>

                            <!-- Confirm Sale -->
                            <button id="confirmSaleButton" type="button"
                                class="mt-5 flex h-14 w-full items-center justify-center gap-3 rounded-lg bg-agri-500 text-sm font-bold text-white transition hover:bg-agri-600 disabled:cursor-not-allowed disabled:opacity-50">
                                Confirm Sale
                                <i data-lucide="arrow-right" class="h-5 w-5"></i>
                            </button>

                            <p
                                class="mt-3 flex items-center justify-center gap-2 text-center text-[11px] text-slate-400">
                                <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
                                This sale will be saved to this device until you are online.
                            </p>
                        </div>
                    </aside>
                </div>
            </main>
        </div>
    </div>

    <!-- Scanner Modal -->
    <div id="scannerModal"
        class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
        <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">
                        Barcode Scanner
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Camera integration placeholder
                    </p>
                </div>

                <button id="closeScanner" type="button" aria-label="Close scanner"
                    class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-600">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <div
                class="mt-5 flex min-h-[300px] flex-col items-center justify-center rounded-xl bg-slate-900 text-white">
                <i data-lucide="camera" class="h-14 w-14 text-white/70"></i>

                <p class="mt-4 text-sm text-white/70">
                    Connect this section to your barcode camera library.
                </p>
            </div>
        </div>
    </div>

    <!-- Sale Success Modal -->
    <div id="successModal"
        class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 text-center shadow-2xl">
            <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-green-50 text-green-600">
                <i data-lucide="circle-check" class="h-11 w-11"></i>
            </span>

            <h2 class="mt-5 text-2xl font-extrabold text-slate-900">
                Sale Completed
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                The transaction was saved successfully and will be synchronized
                when the system is online.
            </p>

            <strong id="receiptTotal" class="mt-5 block text-2xl text-agri-700">
                ₱0.00
            </strong>

            <button id="newSaleButton" type="button"
                class="mt-6 h-12 w-full rounded-lg bg-agri-500 text-sm font-bold text-white hover:bg-agri-600">
                Start New Sale
            </button>
        </div>
    </div>

    <div id="cashierLogoutModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
        <section role="dialog" aria-modal="true" aria-labelledby="cashierLogoutTitle" class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-amber-50 text-amber-600"><i data-lucide="receipt" class="h-8 w-8"></i></span>
            <h2 id="cashierLogoutTitle" class="mt-5 text-2xl font-extrabold text-slate-900">Clocking out already?</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">Wrap up your sales and make sure pending transactions are saved before you leave the counter.</p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <button id="cancelCashierLogout" type="button" class="h-11 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Back to checkout</button>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="h-11 w-full rounded-xl bg-amber-600 text-sm font-bold text-white hover:bg-amber-700">End my shift</button></form>
            </div>
        </section>
    </div>

    <script>
        lucide.createIcons();
        const cashierLogoutModal = document.getElementById("cashierLogoutModal");
        document.getElementById("cashierLogoutButton").addEventListener("click", () => {
            cashierLogoutModal.classList.remove("hidden");
            cashierLogoutModal.classList.add("flex");
        });
        document.getElementById("cancelCashierLogout").addEventListener("click", () => {
            cashierLogoutModal.classList.add("hidden");
            cashierLogoutModal.classList.remove("flex");
        });

        const products = {
            fertilizer: {
                id: "fertilizer",
                name: "Complete Fertilizer 14-14-14",
                description: "50 kg bag",
                price: 1680,
                stock: 25,
            },

            corn: {
                id: "corn",
                name: "Hybrid Corn Seeds",
                description: "5 kg pack",
                price: 1250,
                stock: 6,
                lowStock: true,
            },

            herbicide: {
                id: "herbicide",
                name: "Herbicide 480SL",
                description: "1 liter bottle",
                price: 385,
                stock: 18,
            },
        };

        let cart = [{
                ...products.fertilizer,
                quantity: 1,
            },

            {
                ...products.corn,
                quantity: 2,
            },

            {
                ...products.herbicide,
                quantity: 1,
            },
        ];

        let selectedPaymentType = "cash";

        const pesoFormatter =
            new Intl.NumberFormat("en-PH", {
                style: "currency",
                currency: "PHP",
                minimumFractionDigits: 2,
            });

        const sidebar =
            document.getElementById("sidebar");

        const sidebarBackdrop =
            document.getElementById("sidebarBackdrop");

        const openSidebar =
            document.getElementById("openSidebar");

        const closeSidebar =
            document.getElementById("closeSidebar");

        const cartItems =
            document.getElementById("cartItems");

        const emptyCart =
            document.getElementById("emptyCart");

        const cartCount =
            document.getElementById("cartCount");

        const totalItems =
            document.getElementById("totalItems");

        const totalAmount =
            document.getElementById("totalAmount");

        const cashTendered =
            document.getElementById("cashTendered");

        const changeAmount =
            document.getElementById("changeAmount");

        const cashWarning =
            document.getElementById("cashWarning");

        const clearCartButton =
            document.getElementById("clearCartButton");

        const confirmSaleButton =
            document.getElementById("confirmSaleButton");

        const cashPaymentFields =
            document.getElementById("cashPaymentFields");

        const accountPaymentFields =
            document.getElementById("accountPaymentFields");

        const customerName =
            document.getElementById("customerName");

        const successModal =
            document.getElementById("successModal");

        const receiptTotal =
            document.getElementById("receiptTotal");

        function showSidebar() {
            sidebar.classList.remove("-translate-x-full");
            sidebarBackdrop.classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        }

        function hideSidebar() {
            sidebar.classList.add("-translate-x-full");
            sidebarBackdrop.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        }

        openSidebar.addEventListener("click", showSidebar);
        closeSidebar.addEventListener("click", hideSidebar);
        sidebarBackdrop.addEventListener("click", hideSidebar);

        function calculateTotal() {
            return cart.reduce(function(total, product) {
                return total + product.price * product.quantity;
            }, 0);
        }

        function calculateTotalItems() {
            return cart.reduce(function(total, product) {
                return total + product.quantity;
            }, 0);
        }

        function calculateChange() {
            const total = calculateTotal();
            const cash = Number(cashTendered.value) || 0;
            const change = cash - total;

            changeAmount.textContent =
                pesoFormatter.format(Math.max(change, 0));

            if (
                selectedPaymentType === "cash" &&
                cart.length > 0 &&
                cash < total
            ) {
                cashWarning.classList.remove("hidden");
            } else {
                cashWarning.classList.add("hidden");
            }

            updateConfirmButton();
        }

        function updateConfirmButton() {
            const total = calculateTotal();
            const cash = Number(cashTendered.value) || 0;

            if (cart.length === 0) {
                confirmSaleButton.disabled = true;
                return;
            }

            if (
                selectedPaymentType === "cash" &&
                cash < total
            ) {
                confirmSaleButton.disabled = true;
                return;
            }

            if (
                selectedPaymentType === "account" &&
                !customerName.value.trim()
            ) {
                confirmSaleButton.disabled = true;
                return;
            }

            confirmSaleButton.disabled = false;
        }

        function renderCart() {
            cartItems.innerHTML = "";

            const total = calculateTotal();
            const itemCount = calculateTotalItems();

            cartCount.textContent = itemCount;
            totalItems.textContent =
                itemCount + (itemCount === 1 ? " item" : " items");

            totalAmount.textContent =
                pesoFormatter.format(total);

            if (cart.length === 0) {
                cartItems.classList.add("hidden");

                emptyCart.classList.remove("hidden");
                emptyCart.classList.add("flex");
            } else {
                cartItems.classList.remove("hidden");

                emptyCart.classList.add("hidden");
                emptyCart.classList.remove("flex");
            }

            cart.forEach(function(product) {
                const productTotal =
                    product.price * product.quantity;

                const productElement =
                    document.createElement("article");

                productElement.className =
                    "p-5";

                productElement.innerHTML = `
          <div class="flex items-start gap-4">
            <div class="min-w-0 flex-1">
              <strong class="block text-sm font-extrabold text-slate-800 sm:text-base">
                ${product.name}
              </strong>

              <p class="mt-1 text-xs text-slate-500">
                ${product.description}
              </p>

              ${
                product.lowStock
                  ? `
                        <span class="mt-2 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">
                          Low stock · ${product.stock} left
                        </span>
                      `
                  : ""
              }
            </div>

            <button
              type="button"
              data-remove-id="${product.id}"
              aria-label="Remove ${product.name}"
              class="remove-product grid h-8 w-8 flex-none place-items-center rounded-full bg-slate-50 text-slate-400 transition hover:bg-red-50 hover:text-red-600"
            >
              <i data-lucide="x" class="h-4 w-4"></i>
            </button>
          </div>

          <div class="mt-4 flex items-end justify-between gap-4">
            <div class="flex h-10 items-center overflow-hidden rounded-lg border border-slate-300">
              <button
                type="button"
                data-decrease-id="${product.id}"
                class="decrease-quantity grid h-full w-10 place-items-center text-slate-600 transition hover:bg-slate-100"
              >
                <i data-lucide="minus" class="h-4 w-4"></i>
              </button>

              <span class="grid h-full min-w-11 place-items-center border-x border-slate-300 px-3 text-sm font-extrabold text-slate-800">
                ${product.quantity}
              </span>

              <button
                type="button"
                data-increase-id="${product.id}"
                class="increase-quantity grid h-full w-10 place-items-center text-slate-600 transition hover:bg-slate-100"
              >
                <i data-lucide="plus" class="h-4 w-4"></i>
              </button>
            </div>

            <div class="text-right">
              <small class="block text-[10px] text-slate-400">
                ${pesoFormatter.format(product.price)} each
              </small>

              <strong class="mt-1 block text-lg text-slate-900">
                ${pesoFormatter.format(productTotal)}
              </strong>
            </div>
          </div>
        `;

                cartItems.appendChild(productElement);
            });

            lucide.createIcons();
            bindCartButtons();
            calculateChange();
        }

        function bindCartButtons() {
            document
                .querySelectorAll(".increase-quantity")
                .forEach(function(button) {
                    button.addEventListener("click", function() {
                        const product =
                            cart.find(function(item) {
                                return item.id === button.dataset.increaseId;
                            });

                        if (
                            product &&
                            product.quantity < product.stock
                        ) {
                            product.quantity += 1;
                            renderCart();
                        }
                    });
                });

            document
                .querySelectorAll(".decrease-quantity")
                .forEach(function(button) {
                    button.addEventListener("click", function() {
                        const product =
                            cart.find(function(item) {
                                return item.id === button.dataset.decreaseId;
                            });

                        if (!product) {
                            return;
                        }

                        if (product.quantity > 1) {
                            product.quantity -= 1;
                        } else {
                            cart = cart.filter(function(item) {
                                return item.id !== product.id;
                            });
                        }

                        renderCart();
                    });
                });

            document
                .querySelectorAll(".remove-product")
                .forEach(function(button) {
                    button.addEventListener("click", function() {
                        cart = cart.filter(function(item) {
                            return item.id !== button.dataset.removeId;
                        });

                        renderCart();
                    });
                });
        }

        function addProduct(productId) {
            const selectedProduct =
                products[productId];

            if (!selectedProduct) {
                return;
            }

            const existingProduct =
                cart.find(function(item) {
                    return item.id === productId;
                });

            if (existingProduct) {
                if (
                    existingProduct.quantity <
                    existingProduct.stock
                ) {
                    existingProduct.quantity += 1;
                }
            } else {
                cart.push({
                    ...selectedProduct,
                    quantity: 1,
                });
            }

            renderCart();
        }

        document
            .querySelectorAll(".quick-product")
            .forEach(function(button) {
                button.addEventListener("click", function() {
                    addProduct(button.dataset.productId);
                });
            });

        const productSearchForm =
            document.getElementById("productSearchForm");

        const productSearch =
            document.getElementById("productSearch");

        productSearchForm.addEventListener(
            "submit",
            function(event) {
                event.preventDefault();

                const searchValue =
                    productSearch.value
                    .trim()
                    .toLowerCase();

                if (!searchValue) {
                    productSearch.focus();
                    return;
                }

                const matchingProduct =
                    Object.values(products).find(
                        function(product) {
                            return (
                                product.name
                                .toLowerCase()
                                .includes(searchValue) ||
                                product.id.includes(searchValue)
                            );
                        }
                    );

                if (matchingProduct) {
                    addProduct(matchingProduct.id);
                    productSearch.value = "";
                } else {
                    window.alert(
                        "No matching product was found."
                    );
                }
            }
        );

        clearCartButton.addEventListener(
            "click",
            function() {
                if (cart.length === 0) {
                    return;
                }

                const confirmed =
                    window.confirm(
                        "Remove all products from the cart?"
                    );

                if (confirmed) {
                    cart = [];
                    renderCart();
                }
            }
        );

        cashTendered.addEventListener(
            "input",
            calculateChange
        );

        customerName.addEventListener(
            "input",
            updateConfirmButton
        );

        document
            .querySelectorAll(".payment-button")
            .forEach(function(button) {
                button.addEventListener("click", function() {
                    selectedPaymentType =
                        button.dataset.payment;

                    document
                        .querySelectorAll(".payment-button")
                        .forEach(function(item) {
                            item.classList.remove(
                                "border-agri-500",
                                "bg-agri-50",
                                "text-agri-700"
                            );

                            item.classList.add(
                                "border-slate-200",
                                "bg-white",
                                "text-slate-600"
                            );
                        });

                    button.classList.remove(
                        "border-slate-200",
                        "bg-white",
                        "text-slate-600"
                    );

                    button.classList.add(
                        "border-agri-500",
                        "bg-agri-50",
                        "text-agri-700"
                    );

                    if (selectedPaymentType === "cash") {
                        cashPaymentFields.classList.remove("hidden");
                        accountPaymentFields.classList.add("hidden");
                    } else {
                        cashPaymentFields.classList.add("hidden");
                        accountPaymentFields.classList.remove("hidden");
                    }

                    calculateChange();
                    updateConfirmButton();
                });
            });

        confirmSaleButton.addEventListener(
            "click",
            function() {
                if (confirmSaleButton.disabled) {
                    return;
                }

                const total = calculateTotal();

                receiptTotal.textContent =
                    pesoFormatter.format(total);

                successModal.classList.remove("hidden");
                successModal.classList.add("flex");

                document.body.classList.add("overflow-hidden");
            }
        );

        document
            .getElementById("newSaleButton")
            .addEventListener("click", function() {
                cart = [];

                cashTendered.value = "0";
                customerName.value = "";

                successModal.classList.add("hidden");
                successModal.classList.remove("flex");

                document.body.classList.remove("overflow-hidden");

                renderCart();
            });

        const scannerModal =
            document.getElementById("scannerModal");

        document
            .getElementById("startScanner")
            .addEventListener("click", function() {
                scannerModal.classList.remove("hidden");
                scannerModal.classList.add("flex");

                document.body.classList.add("overflow-hidden");
            });

        document
            .getElementById("closeScanner")
            .addEventListener("click", function() {
                scannerModal.classList.add("hidden");
                scannerModal.classList.remove("flex");

                document.body.classList.remove("overflow-hidden");
            });

        renderCart();
    </script>

</body>

</html>
