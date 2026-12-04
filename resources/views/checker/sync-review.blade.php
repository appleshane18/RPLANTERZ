@extends('layouts.checker')

@section('title', 'Sync Review')
@section('heading', 'Sync Review')
@section('subheading', 'Review pending receipts, discrepancies, and recent stock movements.')

@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card border border-sky-100 bg-sky-50/60 p-4 text-sm text-sky-950">
        <p class="font-extrabold text-sky-800">Sync scopes</p>
        <p class="mt-1">This page reviews <strong>branch transfer / inventory sync</strong> (incoming receipts and discrepancies). Cashier offline POS sales that are temporarily stored on a device appear under Cashier → <strong>Pending Sync</strong> / Sales History until uploaded.</p>
    </section>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="space-y-5" data-export-name="Checker-Sync-Review">
    <section class="grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['Pending Incoming', $pendingIncoming->count(), 'truck', 'tile-sky'],
            ['Discrepancies', $discrepancies->count(), 'triangle-alert', 'tile-amber'],
            ['Recent Purchases', $recentPurchases->count(), 'shopping-bag', 'tile-green'],
        ] as [$label, $count, $icon, $tile])
            <article class="soft-card kpi-card flex items-center gap-4 p-5">
                <span class="icon-tile {{ $tile }}"><i data-lucide="{{ $icon }}" class="h-6 w-6"></i></span>
                <div>
                    <p class="section-kicker">{{ $label }}</p>
                    <strong class="mt-1 block text-2xl text-slate-900">{{ $count }}</strong>
                </div>
            </article>
        @endforeach
    </section>

    <section class="soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Incoming</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Pending transfers</h2>
            </div>
            <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}" class="btn btn-sm btn-sky">Open transfers</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($pendingIncoming as $transfer)
                <div class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-slate-50/80">
                    <div class="flex items-center gap-3">
                        <span class="icon-tile tile-sky"><i data-lucide="truck" class="h-5 w-5"></i></span>
                        <div>
                            <strong class="block text-sm text-slate-800">{{ $transfer->referenceCode() }} · {{ $transfer->product?->name }}</strong>
                            <small class="text-xs text-slate-500">From {{ $transfer->sourceBranch?->branch_name }} · x{{ $transfer->quantity_sent }}</small>
                        </div>
                    </div>
                    <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}" class="btn btn-sm btn-teal">Receive</a>
                </div>
            @empty
                <div class="px-5 py-12 text-center text-sm text-slate-500">Nothing pending.</div>
            @endforelse
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        <div class="soft-card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="section-kicker">Exceptions</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Discrepancy reviews</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($discrepancies as $transfer)
                    <div class="px-5 py-4">
                        <strong class="block text-sm text-slate-800">{{ $transfer->referenceCode() }} · {{ $transfer->product?->name }}</strong>
                        <p class="mt-2"><span class="chip chip-amber">Short {{ $transfer->discrepancy_quantity }}</span> <span class="text-xs text-slate-600">{{ $transfer->discrepancy_reason }}</span></p>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No discrepancies.</div>
                @endforelse
            </div>
        </div>

        <div class="soft-card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="section-kicker">Activity</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Recent movements</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($recentPurchases as $batch)
                    <div class="px-5 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="icon-tile tile-green"><i data-lucide="plus" class="h-4 w-4"></i></span>
                                <div>
                                    <strong class="block text-sm text-slate-800">Purchase · {{ $batch->product?->name }}</strong>
                                    <p class="mt-1 text-xs text-slate-500"><span class="chip chip-green">+{{ $batch->quantity_received }}</span> {{ $batch->batch_name }}</p>
                                </div>
                            </div>
                            <a href="{{ route('documents.purchases', $batch) }}" class="btn btn-sm btn-outline-agri shrink-0" target="_blank" rel="noopener">Receipt</a>
                        </div>
                    </div>
                @endforeach
                @foreach ($recentAdjustments as $adjustment)
                    <div class="px-5 py-4">
                        <div class="flex items-start gap-3">
                            <span class="icon-tile tile-rose"><i data-lucide="minus" class="h-4 w-4"></i></span>
                            <div>
                                <strong class="block text-sm text-slate-800">Adjustment · {{ $adjustment->product?->name }}</strong>
                                <p class="mt-1 text-xs text-slate-500"><span class="chip chip-rose">-{{ $adjustment->quantity }}</span> {{ $adjustment->reason }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if ($recentPurchases->isEmpty() && $recentAdjustments->isEmpty())
                    <div class="px-5 py-12 text-center text-sm text-slate-500">No recent movements.</div>
                @endif
            </div>
        </div>
    </section>
    </div>
</main>
@endsection