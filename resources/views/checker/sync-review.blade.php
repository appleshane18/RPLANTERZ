@extends('layouts.checker')

@section('title', 'Sync Review')
@section('heading', 'Sync Review')
@section('subheading', 'Review pending receipts, discrepancies, and recent stock movements.')

@section('content')
<main class="space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="grid gap-4 sm:grid-cols-3">
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="truck" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Pending Incoming</p>
                <strong class="mt-1 block text-2xl text-slate-900">{{ $pendingIncoming->count() }}</strong>
            </div>
        </article>
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="triangle-alert" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Discrepancies</p>
                <strong class="mt-1 block text-2xl text-amber-700">{{ $discrepancies->count() }}</strong>
            </div>
        </article>
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-agri-50 text-agri-700"><i data-lucide="shopping-bag" class="h-6 w-6"></i></span>
            <div>
                <p class="text-sm font-semibold text-slate-500">Recent Purchases</p>
                <strong class="mt-1 block text-2xl text-slate-900">{{ $recentPurchases->count() }}</strong>
            </div>
        </article>
    </section>

    <section class="soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Incoming</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Pending transfers</h2>
            </div>
            <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}" class="text-xs font-bold text-agri-700 hover:underline">Open transfers</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($pendingIncoming as $transfer)
                <div class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-slate-50/80">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="truck" class="h-5 w-5"></i></span>
                        <div>
                            <strong class="block text-sm text-slate-800">{{ $transfer->referenceCode() }} · {{ $transfer->product?->name }}</strong>
                            <small class="text-xs text-slate-500">From {{ $transfer->sourceBranch?->branch_name }} · x{{ $transfer->quantity_sent }}</small>
                        </div>
                    </div>
                    <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}"
                        class="rounded-lg bg-agri-50 px-3 py-2 text-xs font-bold text-agri-700 hover:bg-agri-100">Receive</a>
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
                        <p class="mt-1 text-xs font-semibold text-amber-700">Short by {{ $transfer->discrepancy_quantity }} · {{ $transfer->discrepancy_reason }}</p>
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
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-8 w-8 place-items-center rounded-lg bg-emerald-50 text-emerald-600"><i data-lucide="plus" class="h-4 w-4"></i></span>
                            <div>
                                <strong class="block text-sm text-slate-800">Purchase · {{ $batch->product?->name }}</strong>
                                <p class="mt-1 text-xs text-slate-500">+{{ $batch->quantity_received }} · {{ $batch->batch_name }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                @foreach ($recentAdjustments as $adjustment)
                    <div class="px-5 py-4">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-8 w-8 place-items-center rounded-lg bg-red-50 text-red-600"><i data-lucide="minus" class="h-4 w-4"></i></span>
                            <div>
                                <strong class="block text-sm text-slate-800">Adjustment · {{ $adjustment->product?->name }}</strong>
                                <p class="mt-1 text-xs text-slate-500">-{{ $adjustment->quantity }} · {{ $adjustment->reason }}</p>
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
</main>
@endsection
