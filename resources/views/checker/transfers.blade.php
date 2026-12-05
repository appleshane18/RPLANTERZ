@extends('layouts.checker')

@section('title', 'Stock Transfers')
@section('heading', 'Stock Transfers')
@section('subheading', 'Send, receive, and review inter-branch inventory.')

@section('content')
@php
    $tabBtn = fn ($name) => 'btn btn-sm '.($tab === $name ? 'btn-primary' : 'btn-ghost');
@endphp

<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="soft-card overflow-hidden">
        <div class="flex flex-wrap gap-2 border-b border-slate-100 px-4 py-3">
            <a href="{{ route('checker.transfers.index', ['tab' => 'send']) }}"
                class="{{ $tabBtn('send') }}">Send Transfer</a>
            <a href="{{ route('checker.transfers.index', ['tab' => 'incoming']) }}"
                class="{{ $tabBtn('incoming') }}">
                Incoming
                <span class="chip chip-amber">{{ $incoming->count() }}</span>
            </a>
            <a href="{{ route('checker.transfers.index', ['tab' => 'history']) }}"
                class="{{ $tabBtn('history') }}">History</a>
        </div>

        @if ($tab === 'send')
            <form method="POST" action="{{ route('checker.transfers.store') }}" class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Product</span>
                    <select name="product_id" required class="field">
                        <option value="">Select product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->product_id }}">
                                {{ $product->name }} ({{ $stockMap[$product->product_id] ?? 0 }})
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Destination</span>
                    <select name="destination_branch_id" required class="field">
                        <option value="">Select branch</option>
                        @foreach ($branches as $dest)
                            <option value="{{ $dest->branch_id }}">{{ $dest->branch_name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Quantity</span>
                    <input type="number" min="1" name="quantity" required class="field" />
                </label>
                <div class="sm:col-span-2 lg:col-span-4 flex justify-end">
                    <button class="btn btn-sky">
                        <i data-lucide="send" class="h-4 w-4"></i>
                        Create Transfer
                    </button>
                </div>
            </form>
        @elseif ($tab === 'incoming')
            <div class="grid gap-0 xl:grid-cols-[340px_minmax(0,1fr)]">
                <div class="border-b border-slate-100 xl:border-b-0 xl:border-r">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <p class="section-kicker">Awaiting Receipt</p>
                        <h3 class="mt-1 text-base font-extrabold text-slate-900">Incoming transfers</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($incoming as $transfer)
                            <a href="{{ route('checker.transfers.index', ['tab' => 'incoming', 'transfer' => $transfer->transfer_id]) }}"
                                @class([
                                    'block px-5 py-4 transition hover:bg-slate-50',
                                    'bg-agri-50/60' => $selected && $selected->transfer_id === $transfer->transfer_id,
                                ])>
                                <div class="flex items-start gap-3">
                                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-agri-700 shadow-sm">
                                        <i data-lucide="truck" class="h-5 w-5"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <strong class="text-sm text-slate-900">{{ $transfer->referenceCode() }}</strong>
                                            <span class="chip chip-amber">Pending</span>
                                        </div>
                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $transfer->sourceBranch?->branch_name }} → {{ $branch?->branch_name }}
                                        </p>
                                        <p class="mt-1 text-xs font-semibold text-slate-700">
                                            {{ $transfer->product?->name }} · x{{ $transfer->quantity_sent }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="px-5 py-12 text-center text-sm text-slate-500">No incoming transfers.</div>
                        @endforelse
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    @if ($selected)
                        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="section-kicker">Receiving Details</p>
                                <h3 class="mt-1 text-xl font-extrabold text-slate-900">{{ $selected->referenceCode() }}</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Sent by {{ $selected->requestedBy?->name ?? 'Checker' }}
                                    · {{ optional($selected->transfer_date)->format('M d, Y h:i A') }}
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('checker.transfers.receive', $selected) }}" id="receiveForm" class="space-y-5">
                            @csrf
                            <div class="overflow-hidden rounded-2xl border border-slate-200">
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                                        <tr>
                                            <th class="px-4 py-3">Product</th>
                                            <th class="px-4 py-3 text-center">Qty Sent</th>
                                            <th class="px-4 py-3 text-center">Qty Received</th>
                                            <th class="px-4 py-3 text-center">Difference</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="receiveRow">
                                            <td class="px-4 py-4">
                                                <strong class="block text-slate-800">{{ $selected->product?->name }}</strong>
                                                <small class="text-xs text-slate-400">{{ $selected->product?->barcode }}</small>
                                            </td>
                                            <td class="px-4 py-4 text-center font-extrabold">
                                                <span id="qtySent">{{ $selected->quantity_sent }}</span>
                                            </td>
                                            <td class="px-4 py-4 text-center">
                                                <input id="qtyReceived" type="number" min="0" max="{{ $selected->quantity_sent }}"
                                                    name="quantity_received" value="{{ $selected->quantity_sent }}"
                                                    class="mx-auto h-11 w-24 rounded-lg border border-slate-300 px-3 text-center text-sm font-bold outline-none focus:border-agri-500" required />
                                            </td>
                                            <td class="px-4 py-4 text-center">
                                                <strong id="qtyDiff" class="text-slate-700">0</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="discrepancyBox" class="hidden rounded-2xl border border-red-200 bg-red-50 p-4">
                                <div class="flex items-start gap-3">
                                    <span class="grid h-10 w-10 place-items-center rounded-full bg-white text-red-600">
                                        <i data-lucide="triangle-alert" class="h-5 w-5"></i>
                                    </span>
                                    <div class="flex-1">
                                        <strong class="block text-sm text-red-800">Discrepancy detected</strong>
                                        <p id="discrepancyText" class="mt-1 text-xs leading-5 text-red-700/90"></p>
                                        <label class="mt-3 block">
                                            <span class="mb-2 block text-sm font-bold text-red-900">Required remarks</span>
                                            <textarea id="discrepancyReason" name="discrepancy_reason" rows="3"
                                                placeholder="Explain missing, excess, or damaged items..."
                                                class="w-full rounded-lg border border-red-200 bg-white px-4 py-3 text-sm outline-none focus:border-red-400"></textarea>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs text-slate-500">
                                    Receipt will be recorded under {{ $currentUser->name }} on {{ now()->format('M d, Y') }}.
                                </p>
                                <button id="confirmReceiptBtn" type="submit"
                                    class="btn btn-primary disabled:cursor-not-allowed disabled:opacity-50">
                                    <i data-lucide="circle-check" class="h-4 w-4"></i>
                                    Confirm Receipt
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="flex min-h-[280px] flex-col items-center justify-center text-center">
                            <span class="grid h-16 w-16 place-items-center rounded-full bg-slate-100 text-slate-400">
                                <i data-lucide="inbox" class="h-8 w-8"></i>
                            </span>
                            <h3 class="mt-4 text-lg font-bold text-slate-700">Nothing to receive</h3>
                            <p class="mt-2 text-sm text-slate-500">Incoming transfers for your branch will appear here.</p>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="table-scroll-hint overflow-x-auto">
                <table class="w-full min-w-[980px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Ref</th>
                            <th class="px-5 py-4">Product</th>
                            <th class="px-5 py-4">From</th>
                            <th class="px-5 py-4">To</th>
                            <th class="px-5 py-4 text-right">Sent</th>
                            <th class="px-5 py-4 text-right">Received</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Date</th>
                            <th class="px-5 py-4">Receipt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transfers as $transfer)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 font-semibold">{{ $transfer->referenceCode() }}</td>
                                <td class="px-5 py-4">{{ $transfer->product?->name }}</td>
                                <td class="px-5 py-4">{{ $transfer->sourceBranch?->branch_name }}</td>
                                <td class="px-5 py-4">{{ $transfer->destinationBranch?->branch_name }}</td>
                                <td class="px-5 py-4 text-right">{{ $transfer->quantity_sent }}</td>
                                <td class="px-5 py-4 text-right">{{ $transfer->quantity_received ?? '—' }}</td>
                                <td class="px-5 py-4 capitalize">
                                    <span @class([
                                        'rounded-full px-3 py-1 text-[10px] font-bold',
                                        'bg-amber-50 text-amber-700' => $transfer->status === 'pending',
                                        'bg-emerald-50 text-emerald-700' => $transfer->status === 'completed',
                                    ])>{{ $transfer->status }}</span>
                                    @if ($transfer->discrepancy_quantity > 0)
                                        <span class="ml-1 text-[10px] font-bold text-red-600">disc. {{ $transfer->discrepancy_quantity }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-500">{{ optional($transfer->transfer_date)->format('M d, Y') }}</td>
                                <td class="px-5 py-4">
                                    @if ($transfer->status === 'completed')
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('documents.transfers', $transfer) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Trust Receipt</a>
                                            <button type="button"
                                                class="open-receipt btn btn-sm btn-ghost text-xs font-bold text-agri-700"
                                                data-receipt='@json([
                                                    "ref" => $transfer->referenceCode(),
                                                    "date" => optional($transfer->received_date)->format("F d, Y"),
                                                    "from" => $transfer->sourceBranch?->branch_name,
                                                    "to" => $transfer->destinationBranch?->branch_name,
                                                    "receiver" => $transfer->receivedBy?->name,
                                                    "product" => $transfer->product?->name,
                                                    "barcode" => $transfer->product?->barcode,
                                                    "qty" => $transfer->quantity_received,
                                                    "unit_price" => (float) ($transfer->product?->selling_price ?? 0),
                                                ])'>
                                                View
                                            </button>
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-5 py-14 text-center text-slate-500">No transfers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $transfers->links() }}</div>
        @endif
    </div>
</main>

<div id="trustReceiptModal" class="fixed inset-0 z-[85] hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm">
    <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between bg-[#0d4729] px-5 py-4 text-white">
            <div>
                <h3 class="text-lg font-extrabold">Trust Receipt Agreement</h3>
                <p id="receiptMeta" class="mt-1 text-xs text-white/70"></p>
            </div>
            <div class="no-print flex items-center gap-2">
                <button type="button" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold" data-export-action="print" data-export-target-direct="#trustReceiptPrintArea">Print</button>
                <button type="button" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold" data-export-action="pdf" data-export-target-direct="#trustReceiptPrintArea">PDF</button>
                <button type="button" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold" data-export-action="doc" data-export-target-direct="#trustReceiptPrintArea">DOC</button>
                <button type="button" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold" data-export-action="excel" data-export-target-direct="#trustReceiptPrintArea">Excel</button>
                <button id="closeReceipt" type="button" class="grid h-9 w-9 place-items-center rounded-full bg-white/10">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        </div>
        <div id="trustReceiptPrintArea" class="space-y-5 p-6" data-export-name="Trust-Receipt">
            <div class="text-center">
                <strong class="block text-lg tracking-wide text-slate-900">RBS PLANTERZ AGRI-SUPPLY</strong>
                <p class="mt-1 text-xs text-slate-500">Inter-branch stock custody document</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Entruster</p>
                    <strong id="receiptFrom" class="mt-1 block text-sm text-slate-800"></strong>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Trustee</p>
                    <strong id="receiptTo" class="mt-1 block text-sm text-slate-800"></strong>
                    <small id="receiptReceiver" class="text-xs text-slate-500"></small>
                </div>
            </div>
            <div class="overflow-hidden rounded-xl border border-slate-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-900 text-[11px] font-bold uppercase tracking-wide text-white">
                        <tr>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Barcode</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="px-4 py-3 text-right">Unit Price</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="receiptProduct" class="px-4 py-3 font-semibold"></td>
                            <td id="receiptBarcode" class="px-4 py-3 font-mono text-xs"></td>
                            <td id="receiptQty" class="px-4 py-3 text-right"></td>
                            <td id="receiptUnit" class="px-4 py-3 text-right"></td>
                            <td id="receiptTotal" class="px-4 py-3 text-right font-extrabold"></td>
                        </tr>
                    </tbody>
                </table>
                <div class="bg-agri-500 px-4 py-3 text-sm font-bold text-white">
                    <div class="flex items-center justify-between">
                        <span>Total Amount in Trust</span>
                        <span id="receiptGrand"></span>
                    </div>
                </div>
            </div>
            <div class="rounded-full bg-agri-50 px-4 py-3 text-center text-sm font-bold text-agri-800">
                ✓ Transfer confirmed
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const sent = Number(document.getElementById('qtySent')?.textContent || 0);
    const received = document.getElementById('qtyReceived');
    const diffEl = document.getElementById('qtyDiff');
    const row = document.getElementById('receiveRow');
    const box = document.getElementById('discrepancyBox');
    const text = document.getElementById('discrepancyText');
    const reason = document.getElementById('discrepancyReason');
    const button = document.getElementById('confirmReceiptBtn');

    function refreshDiff() {
        if (!received || !diffEl) return;
        const qty = Number(received.value || 0);
        const diff = qty - sent;
        diffEl.textContent = String(diff);
        const hasDisc = diff !== 0;
        diffEl.className = hasDisc ? 'text-red-600' : 'text-slate-700';
        row?.classList.toggle('bg-red-50/40', hasDisc);
        row?.classList.toggle('border-l-4', hasDisc);
        row?.classList.toggle('border-red-500', hasDisc);
        box?.classList.toggle('hidden', !hasDisc);
        if (text) {
            text.textContent = hasDisc
                ? 'Discrepancy of ' + Math.abs(diff) + ' will be recorded and the Owner will be notified. Compare the delivered items before confirming.'
                : '';
        }
        if (button) {
            button.disabled = hasDisc && !(reason?.value || '').trim();
        }
    }

    received?.addEventListener('input', refreshDiff);
    reason?.addEventListener('input', refreshDiff);
    refreshDiff();

    const peso = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', minimumFractionDigits: 2 });
    const modal = document.getElementById('trustReceiptModal');

    function openReceipt(data) {
        const total = (Number(data.qty) || 0) * (Number(data.unit_price) || 0);
        document.getElementById('receiptMeta').textContent = data.ref + ' · ' + (data.date || '');
        document.getElementById('receiptFrom').textContent = data.from || '—';
        document.getElementById('receiptTo').textContent = data.to || '—';
        document.getElementById('receiptReceiver').textContent = data.receiver ? ('Received by: ' + data.receiver) : '';
        document.getElementById('receiptProduct').textContent = data.product || '—';
        document.getElementById('receiptBarcode').textContent = data.barcode || '—';
        document.getElementById('receiptQty').textContent = data.qty ?? '—';
        document.getElementById('receiptUnit').textContent = peso.format(Number(data.unit_price) || 0);
        document.getElementById('receiptTotal').textContent = peso.format(total);
        document.getElementById('receiptGrand').textContent = peso.format(total);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        lucide.createIcons();
    }

    document.querySelectorAll('.open-receipt').forEach(function (buttonEl) {
        buttonEl.addEventListener('click', function () {
            openReceipt(JSON.parse(buttonEl.dataset.receipt));
        });
    });

    document.getElementById('closeReceipt')?.addEventListener('click', function () {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    const autoReceipt = @json(request('receipt'));
    if (autoReceipt) {
        const match = Array.from(document.querySelectorAll('.open-receipt')).find(function (el) {
            const data = JSON.parse(el.dataset.receipt);
            return String(data.ref).includes(String(autoReceipt).padStart(6, '0')) || el.dataset.receipt.includes('"qty"');
        });
        // Prefer exact transfer id match via history row data if present
        document.querySelectorAll('.open-receipt').forEach(function (el) {
            const data = JSON.parse(el.dataset.receipt);
            if (data.ref === ('TRF-' + String(autoReceipt).padStart(6, '0'))) {
                openReceipt(data);
            }
        });
    }
})();
</script>
@endpush
