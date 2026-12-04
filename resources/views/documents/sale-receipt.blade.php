@extends('layouts.document')
@section('title', 'Sales Receipt')
@section('export_name', 'Sales-Receipt-'.$sale->receipt_number)
@section('doc_title', 'OFFICIAL SALES RECEIPT')
@section('doc_meta', $sale->receipt_number.' · '.optional($sale->transaction_date)->format('M d, Y h:i A'))
@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <p class="section-kicker">Branch</p>
        <p class="mt-1 text-lg font-extrabold">{{ $sale->branch?->branch_name }}</p>
        <p class="text-sm text-slate-600">{{ $sale->branch?->location }}</p>
    </div>
    <div class="sm:text-right">
        <p class="section-kicker">Cashier</p>
        <p class="mt-1 text-lg font-extrabold">{{ $sale->cashier?->name }}</p>
        <p class="text-sm text-slate-600 capitalize">Payment: {{ $sale->payment_method }}</p>
    </div>
</div>

@if ($sale->receivable)
    <div class="mt-4 rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-900">
        On Account · {{ $sale->receivable->customer_name }}
        @if ($sale->receivable->customer_contact) · {{ $sale->receivable->customer_contact }} @endif
    </div>
@endif

<table class="mt-6">
    <thead>
        <tr>
            <th>Product</th>
            <th class="text-right">Qty</th>
            <th class="text-right">Price</th>
            <th class="text-right">Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sale->items as $item)
            <tr>
                <td class="font-semibold">{{ $item->product?->name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">₱{{ number_format($item->unit_price, 2) }}</td>
                <td class="text-right font-bold">₱{{ number_format($item->subtotal, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-6 ml-auto max-w-sm space-y-2 text-sm">
    <div class="flex justify-between"><span>Subtotal</span><strong>₱{{ number_format($sale->subtotal_amount, 2) }}</strong></div>
    <div class="flex justify-between"><span>Discount</span><strong>₱{{ number_format($sale->discount_amount, 2) }}</strong></div>
    <div class="flex justify-between border-t border-slate-200 pt-2 text-base"><span class="font-extrabold">TOTAL</span><strong class="text-agri-700">₱{{ number_format($sale->total_amount, 2) }}</strong></div>
    @if (strtolower($sale->payment_method) === 'cash')
        <div class="flex justify-between"><span>Cash tendered</span><strong>₱{{ number_format($sale->cash_tendered, 2) }}</strong></div>
        <div class="flex justify-between"><span>Change</span><strong>₱{{ number_format($sale->change_amount, 2) }}</strong></div>
    @endif
</div>
@endsection
