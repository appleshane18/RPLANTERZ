<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Checker Dashboard | RPLANTERZ</title>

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
                        menu: "0 18px 50px rgba(15, 45, 25, 0.16)",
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
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.22);
            border-radius: 999px;
        }
    </style>
</head>

<body class="bg-[#f3f6f3] font-sans text-slate-800">
    @php
        $currentUser = auth()->user();
        $displayName = $currentUser?->name ?? 'Liza Mendoza';
        $firstName = explode(' ', trim($displayName))[0] ?? 'Checker';
        $displayEmail = $currentUser?->email ?? 'checker@rplanterz.com';
        $displayRole = ucfirst(strtolower($currentUser?->role ?? 'Checker'));
        $initials =
            collect(explode(' ', trim($displayName)))
                ->filter()
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->take(2)
                ->implode('') ?:
            'LM';
    @endphp

    <div class="min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <button id="sidebarBackdrop" type="button" aria-label="Close navigation"
            class="fixed inset-0 z-40 hidden bg-slate-950/45 backdrop-blur-sm lg:hidden"></button>

        <!-- Sidebar -->
        <aside id="sidebar"
            class="custom-scrollbar fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col overflow-y-auto bg-[#0d4729] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">

            <!-- Brand -->
            <div class="flex min-h-[82px] items-center gap-3 border-b border-white/10 px-5">
                <span class="grid h-11 w-11 flex-none place-items-center rounded-full bg-white/10 text-[#89d998]">
                    <i data-lucide="leaf" class="h-7 w-7"></i>
                </span>

                <span>
                    <strong class="block text-lg font-extrabold tracking-[0.06em]">
                        RPLANTERZ
                    </strong>

                    <small class="mt-1 block text-[10px] text-white/55">
                        RBS Planterz Agri-Supply
                    </small>
                </span>

                <button id="closeSidebar" type="button" aria-label="Close navigation"
                    class="ml-auto grid h-9 w-9 place-items-center rounded-lg bg-white/5 lg:hidden">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Checker Workspace -->
            <div class="mx-4 mt-5 rounded-xl border border-white/10 bg-white/5 p-3">
                <div class="flex items-center gap-3">
                    <span
                        class="grid h-11 w-11 place-items-center rounded-full bg-[#efbd47] text-xs font-extrabold text-[#173b23]">
                        {{ $initials }}
                    </span>

                    <span>
                        <strong class="block text-sm">
                            Checker Workspace
                        </strong>

                        <small class="mt-1 block text-[10px] text-white/50">
                            Kabacan inventory
                        </small>
                    </span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-6">

                <p class="mb-2 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">
                    INVENTORY CONTROL
                </p>

                <a href="{{ route('checker.inventory') }}"
                    class="flex min-h-11 items-center gap-3 rounded-lg bg-agri-500 px-3 text-sm font-semibold text-white">
                    <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                    Dashboard
                </a>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="package" class="h-5 w-5"></i>
                    Products
                </a>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="building-2" class="h-5 w-5"></i>
                    Supplier Purchases
                </a>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="activity" class="h-5 w-5"></i>
                    Stock Adjustments
                </a>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                    Stock Transfers

                    <span
                        class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                        3
                    </span>
                </a>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="barcode" class="h-5 w-5"></i>
                    Barcode Labels
                </a>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="boxes" class="h-5 w-5"></i>
                    Inventory Levels
                </a>

                <p class="mb-2 mt-6 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">
                    SYSTEM
                </p>

                <a href="#"
                    class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold text-white/70 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                    Sync Review
                </a>
            </nav>

            <!-- Sync Status -->
            <div class="m-4 rounded-xl border border-white/10 bg-white/5 p-4">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>

                        <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span>
                    </span>

                    <span>
                        <strong class="block text-xs">
                            Inventory synced
                        </strong>

                        <small class="mt-1 block text-[10px] text-white/45">
                            Last sync: 2 minutes ago
                        </small>
                    </span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="min-h-screen lg:ml-[270px]">

            <!-- Header -->
            <header
                class="sticky top-0 z-30 flex min-h-[82px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button id="openSidebar" type="button" aria-label="Open navigation"
                    class="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 bg-white lg:hidden">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">
                        Checker Dashboard
                    </h1>

                    <p class="mt-1 hidden text-sm text-slate-500 sm:block">
                        Monitor stock, verify inventory movements, and review branch
                        transfers.
                    </p>
                </div>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">

                    <!-- Branch Selector -->
                    <label
                        class="hidden h-10 items-center gap-2 rounded-full bg-agri-50 px-4 text-xs font-bold text-agri-700 md:flex">
                        <i data-lucide="building-2" class="h-4 w-4"></i>

                        <select id="branchSelector" class="cursor-pointer bg-transparent outline-none">
                            <option>Kabacan Branch</option>
                            <option>M'lang Branch</option>
                        </select>
                    </label>

                    <!-- Online Status -->
                    <span
                        class="hidden items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 sm:flex">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Online
                    </span>

                    <!-- Header Notifications -->
                    <button type="button" aria-label="Notifications"
                        class="relative grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-agri-200 hover:text-agri-600">
                        <i data-lucide="bell" class="h-5 w-5"></i>

                        <span
                            class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white">
                            4
                        </span>
                    </button>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileButton" type="button" aria-haspopup="menu" aria-expanded="false"
                            class="flex items-center gap-3 rounded-lg p-1.5 transition hover:bg-slate-100">
                            <span
                                class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">
                                {{ $initials }}
                            </span>

                            <span class="hidden text-left sm:block">
                                <strong id="headerProfileName" class="block text-xs text-slate-800">
                                    {{ $displayName }}
                                </strong>

                                <small class="mt-1 block text-[10px] text-slate-500">
                                    {{ $displayRole }}
                                </small>
                            </span>

                            <i id="profileChevron" data-lucide="chevron-down"
                                class="hidden h-4 w-4 text-slate-400 transition sm:block"></i>
                        </button>

                        <!-- Profile Menu -->
                        <div id="profileMenu" role="menu"
                            class="absolute right-0 top-[calc(100%+10px)] z-50 hidden w-64 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-menu">
                            <div class="border-b border-slate-100 p-4">
                                <strong id="menuProfileName" class="block text-sm text-slate-900">
                                    {{ $displayName }}
                                </strong>

                                <small id="menuProfileEmail" class="mt-1 block text-xs text-slate-500">
                                    {{ $displayEmail }}
                                </small>

                                <span
                                    class="mt-3 inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                    {{ $displayRole }} · Kabacan
                                </span>
                            </div>

                            <div class="p-2">
                                <button id="editProfileButton" type="button" role="menuitem"
                                    class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    <i data-lucide="user-round-pen" class="h-5 w-5 text-slate-500"></i>

                                    Edit Profile
                                </button>

                                <button id="accountSettingsButton" type="button" role="menuitem"
                                    class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    <i data-lucide="settings" class="h-5 w-5 text-slate-500"></i>

                                    Account Settings
                                </button>
                            </div>

                            <div class="border-t border-slate-100 p-2">
                                <button id="logoutButton" type="button" role="menuitem"
                                    class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-bold text-red-600 transition hover:bg-red-50">
                                    <i data-lucide="log-out" class="h-5 w-5"></i>
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard -->
            <main class="mx-auto max-w-[1500px] p-4 sm:p-6 lg:p-8">

                <!-- Welcome Panel -->
                <section
                    class="flex flex-col gap-5 rounded-2xl border border-agri-100 bg-gradient-to-r from-white to-agri-50 p-6 shadow-card sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.15em] text-agri-500">
                            {{ now()->format('l, F j, Y') }}
                        </p>

                        <h2 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                            Good afternoon, {{ $firstName }}.
                        </h2>

                        <p id="welcomeDescription" class="mt-2 text-sm leading-6 text-slate-500">
                            Here is today's inventory status for Kabacan Branch.
                        </p>
                    </div>

                    <a href="#"
                        class="flex h-12 items-center justify-center gap-2 rounded-lg bg-agri-500 px-5 text-sm font-bold text-white shadow-lg transition hover:bg-agri-600">
                        <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                        Review Stock Transfers
                    </a>
                </section>

                <!-- KPI Cards -->
                <section class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article
                        class="flex min-h-[130px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span
                            class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i data-lucide="package" class="h-6 w-6"></i>
                        </span>

                        <div>
                            <p class="text-sm font-semibold text-slate-500">
                                Products in Stock
                            </p>

                            <strong class="mt-2 block text-2xl font-extrabold text-slate-900">
                                438
                            </strong>

                            <small class="mt-2 block text-xs text-slate-400">
                                Across 26 categories
                            </small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[130px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span
                            class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-amber-50 text-amber-600">
                            <i data-lucide="triangle-alert" class="h-6 w-6"></i>
                        </span>

                        <div>
                            <p class="text-sm font-semibold text-slate-500">
                                Low-Stock Items
                            </p>

                            <strong class="mt-2 block text-2xl font-extrabold text-slate-900">
                                14
                            </strong>

                            <small class="mt-2 block text-xs text-amber-600">
                                5 require urgent restock
                            </small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[130px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-blue-50 text-blue-600">
                            <i data-lucide="refresh-cw" class="h-6 w-6"></i>
                        </span>

                        <div>
                            <p class="text-sm font-semibold text-slate-500">
                                Incoming Transfers
                            </p>

                            <strong class="mt-2 block text-2xl font-extrabold text-slate-900">
                                3
                            </strong>

                            <small class="mt-2 block text-xs text-blue-600">
                                2 arriving today
                            </small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[130px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-red-50 text-red-600">
                            <i data-lucide="clipboard-alert" class="h-6 w-6"></i>
                        </span>

                        <div>
                            <p class="text-sm font-semibold text-slate-500">
                                Needs Review
                            </p>

                            <strong class="mt-2 block text-2xl font-extrabold text-slate-900">
                                2
                            </strong>

                            <small class="mt-2 block text-xs text-red-600">
                                Stock discrepancies
                            </small>
                        </div>
                    </article>
                </section>

                <!-- Priority Tasks and Stock Health -->
                <section class="mt-5 grid gap-5 xl:grid-cols-[1.45fr_1fr]">

                    <!-- Priority Tasks -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">
                                    Today's Priorities
                                </p>

                                <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                                    Tasks requiring attention
                                </h3>
                            </div>

                            <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600">
                                5 open tasks
                            </span>
                        </div>

                        <div id="priorityTasks" class="divide-y divide-slate-100"></div>
                    </article>

                    <!-- Stock Health -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">
                                Branch Inventory
                            </p>

                            <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                                Stock health
                            </h3>
                        </div>

                        <div class="space-y-6 p-5">

                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-600">
                                        Healthy stock
                                    </span>

                                    <strong class="text-slate-800">
                                        382 products
                                    </strong>
                                </div>

                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[87%] rounded-full bg-emerald-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-600">
                                        Low stock
                                    </span>

                                    <strong class="text-slate-800">
                                        14 products
                                    </strong>
                                </div>

                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[10%] rounded-full bg-amber-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-600">
                                        Out of stock
                                    </span>

                                    <strong class="text-slate-800">
                                        8 products
                                    </strong>
                                </div>

                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full min-w-3 w-[3%] rounded-full bg-red-500"></div>
                                </div>
                            </div>

                            <div class="rounded-xl border border-agri-100 bg-agri-50 p-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="grid h-10 w-10 place-items-center rounded-full bg-white text-agri-500">
                                        <i data-lucide="boxes" class="h-5 w-5"></i>
                                    </span>

                                    <div>
                                        <small class="text-xs text-slate-500">
                                            Total inventory value
                                        </small>

                                        <strong class="mt-1 block text-xl text-agri-700">
                                            ₱1,738,518.00
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </section>

                <!-- Low Stock and Transfers -->
                <section class="mt-5 grid gap-5 xl:grid-cols-[1.2fr_1fr]">

                    <!-- Low Stock Products -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">
                                    Inventory Alert
                                </p>

                                <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                                    Low-stock products
                                </h3>
                            </div>

                            <a href="#" class="text-xs font-bold text-agri-500 hover:underline">
                                View inventory
                            </a>
                        </div>

                        <div id="lowStockProducts" class="divide-y divide-slate-100"></div>
                    </article>

                    <!-- Recent Transfers -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">
                                    Recent Movement
                                </p>

                                <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                                    Stock transfers
                                </h3>
                            </div>

                            <a href="#" class="text-xs font-bold text-agri-500 hover:underline">
                                View all
                            </a>
                        </div>

                        <div id="recentTransfers" class="divide-y divide-slate-100"></div>
                    </article>
                </section>

                <!-- Recent Activity and Notifications -->
                <section class="mt-5 grid gap-5 xl:grid-cols-[1.2fr_1fr]">

                    <!-- Recent Inventory Activity -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">
                                Inventory Activity
                            </p>

                            <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                                Recent updates
                            </h3>
                        </div>

                        <div class="divide-y divide-slate-100">

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-10 w-10 flex-none place-items-center rounded-xl bg-green-50 text-green-600">
                                    <i data-lucide="package-check" class="h-5 w-5"></i>
                                </span>

                                <span>
                                    <strong class="block text-sm text-slate-800">
                                        Supplier delivery received
                                    </strong>

                                    <small class="mt-1 block text-xs text-slate-400">
                                        PO-2026-00341 · 24 products added
                                    </small>
                                </span>

                                <small class="ml-auto text-[10px] text-slate-400">
                                    18 min
                                </small>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-10 w-10 flex-none place-items-center rounded-xl bg-blue-50 text-blue-600">
                                    <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                                </span>

                                <span>
                                    <strong class="block text-sm text-slate-800">
                                        Stock transfer completed
                                    </strong>

                                    <small class="mt-1 block text-xs text-slate-400">
                                        TRF-2026-0082 · Kabacan to M'lang
                                    </small>
                                </span>

                                <small class="ml-auto text-[10px] text-slate-400">
                                    1 hr
                                </small>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-10 w-10 flex-none place-items-center rounded-xl bg-amber-50 text-amber-600">
                                    <i data-lucide="clipboard-pen" class="h-5 w-5"></i>
                                </span>

                                <span>
                                    <strong class="block text-sm text-slate-800">
                                        Stock adjustment recorded
                                    </strong>

                                    <small class="mt-1 block text-xs text-slate-400">
                                        Premium Urea · Damaged inventory
                                    </small>
                                </span>

                                <small class="ml-auto text-[10px] text-slate-400">
                                    2 hrs
                                </small>
                            </div>
                        </div>
                    </article>

                    <!-- Notifications -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">
                                    Latest Updates
                                </p>

                                <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                                    Notifications
                                </h3>
                            </div>

                            <a href="#" class="text-xs font-bold text-agri-500 hover:underline">
                                View all
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">

                            <a href="#" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1 h-2.5 w-2.5 flex-none rounded-full bg-red-500"></span>

                                <span>
                                    <strong class="block text-sm text-slate-800">
                                        Transfer discrepancy detected
                                    </strong>

                                    <small class="mt-1 block text-xs text-slate-400">
                                        TRF-2026-0083 · 2 bags short
                                    </small>
                                </span>
                            </a>

                            <a href="#" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1 h-2.5 w-2.5 flex-none rounded-full bg-amber-500"></span>

                                <span>
                                    <strong class="block text-sm text-slate-800">
                                        5 products reached critical stock
                                    </strong>

                                    <small class="mt-1 block text-xs text-slate-400">
                                        Kabacan Branch
                                    </small>
                                </span>
                            </a>

                            <a href="#" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1 h-2.5 w-2.5 flex-none rounded-full bg-blue-500"></span>

                                <span>
                                    <strong class="block text-sm text-slate-800">
                                        Inventory synchronization completed
                                    </strong>

                                    <small class="mt-1 block text-xs text-slate-400">
                                        No sync conflicts found
                                    </small>
                                </span>
                            </a>
                        </div>
                    </article>
                </section>

                <!-- Footer -->
                <footer
                    class="mt-8 flex flex-col gap-2 border-t border-slate-200 py-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                    <p>
                        © 2026 RPLANTERZ – RBS Planterz Agri-Supply.
                    </p>

                    <p>
                        Growing Together, Harvesting Success.
                    </p>
                </footer>
            </main>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editProfileModal"
        class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm">
        <section role="dialog" aria-modal="true" aria-labelledby="editProfileTitle"
            class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-agri-500">
                        Account Profile
                    </p>

                    <h2 id="editProfileTitle" class="mt-1 text-2xl font-extrabold text-slate-900">
                        Edit Profile
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Update your checker account information.
                    </p>
                </div>

                <button id="closeProfileModal" type="button" aria-label="Close profile editor"
                    class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-600">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form id="editProfileForm" class="mt-6 space-y-4">

                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">
                        Full name
                    </span>

                    <input id="profileName" type="text" value="{{ $displayName }}"
                        class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50"
                        required />
                </label>

                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">
                        Email address
                    </span>

                    <input id="profileEmail" type="email" value="{{ $displayEmail }}"
                        class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50"
                        required />
                </label>

                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">
                        Phone number
                    </span>

                    <input id="profilePhone" type="tel" value="+63 912 345 6789"
                        class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                </label>

                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">
                        Assigned branch
                    </span>

                    <input type="text" value="Kabacan Branch"
                        class="h-12 w-full rounded-lg border border-slate-200 bg-slate-100 px-4 text-sm text-slate-500"
                        readonly />
                </label>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <button id="cancelProfileEdit" type="button"
                        class="h-11 rounded-lg border border-slate-300 px-5 text-sm font-bold text-slate-600">
                        Cancel
                    </button>

                    <button type="submit"
                        class="h-11 rounded-lg bg-agri-500 px-5 text-sm font-bold text-white transition hover:bg-agri-600">
                        Save Changes
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal"
        class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm">
        <section role="dialog" aria-modal="true" aria-labelledby="logoutTitle"
            class="w-full max-w-md rounded-2xl bg-white p-7 text-center shadow-2xl">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-red-50 text-red-600">
                <i data-lucide="log-out" class="h-8 w-8"></i>
            </span>

            <h2 id="logoutTitle" class="mt-5 text-2xl font-extrabold text-slate-900">
                Leave the stock check here?
            </h2>

            <p class="mt-3 text-sm leading-6 text-slate-500">
                Your checks help keep every branch growing. Make sure your inventory updates are synced before you sign off.
            </p>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <button id="cancelLogout" type="button"
                    class="h-11 rounded-lg border border-slate-300 text-sm font-bold text-slate-600">
                    Keep checking
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="h-11 w-full rounded-lg bg-red-600 text-sm font-bold text-white transition hover:bg-red-700">
                        Finish shift
                    </button>
                </form>
            </div>
        </section>
    </div>

    <!-- Success Message -->
    <div id="successToast"
        class="fixed bottom-5 right-5 z-[90] hidden max-w-sm items-center gap-3 rounded-xl bg-[#123f26] px-5 py-4 text-white shadow-2xl"
        role="status">
        <span class="grid h-9 w-9 flex-none place-items-center rounded-full bg-white/10">
            <i data-lucide="circle-check" class="h-5 w-5"></i>
        </span>

        <p id="successToastMessage" class="text-sm font-semibold">
            Profile updated successfully.
        </p>
    </div>

    <script>
        const priorityTasks = [{
                title: "Confirm incoming transfer",
                detail: "TRF-2026-0085 · M'lang to Kabacan",
                status: "Due today",
                icon: "refresh-cw",
                color: "bg-blue-50 text-blue-600",
                link: "#",
            },
            {
                title: "Review transfer discrepancy",
                detail: "TRF-2026-0083 · 2 bags short",
                status: "High priority",
                icon: "triangle-alert",
                color: "bg-red-50 text-red-600",
                link: "#",
            },
            {
                title: "Verify supplier delivery",
                detail: "PO-2026-00342 · 18 products",
                status: "Arrived 10:15 AM",
                icon: "building-2",
                color: "bg-violet-50 text-violet-600",
                link: "#",
            },
            {
                title: "Complete cycle count",
                detail: "Fertilizer aisle · 42 products",
                status: "65% complete",
                icon: "package",
                color: "bg-amber-50 text-amber-600",
                link: "#",
            },
        ];

        const lowStockProducts = [{
                name: "Hybrid Corn Seeds",
                stock: "6 bags",
                reorder: "Reorder at 10",
            },
            {
                name: "Premium Urea 46-0-0",
                stock: "8 bags",
                reorder: "Reorder at 15",
            },
            {
                name: "Glyphosate 1L",
                stock: "9 bottles",
                reorder: "Reorder at 12",
            },
            {
                name: "Complete Fertilizer 14-14-14",
                stock: "11 bags",
                reorder: "Reorder at 18",
            },
        ];

        const recentTransfers = [{
                reference: "TRF-2026-0085",
                route: "M'lang → Kabacan",
                status: "Incoming",
                statusClass: "bg-blue-50 text-blue-700",
            },
            {
                reference: "TRF-2026-0083",
                route: "M'lang → Kabacan",
                status: "Discrepancy",
                statusClass: "bg-red-50 text-red-600",
            },
            {
                reference: "TRF-2026-0082",
                route: "Kabacan → M'lang",
                status: "Completed",
                statusClass: "bg-green-50 text-green-700",
            },
            {
                reference: "TRF-2026-0079",
                route: "M'lang → Kabacan",
                status: "Completed",
                statusClass: "bg-green-50 text-green-700",
            },
        ];

        function renderPriorityTasks() {
            const container =
                document.getElementById("priorityTasks");

            container.innerHTML = priorityTasks
                .map(function(task) {
                    return `
            <a
              href="${task.link}"
              class="flex items-center gap-4 px-5 py-4 transition hover:bg-slate-50"
            >
              <span
                class="grid h-11 w-11 flex-none place-items-center rounded-xl ${task.color}"
              >
                <i data-lucide="${task.icon}" class="h-5 w-5"></i>
              </span>

              <span class="min-w-0">
                <strong class="block text-sm text-slate-800">
                  ${task.title}
                </strong>

                <small class="mt-1 block truncate text-xs text-slate-400">
                  ${task.detail}
                </small>
              </span>

              <span
                class="ml-auto hidden rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold text-slate-500 sm:block"
              >
                ${task.status}
              </span>

              <i
                data-lucide="chevron-right"
                class="h-4 w-4 text-slate-400"
              ></i>
            </a>
          `;
                })
                .join("");
        }

        function renderLowStockProducts() {
            const container =
                document.getElementById("lowStockProducts");

            container.innerHTML = lowStockProducts
                .map(function(product, index) {
                    return `
            <div class="flex items-center gap-4 px-5 py-4">
              <span
                class="grid h-9 w-9 flex-none place-items-center rounded-full bg-amber-50 text-xs font-bold text-amber-700"
              >
                ${index + 1}
              </span>

              <span class="min-w-0">
                <strong class="block truncate text-sm text-slate-800">
                  ${product.name}
                </strong>

                <small class="mt-1 block text-xs text-slate-400">
                  ${product.reorder}
                </small>
              </span>

              <strong class="ml-auto text-sm text-amber-700">
                ${product.stock}
              </strong>
            </div>
          `;
                })
                .join("");
        }

        function renderRecentTransfers() {
            const container =
                document.getElementById("recentTransfers");

            container.innerHTML = recentTransfers
                .map(function(transfer) {
                    return `
            <a
              href="#"
              class="flex items-center gap-4 px-5 py-4 transition hover:bg-slate-50"
            >
              <span
                class="grid h-10 w-10 flex-none place-items-center rounded-lg bg-slate-100 text-slate-500"
              >
                <i data-lucide="refresh-cw" class="h-5 w-5"></i>
              </span>

              <span>
                <strong class="block text-sm text-slate-800">
                  ${transfer.reference}
                </strong>

                <small class="mt-1 block text-xs text-slate-400">
                  ${transfer.route}
                </small>
              </span>

              <span
                class="ml-auto rounded-full px-3 py-1.5 text-[10px] font-bold ${transfer.statusClass}"
              >
                ${transfer.status}
              </span>
            </a>
          `;
                })
                .join("");
        }

        renderPriorityTasks();
        renderLowStockProducts();
        renderRecentTransfers();

        lucide.createIcons();

        // Sidebar
        const sidebar =
            document.getElementById("sidebar");

        const sidebarBackdrop =
            document.getElementById("sidebarBackdrop");

        const openSidebar =
            document.getElementById("openSidebar");

        const closeSidebar =
            document.getElementById("closeSidebar");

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

        // Branch selector
        const branchSelector =
            document.getElementById("branchSelector");

        const welcomeDescription =
            document.getElementById("welcomeDescription");

        branchSelector.addEventListener("change", function() {
            welcomeDescription.textContent =
                "Here is today's inventory status for " +
                branchSelector.value +
                ".";
        });

        // Profile menu
        const profileButton =
            document.getElementById("profileButton");

        const profileMenu =
            document.getElementById("profileMenu");

        const profileChevron =
            document.getElementById("profileChevron");

        function openProfileMenu() {
            profileMenu.classList.remove("hidden");
            profileButton.setAttribute("aria-expanded", "true");
            profileChevron.classList.add("rotate-180");
        }

        function closeProfileMenu() {
            profileMenu.classList.add("hidden");
            profileButton.setAttribute("aria-expanded", "false");
            profileChevron.classList.remove("rotate-180");
        }

        profileButton.addEventListener("click", function(event) {
            event.stopPropagation();

            if (profileMenu.classList.contains("hidden")) {
                openProfileMenu();
            } else {
                closeProfileMenu();
            }
        });

        profileMenu.addEventListener("click", function(event) {
            event.stopPropagation();
        });

        document.addEventListener("click", closeProfileMenu);

        // Edit Profile
        const editProfileButton =
            document.getElementById("editProfileButton");

        const editProfileModal =
            document.getElementById("editProfileModal");

        const closeProfileModal =
            document.getElementById("closeProfileModal");

        const cancelProfileEdit =
            document.getElementById("cancelProfileEdit");

        const editProfileForm =
            document.getElementById("editProfileForm");

        const profileName =
            document.getElementById("profileName");

        const profileEmail =
            document.getElementById("profileEmail");

        const headerProfileName =
            document.getElementById("headerProfileName");

        const menuProfileName =
            document.getElementById("menuProfileName");

        const menuProfileEmail =
            document.getElementById("menuProfileEmail");

        function openEditProfile() {
            closeProfileMenu();

            editProfileModal.classList.remove("hidden");
            editProfileModal.classList.add("flex");

            document.body.classList.add("overflow-hidden");
        }

        function closeEditProfile() {
            editProfileModal.classList.add("hidden");
            editProfileModal.classList.remove("flex");

            document.body.classList.remove("overflow-hidden");
        }

        editProfileButton.addEventListener(
            "click",
            openEditProfile
        );

        closeProfileModal.addEventListener(
            "click",
            closeEditProfile
        );

        cancelProfileEdit.addEventListener(
            "click",
            closeEditProfile
        );

        editProfileModal.addEventListener(
            "click",
            function(event) {
                if (event.target === editProfileModal) {
                    closeEditProfile();
                }
            }
        );

        // Success Toast
        const successToast =
            document.getElementById("successToast");

        const successToastMessage =
            document.getElementById("successToastMessage");

        function showSuccessToast(message) {
            successToastMessage.textContent = message;

            successToast.classList.remove("hidden");
            successToast.classList.add("flex");

            window.setTimeout(function() {
                successToast.classList.add("hidden");
                successToast.classList.remove("flex");
            }, 3500);
        }

        editProfileForm.addEventListener(
            "submit",
            function(event) {
                event.preventDefault();

                const updatedName =
                    profileName.value.trim();

                const updatedEmail =
                    profileEmail.value.trim();

                if (!updatedName || !updatedEmail) {
                    return;
                }

                headerProfileName.textContent =
                    updatedName;

                menuProfileName.textContent =
                    updatedName;

                menuProfileEmail.textContent =
                    updatedEmail;

                closeEditProfile();

                showSuccessToast(
                    "Profile updated successfully."
                );
            }
        );

        // Account Settings
        const accountSettingsButton =
            document.getElementById("accountSettingsButton");

        accountSettingsButton.addEventListener(
            "click",
            function() {
                closeProfileMenu();
                showSuccessToast("Account settings coming soon.");
            }
        );

        // Logout
        const logoutButton =
            document.getElementById("logoutButton");

        const logoutModal =
            document.getElementById("logoutModal");

        const cancelLogout =
            document.getElementById("cancelLogout");

        function openLogoutModal() {
            closeProfileMenu();

            logoutModal.classList.remove("hidden");
            logoutModal.classList.add("flex");

            document.body.classList.add("overflow-hidden");
        }

        function closeLogoutModal() {
            logoutModal.classList.add("hidden");
            logoutModal.classList.remove("flex");

            document.body.classList.remove("overflow-hidden");
        }

        logoutButton.addEventListener(
            "click",
            openLogoutModal
        );

        cancelLogout.addEventListener(
            "click",
            closeLogoutModal
        );

        logoutModal.addEventListener(
            "click",
            function(event) {
                if (event.target === logoutModal) {
                    closeLogoutModal();
                }
            }
        );
    </script>

</body>

</html>
