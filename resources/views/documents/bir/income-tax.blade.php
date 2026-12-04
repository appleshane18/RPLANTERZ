@extends('layouts.bir-form')
@section('title', 'Income Tax Reference')
@section('export_name', 'BIR-Income-Tax-Reference-'.$from.'-'.$to)
@section('form_title', 'Income Tax Reference Computation')
@section('form_subtitle', 'Owner filing worksheet · Gross income & taxable income')
@section('content')
<div class="bir-box mb-4 p-3">
    <p class="bir-label">Purpose</p>
    <p class="mt-1 text-sm font-semibold text-slate-700">
        This worksheet summarizes system sales, FIFO cost of goods sold, and recorded expenses so the owner can prepare official income tax returns (e.g. 1701 / 1701Q as applicable).
    </p>
</div>

<table class="bir-table">
    <thead>
        <tr>
            <th style="width:55%">Particulars</th>
            <th style="width:45%; text-align:right">Amount (₱)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>A. Gross sales / receipts</td>
            <td style="text-align:right; font-weight:700">{{ number_format($grossSales, 2) }}</td>
        </tr>
        <tr>
            <td>B. Less: Cost of goods sold (FIFO)</td>
            <td style="text-align:right; font-weight:700">({{ number_format($cogs, 2) }})</td>
        </tr>
        <tr>
            <td>C. Gross income (A − B)</td>
            <td style="text-align:right; font-weight:800">{{ number_format($grossIncome, 2) }}</td>
        </tr>
        <tr>
            <td>D. Less: Operating / other expenses</td>
            <td style="text-align:right; font-weight:700">({{ number_format($expenses, 2) }})</td>
        </tr>
        <tr>
            <td>E. Taxable income (reference) (C − D)</td>
            <td style="text-align:right; font-weight:800; font-size:1.05rem">{{ number_format($taxableIncome, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-4 grid gap-3 sm:grid-cols-2">
    <div class="bir-box p-3">
        <p class="bir-label">Gross income</p>
        <p class="bir-value mt-1">₱{{ number_format($grossIncome, 2) }}</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Taxable income (reference)</p>
        <p class="bir-value mt-1">₱{{ number_format($taxableIncome, 2) }}</p>
    </div>
</div>
@endsection
