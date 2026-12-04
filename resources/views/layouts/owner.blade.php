<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Owner') | RPLANTERZ</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        body { min-width: 320px; }
        .sidebar-scrollbar::-webkit-scrollbar { width: 5px; }
        .sidebar-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.2); border-radius: 999px; }
        .soft-card { border: 1px solid rgb(226 232 240); background: #fff; border-radius: 1rem; box-shadow: 0 5px 22px rgba(26,61,37,.07); }
        .section-kicker { font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: #2e7d32; }
        @media print {
            aside, header, .no-print { display: none !important; }
            .lg\:ml-\[280px\] { margin-left: 0 !important; }
            body { background: white; }
        }
    </style>
    @stack('head')
</head>
<body class="bg-[#f3f6f3] font-sans text-slate-800">
@php
    $currentUser = $currentUser ?? auth()->user();
    $displayName = $currentUser?->name ?? 'Owner';
    $initials = collect(explode(' ', trim($displayName)))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('') ?: 'OW';
    $active = $active ?? '';
    $base = 'mt-1 flex min-h-10 items-center gap-3 rounded-lg px-3 text-sm font-semibold transition';
    $on = 'bg-agri-500 text-white';
    $off = 'text-white/70 hover:bg-white/10 hover:text-white';
    $nav = fn (string $key) => $base.' '.($active === $key ? $on : $off);
@endphp

<div class="min-h-screen">
    <button id="sidebarBackdrop" type="button" aria-label="Close sidebar" class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></button>

    <aside id="sidebar" class="sidebar-scrollbar fixed inset-y-0 left-0 z-50 flex w-[280px] -translate-x-full flex-col overflow-y-auto bg-[#0d4729] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">
        <div class="flex min-h-[84px] items-center gap-3 border-b border-white/10 px-5">
            <span class="grid h-11 w-11 place-items-center rounded-full bg-white/10 text-[#89d998]"><i data-lucide="leaf" class="h-7 w-7"></i></span>
            <span>
                <strong class="block text-lg font-extrabold tracking-[0.05em]">RPLANTERZ</strong>
                <small class="mt-1 block text-[11px] text-white/60">Owner Console</small>
            </span>
            <button id="closeSidebar" type="button" class="ml-auto grid h-9 w-9 place-items-center rounded-lg text-white/70 hover:bg-white/10 lg:hidden"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>

        <nav class="flex-1 px-3 py-5">
            <a href="{{ route('owner.dashboard') }}" class="{{ $nav('dashboard') }}"><i data-lucide="layout-dashboard" class="h-5 w-5"></i> Dashboard</a>

            <p class="mb-1 mt-5 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">SALES</p>
            <a href="{{ route('owner.sales-history.index') }}" class="{{ $nav('sales-history') }}"><i data-lucide="receipt" class="h-5 w-5"></i> Sales History</a>
            <a href="{{ route('owner.refunds.index') }}" class="{{ $nav('refunds') }}"><i data-lucide="undo-2" class="h-5 w-5"></i> Refunds</a>
            <a href="{{ route('owner.receivables.index') }}" class="{{ $nav('receivables') }}"><i data-lucide="hand-coins" class="h-5 w-5"></i> Receivables</a>

            <p class="mb-1 mt-5 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">INVENTORY</p>
            <a href="{{ route('owner.products.index') }}" class="{{ $nav('products') }}"><i data-lucide="package" class="h-5 w-5"></i> Products</a>
            <a href="{{ route('owner.inventory.index') }}" class="{{ $nav('inventory') }}"><i data-lucide="layers" class="h-5 w-5"></i> Inventory Levels</a>
            <a href="{{ route('owner.transfers.index') }}" class="{{ $nav('transfers') }}"><i data-lucide="arrow-left-right" class="h-5 w-5"></i> Stock Transfers</a>

            <p class="mb-1 mt-5 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">FINANCIAL</p>
            <a href="{{ route('owner.expenses.index') }}" class="{{ $nav('expenses') }}"><i data-lucide="wallet" class="h-5 w-5"></i> Expenses</a>
            <a href="{{ route('owner.journal.index') }}" class="{{ $nav('journal') }}"><i data-lucide="book-open" class="h-5 w-5"></i> General Journal</a>
            <a href="{{ route('owner.ledger.index') }}" class="{{ $nav('ledger') }}"><i data-lucide="library" class="h-5 w-5"></i> General Ledger</a>
            <a href="{{ route('owner.trial-balance.index') }}" class="{{ $nav('trial-balance') }}"><i data-lucide="scale" class="h-5 w-5"></i> Trial Balance</a>
            <a href="{{ route('owner.financial-statements.index') }}" class="{{ $nav('statements') }}"><i data-lucide="file-spreadsheet" class="h-5 w-5"></i> Financial Statements</a>
            <a href="{{ route('owner.fixed-assets.index') }}" class="{{ $nav('fixed-assets') }}"><i data-lucide="briefcase" class="h-5 w-5"></i> Fixed Assets</a>
            <a href="{{ route('owner.loans.index') }}" class="{{ $nav('loans') }}"><i data-lucide="landmark" class="h-5 w-5"></i> Loans</a>
            <a href="{{ route('owner.bir.index') }}" class="{{ $nav('bir') }}"><i data-lucide="file-check" class="h-5 w-5"></i> BIR Reports</a>

            <p class="mb-1 mt-5 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">MANAGEMENT</p>
            <a href="{{ route('owner.employees.index') }}" class="{{ $nav('employees') }}"><i data-lucide="users" class="h-5 w-5"></i> Employees</a>
            <a href="{{ route('owner.branches.index') }}" class="{{ $nav('branches') }}"><i data-lucide="building-2" class="h-5 w-5"></i> Branches</a>
            <a href="{{ route('owner.activity-logs.index') }}" class="{{ $nav('activity-logs') }}"><i data-lucide="scroll-text" class="h-5 w-5"></i> Activity Log</a>
        </nav>

        <div class="m-4 rounded-xl border border-white/10 bg-white/5 p-4">
            <div class="flex items-center gap-3">
                <span class="relative flex h-3 w-3">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                    <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span>
                </span>
                <span>
                    <strong class="block text-xs">System online</strong>
                    <small class="mt-1 block text-[10px] text-white/45">All branches synchronized</small>
                </span>
            </div>
        </div>
    </aside>

    <div class="min-h-screen lg:ml-[280px]">
        <header class="sticky top-0 z-30 flex min-h-[84px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button id="openSidebar" type="button" class="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 lg:hidden"><i data-lucide="menu" class="h-5 w-5"></i></button>
            <div class="min-w-0">
                <h1 class="truncate text-xl font-extrabold text-slate-900 sm:text-2xl">@yield('heading')</h1>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">@yield('subheading')</p>
            </div>
            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                <span class="hidden items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 sm:flex">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Online
                </span>
                <div class="hidden items-center gap-3 sm:flex">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">{{ $initials }}</span>
                    <span>
                        <strong class="block text-xs">{{ $displayName }}</strong>
                        <small class="block text-[10px] text-slate-500">Owner</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="no-print">@csrf
                    <button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100">Log Out</button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="mx-4 mt-4 rounded-xl border border-green-300 bg-green-50 px-4 py-3 text-xs font-semibold text-green-700 sm:mx-6 sm:text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mx-4 mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700 sm:mx-6 sm:text-sm">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script>
    lucide.createIcons();
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    document.getElementById('openSidebar')?.addEventListener('click', () => { sidebar.classList.remove('-translate-x-full'); backdrop.classList.remove('hidden'); });
    document.getElementById('closeSidebar')?.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); backdrop.classList.add('hidden'); });
    backdrop?.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); backdrop.classList.add('hidden'); });
</script>
@stack('scripts')
</body>
</html>
