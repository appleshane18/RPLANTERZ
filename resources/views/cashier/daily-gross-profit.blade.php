@extends('layouts.cashier')

@section('title', 'Daily Gross Profit')
@section('heading', 'Daily Gross Profit')
@section('subheading', 'Sales, COGS, and expenses for your shift date.')

@section('content')
<main class="page-shell mx-auto max-w-[1200px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" class="soft-card flex flex-col gap-3 p-5 sm:flex-row sm:items-end">
        <label class="block flex-1">
            <span class="section-kicker mb-2 block">Date</span>
            <input type="date" name="date" value="{{ $date }}" class="field" />
        </label>
        <button type="submit" class="btn btn-sky">
            <i data-lucide="refresh-cw" class="h-4 w-4"></i>
            Refresh
        </button>
    </form>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="space-y-5" data-export-name="Cashier-Daily-Gross-Profit">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Gross Sales', '₱'.number_format($grossSales, 2), "{$salesCount} transactions", 'receipt', 'tile-sky'],
            ['COGS (FIFO)', '₱'.number_format($cogs, 2), '', 'layers', 'tile-amber'],
            ['Gross Profit', '₱'.number_format($grossProfit, 2), '', 'trending-up', 'tile-green'],
            ['Net after Expenses', '₱'.number_format($netProfit, 2), 'Expenses ₱'.number_format($expenses, 2), 'wallet', 'tile-teal'],
        ] as [$label, $value, $sub, $icon, $tile])
            <article class="soft-card kpi-card flex items-center gap-4 p-5">
                <span class="icon-tile {{ $tile }}"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
                <div>
                    <p class="section-kicker">{{ $label }}</p>
                    <strong class="mt-1 block text-xl text-slate-900">{{ $value }}</strong>
                    @if ($sub)<small class="text-xs text-slate-500">{{ $sub }}</small>@endif
                </div>
            </article>
        @endforeach
    </section>

    <section class="soft-card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Detail</p>
            <h2 class="text-lg font-extrabold text-slate-900">Sales for {{ \Illuminate\Support\Carbon::parse($date)->format('M d, Y') }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Time</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-semibold">{{ $sale->receipt_number }}</td>
                            <td class="px-5 py-4">{{ optional($sale->transaction_date)->format('h:i A') }}</td>
                            <td class="px-5 py-4"><span class="chip chip-slate capitalize">{{ $sale->payment_method }}</span></td>
                            <td class="px-5 py-4 text-right font-extrabold">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-14 text-center text-slate-500">No sales for this date.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    </div>
</main>
@endsection