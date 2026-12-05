@extends('layouts.owner')

@section('title', 'Dashboard')
@section('heading', 'Owner Dashboard')
@section('subheading', $selectedBranch ? ($selectedBranch->branch_name.' performance snapshot') : 'Consolidated sales, inventory, and charts across branches.')

@push('head')
<style>
    .dash-line { fill: none; stroke-width: 3.2; stroke-linecap: round; stroke-linejoin: round; }
    .dash-grid path { fill: none; stroke: #e8ede9; stroke-width: 1; }
    .dash-hit { cursor: pointer; }
    .dash-point { transition: r .15s ease, filter .15s ease; }
    .dash-hit:hover + .dash-point,
    .dash-point.is-hot { filter: drop-shadow(0 0 4px rgba(15, 90, 31, .35)); }
    .chart-tip {
        position: fixed;
        z-index: 80;
        min-width: 160px;
        max-width: 260px;
        pointer-events: none;
        opacity: 0;
        transform: translate(-50%, calc(-100% - 12px));
        transition: opacity .12s ease;
        border-radius: 0.9rem;
        border: 1px solid #c9d6c9;
        background: #fff;
        box-shadow: 0 16px 36px rgba(15, 50, 28, 0.16);
        padding: 0.75rem 0.9rem;
        color: #0f172a;
    }
    .chart-tip.is-open { opacity: 1; }
    .chart-tip__kicker {
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #157a28;
    }
    .chart-tip__title { margin-top: 0.2rem; font-size: 0.92rem; font-weight: 800; }
    .chart-tip__rows { margin-top: 0.55rem; display: grid; gap: 0.35rem; }
    .chart-tip__row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        font-size: 0.8rem;
    }
    .chart-tip__row span { color: #64748b; }
    .chart-tip__row strong { color: #0f172a; }
    .chart-tip__dot {
        display: inline-block;
        width: 0.55rem;
        height: 0.55rem;
        border-radius: 999px;
        margin-right: 0.35rem;
        vertical-align: middle;
    }
    .chart-hoverable { cursor: pointer; transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease; }
    .chart-hoverable:hover {
        transform: translateY(-1px);
        border-color: #8fb48f;
        box-shadow: 0 10px 24px rgba(15, 50, 28, 0.1);
    }
</style>
@endpush

@section('content')
@php
    $trendMax = max(1, collect($salesTrend)->max('total') ?: 0);
    if (!empty($branchTrendSeries)) {
        foreach ($branchTrendSeries as $series) {
            $trendMax = max($trendMax, max($series['points'] ?: [0]));
        }
    }
    $chartW = 820;
    $chartH = 290;
    $padL = 58;
    $padR = 28;
    $padT = 24;
    $padB = 42;
    $plotW = $chartW - $padL - $padR;
    $plotH = $chartH - $padT - $padB;
    $pointCount = max(1, count($salesTrend));
    $xAt = function (int $i) use ($padL, $plotW, $pointCount) {
        if ($pointCount <= 1) return $padL + ($plotW / 2);
        return $padL + ($plotW * ($i / ($pointCount - 1)));
    };
    $yAt = function (float $value) use ($padT, $plotH, $trendMax) {
        return $padT + $plotH - (($value / $trendMax) * $plotH);
    };
    $buildPath = function (array $points) use ($xAt, $yAt) {
        $d = [];
        foreach ($points as $i => $value) {
            $cmd = $i === 0 ? 'M' : 'L';
            $d[] = $cmd.sprintf('%.1f %.1f', $xAt((int) $i), $yAt((float) $value));
        }
        return implode(' ', $d);
    };
    $selectedTotals = collect($salesTrend)->pluck('total')->map(fn ($v) => (float) $v)->all();
    $selectedPath = $buildPath($selectedTotals);
    $areaPath = $selectedPath
        ? $selectedPath.' L'.sprintf('%.1f %.1f', $xAt($pointCount - 1), $padT + $plotH)
            .' L'.sprintf('%.1f %.1f', $xAt(0), $padT + $plotH).' Z'
        : '';
    $branchCompareMax = max(1, (float) collect($branchComparison)->max('total'));
    $yTicks = [1, 0.75, 0.5, 0.25, 0];
@endphp

<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card p-4 sm:p-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="section-kicker">Branch filter</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">View dashboard by branch</h2>
                <p class="mt-1 text-sm text-slate-500">Switch between consolidated and per-branch charts.</p>
            </div>
            <form method="GET" action="{{ route('owner.dashboard') }}" class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center" id="branchFilterForm">
                <div class="hidden flex-wrap items-center gap-2 sm:flex">
                    <a href="{{ route('owner.dashboard') }}"
                        class="btn btn-sm {{ $branchId ? 'btn-ghost' : 'btn-primary' }}">
                        All Branches
                    </a>
                    @foreach ($branches as $branch)
                        <a href="{{ route('owner.dashboard', ['branch_id' => $branch->branch_id]) }}"
                            class="btn btn-sm {{ (int) $branchId === (int) $branch->branch_id ? 'btn-primary' : 'btn-ghost' }}">
                            {{ $branch->branch_name }}
                        </a>
                    @endforeach
                </div>
                <label class="sr-only" for="branchSelect">Branch</label>
                <select id="branchSelect" name="branch_id" class="field h-11 w-full sm:ml-0 sm:max-w-[220px]"
                    onchange="window.location = this.value ? '{{ route('owner.dashboard') }}?branch_id=' + this.value : '{{ route('owner.dashboard') }}'">
                    <option value="">All Branches</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_id }}" @selected((int) $branchId === (int) $branch->branch_id)>
                            {{ $branch->branch_name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </section>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>

    <div id="exportableDocument" class="space-y-5" data-export-name="Owner-Dashboard{{ $selectedBranch ? '-'.$selectedBranch->branch_name : '-All-Branches' }}">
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

        <div class="grid gap-5 xl:grid-cols-[1.65fr_0.95fr]">
            <section class="soft-card overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="section-kicker">Sales Performance</p>
                        <h3 class="font-extrabold text-slate-900">Sales Trend</h3>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Last 7 days
                            {{ $selectedBranch ? '· '.$selectedBranch->branch_name : '· by branch' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 sm:ml-auto">
                        @if (!empty($branchTrendSeries))
                            @foreach ($branchTrendSeries as $series)
                                <span class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $series['color'] }}"></span>
                                    {{ $series['name'] }}
                                </span>
                            @endforeach
                        @else
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                                <span class="h-2.5 w-2.5 rounded-full bg-agri-600"></span>
                                {{ $selectedBranch?->branch_name ?? 'Selected branch' }}
                            </span>
                        @endif
                    </div>
                </div>
                <p class="px-5 pt-3 text-xs font-semibold text-slate-400 md:hidden">Tap chart for details · swipe if needed</p>
                <div class="relative overflow-x-auto p-4 sm:p-5" id="salesTrendWrap">
                    <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" class="h-auto w-full min-w-0 sm:min-w-[680px]" role="img"
                        aria-label="Sales trend chart" id="salesTrendChart">
                        <defs>
                            <linearGradient id="selectedTrendFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#176b31" stop-opacity="0.22"></stop>
                                <stop offset="100%" stop-color="#176b31" stop-opacity="0"></stop>
                            </linearGradient>
                        </defs>

                        <g class="dash-grid">
                            @foreach ($yTicks as $tick)
                                @php $y = $padT + $plotH * (1 - $tick); @endphp
                                <path d="M{{ $padL }} {{ $y }} H{{ $chartW - $padR }}"></path>
                            @endforeach
                        </g>

                        <g fill="#94a3b8" font-size="12" font-family="Arial, sans-serif">
                            @foreach ($yTicks as $tick)
                                @php $y = $padT + $plotH * (1 - $tick); @endphp
                                <text x="8" y="{{ $y + 4 }}">₱{{ number_format($trendMax * $tick, 0) }}</text>
                            @endforeach
                        </g>

                        <line id="trendGuide" x1="0" y1="{{ $padT }}" x2="0" y2="{{ $padT + $plotH }}"
                            stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" opacity="0"></line>

                        @if (!empty($branchTrendSeries))
                            @foreach ($branchTrendSeries as $series)
                                <path class="dash-line" stroke="{{ $series['color'] }}"
                                    d="{{ $buildPath($series['points']) }}"></path>
                            @endforeach
                            @foreach ($salesTrend as $i => $day)
                                @php
                                    $tipRows = collect($branchTrendSeries)->map(fn ($series) => [
                                        'label' => $series['name'],
                                        'value' => '₱'.number_format((float) ($series['points'][$i] ?? 0), 2),
                                        'color' => $series['color'],
                                    ])->values()->all();
                                    $dayTotal = collect($branchTrendSeries)->sum(fn ($series) => (float) ($series['points'][$i] ?? 0));
                                @endphp
                                <g class="trend-day-group" data-day-index="{{ $i }}">
                                    <rect class="dash-hit trend-day-hit"
                                        x="{{ $xAt((int) $i) - ($plotW / max(1, $pointCount - 1) / 2) }}"
                                        y="{{ $padT }}"
                                        width="{{ max(28, $plotW / max(1, $pointCount - 1)) }}"
                                        height="{{ $plotH }}"
                                        fill="transparent"
                                        data-tip-title="{{ $day['label'] }}"
                                        data-tip-kicker="Daily sales"
                                        data-tip-rows='@json($tipRows)'
                                        data-tip-extra="Total · ₱{{ number_format($dayTotal, 2) }}"
                                        data-guide-x="{{ $xAt((int) $i) }}"></rect>
                                    @foreach ($branchTrendSeries as $series)
                                        <circle class="dash-point"
                                            cx="{{ $xAt((int) $i) }}"
                                            cy="{{ $yAt((float) ($series['points'][$i] ?? 0)) }}"
                                            r="4.5"
                                            fill="#fff"
                                            stroke="{{ $series['color'] }}"
                                            stroke-width="3"></circle>
                                    @endforeach
                                </g>
                            @endforeach
                        @else
                            @if ($areaPath)
                                <path d="{{ $areaPath }}" fill="url(#selectedTrendFill)"></path>
                            @endif
                            <path class="dash-line" stroke="#176b31" d="{{ $selectedPath }}"></path>
                            @foreach ($selectedTotals as $i => $value)
                                @php
                                    $tipRows = [[
                                        'label' => $selectedBranch?->branch_name ?? 'Selected branch',
                                        'value' => '₱'.number_format((float) $value, 2),
                                        'color' => '#176b31',
                                    ]];
                                @endphp
                                <g class="trend-day-group" data-day-index="{{ $i }}">
                                    <circle class="dash-hit trend-day-hit"
                                        cx="{{ $xAt((int) $i) }}"
                                        cy="{{ $yAt((float) $value) }}"
                                        r="14"
                                        fill="transparent"
                                        data-tip-title="{{ $salesTrend[$i]['label'] }}"
                                        data-tip-kicker="Daily sales"
                                        data-tip-rows='@json($tipRows)'
                                        data-tip-extra="Sales · ₱{{ number_format((float) $value, 2) }}"
                                        data-guide-x="{{ $xAt((int) $i) }}"></circle>
                                    <circle class="dash-point"
                                        cx="{{ $xAt((int) $i) }}"
                                        cy="{{ $yAt((float) $value) }}"
                                        r="4.5"
                                        fill="#fff"
                                        stroke="#176b31"
                                        stroke-width="3"></circle>
                                </g>
                            @endforeach
                        @endif

                        <g fill="#64748b" font-size="12" text-anchor="middle" font-family="Arial, sans-serif">
                            @foreach ($salesTrend as $i => $day)
                                <text x="{{ $xAt((int) $i) }}" y="{{ $chartH - 12 }}">{{ $day['label'] }}</text>
                            @endforeach
                        </g>
                    </svg>
                </div>
            </section>

            <section class="soft-card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <p class="section-kicker">Sales Mix</p>
                    <h3 class="font-extrabold text-slate-900">Sales by Category</h3>
                    <p class="mt-0.5 text-xs text-slate-500">This month {{ $selectedBranch ? '· '.$selectedBranch->branch_name : '' }}</p>
                </div>
                <div class="space-y-5 p-5">
                    @forelse ($categorySales as $index => $row)
                        @php
                            $colors = ['bg-green-500', 'bg-sky-500', 'bg-violet-500', 'bg-amber-500', 'bg-teal-500', 'bg-rose-500'];
                            $hex = ['#22c55e', '#0ea5e9', '#8b5cf6', '#f59e0b', '#14b8a6', '#f43f5e'];
                            $color = $colors[$index % count($colors)];
                            $dot = $hex[$index % count($hex)];
                            $share = $monthSales > 0 ? round(($row['total'] / $monthSales) * 100, 1) : 0;
                            $catRows = [[
                                'label' => 'Amount',
                                'value' => '₱'.number_format($row['total'], 2),
                                'color' => $dot,
                            ], [
                                'label' => 'Share of month',
                                'value' => $share.'%',
                                'color' => $dot,
                            ]];
                        @endphp
                        <div class="chart-hoverable rounded-xl border border-transparent px-2 py-2 -mx-2"
                            data-chart-tip
                            data-tip-kicker="Category"
                            data-tip-title="{{ $row['category'] }}"
                            data-tip-rows='@json($catRows)'
                            data-tip-extra="This month sales mix">
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="font-semibold text-slate-600">{{ $row['category'] }}</span>
                                <strong>₱{{ number_format($row['total'], 2) }}</strong>
                            </div>
                            <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $color }}" style="width: {{ max(4, $row['percent']) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">No category sales this month.</p>
                    @endforelse
                </div>
            </section>
        </div>

        @if (!$branchId)
            <section class="soft-card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <p class="section-kicker">Branch comparison</p>
                    <h3 class="font-extrabold text-slate-900">Month sales by branch</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Consolidated view across Kabacan and M’lang</p>
                </div>
                <div class="grid gap-4 p-5 sm:grid-cols-2">
                    @foreach ($branchComparison as $index => $row)
                        @php
                            $barColors = ['bg-sky-500', 'bg-violet-500', 'bg-teal-500', 'bg-amber-500'];
                            $hex = ['#0ea5e9', '#8b5cf6', '#14b8a6', '#f59e0b'];
                            $bar = $barColors[$index % count($barColors)];
                            $dot = $hex[$index % count($hex)];
                            $pct = round(($row['total'] / $branchCompareMax) * 100);
                            $share = collect($branchComparison)->sum('total') > 0
                                ? round(($row['total'] / collect($branchComparison)->sum('total')) * 100, 1)
                                : 0;
                            $branchRows = [[
                                'label' => 'Month sales',
                                'value' => '₱'.number_format($row['total'], 2),
                                'color' => $dot,
                            ], [
                                'label' => 'Share',
                                'value' => $share.'%',
                                'color' => $dot,
                            ]];
                        @endphp
                        <article class="chart-hoverable rounded-xl border border-slate-200 bg-slate-50/70 p-4"
                            data-chart-tip
                            data-tip-kicker="Branch"
                            data-tip-title="{{ $row['name'] }}"
                            data-tip-rows='@json($branchRows)'
                            data-tip-extra="Compared against other branches this month">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-extrabold text-slate-800">{{ $row['name'] }}</p>
                                    <p class="mt-1 text-xs text-slate-500">This month</p>
                                </div>
                                <strong class="text-lg text-agri-700">₱{{ number_format($row['total'], 2) }}</strong>
                            </div>
                            <div class="mt-4 h-3 overflow-hidden rounded-full bg-white">
                                <div class="h-full rounded-full {{ $bar }}" style="width: {{ max(4, $pct) }}%"></div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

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

<div id="chartTooltip" class="chart-tip" role="tooltip" aria-hidden="true">
    <p class="chart-tip__kicker" data-tip-kicker></p>
    <p class="chart-tip__title" data-tip-title></p>
    <div class="chart-tip__rows" data-tip-rows></div>
    <p class="mt-2 text-[11px] font-semibold text-slate-500" data-tip-extra></p>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const tip = document.getElementById('chartTooltip');
    if (!tip) return;

    const kickerEl = tip.querySelector('[data-tip-kicker]');
    const titleEl = tip.querySelector('[data-tip-title]');
    const rowsEl = tip.querySelector('[data-tip-rows]');
    const extraEl = tip.querySelector('[data-tip-extra]');
    const guide = document.getElementById('trendGuide');

    function parseRows(raw) {
        try {
            const rows = JSON.parse(raw || '[]');
            return Array.isArray(rows) ? rows : [];
        } catch (e) {
            return [];
        }
    }

    function showTip(target, clientX, clientY) {
        const rows = parseRows(target.getAttribute('data-tip-rows'));
        kickerEl.textContent = target.getAttribute('data-tip-kicker') || 'Details';
        titleEl.textContent = target.getAttribute('data-tip-title') || '';
        extraEl.textContent = target.getAttribute('data-tip-extra') || '';
        rowsEl.innerHTML = rows.map(function (row) {
            const color = row.color || '#176b31';
            return '<div class="chart-tip__row">'
                + '<span><i class="chart-tip__dot" style="background:' + color + '"></i>' + (row.label || '') + '</span>'
                + '<strong>' + (row.value || '') + '</strong>'
                + '</div>';
        }).join('');

        tip.classList.add('is-open');
        tip.setAttribute('aria-hidden', 'false');

        const pad = 14;
        const width = tip.offsetWidth || 180;
        const height = tip.offsetHeight || 90;
        let left = clientX;
        let top = clientY - 12;

        if (left - width / 2 < pad) left = pad + width / 2;
        if (left + width / 2 > window.innerWidth - pad) left = window.innerWidth - pad - width / 2;
        if (top - height < pad) top = clientY + height + 18;

        tip.style.left = left + 'px';
        tip.style.top = top + 'px';
    }

    function hideTip() {
        tip.classList.remove('is-open');
        tip.setAttribute('aria-hidden', 'true');
        if (guide) guide.setAttribute('opacity', '0');
        document.querySelectorAll('.dash-point.is-hot').forEach(function (el) {
            el.classList.remove('is-hot');
            el.setAttribute('r', '4.5');
        });
    }

    function activateGroup(hit) {
        const group = hit.closest('.trend-day-group');
        document.querySelectorAll('.dash-point.is-hot').forEach(function (el) {
            el.classList.remove('is-hot');
            el.setAttribute('r', '4.5');
        });
        if (!group) return;
        group.querySelectorAll('.dash-point').forEach(function (point) {
            point.classList.add('is-hot');
            point.setAttribute('r', '6.5');
        });
        if (guide) {
            const x = hit.getAttribute('data-guide-x');
            if (x) {
                guide.setAttribute('x1', x);
                guide.setAttribute('x2', x);
                guide.setAttribute('opacity', '1');
            }
        }
    }

    document.querySelectorAll('.trend-day-hit, [data-chart-tip]').forEach(function (el) {
        el.addEventListener('pointerenter', function (event) {
            if (event.pointerType === 'touch') return;
            if (el.classList.contains('trend-day-hit')) activateGroup(el);
            showTip(el, event.clientX, event.clientY);
        });
        el.addEventListener('pointermove', function (event) {
            if (event.pointerType === 'touch') return;
            showTip(el, event.clientX, event.clientY);
        });
        el.addEventListener('pointerleave', function (event) {
            if (event.pointerType === 'touch') return;
            hideTip();
        });
        el.addEventListener('click', function (event) {
            const rect = el.getBoundingClientRect();
            if (el.classList.contains('trend-day-hit')) activateGroup(el);
            showTip(el, rect.left + rect.width / 2, Math.max(rect.top, 12));
            event.stopPropagation();
        });
        el.addEventListener('focus', function (event) {
            const rect = el.getBoundingClientRect();
            if (el.classList.contains('trend-day-hit')) activateGroup(el);
            showTip(el, rect.left + rect.width / 2, rect.top);
        });
        el.addEventListener('blur', hideTip);
        if (el.classList.contains('trend-day-hit') || el.hasAttribute('data-chart-tip')) {
            el.setAttribute('tabindex', '0');
        }
    });
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.trend-day-hit, [data-chart-tip], #chartTip')) {
            hideTip();
        }
    });

    window.addEventListener('scroll', hideTip, true);
})();
</script>
@endpush
