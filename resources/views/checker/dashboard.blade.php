@extends('layouts.checker')

@section('title', 'Checker Dashboard')
@section('heading', 'Inventory Dashboard')
@section('subheading')
Live stock health for {{ $branch?->branch_name ?? 'your branch' }}.
@endsection

@section('content')
<main class="space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="package" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Products in Stock</p>
                <strong class="mt-1 block text-2xl text-slate-900">{{ $productsInStock }}</strong>
                <small class="text-xs text-slate-400">{{ $categories }} categories</small>
            </div>
        </article>
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="triangle-alert" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Low Stock</p>
                <strong class="mt-1 block text-2xl text-amber-700">{{ $lowStockCount }}</strong>
                <small class="text-xs text-slate-400">{{ $outOfStockCount }} out of stock</small>
            </div>
        </article>
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="truck" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Incoming Transfers</p>
                <strong class="mt-1 block text-2xl text-slate-900">{{ $incomingCount }}</strong>
                <small class="text-xs text-slate-400">{{ $needsReviewCount }} discrepancies</small>
            </div>
        </article>
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-agri-50 text-agri-700"><i data-lucide="circle-dollar-sign" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Inventory Value</p>
                <strong class="mt-1 block text-2xl text-agri-700">₱{{ number_format($inventoryValue, 2) }}</strong>
                <small class="text-xs text-slate-400">At current unit cost</small>
            </div>
        </article>
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        <div class="soft-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="section-kicker">Watchlist</p>
                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">Low stock items</h2>
                </div>
                <a href="{{ route('checker.inventory-levels.index', ['status' => 'low']) }}" class="text-xs font-bold text-agri-700 hover:underline">View all</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($lowStock as $row)
                    <div class="flex items-center justify-between gap-3 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-700"><i data-lucide="package" class="h-5 w-5"></i></span>
                            <div>
                                <strong class="block text-sm text-slate-800">{{ $row->product?->name }}</strong>
                                <small class="text-xs text-slate-500">Reorder at {{ $row->reorder_level }}</small>
                            </div>
                        </div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $row->quantity }} left</span>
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
                <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}" class="text-xs font-bold text-agri-700 hover:underline">Open inbox</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($incomingTransfers as $transfer)
                    <div class="flex items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <strong class="block text-sm text-slate-800">{{ $transfer->referenceCode() }}</strong>
                            <small class="text-xs text-slate-500">{{ $transfer->product?->name }} · from {{ $transfer->sourceBranch?->branch_name }}</small>
                        </div>
                        <span class="text-sm font-extrabold text-slate-900">x{{ $transfer->quantity_sent }}</span>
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
                    <div class="px-5 py-4">
                        <p class="text-sm text-slate-800">{{ $activity->action }}</p>
                        <small class="text-xs text-slate-400">{{ optional($activity->timestamp)->format('M d, Y h:i A') }} · {{ $activity->module }}</small>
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
                    <div class="px-5 py-4 {{ $notification->is_read ? '' : 'bg-agri-50/40' }}">
                        <p class="text-xs font-bold uppercase tracking-wide text-agri-600">{{ $notification->type }}</p>
                        <p class="mt-1 text-sm text-slate-800">{{ $notification->message }}</p>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No notifications yet.</div>
                @endforelse
            </div>
        </div>
    </section>
</main>
@endsection
