@extends('layouts.document')
@section('title', 'Purchase Receipt')
@section('export_name', 'Purchase-'.$batch->batch_name)
@section('doc_title', 'SUPPLIER PURCHASE / STOCK BATCH')
@section('doc_meta', $batch->batch_name.' · '.optional($batch->date_received)->format('M d, Y'))
@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <p class="section-kicker">Receiving branch</p>
        <p class="mt-1 text-lg font-extrabold">{{ $batch->branch?->branch_name }}</p>
    </div>
    <div class="sm:text-right">
        <p class="section-kicker">Supplier</p>
        <p class="mt-1 text-lg font-extrabold">{{ $batch->supplier_name ?: '—' }}</p>
    </div>
</div>

<table class="mt-6">
    <thead>
        <tr>
            <th>Product</th>
            <th class="text-right">Qty</th>
            <th class="text-right">Unit cost</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <strong>{{ $batch->product?->name }}</strong>
                <div class="text-sm text-slate-500">{{ $batch->product?->unit_of_measure }} · {{ $batch->product?->barcode }}</div>
            </td>
            <td class="text-right">{{ $batch->quantity_received }}</td>
            <td class="text-right">₱{{ number_format($batch->unit_cost, 2) }}</td>
            <td class="text-right font-extrabold">₱{{ number_format($batch->unit_cost * $batch->quantity_received, 2) }}</td>
        </tr>
    </tbody>
</table>

<p class="mt-4 text-sm text-slate-600">Remaining in batch: <strong>{{ $batch->quantity_remaining }}</strong> · FIFO costing applies.</p>
@endsection
