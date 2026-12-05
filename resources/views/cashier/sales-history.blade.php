@extends('layouts.cashier')

@section('title', 'Sales History')
@section('heading', 'Sales History')
@section('subheading', 'Your completed transactions for this branch.')

@section('content')
<main class="page-shell p-4 sm:p-6 lg:p-8 space-y-5">
    <div id="offlineSalesSummary"></div>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Cashier-Sales-History">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Cashier Sales</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Transaction log</h2>
            <p class="mt-1 text-xs text-slate-500">Includes server sales plus temporarily stored offline sales from this device.</p>
        </div>

        <div class="table-scroll-hint overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-right">Total</th>
                        <th class="px-5 py-4">Items</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Sync</th>
                        <th class="px-5 py-4">Receipt</th>
                    </tr>
                </thead>
                <tbody id="salesHistoryBody" class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        @php
                            $payChip = strtolower((string) $sale->payment_method) === 'credit' ? 'chip-violet' : 'chip-green';
                            $syncChip = strtolower((string) $sale->sync_status) === 'synced' ? 'chip-green' : 'chip-amber';
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-bold text-slate-800">{{ $sale->receipt_number }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ optional($sale->transaction_date)->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-5 py-4"><span class="chip {{ $payChip }} capitalize">{{ $sale->payment_method }}</span></td>
                            <td class="px-5 py-4 text-right font-extrabold text-agri-700">
                                ₱{{ number_format((float) $sale->total_amount, 2) }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $sale->items->sum('quantity') }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $sale->receivable?->customer_name ?? '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="chip {{ $syncChip }}">{{ $sale->sync_status }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('documents.sales', $sale) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center text-slate-500">
                                No sales recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-4">
            {{ $sales->links() }}
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const pendingSyncUrl = @json(route('cashier.pending-sync.index'));

    async function hydrateOfflineSales() {
        if (!window.RplanterzOfflineUi) return;
        await window.RplanterzOfflineUi.renderPendingSummary('#offlineSalesSummary', {
            linkHtml: '<a href="' + pendingSyncUrl + '" class="mt-2 inline-flex text-xs font-bold text-amber-800 underline">Open Pending Sync</a>',
        });
        await window.RplanterzOfflineUi.injectPendingIntoSalesTable('#salesHistoryBody');
    }

    window.addEventListener('online', hydrateOfflineSales);
    window.addEventListener('offline', hydrateOfflineSales);
    hydrateOfflineSales();
})();
</script>
@endpush