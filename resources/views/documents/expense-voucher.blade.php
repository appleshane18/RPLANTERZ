@extends('layouts.document')
@section('title', 'Expense Voucher')
@section('export_name', 'Expense-Voucher-'.$expense->expense_id)
@section('doc_title', 'EXPENSE VOUCHER')
@section('doc_meta', 'Voucher #EXP-'.str_pad($expense->expense_id, 5, '0', STR_PAD_LEFT).' · '.optional($expense->expense_date)->format('M d, Y'))
@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <p class="section-kicker">Branch</p>
        <p class="mt-1 text-lg font-extrabold">{{ $expense->branch?->branch_name }}</p>
    </div>
    <div class="sm:text-right">
        <p class="section-kicker">Encoded by</p>
        <p class="mt-1 text-lg font-extrabold">{{ $expense->encodedBy?->name }}</p>
    </div>
</div>

<table class="mt-6">
    <thead>
        <tr><th>Category</th><th>Description</th><th class="text-right">Amount</th></tr>
    </thead>
    <tbody>
        <tr>
            <td class="font-semibold">{{ $expense->category }}</td>
            <td>{{ $expense->description ?: '—' }}</td>
            <td class="text-right text-lg font-extrabold text-amber-700">₱{{ number_format($expense->amount, 2) }}</td>
        </tr>
    </tbody>
</table>
@endsection
