@extends('layouts.owner')
@section('title', 'BIR Reports')
@section('heading', 'BIR Compliance Reference Reports')
@section('subheading', 'Categorized Non-VAT reference forms for Percentage Tax, Income Tax, Sales Book, and Annual Inventory List.')
@section('content')
@php
    $filterQuery = array_filter([
        'from' => $from,
        'to' => $to,
        'branch_id' => $branchId,
    ], fn ($v) => $v !== null && $v !== '');

    $formRoutes = [
        'percentage-tax' => 'documents.bir.percentage-tax',
        'income-tax' => 'documents.bir.income-tax',
        'sales-book' => 'documents.bir.sales-book',
        'inventory-list' => 'documents.bir.inventory-list',
    ];

    $toneMap = [
        'amber' => 'tile-amber text-amber-700',
        'sky' => 'tile-sky text-sky-700',
        'teal' => 'tile-teal text-teal-700',
        'green' => 'tile-green text-agri-700',
    ];
@endphp
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" class="soft-card flex flex-wrap items-end gap-3 p-4">
        <input type="hidden" name="report" value="{{ $report }}" />
        <div>
            <label class="mb-1 block text-[11px] font-extrabold uppercase tracking-wide text-slate-500">From</label>
            <input type="date" name="from" value="{{ $from }}" class="field" />
        </div>
        <div>
            <label class="mb-1 block text-[11px] font-extrabold uppercase tracking-wide text-slate-500">To</label>
            <input type="date" name="to" value="{{ $to }}" class="field" />
        </div>
        <div>
            <label class="mb-1 block text-[11px] font-extrabold uppercase tracking-wide text-slate-500">Branch</label>
            <select name="branch_id" class="field min-w-[12rem]">
                <option value="">All branches</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->branch_id }}" @selected((int) $branchId === (int) $b->branch_id)>{{ $b->branch_name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-sky"><i data-lucide="calendar" class="h-4 w-4"></i> Apply period</button>
    </form>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('owner.bir.index', $filterQuery + ['report' => 'overview']) }}"
           class="chip {{ $report === 'overview' ? 'chip-sky' : '' }}">Overview</a>
        @foreach ($categories as $cat)
            <a href="{{ route('owner.bir.index', $filterQuery + ['report' => $cat['key']]) }}"
               class="chip {{ $report === $cat['key'] ? 'chip-sky' : '' }}">{{ $cat['title'] }}</a>
        @endforeach
    </div>

    @if ($report === 'overview')
        <section class="grid gap-4 md:grid-cols-2">
            @foreach ($categories as $cat)
                <article class="soft-card kpi-card p-5 {{ explode(' ', $toneMap[$cat['tone']] ?? 'text-slate-700')[1] ?? 'text-slate-700' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="section-kicker">{{ $cat['form'] }}</p>
                            <h3 class="mt-2 text-xl font-extrabold text-slate-900">{{ $cat['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ $cat['blurb'] }}</p>
                            <p class="mt-4 text-2xl font-extrabold text-slate-900">₱{{ number_format($cat['amount'], 2) }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $cat['amount_label'] }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('owner.bir.index', $filterQuery + ['report' => $cat['key']]) }}" class="btn btn-sm btn-outline-agri">Open category</a>
                                <a href="{{ route($formRoutes[$cat['key']], $filterQuery) }}" class="btn btn-sm btn-sky" target="_blank" rel="noopener">
                                    <i data-lucide="file-text" class="h-4 w-4"></i> Download form
                                </a>
                            </div>
                        </div>
                        <span class="icon-tile {{ explode(' ', $toneMap[$cat['tone']] ?? 'tile-sky')[0] }}"><i data-lucide="{{ $cat['icon'] }}" class="h-5 w-5"></i></span>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="soft-card border border-amber-200/80 bg-amber-50/60 p-5 text-sm text-amber-950">
            <p class="font-extrabold uppercase tracking-wide text-amber-800">Paper coverage checklist</p>
            <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                <li class="flex gap-2"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 text-agri-600"></i> Quarterly Percentage Tax computation (2551Q reference)</li>
                <li class="flex gap-2"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 text-agri-600"></i> Income tax reference computation</li>
                <li class="flex gap-2"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 text-agri-600"></i> Sales Book / sales register</li>
                <li class="flex gap-2"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 text-agri-600"></i> Annual Inventory List (RMC 57-2015 reference)</li>
            </ul>
            <p class="mt-3 text-xs text-amber-800/90">Each category opens a printable BIR-style form with Print / PDF / Excel / DOC export. These are owner preparation references—not accredited electronic BIR submissions.</p>
        </section>
    @else
        @php $activeCat = collect($categories)->firstWhere('key', $report); @endphp
        <section class="soft-card p-5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="section-kicker">{{ $activeCat['form'] ?? 'BIR' }}</p>
                    <h3 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $activeCat['title'] ?? 'Report' }}</h3>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ $activeCat['blurb'] ?? '' }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route($formRoutes[$report], $filterQuery) }}" class="btn btn-sky" target="_blank" rel="noopener">
                        <i data-lucide="download" class="h-4 w-4"></i> Open form format
                    </a>
                    @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export preview'])
                </div>
            </div>
        </section>

        <div id="exportableDocument" class="space-y-5" data-export-name="Owner-BIR-{{ str_replace('-', '_', $report) }}-{{ $from }}-{{ $to }}">
            @if ($report === 'percentage-tax')
                <div class="grid gap-4 sm:grid-cols-3">
                    <article class="soft-card kpi-card p-5 text-amber-700">
                        <p class="section-kicker">Taxable receipts</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">₱{{ number_format($percentageTaxBase, 2) }}</p>
                    </article>
                    <article class="soft-card kpi-card p-5 text-slate-700">
                        <p class="section-kicker">Rate · Q{{ $quarter }} {{ $taxYear }}</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($percentageRate * 100, 0) }}%</p>
                    </article>
                    <article class="soft-card kpi-card p-5 text-amber-700">
                        <p class="section-kicker">Tax due (reference)</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">₱{{ number_format($percentageTax, 2) }}</p>
                    </article>
                </div>
                <section class="soft-card overflow-hidden">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h3 class="font-extrabold text-slate-900">2551Q computation lines</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                                <tr><th class="px-5 py-4">Particulars</th><th class="px-3 py-4 text-right">Amount</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="px-5 py-4">Gross sales / receipts</td><td class="px-3 py-4 text-right font-bold">₱{{ number_format($grossSales, 2) }}</td></tr>
                                <tr><td class="px-5 py-4">Less: Approved returns</td><td class="px-3 py-4 text-right">(₱{{ number_format($salesReturns, 2) }})</td></tr>
                                <tr><td class="px-5 py-4">Taxable base</td><td class="px-3 py-4 text-right font-bold">₱{{ number_format($percentageTaxBase, 2) }}</td></tr>
                                <tr><td class="px-5 py-4">Percentage tax due</td><td class="px-3 py-4 text-right font-extrabold text-agri-700">₱{{ number_format($percentageTax, 2) }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            @elseif ($report === 'income-tax')
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="soft-card kpi-card p-5 text-sky-700"><p class="section-kicker">Net receipts</p><p class="mt-2 text-xl font-extrabold text-slate-900">₱{{ number_format($netReceipts, 2) }}</p></article>
                    <article class="soft-card kpi-card p-5 text-rose-700"><p class="section-kicker">COGS (FIFO)</p><p class="mt-2 text-xl font-extrabold text-slate-900">₱{{ number_format($cogs, 2) }}</p></article>
                    <article class="soft-card kpi-card p-5 text-amber-700"><p class="section-kicker">Expenses</p><p class="mt-2 text-xl font-extrabold text-slate-900">₱{{ number_format($expenses, 2) }}</p></article>
                    <article class="soft-card kpi-card p-5 text-agri-700"><p class="section-kicker">Taxable income</p><p class="mt-2 text-xl font-extrabold text-slate-900">₱{{ number_format($taxableIncome, 2) }}</p></article>
                </div>
                <section class="soft-card overflow-hidden">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h3 class="font-extrabold text-slate-900">Income tax worksheet</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                                <tr><th class="px-5 py-4">Particulars</th><th class="px-3 py-4 text-right">Amount</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="px-5 py-4">Gross sales</td><td class="px-3 py-4 text-right font-bold">₱{{ number_format($grossSales, 2) }}</td></tr>
                                <tr><td class="px-5 py-4">Less: Returns</td><td class="px-3 py-4 text-right">(₱{{ number_format($salesReturns, 2) }})</td></tr>
                                <tr><td class="px-5 py-4">Net receipts</td><td class="px-3 py-4 text-right font-bold">₱{{ number_format($netReceipts, 2) }}</td></tr>
                                <tr><td class="px-5 py-4">Less: COGS</td><td class="px-3 py-4 text-right">(₱{{ number_format($cogs, 2) }})</td></tr>
                                <tr><td class="px-5 py-4">Gross income</td><td class="px-3 py-4 text-right font-bold">₱{{ number_format($grossIncome, 2) }}</td></tr>
                                <tr><td class="px-5 py-4">Less: Expenses</td><td class="px-3 py-4 text-right">(₱{{ number_format($expenses, 2) }})</td></tr>
                                <tr><td class="px-5 py-4 font-extrabold">Taxable income (reference)</td><td class="px-3 py-4 text-right font-extrabold text-agri-700">₱{{ number_format($taxableIncome, 2) }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            @elseif ($report === 'sales-book')
                <section class="soft-card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div>
                            <p class="section-kicker">Sales register</p>
                            <h3 class="font-extrabold text-slate-900">Sales Book</h3>
                        </div>
                        <span class="chip chip-sky">₱{{ number_format($grossSales, 2) }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">Date</th>
                                    <th class="px-3 py-4">Receipt</th>
                                    <th class="px-3 py-4">Customer</th>
                                    <th class="px-3 py-4">Branch</th>
                                    <th class="px-3 py-4">Payment</th>
                                    <th class="px-3 py-4 text-right">Gross</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($salesBook as $sale)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="px-5 py-4 text-slate-600">{{ $sale['date_display'] }}</td>
                                        <td class="px-3 py-4 font-semibold">{{ $sale['receipt_number'] }}</td>
                                        <td class="px-3 py-4">{{ $sale['customer'] }}</td>
                                        <td class="px-3 py-4">{{ $sale['branch'] }}</td>
                                        <td class="px-3 py-4">{{ $sale['payment_method'] }}</td>
                                        <td class="px-3 py-4 text-right font-bold text-agri-700">₱{{ number_format($sale['gross_sales'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No sales for this period.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @elseif ($report === 'inventory-list')
                <section class="soft-card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div>
                            <p class="section-kicker">RMC 57-2015</p>
                            <h3 class="font-extrabold text-slate-900">Annual Inventory List</h3>
                        </div>
                        <span class="chip chip-sky">₱{{ number_format($inventoryTotal, 2) }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">Product</th>
                                    <th class="px-3 py-4">Branch</th>
                                    <th class="px-3 py-4 text-right">Qty</th>
                                    <th class="px-3 py-4 text-right">Unit cost</th>
                                    <th class="px-3 py-4 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($inventoryList as $row)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="px-5 py-4 font-semibold">{{ $row['product'] }}</td>
                                        <td class="px-3 py-4">{{ $row['branch'] }}</td>
                                        <td class="px-3 py-4 text-right">{{ number_format($row['quantity']) }}</td>
                                        <td class="px-3 py-4 text-right">₱{{ number_format($row['unit_cost'], 2) }}</td>
                                        <td class="px-3 py-4 text-right font-bold">₱{{ number_format($row['total_cost'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No inventory on hand.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>
    @endif
</main>
@endsection
