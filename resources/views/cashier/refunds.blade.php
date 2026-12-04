@extends('layouts.cashier')

@section('title', 'Refunds')
@section('heading', 'Refunds')
@section('subheading', 'Process returns against your recent sales.')

@section('content')
<main class="mx-auto grid max-w-[1300px] gap-5 p-4 sm:p-6 lg:grid-cols-[420px_minmax(0,1fr)] lg:p-8">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
        <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">New Refund</p>
        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Return items</h2>

        <form method="POST" action="{{ route('cashier.refunds.store') }}" class="mt-5 space-y-4" id="refundForm">
            @csrf
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Sale receipt</span>
                <select name="transaction_id" id="transactionSelect" required
                    class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm">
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
                <select name="return_condition" required class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm">
                    <option value="resalable">Resalable (return to stock)</option>
                    <option value="damaged">Damaged (do not restock)</option>
                </select>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Reason</span>
                <input type="text" name="reason" class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm"
                    placeholder="Optional reason" />
            </label>

            <div>
                <p class="mb-2 text-sm font-bold text-slate-700">Items to refund</p>
                <div id="refundItems" class="space-y-3 rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">
                    Select a sale to load items.
                </div>
            </div>

            <button type="submit"
                class="h-12 w-full rounded-lg bg-agri-500 text-sm font-bold text-white hover:bg-agri-600">
                Submit Refund
            </button>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-lg font-extrabold text-slate-900">Refund history</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Condition</th>
                        <th class="px-5 py-4 text-right">Amount</th>
                        <th class="px-5 py-4">Reason</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($refunds as $refund)
                        <tr>
                            <td class="px-5 py-4">{{ optional($refund->refund_date)->format('M d, Y h:i A') }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $refund->transaction?->receipt_number }}</td>
                            <td class="px-5 py-4 capitalize">{{ $refund->return_condition }}</td>
                            <td class="px-5 py-4 text-right font-extrabold">
                                ₱{{ number_format((float) $refund->total_refund_amount, 2) }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $refund->reason ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center text-slate-500">No refunds yet.</td>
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
                            class="mt-1 h-10 w-full rounded-lg border border-slate-300 px-3 text-sm" required />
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
})();
</script>
@endpush
