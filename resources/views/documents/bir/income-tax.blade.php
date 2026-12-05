@extends('layouts.bir-form')
@section('title', 'Income Tax Reference')
@section('export_name', 'BIR-Income-Tax-Reference-'.$from.'-'.$to)
@section('form_title', 'Income Tax Preparation Worksheet')
@section('form_subtitle', 'Reference for BIR Forms 1701 / 1701Q (self-employed / sole prop. schedule)')
@section('content')
<div class="bir-box mb-4 p-3">
    <p class="bir-label">Purpose</p>
    <p class="mt-1 text-sm font-semibold text-slate-700">
        Summarizes books-linked sales, FIFO COGS, approved returns, and recorded expenses for preparing official income tax returns.
        Tax due computation (graduated rates / 8% OSD) must be completed on the official BIR form.
    </p>
</div>

<table class="bir-table">
    <thead>
        <tr>
            <th style="width:10%">Line</th>
            <th style="width:60%">Particulars</th>
            <th style="width:30%; text-align:right">Amount (₱)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>A</td>
            <td>Gross sales / receipts</td>
            <td style="text-align:right; font-weight:700">{{ number_format($grossSales, 2) }}</td>
        </tr>
        <tr>
            <td>B</td>
            <td>Less: Sales returns / allowances</td>
            <td style="text-align:right; font-weight:700">({{ number_format($salesReturns, 2) }})</td>
        </tr>
        <tr>
            <td>C</td>
            <td>Net sales / receipts (A − B)</td>
            <td style="text-align:right; font-weight:800">{{ number_format($netReceipts, 2) }}</td>
        </tr>
        <tr>
            <td>D</td>
            <td>Less: Cost of goods sold (FIFO)</td>
            <td style="text-align:right; font-weight:700">({{ number_format($cogs, 2) }})</td>
        </tr>
        <tr>
            <td>E</td>
            <td>Gross income (C − D)</td>
            <td style="text-align:right; font-weight:800">{{ number_format($grossIncome, 2) }}</td>
        </tr>
        <tr>
            <td colspan="3" style="background:#f8fafc; font-weight:800; text-transform:uppercase; font-size:0.75rem; letter-spacing:0.06em">
                F. Itemized deductions (from expense records)
            </td>
        </tr>
        @forelse ($expensesByCategory as $category => $amount)
            <tr>
                <td></td>
                <td style="padding-left:1.25rem">{{ $category }}</td>
                <td style="text-align:right">{{ number_format($amount, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td></td>
                <td style="padding-left:1.25rem; color:#64748b">No expenses recorded in period</td>
                <td style="text-align:right">0.00</td>
            </tr>
        @endforelse
        <tr>
            <td>G</td>
            <td>Total itemized deductions</td>
            <td style="text-align:right; font-weight:700">({{ number_format($expenses, 2) }})</td>
        </tr>
        <tr>
            <td>H</td>
            <td><strong>Taxable income (reference) (E − G)</strong></td>
            <td style="text-align:right; font-weight:800; font-size:1.05rem">{{ number_format($taxableIncome, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-4 grid gap-3 sm:grid-cols-3">
    <div class="bir-box p-3">
        <p class="bir-label">Net receipts</p>
        <p class="bir-value mt-1">₱{{ number_format($netReceipts, 2) }}</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Gross income</p>
        <p class="bir-value mt-1">₱{{ number_format($grossIncome, 2) }}</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Taxable income (ref.)</p>
        <p class="bir-value mt-1">₱{{ number_format($taxableIncome, 2) }}</p>
    </div>
</div>
@endsection
