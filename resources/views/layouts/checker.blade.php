<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Checker') | RPLANTERZ</title>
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
        .sidebar-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 999px;
        }
        .soft-card {
            border: 1px solid rgb(226 232 240);
            background: white;
            border-radius: 1rem;
            box-shadow: 0 5px 22px rgba(26, 61, 37, 0.07);
        }
        .section-kicker {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #2e7d32;
        }
        @media print {
            aside, header, .no-print { display: none !important; }
            body { background: white; }
            .lg\:ml-\[270px\] { margin-left: 0 !important; }
        }
    </style>
    @stack('head')
</head>
<body class="bg-[#f3f6f3] font-sans text-slate-800">
@php
    $currentUser = $currentUser ?? auth()->user();
    $branch = $branch ?? $currentUser?->branch;
    $displayName = $currentUser?->name ?? 'Checker';
    $displayRole = ucfirst(strtolower($currentUser?->role ?? 'checker'));
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('') ?: 'CH';
    $active = $active ?? '';
    $pendingTransfers = $pendingTransfers
        ?? \App\Models\StockTransfer::query()
            ->where('destination_branch_id', $currentUser?->branch_id)
            ->where('status', 'pending')
            ->count();
    $unreadNotifications = $unreadNotifications
        ?? \App\Models\Notification::query()
            ->where('user_id', $currentUser?->user_id)
            ->where('is_read', false)
            ->count();
    $syncReviewCount = $pendingTransfers
        + \App\Models\StockTransfer::query()
            ->where('destination_branch_id', $currentUser?->branch_id)
            ->where('status', 'completed')
            ->where('discrepancy_quantity', '>', 0)
            ->count();
@endphp

<div class="min-h-screen">
    <button id="sidebarBackdrop" type="button" aria-label="Close sidebar"
        class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></button>

    <aside id="sidebar"
        class="sidebar-scrollbar fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col overflow-y-auto bg-[#0d4729] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">
        <div class="flex min-h-[84px] items-center gap-3 border-b border-white/10 px-5">
            <span class="grid h-11 w-11 flex-none place-items-center rounded-full bg-white/10 text-[#89d998]">
                <i data-lucide="leaf" class="h-7 w-7"></i>
            </span>
            <span>
                <strong class="block text-lg font-extrabold tracking-[0.05em]">RPLANTERZ</strong>
                <small class="mt-1 block text-[11px] text-white/60">RBS Planterz Agri-Supply</small>
            </span>
            <button id="closeSidebar" type="button" aria-label="Close sidebar"
                class="ml-auto grid h-9 w-9 place-items-center rounded-lg text-white/70 hover:bg-white/10 lg:hidden">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <div class="mx-4 mt-5 rounded-xl border border-white/10 bg-white/5 p-3">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-full bg-[#efbd47] text-xs font-extrabold text-[#173b23]">
                    {{ $initials }}
                </span>
                <span>
                    <strong class="block text-sm">Checker Workspace</strong>
                    <small class="mt-1 block text-[10px] text-white/50">
                        {{ $branch?->branch_name ?? 'Unassigned branch' }}
                    </small>
                </span>
            </div>
        </div>

        <nav class="flex-1 px-3 py-6">
            <p class="mb-2 px-3 text-[10px] font-extrabold tracking-[0.16em] text-[#82bd90]">CHECKER MENU</p>
            @php
                $base = 'mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold transition';
                $on = 'bg-agri-500 text-white';
                $off = 'text-white/70 hover:bg-white/10 hover:text-white';
            @endphp

            <a href="{{ route('checker.inventory') }}" class="{{ $base }} {{ $active === 'dashboard' ? $on : $off }}">
                <i data-lucide="layout-dashboard" class="h-5 w-5"></i> Dashboard
            </a>
            <a href="{{ route('checker.products.index') }}" class="{{ $base }} {{ $active === 'products' ? $on : $off }}">
                <i data-lucide="package" class="h-5 w-5"></i> Products
            </a>
            <a href="{{ route('checker.purchases.index') }}" class="{{ $base }} {{ $active === 'purchases' ? $on : $off }}">
                <i data-lucide="shopping-bag" class="h-5 w-5"></i> Supplier Purchases
            </a>
            <a href="{{ route('checker.adjustments.index') }}" class="{{ $base }} {{ $active === 'adjustments' ? $on : $off }}">
                <i data-lucide="sliders-horizontal" class="h-5 w-5"></i> Stock Adjustments
            </a>
            <a href="{{ route('checker.transfers.index') }}" class="{{ $base }} {{ $active === 'transfers' ? $on : $off }}">
                <i data-lucide="arrow-left-right" class="h-5 w-5"></i> Stock Transfers
                <span class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                    {{ $pendingTransfers }}
                </span>
            </a>
            <a href="{{ route('checker.barcodes.index') }}" class="{{ $base }} {{ $active === 'barcodes' ? $on : $off }}">
                <i data-lucide="barcode" class="h-5 w-5"></i> Barcode Labels
            </a>
            <a href="{{ route('checker.inventory-levels.index') }}" class="{{ $base }} {{ $active === 'inventory-levels' ? $on : $off }}">
                <i data-lucide="layers" class="h-5 w-5"></i> Inventory Levels
            </a>
            <a href="{{ route('checker.sync-review.index') }}" class="{{ $base }} {{ $active === 'sync-review' ? $on : $off }}">
                <i data-lucide="refresh-cw" class="h-5 w-5"></i> Sync Review
                <span class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                    {{ $syncReviewCount }}
                </span>
            </a>
            <a href="{{ route('checker.notifications.index') }}" class="{{ $base }} {{ $active === 'notifications' ? $on : $off }}">
                <i data-lucide="bell" class="h-5 w-5"></i> Notifications
                <span class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                    {{ $unreadNotifications }}
                </span>
            </a>
        </nav>

        <div class="m-4 rounded-xl border border-white/10 bg-white/5 p-4">
            <div class="flex items-center gap-3">
                <span class="relative flex h-3 w-3">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                    <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span>
                </span>
                <span>
                    <strong class="block text-xs">System online</strong>
                    <small class="mt-1 block text-[10px] text-white/45">Inventory data is synchronized</small>
                </span>
            </div>
        </div>
    </aside>

    <div class="min-h-screen lg:ml-[270px]">
        <header class="sticky top-0 z-30 flex min-h-[84px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button id="openSidebar" type="button" aria-label="Open sidebar"
                class="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 lg:hidden">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
            <div class="min-w-0">
                @hasSection('breadcrumb')
                    <p class="mb-1 text-xs font-semibold text-slate-400">@yield('breadcrumb')</p>
                @endif
                <h1 class="truncate text-xl font-extrabold text-slate-900 sm:text-2xl">@yield('heading')</h1>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">@yield('subheading')</p>
            </div>
            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                <span class="hidden rounded-full bg-agri-50 px-4 py-2 text-xs font-bold text-agri-700 md:block">
                    {{ $branch?->branch_name ?? 'Unassigned Branch' }}
                </span>
                <span class="hidden items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 sm:flex">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Online
                </span>
                <a href="{{ route('checker.notifications.index') }}"
                    class="relative grid h-10 w-10 place-items-center rounded-full border border-slate-200 text-slate-600">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white">
                        {{ $unreadNotifications }}
                    </span>
                </a>
                <div class="hidden items-center gap-3 sm:flex">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">{{ $initials }}</span>
                    <span>
                        <strong class="block text-xs">{{ $displayName }}</strong>
                        <small class="block text-[10px] text-slate-500">{{ $displayRole }}</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="no-print">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100">
                        Log Out
                    </button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="mx-4 mt-4 rounded-xl border border-green-300 bg-green-50 px-4 py-3 text-xs font-semibold text-green-700 sm:mx-6 sm:text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mx-4 mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700 sm:mx-6 sm:text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script>
    lucide.createIcons();
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    document.getElementById('openSidebar')?.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    });
    document.getElementById('closeSidebar')?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    });
    backdrop?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    });
</script>
@stack('scripts')
</body>
</html>
