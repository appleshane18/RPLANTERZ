@extends('layouts.bir-form')
@section('title', 'BIR 2551Q Reference')
@section('export_name', 'BIR-2551Q-Percentage-Tax-'.$from.'-'.$to)
@section('form_title', 'Quarterly Percentage Tax Return')
@section('form_subtitle', 'Form 2551Q · Non-VAT Reference Computation (3%)')
@section('content')
<div class="bir-box mb-4 p-3">
    <p class="bir-label">Tax type</p>
    <p class="bir-value mt-1">Percentage Tax on Gross Sales / Receipts</p>
    <p class="mt-1 text-sm text-slate-600">Applicable to Non-VAT registered taxpayers · Statutory rate used: {{ number_format($percentageRate * 100, 0) }}%</p>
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
            <td>1. Gross sales / receipts for the period</td>
            <td style="text-align:right; font-weight:700">{{ number_format($percentageTaxBase, 2) }}</td>
        </tr>
        <tr>
            <td>2. Tax rate</td>
            <td style="text-align:right; font-weight:700">{{ number_format($percentageRate * 100, 0) }}%</td>
        </tr>
        <tr>
            <td>3. Percentage tax due (Line 1 × Line 2)</td>
            <td style="text-align:right; font-weight:800; font-size:1.05rem">{{ number_format($percentageTax, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-4 grid gap-3 sm:grid-cols-3">
    <div class="bir-box p-3">
        <p class="bir-label">ATC (reference)</p>
        <p class="bir-value mt-1">PT 010</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Return period</p>
        <p class="bir-value mt-1">Quarterly</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Computed tax due</p>
        <p class="bir-value mt-1">₱{{ number_format($percentageTax, 2) }}</p>
    </div>
</div>
@endsection
