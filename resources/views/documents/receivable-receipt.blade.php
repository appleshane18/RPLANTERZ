@extends('layouts.document')
@section('title', 'Collection Receipt')
@section('export_name', 'Collection-'.$payment->payment_id)
@section('doc_title', 'ACCOUNTS RECEIVABLE COLLECTION')
@section('doc_meta', 'Payment #'.$payment->payment_id.' · '.optional($payment->payment_date)->format('M d, Y'))
@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <p class="section-kicker">Customer</p>
        <p class="mt-1 text-lg font-extrabold">{{ $receivable->customer_name }}</p>
        <p class="text-sm text-slate-600">{{ $receivable->customer_contact ?: '—' }}</p>
    </div>
    <div class="sm:text-right">
        <p class="section-kicker">Sale reference</p>
        <p class="mt-1 text-lg font-extrabold">{{ $receivable->transaction?->receipt_number }}</p>
        <p class="text-sm text-slate-600">{{ $receivable->transaction?->branch?->branch_name }}</p>
    </div>
</div>

<table class="mt-6">
    <thead>
        <tr><th>Description</th><th class="text-right">Amount</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>
                Collection payment
                <div class="text-sm text-slate-500">Ref: {{ $payment->reference_no ?: '—' }} · By {{ $payment->acknowledgedBy?->name }}</div>
            </td>
            <td class="text-right text-lg font-extrabold text-agri-700">₱{{ number_format($payment->amount_paid, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-6 grid gap-3 sm:grid-cols-3 text-sm">
    <div class="rounded-xl bg-slate-50 p-4"><p class="section-kicker">Original due</p><p class="mt-1 font-extrabold">₱{{ number_format($receivable->total_amount_due, 2) }}</p></div>
    <div class="rounded-xl bg-amber-50 p-4"><p class="section-kicker">Balance left</p><p class="mt-1 font-extrabold">₱{{ number_format($receivable->balance_remaining, 2) }}</p></div>
    <div class="rounded-xl bg-emerald-50 p-4"><p class="section-kicker">Status</p><p class="mt-1 font-extrabold capitalize">{{ $receivable->status }}</p></div>
</div>
@endsection
