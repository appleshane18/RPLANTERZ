@extends('layouts.document')

@php
    $isOfflineSync = strtolower((string) ($sale->sync_status ?? 'synced')) === 'pending_sync';
    $payment = strtolower((string) $sale->payment_method);
@endphp

@section('title', 'Sales Receipt')
@section('export_name', 'Sales-Receipt-'.$sale->receipt_number)
@section('doc_title', 'SALES RECEIPT')
@section('doc_meta', $sale->receipt_number.' · '.optional($sale->transaction_date)->format('M d, Y · h:i A'))
@section('doc_badge')
    @if ($isOfflineSync)
        <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wide text-amber-700 ring-1 ring-amber-200">Pending sync</span>
    @else
        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wide text-emerald-700 ring-1 ring-emerald-200">Synced</span>
    @endif
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
        <p class="receipt-kicker">Branch</p>
        <p class="mt-1 text-base font-extrabold text-slate-900">{{ $sale->branch?->branch_name ?: '—' }}</p>
        <p class="mt-0.5 text-sm text-slate-600">{{ $sale->branch?->location ?: 'Cotabato' }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 sm:text-right">
        <p class="receipt-kicker">Cashier</p>
        <p class="mt-1 text-base font-extrabold text-slate-900">{{ $sale->cashier?->name ?: '—' }}</p>
        <p class="mt-0.5 text-sm capitalize text-slate-600">Payment: {{ $sale->payment_method }}</p>
    </div>
</div>

@if ($sale->receivable)
    <div class="mt-4 rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-950">
        <strong class="font-extrabold">On Account</strong>
        · {{ $sale->receivable->customer_name }}
        @if ($sale->receivable->customer_contact)
            · {{ $sale->receivable->customer_contact }}
        @endif
    </div>
@endif

<div class="mt-5 overflow-x-auto">
    <table class="receipt-table">
        <thead>
            <tr>
                <th style="width:46%">Item</th>
                <th class="num">Qty</th>
                <th class="num">Price</th>
                <th class="num">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sale->items as $item)
                <tr>
                    <td>
                        <div class="font-bold text-slate-900">{{ $item->product?->name ?: 'Product' }}</div>
                        @if ($item->product?->barcode)
                            <div class="mt-0.5 font-mono text-[11px] text-slate-500">{{ $item->product->barcode }}</div>
                        @endif
                    </td>
                    <td class="num">{{ number_format((int) $item->quantity) }}</td>
                    <td class="num">₱{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="num font-bold">₱{{ number_format((float) $item->subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-slate-500">No items on this receipt.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="receipt-totals">
    <div class="row"><span class="text-slate-600">Subtotal</span><strong>₱{{ number_format((float) $sale->subtotal_amount, 2) }}</strong></div>
    <div class="row"><span class="text-slate-600">Discount</span><strong>₱{{ number_format((float) $sale->discount_amount, 2) }}</strong></div>
    <div class="row grand">
        <span>TOTAL</span>
        <strong class="text-agri-700">₱{{ number_format((float) $sale->total_amount, 2) }}</strong>
    </div>
    @if ($payment === 'cash')
        <div class="row"><span class="text-slate-600">Cash tendered</span><strong>₱{{ number_format((float) $sale->cash_tendered, 2) }}</strong></div>
        <div class="row"><span class="text-slate-600">Change</span><strong>₱{{ number_format((float) $sale->change_amount, 2) }}</strong></div>
    @endif
</div>
@endsection

@section('doc_footer')
    Please keep this receipt for your records · RPLANTERZ · {{ now()->format('M d, Y h:i A') }}
@endsection
