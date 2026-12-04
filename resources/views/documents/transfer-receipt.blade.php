@extends('layouts.document')
@section('title', 'Trust Receipt')
@section('export_name', 'Trust-Receipt-'.$transfer->referenceCode())
@section('doc_title', 'TRUST RECEIPT AGREEMENT')
@section('doc_meta', $transfer->referenceCode().' · '.optional($transfer->transfer_date)->format('M d, Y'))
@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <p class="section-kicker">Entruster</p>
        <p class="mt-1 text-lg font-extrabold">{{ $transfer->sourceBranch?->branch_name }}</p>
        <p class="text-sm text-slate-600">Sent by {{ $transfer->requestedBy?->name }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <p class="section-kicker">Trustee</p>
        <p class="mt-1 text-lg font-extrabold">{{ $transfer->destinationBranch?->branch_name }}</p>
        <p class="text-sm text-slate-600">
            @if ($transfer->receivedBy)
                Received by {{ $transfer->receivedBy->name }}
            @else
                Awaiting receipt
            @endif
        </p>
    </div>
</div>

<p class="mt-5 text-sm leading-6 text-slate-700">
    The Entruster hereby releases the goods listed below in trust to the Trustee for inter-branch inventory movement under RBS Planterz Agri-Supply procedures.
</p>

<table class="mt-6">
    <thead>
        <tr>
            <th>Product</th>
            <th>Barcode</th>
            <th class="text-right">Qty Sent</th>
            <th class="text-right">Qty Received</th>
            <th class="text-right">Unit Cost</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="font-semibold">{{ $transfer->product?->name }}</td>
            <td class="font-mono text-sm">{{ $transfer->product?->barcode }}</td>
            <td class="text-right">{{ $transfer->quantity_sent }}</td>
            <td class="text-right">{{ $transfer->quantity_received ?? '—' }}</td>
            <td class="text-right">₱{{ number_format((float) ($transfer->product?->cost_price ?? 0), 2) }}</td>
        </tr>
    </tbody>
</table>

@if ((int) ($transfer->discrepancy_quantity ?? 0) > 0)
    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        Discrepancy: {{ $transfer->discrepancy_quantity }} · {{ $transfer->discrepancy_reason }}
    </div>
@endif

<div class="mt-6 rounded-xl bg-agri-700 px-4 py-3 text-center text-sm font-extrabold text-white">
    Status: {{ strtoupper($transfer->status) }}
</div>
@endsection
