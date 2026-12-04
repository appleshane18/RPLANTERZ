@extends('layouts.document')
@section('title', 'Refund Receipt')
@section('export_name', 'Refund-Receipt-'.$refund->refund_id)
@section('doc_title', 'REFUND RECEIPT')
@section('doc_meta', 'Refund #'.$refund->refund_id.' · '.optional($refund->refund_date)->format('M d, Y h:i A'))
@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <p class="section-kicker">Original sale</p>
        <p class="mt-1 text-lg font-extrabold">{{ $refund->transaction?->receipt_number }}</p>
        <p class="text-sm text-slate-600">{{ $refund->transaction?->branch?->branch_name }}</p>
    </div>
    <div class="sm:text-right">
        <p class="section-kicker">Processed by</p>
        <p class="mt-1 text-lg font-extrabold">{{ $refund->processedBy?->name }}</p>
        <p class="text-sm text-slate-600">
            {{ $refund->is_approved ? 'Approved' : ($refund->approved_by ? 'Rejected' : 'Pending') }}
            @if ($refund->approvedBy) · {{ $refund->approvedBy->name }} @endif
        </p>
    </div>
</div>

<table class="mt-6">
    <thead>
        <tr><th>Product</th><th class="text-right">Qty</th><th class="text-right">Amount</th></tr>
    </thead>
    <tbody>
        @foreach ($refund->details as $detail)
            <tr>
                <td class="font-semibold">{{ $detail->product?->name }}</td>
                <td class="text-right">{{ $detail->quantity }}</td>
                <td class="text-right font-bold">₱{{ number_format($detail->amount, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
    <p><strong>Condition:</strong> <span class="capitalize">{{ $refund->return_condition }}</span></p>
    <p class="mt-2"><strong>Reason:</strong> {{ $refund->reason ?: '—' }}</p>
    <p class="mt-3 text-lg font-extrabold text-rose-700">Refund total: ₱{{ number_format($refund->total_refund_amount, 2) }}</p>
</div>
@endsection
