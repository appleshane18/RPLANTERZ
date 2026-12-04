@extends('layouts.checker')

@section('title', 'Checker Dashboard')
@section('heading', 'Inventory Dashboard')
@section('subheading')
Live stock health for {{ $branch?->branch_name ?? 'your branch' }}.
@endsection

@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>
    <div id="exportableDocument" class="space-y-5" data-export-name="Checker-Dashboard">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Products in Stock', $productsInStock, "{$categories} categories", 'package', 'text-agri-700', 'tile-green'],
            ['Low Stock', $lowStockCount, "{$outOfStockCount} out of stock", 'triangle-alert', 'text-amber-700', 'tile-amber'],
            ['Incoming Transfers', $incomingCount, "{$needsReviewCount} discrepancies", 'truck', 'text-sky-700', 'tile-sky'],
            ['Inventory Value', '₱'.number_format($inventoryValue, 2), 'At current unit cost', 'circle-dollar-sign', 'text-teal-700', 'tile-teal'],
        ] as [$label, $value, $sub, $icon, $tone, $tile])
            <article class="soft-card kpi-card flex items-center gap-4 p-5 {{ $tone }}">
                <span class="icon-tile {{ $tile }}"><i data-lucide="{{ $icon }}" class="h-6 w-6"></i></span>
                <div>
                    <p class="section-kicker">{{ $label }}</p>
                    <strong class="mt-1 block text-2xl text-slate-900">{{ $value }}</strong>
                    <small class="text-xs text-slate-500">{{ $sub }}</small>
                </div>
            </article>
        @endforeach
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        <div class="soft-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="section-kicker">Watchlist</p>
                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">Low stock items</h2>
                </div>
                <a href="{{ route('checker.inventory-levels.index', ['status' => 'low']) }}" class="btn btn-sm btn-outline-agri">View all</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($lowStock as $row)
                    <div class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-slate-50/80">
                        <div class="flex items-center gap-3">
                            <span class="icon-tile tile-amber"><i data-lucide="package" class="h-5 w-5"></i></span>
                            <div>
                                <strong class="block text-sm text-slate-800">{{ $row->product?->name }}</strong>
                                <small class="text-xs text-slate-500">Reorder at {{ $row->reorder_level }}</small>
                            </div>
                        </div>
                        <span class="chip chip-amber">{{ $row->quantity }} left</span>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No low-stock items.</div>
                @endforelse
            </div>
        </div>

        <div class="soft-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="section-kicker">Transfers</p>
                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">Incoming to receive</h2>
                </div>
                <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}" class="btn btn-sm btn-sky">Open inbox</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($incomingTransfers as $transfer)
                    <div class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-slate-50/80">
                        <div class="flex items-center gap-3">
                            <span class="icon-tile tile-sky"><i data-lucide="truck" class="h-5 w-5"></i></span>
                            <div>
                                <strong class="block text-sm text-slate-800">{{ $transfer->referenceCode() }}</strong>
                                <small class="text-xs text-slate-500">{{ $transfer->product?->name }} · from {{ $transfer->sourceBranch?->branch_name }}</small>
                            </div>
                        </div>
                        <span class="chip chip-sky">x{{ $transfer->quantity_sent }}</span>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No pending incoming transfers.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        <div class="soft-card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="section-kicker">Activity</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Recent actions</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($activities as $activity)
                    <div class="px-5 py-4 transition hover:bg-slate-50/80">
                        <p class="text-sm text-slate-800">{{ $activity->action }}</p>
                        <small class="text-xs text-slate-400">{{ optional($activity->timestamp)->format('M d, Y h:i A') }} · <span class="chip chip-slate">{{ $activity->module }}</span></small>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No recent activity.</div>
                @endforelse
            </div>
        </div>
        <div class="soft-card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="section-kicker">Alerts</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Notifications</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($notifications as $notification)
                    <div class="px-5 py-4 transition {{ $notification->is_read ? 'hover:bg-slate-50/80' : 'bg-agri-50/40' }}">
                        <span class="chip chip-green">{{ $notification->type }}</span>
                        <p class="mt-2 text-sm text-slate-800">{{ $notification->message }}</p>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No notifications yet.</div>
                @endforelse
            </div>
        </div>
    </section>
    </div>
</main>
@endsection