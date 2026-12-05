@extends('layouts.cashier')

@section('title', 'Refunds')
@section('heading', 'Refunds')
@section('subheading', 'Process returns against your recent sales.')

@section('content')
<main class="page-shell mx-auto grid max-w-[1300px] gap-5 p-4 sm:p-6 lg:grid-cols-[420px_minmax(0,1fr)] lg:p-8">
    <section class="soft-card p-5">
        <p class="section-kicker">New Refund</p>
        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Return items</h2>

        <form method="POST" action="{{ route('cashier.refunds.store') }}" class="mt-5 space-y-4" id="refundForm">
            @csrf
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Sale receipt</span>
                <select name="transaction_id" id="transactionSelect" required class="field">
                    <option value="">Select a sale</option>
                    @foreach ($recentSales as $sale)
                        <option value="{{ $sale->transaction_id }}"
                            data-items='@json($sale->refund_item_options)'>
                            {{ $sale->receipt_number }} · ₱{{ number_format((float) $sale->total_amount, 2) }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Return condition</span>
                <select name="return_condition" required class="field">
                    <option value="resalable">Resalable (return to stock)</option>
                    <option value="damaged">Damaged (do not restock)</option>
                </select>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Reason</span>
                <input type="text" name="reason" class="field" placeholder="Optional reason" />
            </label>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-700">Items to refund</p>
                <div id="refundItems" class="space-y-3 rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">
                    Select a sale to load items.
                </div>
            </div>

            <button type="submit" class="btn btn-rose w-full">
                <i data-lucide="undo-2" class="h-4 w-4"></i>
                Submit Refund
            </button>
        </form>
    </section>

    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Cashier-Refunds">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">History</p>
                <h2 class="text-lg font-extrabold text-slate-900">Refund history</h2>
            </div>
            <div class="no-print">
                @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
            </div>
        </div>
        <div class="table-scroll-hint overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Condition</th>
                        <th class="px-5 py-4 text-right">Amount</th>
                        <th class="px-5 py-4">Reason</th>
                        <th class="px-5 py-4">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($refunds as $refund)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4">{{ optional($refund->refund_date)->format('M d, Y h:i A') }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $refund->transaction?->receipt_number }}</td>
                            <td class="px-5 py-4"><span class="chip {{ $refund->return_condition === 'resalable' ? 'chip-green' : 'chip-amber' }} capitalize">{{ $refund->return_condition }}</span></td>
                            <td class="px-5 py-4 text-right font-extrabold text-rose-700">
                                ₱{{ number_format((float) $refund->total_refund_amount, 2) }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $refund->reason ?: '—' }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('documents.refunds', $refund) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center text-slate-500">No refunds yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $refunds->links() }}</div>
    </section>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const select = document.getElementById('transactionSelect');
    const container = document.getElementById('refundItems');

    function renderItems(items) {
        if (!items.length) {
            container.innerHTML = 'No items found for this sale.';
            container.className = 'space-y-3 rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500';
            return;
        }

        container.className = 'space-y-3';
        container.innerHTML = items.map(function (item, index) {
            return `
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <strong class="block text-sm text-slate-800">${item.name || ('Product #' + item.product_id)}</strong>
                            <small class="mt-1 block text-xs text-slate-500">Sold: ${item.quantity} · ₱${Number(item.unit_price).toFixed(2)}</small>
                        </div>
                    </div>
                    <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}" />
                    <label class="mt-3 block text-xs font-bold text-slate-600">
                        Refund qty
                        <input type="number" name="items[${index}][quantity]" min="1" max="${item.quantity}" value="${item.quantity}"
                            class="field mt-1" required />
                    </label>
                </div>
            `;
        }).join('');
    }

    select.addEventListener('change', function () {
        const option = select.options[select.selectedIndex];
        const raw = option.getAttribute('data-items');
        if (!raw) {
            container.innerHTML = 'Select a sale to load items.';
            return;
        }
        renderItems(JSON.parse(raw));
    });

    const refundForm = document.getElementById('refundForm');
    refundForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (!refundForm.reportValidity()) return;

        const receipt = select.options[select.selectedIndex]?.text || 'selected sale';
        const approved = window.CashierDialog
            ? await window.CashierDialog.confirm({
                title: 'Submit refund?',
                message: 'Process this refund against ' + receipt + '?',
                confirmText: 'Submit Refund',
                cancelText: 'Cancel',
                tone: 'rose',
            })
            : true;

        if (approved) refundForm.submit();
    });
})();
</script>
@endpush