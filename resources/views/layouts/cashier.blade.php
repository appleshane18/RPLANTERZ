<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Cashier') | RPLANTERZ</title>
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
    </style>
    @stack('head')
</head>
<body class="bg-[#f3f6f3] font-sans text-slate-800">
@php
    $currentUser = $currentUser ?? auth()->user();
    $branch = $branch ?? $currentUser?->branch;
    $displayName = $currentUser?->name ?? 'Cashier';
    $displayRole = ucfirst(strtolower($currentUser?->role ?? 'cashier'));
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('') ?: 'CA';
    $active = $active ?? '';
    $unreadNotifications = $unreadNotifications
        ?? \App\Models\Notification::query()
            ->where('user_id', $currentUser?->user_id)
            ->where('is_read', false)
            ->count();
@endphp

<div class="min-h-screen">
    <button id="sidebarBackdrop" type="button" aria-label="Close sidebar"
        class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></button>

    <aside id="sidebar"
        class="sidebar-scrollbar fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col overflow-y-auto bg-[#0e472a] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">
        <div class="flex min-h-[84px] items-center gap-3 border-b border-white/10 px-5">
            <span class="grid h-11 w-11 flex-none place-items-center rounded-full bg-white/10 text-[#8cda9a]">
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

        <nav class="flex-1 px-3 pb-6 pt-7">
            <p class="mb-3 px-3 text-[11px] font-extrabold tracking-[0.15em] text-[#85bd91]">CASHIER MENU</p>

            @php
                $linkBase = 'mt-1 flex min-h-12 items-center gap-3 rounded-lg px-4 text-sm font-semibold transition';
                $activeClass = 'bg-[#2e7d32] font-bold text-white';
                $idleClass = 'text-white/70 hover:bg-white/10 hover:text-white';
            @endphp

            <a href="{{ route('cashier.pos') }}"
                class="{{ $linkBase }} {{ $active === 'pos' ? $activeClass : $idleClass }} {{ $active === 'pos' ? '' : 'mt-0' }}">
                <i data-lucide="credit-card" class="h-5 w-5"></i>
                Point of Sale
            </a>
            <a href="{{ route('cashier.sales-history.index') }}"
                class="{{ $linkBase }} {{ $active === 'sales-history' ? $activeClass : $idleClass }}">
                <i data-lucide="history" class="h-5 w-5"></i>
                Sales History
            </a>
            <a href="{{ route('cashier.refunds.index') }}"
                class="{{ $linkBase }} {{ $active === 'refunds' ? $activeClass : $idleClass }}">
                <i data-lucide="rotate-ccw" class="h-5 w-5"></i>
                Refunds
            </a>
            <a href="{{ route('cashier.expenses.index') }}"
                class="{{ $linkBase }} {{ $active === 'expenses' ? $activeClass : $idleClass }}">
                <i data-lucide="philippine-peso" class="h-5 w-5"></i>
                Expenses
            </a>
            <a href="{{ route('cashier.daily-gross-profit.index') }}"
                class="{{ $linkBase }} {{ $active === 'daily-gross-profit' ? $activeClass : $idleClass }}">
                <i data-lucide="clock-3" class="h-5 w-5"></i>
                Daily Gross Profit
            </a>
            <a href="{{ route('cashier.pending-sync.index') }}"
                class="{{ $linkBase }} {{ $active === 'pending-sync' ? $activeClass : $idleClass }}">
                <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                Pending Sync
                <span id="sidebarPendingCount"
                    class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                    0
                </span>
            </a>
            <a href="{{ route('cashier.notifications.index') }}"
                class="{{ $linkBase }} {{ $active === 'notifications' ? $activeClass : $idleClass }}">
                <i data-lucide="message-square-text" class="h-5 w-5"></i>
                Notifications
                <span
                    class="ml-auto grid h-6 min-w-6 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-extrabold text-amber-950">
                    {{ $unreadNotifications }}
                </span>
            </a>
        </nav>

        <div class="p-4">
            <div class="rounded-xl border border-white/20 bg-white/5 p-4">
                <div class="flex items-center gap-3">
                    <span id="connectionDot" class="relative flex h-3 w-3">
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span>
                    </span>
                    <span>
                        <strong id="connectionLabel" class="block text-sm">Online</strong>
                        <small id="connectionMeta" class="mt-1 block text-[11px] text-white/55">Ready to sync</small>
                    </span>
                </div>
            </div>
        </div>
    </aside>

    <div class="min-h-screen lg:ml-[270px]">
        <header
            class="sticky top-0 z-30 flex min-h-[84px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button id="openSidebar" type="button" aria-label="Open sidebar"
                class="mr-3 grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-slate-700 lg:hidden">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">@yield('heading')</h1>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">@yield('subheading')</p>
            </div>
            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                <span class="hidden rounded-full bg-agri-50 px-4 py-2 text-xs font-bold text-agri-700 md:block">
                    {{ $branch?->branch_name ?? 'Unassigned Branch' }}
                </span>
                <span id="headerOnlineBadge"
                    class="hidden items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 sm:flex">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Online
                </span>
                <a href="{{ route('cashier.notifications.index') }}" aria-label="Notifications"
                    class="relative grid h-10 w-10 place-items-center rounded-full border border-slate-200 text-slate-600">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    <span
                        class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white">
                        {{ $unreadNotifications }}
                    </span>
                </a>
                <div class="flex items-center gap-3 rounded-lg">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">
                        {{ $initials }}
                    </span>
                    <span class="hidden text-left sm:block">
                        <strong class="block text-xs text-slate-800">{{ $displayName }}</strong>
                        <small class="mt-1 block text-[10px] text-slate-500">{{ $displayRole }}</small>
                    </span>
                </div>
                <button id="cashierLogoutButton" type="button"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                    Log Out
                </button>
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

<div id="cashierLogoutModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
    <section role="dialog" aria-modal="true" class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-amber-50 text-amber-600">
            <i data-lucide="receipt" class="h-8 w-8"></i>
        </span>
        <h2 class="mt-5 text-2xl font-extrabold text-slate-900">Clocking out already?</h2>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            Wrap up your sales and make sure pending transactions are saved before you leave the counter.
        </p>
        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            <button id="cancelCashierLogout" type="button"
                class="h-11 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">
                Back
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="h-11 w-full rounded-xl bg-amber-600 text-sm font-bold text-white hover:bg-amber-700">
                    End my shift
                </button>
            </form>
        </div>
    </section>
</div>

<script src="{{ asset('js/offline.js') }}"></script>
<script>
    lucide.createIcons();

    (function () {
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const openSidebar = document.getElementById('openSidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const logoutModal = document.getElementById('cashierLogoutModal');

        function showSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarBackdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function hideSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarBackdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        openSidebar?.addEventListener('click', showSidebar);
        closeSidebar?.addEventListener('click', hideSidebar);
        sidebarBackdrop?.addEventListener('click', hideSidebar);

        document.getElementById('cashierLogoutButton')?.addEventListener('click', function () {
            logoutModal.classList.remove('hidden');
            logoutModal.classList.add('flex');
        });

        document.getElementById('cancelCashierLogout')?.addEventListener('click', function () {
            logoutModal.classList.add('hidden');
            logoutModal.classList.remove('flex');
        });

        async function refreshPendingCount() {
            if (typeof getPendingSales !== 'function') return;
            try {
                const pending = await getPendingSales();
                const count = pending.length;
                const badge = document.getElementById('sidebarPendingCount');
                if (badge) badge.textContent = String(count);
                const meta = document.getElementById('connectionMeta');
                if (meta && navigator.onLine) {
                    meta.textContent = count > 0
                        ? count + ' sales waiting to sync'
                        : 'All sales synced';
                }
            } catch (error) {
                console.error(error);
            }
        }

        function setOnlineState(isOnline) {
            const label = document.getElementById('connectionLabel');
            const meta = document.getElementById('connectionMeta');
            const badge = document.getElementById('headerOnlineBadge');
            const dot = document.getElementById('connectionDot');

            if (label) label.textContent = isOnline ? 'Online' : 'Working offline';
            if (badge) {
                badge.className = isOnline
                    ? 'hidden items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700 sm:flex'
                    : 'hidden items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700 sm:flex';
                badge.innerHTML = isOnline
                    ? '<span class="h-2 w-2 rounded-full bg-emerald-500"></span>Online'
                    : '<span class="h-2 w-2 rounded-full bg-amber-500"></span>Offline';
            }
            if (dot) {
                dot.innerHTML = isOnline
                    ? '<span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span>'
                    : '<span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-50"></span><span class="relative inline-flex h-3 w-3 rounded-full bg-amber-400"></span>';
            }
            if (meta && !isOnline) {
                meta.textContent = 'Sales will sync when online';
            }
            refreshPendingCount();
        }

        window.addEventListener('online', function () { setOnlineState(true); });
        window.addEventListener('offline', function () { setOnlineState(false); });
        setOnlineState(navigator.onLine);
        refreshPendingCount();
        window.refreshCashierPendingCount = refreshPendingCount;
    })();
</script>
@stack('scripts')
</body>
</html>
