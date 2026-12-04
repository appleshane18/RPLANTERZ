@extends('layouts.owner')

@section('title', 'Dashboard')
@section('heading', 'Owner Dashboard')
@section('subheading', 'Sales, inventory, and accounting snapshots across branches.')

@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>
    <div id="exportableDocument" class="space-y-5" data-export-name="Owner-Dashboard">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['Today Sales', $todaySales, 'receipt', false, 'text-agri-700', 'tile-green'],
            ['Month Sales', $monthSales, 'calendar', false, 'text-sky-700', 'tile-sky'],
            ['Inventory Value', $inventoryValue, 'layers', false, 'text-teal-700', 'tile-teal'],
            ['Open AR', $openAr, 'hand-coins', false, 'text-violet-700', 'tile-violet'],
            ['Pending Refunds', $pendingRefunds, 'undo-2', true, 'text-amber-700', 'tile-amber'],
            ['Low Stock SKUs', $lowStockCount, 'triangle-alert', true, 'text-rose-700', 'tile-rose'],
        ] as [$label, $value, $icon, $isCount, $tone, $tile])
            <article class="soft-card kpi-card p-5 {{ $tone }}">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="section-kicker">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">
                            @if ($isCount)
                                {{ number_format($value) }}
                            @else
                                ₱{{ number_format((float) $value, 2) }}
                            @endif
                        </p>
                    </div>
                    <span class="icon-tile {{ $tile }}"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
                </div>
            </article>
        @endforeach
    </div>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="soft-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="section-kicker">30-day movers</p>
                    <h3 class="font-extrabold text-slate-900">Fast sellers</h3>
                </div>
                <span class="chip chip-green">Hot</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($fastMovers as $row)
                    <div class="flex items-center justify-between px-5 py-3 text-sm">
                        <span class="font-semibold text-slate-800">{{ $row->product?->name ?? 'Product #'.$row->product_id }}</span>
                        <span class="chip chip-green">{{ number_format($row->qty_sold) }} sold</span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-sm text-slate-500">No sales in the last 30 days.</p>
                @endforelse
            </div>
        </section>
        <section class="soft-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="section-kicker">30-day movers</p>
                    <h3 class="font-extrabold text-slate-900">Slow sellers</h3>
                </div>
                <span class="chip chip-amber">Watch</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($slowMovers as $row)
                    <div class="flex items-center justify-between px-5 py-3 text-sm">
                        <span class="font-semibold text-slate-800">{{ $row->product?->name ?? 'Product #'.$row->product_id }}</span>
                        <span class="chip chip-amber">{{ number_format($row->qty_sold) }} sold</span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-sm text-slate-500">No movement data yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="soft-card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="section-kicker">Sales</p>
                <h3 class="font-extrabold text-slate-900">Recent transactions</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3">Receipt</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Total</th><th class="px-3 py-3">Date</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentSales as $sale)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-semibold">{{ $sale->receipt_number }}</td>
                                <td class="px-3 py-3"><span class="chip chip-sky">{{ $sale->branch?->branch_name }}</span></td>
                                <td class="px-3 py-3 font-bold text-agri-700">₱{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-3 py-3 text-slate-500">{{ optional($sale->transaction_date)->format('M d, Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">No sales yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="soft-card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <p class="section-kicker">Audit</p>
                <h3 class="font-extrabold text-slate-900">Recent activity</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentActivity as $log)
                    <div class="px-5 py-3">
                        <p class="text-sm font-semibold text-slate-800">{{ $log->action }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $log->user?->name }} · {{ $log->module }} · {{ optional($log->timestamp)->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="px-5 py-8 text-sm text-slate-500">No activity yet.</p>
                @endforelse
            </div>
        </section>
    </div>
    </div>
</main>
@endsection
