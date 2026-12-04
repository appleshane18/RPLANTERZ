<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Owner Dashboard | RPLANTERZ</title>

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
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 999px;
        }

        .sales-line-kabacan {
            fill: none;
            stroke: #2879d0;
            stroke-width: 3.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sales-line-mlang {
            fill: none;
            stroke: #824bd1;
            stroke-width: 3.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
    </style>
</head>

@php
    $authUser = auth()->user();
    $ownerName = $authUser->name ?? 'Herbert Mariano';
    $ownerRole = ucfirst($authUser->role ?? 'Owner');
    $ownerInitials =
        collect(explode(' ', trim($ownerName)))
            ->filter()
            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('') ?:
        'HM';

    $selectedBranch = request('branch', 'all');
    $branches =
        $branches ??
        collect([
            (object) ['id' => 'kabacan', 'name' => 'Kabacan Branch'],
            (object) ['id' => 'mlang', 'name' => "M'lang Branch"],
        ]);
@endphp

<body class="bg-[#f3f6f3] font-sans text-slate-800">
    <div class="min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <button id="sidebarBackdrop" type="button" aria-label="Close sidebar"
            class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></button>

        <!-- Sidebar -->
        <aside id="sidebar"
            class="custom-scrollbar fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col overflow-y-auto bg-[#0e472a] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">
            <!-- Brand -->
            <div class="flex min-h-[84px] items-center gap-3 border-b border-white/10 px-5">
                <span class="grid h-11 w-11 flex-none place-items-center rounded-full bg-white/10 text-[#89d998]">
                    <i data-lucide="leaf" class="h-7 w-7"></i>
                </span>

                <span>
                    <strong class="block text-lg font-extrabold tracking-[0.05em]">RPLANTERZ</strong>
                    <small class="mt-1 block text-[11px] text-white/60">RBS Planterz Agri-Supply</small>
                </span>

                <button id="closeSidebar" type="button" aria-label="Close sidebar"
                    class="ml-auto grid h-9 w-9 place-items-center rounded-lg text-white/70 hover:bg-white/10 hover:text-white lg:hidden">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Owner Workspace -->
            <div class="mx-4 mt-5 rounded-xl border border-white/15 bg-white/5 p-3">
                <div class="flex items-center gap-3">
                    <span
                        class="grid h-10 w-10 flex-none place-items-center rounded-full bg-[#efbd47] text-xs font-extrabold text-[#173b23]">
                        {{ $ownerInitials }}
                    </span>

                    <span>
                        <strong class="block text-sm">Owner Workspace</strong>
                        <small class="mt-1 block text-[11px] text-white/60">Full system access</small>
                    </span>
                </div>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="flex-1 px-3 pb-7 pt-5 text-sm">
                <a href="{{ \Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : '#top' }}"
                    class="flex min-h-12 items-center gap-3 rounded-lg bg-[#2e7d32] px-3 font-bold text-white">
                    <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                    Dashboard
                    <i data-lucide="chevron-right" class="ml-auto h-4 w-4"></i>
                </a>

                <p class="mb-2 mt-6 px-3 text-[11px] font-extrabold tracking-[0.16em] text-[#82bd90]">
                    SALES
                </p>

                <a href="{{ route('owner.sales-history.index') }}"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="file-text" class="h-5 w-5"></i>
                    Sales History
                </a>

                <a href="#notifications"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="rotate-ccw" class="h-5 w-5"></i>
                    Refunds
                </a>

                <a href="#kpi-secondary"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="circle-dollar-sign" class="h-5 w-5"></i>
                    Receivables
                </a>

                <p class="mb-2 mt-6 px-3 text-[11px] font-extrabold tracking-[0.16em] text-[#82bd90]">
                    INVENTORY
                </p>

                <a href="#product-movement"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="package" class="h-5 w-5"></i>
                    Products
                </a>

                <a href="#stock-transfers"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="building-2" class="h-5 w-5"></i>
                    Supplier Purchases
                </a>

                <a href="#stock-transfers"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="activity" class="h-5 w-5"></i>
                    Stock Adjustments
                </a>

                <a href="#stock-transfers"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                    Stock Transfers
                </a>

                <p class="mb-2 mt-6 px-3 text-[11px] font-extrabold tracking-[0.16em] text-[#82bd90]">
                    FINANCIAL
                </p>

                <a href="#kpi-primary"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="circle-dollar-sign" class="h-5 w-5"></i>
                    Expenses
                </a>

                <a href="#kpi-primary"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="book-open" class="h-5 w-5"></i>
                    General Journal
                </a>

                <a href="#kpi-primary"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="book-copy" class="h-5 w-5"></i>
                    General Ledger
                </a>

                <a href="#kpi-primary"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="clipboard-list" class="h-5 w-5"></i>
                    Trial Balance
                </a>

                <a href="#sales-trend"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="file-chart-column" class="h-5 w-5"></i>
                    Financial Reports
                </a>

                <p class="mb-2 mt-6 px-3 text-[11px] font-extrabold tracking-[0.16em] text-[#82bd90]">
                    MANAGEMENT
                </p>

                <a href="{{ \Illuminate\Support\Facades\Route::has('employees.index') ? route('employees.index') : '#top' }}"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="users" class="h-5 w-5"></i>
                    Employees
                </a>

                <a href="#notifications"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="history" class="h-5 w-5"></i>
                    Activity Logs
                </a>

                <a href="#top"
                    class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-medium text-white/75 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="settings" class="h-5 w-5"></i>
                    Settings
                </a>

                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <button id="ownerLogoutButton" type="button"
                        class="mt-6 flex min-h-11 w-full items-center gap-3 rounded-lg border-t border-white/10 px-3 pt-4 text-left font-medium text-red-200 transition hover:bg-white/10 hover:text-white">
                        <i data-lucide="log-out" class="h-5 w-5"></i>
                        Log Out
                    </button>
                @endif
            </nav>
        </aside>

        <!-- Main Area -->
        <div id="top" class="min-h-screen lg:ml-[270px]">

            <!-- Top Header -->
            <header
                class="sticky top-0 z-30 flex min-h-[84px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button id="openSidebar" type="button" aria-label="Open sidebar"
                    class="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-slate-700 lg:hidden">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">
                        Owner Dashboard
                    </h1>
                    <p class="mt-1 text-xs text-slate-500">
                        Business performance across sales, inventory, and finance.
                    </p>
                </div>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">
                    <!-- Header Branch Selector -->
                    <label
                        class="hidden h-10 items-center gap-2 rounded-full bg-agri-50 px-4 text-xs font-bold text-agri-700 md:flex">
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                        <select id="headerBranch" class="cursor-pointer bg-transparent outline-none">
                            <option value="all" @selected($selectedBranch === 'all')>All Branches</option>
                            @foreach ($branches as $branch)
                                @php $branchKey = \Illuminate\Support\Str::slug($branch->name ?? $branch->id); @endphp
                                <option value="{{ $branchKey }}" @selected($selectedBranch === $branchKey)>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <span
                        class="hidden h-10 items-center gap-2 rounded-full bg-agri-50 px-4 text-xs font-bold text-agri-700 sm:flex">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        Online
                    </span>

                    <a href="#notifications" aria-label="Notifications"
                        class="relative grid h-10 w-10 place-items-center rounded-full border border-slate-200 text-slate-600 transition hover:bg-slate-50">
                        <i data-lucide="bell" class="h-5 w-5"></i>
                        <span
                            class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[11px] font-bold text-white">
                            4
                        </span>
                    </a>

                    <div class="flex items-center gap-3 rounded-lg px-1 py-1">
                        <span
                            class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">
                            {{ $ownerInitials }}
                        </span>

                        <span class="hidden text-left sm:block">
                            <strong class="block text-xs text-slate-800">{{ $ownerName }}</strong>
                            <small class="mt-0.5 block text-[11px] text-slate-500">{{ $ownerRole }}</small>
                        </span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="mx-auto max-w-[1500px] p-4 sm:p-6 lg:p-8">

                <!-- Welcome Panel -->
                <section
                    class="flex flex-col gap-6 rounded-2xl border border-agri-100 bg-gradient-to-r from-white to-agri-50 p-6 shadow-card sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.15em] text-agri-600">
                            {{ now()->format('l, F j, Y') }}
                        </p>

                        <h2 class="mt-2 text-lg font-extrabold text-slate-900">
                            Welcome back, {{ \Illuminate\Support\Str::before($ownerName, ' ') }}.
                        </h2>

                        <p class="mt-1.5 text-xs text-slate-500">
                            Here is how RBS Planterz Agri-Supply is performing today.
                        </p>
                    </div>

                    <label class="block w-full sm:w-[280px]">
                        <span class="mb-2 block text-xs font-bold text-slate-600">
                            Dashboard branch
                        </span>

                        <div class="flex h-12 items-center gap-3 rounded-lg border border-slate-300 bg-white px-4">
                            <i data-lucide="building-2" class="h-5 w-5 text-agri-600"></i>
                            <select id="dashboardBranch"
                                class="w-full cursor-pointer bg-transparent text-sm font-bold text-slate-700 outline-none">
                                <option value="all" @selected($selectedBranch === 'all')>All Branches</option>
                                @foreach ($branches as $branch)
                                    @php $branchKey = \Illuminate\Support\Str::slug($branch->name ?? $branch->id); @endphp
                                    <option value="{{ $branchKey }}" @selected($selectedBranch === $branchKey)>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </label>
                </section>

                <!-- Main KPI Cards -->
                <section id="kpi-primary" class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article
                        class="flex min-h-[125px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span
                            class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i data-lucide="circle-dollar-sign" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Today's Sales</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">₱58,420.00</strong>
                            <small class="mt-1.5 block text-[11px] text-emerald-600">+12.6% from yesterday</small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[125px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-blue-50 text-blue-600">
                            <i data-lucide="activity" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Gross Profit</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">₱21,320.00</strong>
                            <small class="mt-1.5 block text-[11px] text-blue-600">36.5% profit margin</small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[125px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span
                            class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-orange-50 text-orange-600">
                            <i data-lucide="file-text" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Expenses</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">₱8,750.00</strong>
                            <small class="mt-1.5 block text-[11px] text-orange-600">Recorded today</small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[125px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span
                            class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-violet-50 text-violet-600">
                            <i data-lucide="badge-dollar-sign" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Net Cash</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">₱42,170.00</strong>
                            <small class="mt-1.5 block text-[11px] text-violet-600">Cash sales less expenses</small>
                        </div>
                    </article>
                </section>

                <!-- Secondary KPI Cards -->
                <section id="kpi-secondary" class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <article
                        class="flex min-h-[115px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span
                            class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-amber-50 text-amber-600">
                            <i data-lucide="package" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Low-Stock Items</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">14</strong>
                            <small class="mt-1.5 block text-[11px] text-amber-600">5 items need urgent restock</small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[115px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card">
                        <span class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-red-50 text-red-500">
                            <i data-lucide="refresh-cw" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Pending Sync / Review</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">7</strong>
                            <small class="mt-1.5 block text-[11px] text-red-500">3 sync conflicts detected</small>
                        </div>
                    </article>

                    <article
                        class="flex min-h-[115px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-card sm:col-span-2 xl:col-span-1">
                        <span class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-teal-50 text-teal-600">
                            <i data-lucide="book-open" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Receivables Outstanding</p>
                            <strong class="mt-1.5 block text-[20px] font-extrabold text-slate-900">₱62,250.00</strong>
                            <small class="mt-1.5 block text-[11px] text-teal-600">₱14,400 currently overdue</small>
                        </div>
                    </article>
                </section>

                <!-- Sales Analytics -->
                <section id="sales-trend" class="mt-4 grid gap-4 xl:grid-cols-[1.7fr_.8fr]">
                    <!-- Sales Trend -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div
                            class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-600">
                                    Sales Performance
                                </p>
                                <h3 class="mt-1 text-[18px] font-extrabold text-slate-900">
                                    Sales Trend
                                </h3>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Last seven days by branch
                                </p>
                            </div>

                            <div class="flex items-center gap-4 sm:ml-auto">
                                <span class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                                    Kabacan
                                </span>
                                <span class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                                    <span class="h-2.5 w-2.5 rounded-full bg-violet-500"></span>
                                    M'lang
                                </span>
                            </div>
                        </div>

                        <div class="overflow-x-auto p-5">
                            <svg viewBox="0 0 820 290" class="min-w-[720px]" role="img"
                                aria-label="Sales trend for Kabacan and M'lang branches">
                                <defs>
                                    <linearGradient id="kabacanGradient" x1="0" y1="0"
                                        x2="0" y2="1">
                                        <stop offset="0%" stop-color="#2879d0" stop-opacity="0.22"></stop>
                                        <stop offset="100%" stop-color="#2879d0" stop-opacity="0"></stop>
                                    </linearGradient>
                                </defs>

                                <g fill="none" stroke="#e8ede9" stroke-width="1">
                                    <path d="M55 25H795"></path>
                                    <path d="M55 85H795"></path>
                                    <path d="M55 145H795"></path>
                                    <path d="M55 205H795"></path>
                                    <path d="M55 255H795"></path>
                                </g>

                                <g fill="#94a3b8" font-size="12" font-family="Arial, sans-serif">
                                    <text x="5" y="30">₱60K</text>
                                    <text x="5" y="90">₱45K</text>
                                    <text x="5" y="150">₱30K</text>
                                    <text x="5" y="210">₱15K</text>
                                    <text x="28" y="260">₱0</text>
                                </g>

                                <path d="M65 192 L180 165 L295 177 L410 137 L525 149 L640 95 L780 73 L780 255 L65 255 Z"
                                    fill="url(#kabacanGradient)"></path>

                                <path class="sales-line-kabacan"
                                    d="M65 192 L180 165 L295 177 L410 137 L525 149 L640 95 L780 73"></path>

                                <path class="sales-line-mlang"
                                    d="M65 220 L180 200 L295 193 L410 184 L525 166 L640 156 L780 140"></path>

                                <g fill="white" stroke="#2879d0" stroke-width="3">
                                    <circle cx="65" cy="192" r="5"></circle>
                                    <circle cx="180" cy="165" r="5"></circle>
                                    <circle cx="295" cy="177" r="5"></circle>
                                    <circle cx="410" cy="137" r="5"></circle>
                                    <circle cx="525" cy="149" r="5"></circle>
                                    <circle cx="640" cy="95" r="5"></circle>
                                    <circle cx="780" cy="73" r="5"></circle>
                                </g>

                                <g fill="white" stroke="#824bd1" stroke-width="3">
                                    <circle cx="65" cy="220" r="5"></circle>
                                    <circle cx="180" cy="200" r="5"></circle>
                                    <circle cx="295" cy="193" r="5"></circle>
                                    <circle cx="410" cy="184" r="5"></circle>
                                    <circle cx="525" cy="166" r="5"></circle>
                                    <circle cx="640" cy="156" r="5"></circle>
                                    <circle cx="780" cy="140" r="5"></circle>
                                </g>

                                <g fill="#64748b" font-size="12" text-anchor="middle"
                                    font-family="Arial, sans-serif">
                                    <text x="65" y="282">Nov 2</text>
                                    <text x="180" y="282">Nov 3</text>
                                    <text x="295" y="282">Nov 4</text>
                                    <text x="410" y="282">Nov 5</text>
                                    <text x="525" y="282">Nov 6</text>
                                    <text x="640" y="282">Nov 7</text>
                                    <text x="780" y="282">Nov 8</text>
                                </g>
                            </svg>
                        </div>
                    </article>

                    <!-- Sales Mix -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-600">
                                Sales Mix
                            </p>
                            <h3 class="mt-1 text-[18px] font-extrabold text-slate-900">
                                Sales by Category
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                This month
                            </p>
                        </div>

                        <div class="space-y-6 p-5 text-sm">
                            <div>
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-600">Fertilizer</span>
                                    <strong>₱468K</strong>
                                </div>
                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[86%] rounded-full bg-green-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-600">Seeds</span>
                                    <strong>₱312K</strong>
                                </div>
                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[68%] rounded-full bg-blue-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-600">Pesticides</span>
                                    <strong>₱224K</strong>
                                </div>
                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[52%] rounded-full bg-violet-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-600">Tools</span>
                                    <strong>₱146K</strong>
                                </div>
                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[34%] rounded-full bg-orange-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-600">Others</span>
                                    <strong>₱62K</strong>
                                </div>
                                <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[20%] rounded-full bg-teal-500"></div>
                                </div>
                            </div>
                        </div>
                    </article>
                </section>

                <!-- Product Movement -->
                <section id="product-movement" class="mt-4 grid gap-4 xl:grid-cols-2">
                    <!-- Fast Moving -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-600">
                                    Top 5
                                </p>
                                <h3 class="mt-1 text-[18px] font-extrabold text-slate-900">
                                    Fast-Moving Products
                                </h3>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-500">
                                Last 30 days
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-sm">
                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-agri-50 text-xs font-bold text-agri-600">1</span>
                                <span>
                                    <strong class="block text-slate-800">Premium Urea 46-0-0</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Fertilizer</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">184 sold</strong>
                                    <small class="mt-0.5 block text-[11px] text-green-600">+18%</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-agri-50 text-xs font-bold text-agri-600">2</span>
                                <span>
                                    <strong class="block text-slate-800">Hybrid Corn Seeds</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Seeds</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">126 sold</strong>
                                    <small class="mt-0.5 block text-[11px] text-green-600">+12%</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-agri-50 text-xs font-bold text-agri-600">3</span>
                                <span>
                                    <strong class="block text-slate-800">Complete 14-14-14</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Fertilizer</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">118 sold</strong>
                                    <small class="mt-0.5 block text-[11px] text-green-600">+9%</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-agri-50 text-xs font-bold text-agri-600">4</span>
                                <span>
                                    <strong class="block text-slate-800">Glyphosate 1L</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Herbicide</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">97 sold</strong>
                                    <small class="mt-0.5 block text-[11px] text-green-600">+7%</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-agri-50 text-xs font-bold text-agri-600">5</span>
                                <span>
                                    <strong class="block text-slate-800">Growmore Foliar</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Fertilizer</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">82 sold</strong>
                                    <small class="mt-0.5 block text-[11px] text-green-600">+5%</small>
                                </span>
                            </div>
                        </div>
                    </article>

                    <!-- Slow Moving -->
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-orange-600">
                                    Attention
                                </p>
                                <h3 class="mt-1 text-[18px] font-extrabold text-slate-900">
                                    Slow-Moving Products
                                </h3>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-500">
                                By last sale
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-sm">
                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-orange-50 text-xs font-bold text-orange-600">1</span>
                                <span>
                                    <strong class="block text-slate-800">Manual Corn Sheller</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Equipment</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">4 in stock</strong>
                                    <small class="mt-0.5 block text-[11px] text-orange-600">63 days since sale</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-orange-50 text-xs font-bold text-orange-600">2</span>
                                <span>
                                    <strong class="block text-slate-800">Garden Rake Heavy</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Tools</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">11 in stock</strong>
                                    <small class="mt-0.5 block text-[11px] text-orange-600">48 days since sale</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-orange-50 text-xs font-bold text-orange-600">3</span>
                                <span>
                                    <strong class="block text-slate-800">Rice Seeder Tray</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Equipment</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">23 in stock</strong>
                                    <small class="mt-0.5 block text-[11px] text-orange-600">41 days since sale</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-orange-50 text-xs font-bold text-orange-600">4</span>
                                <span>
                                    <strong class="block text-slate-800">Knapsack Spare Hose</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Parts</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">17 in stock</strong>
                                    <small class="mt-0.5 block text-[11px] text-orange-600">35 days since sale</small>
                                </span>
                            </div>

                            <div class="flex items-center gap-4 px-5 py-4">
                                <span
                                    class="grid h-8 w-8 flex-none place-items-center rounded-full bg-orange-50 text-xs font-bold text-orange-600">5</span>
                                <span>
                                    <strong class="block text-slate-800">Organic Soil Mix</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Soil</small>
                                </span>
                                <span class="ml-auto text-right">
                                    <strong class="block text-slate-800">14 in stock</strong>
                                    <small class="mt-0.5 block text-[11px] text-orange-600">31 days since sale</small>
                                </span>
                            </div>
                        </div>
                    </article>
                </section>

                <!-- Transfers and Notifications -->
                <section class="mt-4 grid gap-4 xl:grid-cols-[1.7fr_.8fr]">
                    <!-- Stock Transfers -->
                    <article id="stock-transfers"
                        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-600">
                                    Inventory Movement
                                </p>
                                <h3 class="mt-1 text-[18px] font-extrabold text-slate-900">
                                    Recent Stock Transfers
                                </h3>
                            </div>
                            <a href="#stock-transfers" class="text-xs font-bold text-agri-600 hover:underline">
                                View all
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[720px] text-left">
                                <thead class="bg-slate-50">
                                    <tr class="text-[11px] font-bold uppercase tracking-wide text-slate-500">
                                        <th class="px-5 py-4">Reference</th>
                                        <th class="px-5 py-4">Route</th>
                                        <th class="px-5 py-4">Items</th>
                                        <th class="px-5 py-4">Date</th>
                                        <th class="px-5 py-4">Status</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100 text-[14px]">
                                    <tr>
                                        <td class="px-5 py-4 font-bold text-slate-800">TRF-2026-0014</td>
                                        <td class="px-5 py-4 text-slate-600">Kabacan → M'lang</td>
                                        <td class="px-5 py-4 text-slate-600">6 products</td>
                                        <td class="px-5 py-4 text-slate-600">Nov 8</td>
                                        <td class="px-5 py-4">
                                            <span
                                                class="rounded-full bg-amber-50 px-3 py-1.5 text-[11px] font-bold text-amber-700">
                                                Pending
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="px-5 py-4 font-bold text-slate-800">TRF-2026-0013</td>
                                        <td class="px-5 py-4 text-slate-600">M'lang → Kabacan</td>
                                        <td class="px-5 py-4 text-slate-600">5 products</td>
                                        <td class="px-5 py-4 text-slate-600">Nov 7</td>
                                        <td class="px-5 py-4">
                                            <span
                                                class="rounded-full bg-red-50 px-3 py-1.5 text-[11px] font-bold text-red-600">
                                                Discrepancy
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="px-5 py-4 font-bold text-slate-800">TRF-2026-0012</td>
                                        <td class="px-5 py-4 text-slate-600">Kabacan → M'lang</td>
                                        <td class="px-5 py-4 text-slate-600">8 products</td>
                                        <td class="px-5 py-4 text-slate-600">Nov 6</td>
                                        <td class="px-5 py-4">
                                            <span
                                                class="rounded-full bg-green-50 px-3 py-1.5 text-[11px] font-bold text-green-700">
                                                Completed
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </article>

                    <!-- Notifications -->
                    <article id="notifications"
                        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-600">
                                    Latest Updates
                                </p>
                                <h3 class="mt-1 text-[18px] font-extrabold text-slate-900">
                                    Notifications
                                </h3>
                            </div>
                            <a href="#notifications" class="text-xs font-bold text-agri-600 hover:underline">
                                View all
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100 text-[14px]">
                            <a href="#stock-transfers" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1.5 h-2.5 w-2.5 flex-none rounded-full bg-red-500"></span>
                                <span>
                                    <strong class="block text-slate-800">Stock discrepancy detected</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Transfer TRF-2026-0013 ·
                                        M'lang</small>
                                </span>
                                <small class="ml-auto flex-none text-[11px] text-slate-400">12 min</small>
                            </a>

                            <a href="#product-movement" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1.5 h-2.5 w-2.5 flex-none rounded-full bg-amber-500"></span>
                                <span>
                                    <strong class="block text-slate-800">5 products reached critical stock</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Kabacan branch</small>
                                </span>
                                <small class="ml-auto flex-none text-[11px] text-slate-400">32 min</small>
                            </a>

                            <a href="#kpi-secondary" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1.5 h-2.5 w-2.5 flex-none rounded-full bg-blue-500"></span>
                                <span>
                                    <strong class="block text-slate-800">3 offline sales need review</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Sync conflicts
                                        detected</small>
                                </span>
                                <small class="ml-auto flex-none text-[11px] text-slate-400">1 hr</small>
                            </a>

                            <a href="#kpi-secondary" class="flex gap-3 px-5 py-4 transition hover:bg-slate-50">
                                <span class="mt-1.5 h-2.5 w-2.5 flex-none rounded-full bg-green-500"></span>
                                <span>
                                    <strong class="block text-slate-800">Customer payment received</strong>
                                    <small class="mt-0.5 block text-[11px] text-slate-400">Receivable cleared:
                                        ₱7,500</small>
                                </span>
                                <small class="ml-auto flex-none text-[11px] text-slate-400">2 hrs</small>
                            </a>
                        </div>
                    </article>
                </section>

                <!-- Footer -->
                <footer
                    class="mt-8 flex flex-col gap-2 border-t border-slate-200 py-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                    <p>© {{ now()->year }} RPLANTERZ – RBS Planterz Agri-Supply.</p>
                    <p>Growing Together, Harvesting Success.</p>
                </footer>
            </main>
        </div>
    </div>

    <div id="ownerLogoutModal"
        class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
        <section role="dialog" aria-modal="true" aria-labelledby="ownerLogoutTitle"
            class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-50 text-emerald-700"><i
                    data-lucide="sprout" class="h-8 w-8"></i></span>
            <h2 id="ownerLogoutTitle" class="mt-5 text-2xl font-extrabold text-slate-900">Leaving the grow room?</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">Your team and branches will be here when you return. Are
                you ready to sign out of the owner dashboard?</p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <button id="cancelOwnerLogout" type="button"
                    class="h-11 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Stay on
                    dashboard</button>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                        class="h-11 w-full rounded-xl bg-emerald-700 text-sm font-bold text-white hover:bg-emerald-800">Yes,
                        sign me out</button></form>
            </div>
        </section>
    </div>

    <script>
        lucide.createIcons();
        const ownerLogoutModal = document.getElementById("ownerLogoutModal");
        document.getElementById("ownerLogoutButton")?.addEventListener("click", () => {
            ownerLogoutModal.classList.remove("hidden");
            ownerLogoutModal.classList.add("flex");
        });
        document.getElementById("cancelOwnerLogout")?.addEventListener("click", () => {
            ownerLogoutModal.classList.add("hidden");
            ownerLogoutModal.classList.remove("flex");
        });

        const sidebar = document.getElementById("sidebar");
        const sidebarBackdrop = document.getElementById("sidebarBackdrop");
        const openSidebar = document.getElementById("openSidebar");
        const closeSidebar = document.getElementById("closeSidebar");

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

        openSidebar?.addEventListener("click", showSidebar);
        closeSidebar?.addEventListener("click", hideSidebar);
        sidebarBackdrop?.addEventListener("click", hideSidebar);

        const headerBranch = document.getElementById("headerBranch");
        const dashboardBranch = document.getElementById("dashboardBranch");

        function handleBranchChange(value) {
            if (headerBranch) headerBranch.value = value;
            if (dashboardBranch) dashboardBranch.value = value;

            const url = new URL(window.location.href);
            if (value === "all") {
                url.searchParams.delete("branch");
            } else {
                url.searchParams.set("branch", value);
            }
            window.history.replaceState({}, "", url);
        }

        headerBranch?.addEventListener("change", (e) => handleBranchChange(e.target.value));
        dashboardBranch?.addEventListener("change", (e) => handleBranchChange(e.target.value));
    </script>
</body>

</html>
