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

    <div id="offlineSalesSummary"></div>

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
            <p class="mt-1 text-xs text-slate-500">Server totals above. Local pending offline sales for today are listed separately below when present.</p>
        </div>
        <div class="table-scroll-hint overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Time</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="dailySalesBody" class="divide-y divide-slate-100">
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

    <section class="soft-card overflow-hidden">
        <div class="border-b border-amber-100 bg-amber-50/40 px-5 py-4">
            <p class="section-kicker text-amber-700">Offline pending</p>
            <h2 class="text-lg font-extrabold text-slate-900">Temporarily stored sales (not in server totals yet)</h2>
        </div>
        <div id="dailyOfflinePendingList" class="divide-y divide-slate-100"></div>
    </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const selectedDate = @json($date);
    const pendingSyncUrl = @json(route('cashier.pending-sync.index'));

    async function hydrateOffline() {
        if (!window.RplanterzOfflineUi || typeof getPendingSales !== 'function') return;

        await window.RplanterzOfflineUi.renderPendingSummary('#offlineSalesSummary', {
            linkHtml: '<a href="' + pendingSyncUrl + '" class="mt-2 inline-flex text-xs font-bold text-amber-800 underline">Review & sync</a>',
        });

        const pending = await getPendingSales();
        const forDate = pending.filter(function (sale) {
            if (!sale.queued_at) return true;
            return String(sale.queued_at).slice(0, 10) === selectedDate;
        });

        const list = document.getElementById('dailyOfflinePendingList');
        if (!list) return;

        if (!forDate.length) {
            list.innerHTML = '<div class="px-5 py-10 text-center text-sm text-slate-500">No local offline sales for this date.</div>';
            return;
        }

        list.innerHTML = forDate.map(function (sale) {
            return window.RplanterzOfflineUi.saleCardHtml(sale, { showActions: true });
        }).join('');
        window.RplanterzOfflineUi.bindPrintButtons(list);
        lucide.createIcons();
    }

    window.addEventListener('online', hydrateOffline);
    window.addEventListener('offline', hydrateOffline);
    hydrateOffline();
})();
</script>
@endpush