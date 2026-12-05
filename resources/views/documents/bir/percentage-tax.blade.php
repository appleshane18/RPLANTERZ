@extends('layouts.bir-form')
@section('title', 'BIR 2551Q Reference')
@section('export_name', 'BIR-2551Q-Percentage-Tax-Q'.$quarter.'-'.$taxYear)
@section('form_title', 'Quarterly Percentage Tax Return')
@section('form_subtitle', 'BIR Form 2551Q · Reference computation for Non-VAT taxpayers')
@section('content')
<div class="bir-box mb-4 p-3">
    <p class="bir-label">Tax type / ATC</p>
    <p class="bir-value mt-1">Percentage Tax on Gross Sales / Receipts · ATC {{ $percentageTaxAtc }}</p>
    <p class="mt-1 text-sm text-slate-600">Statutory rate applied: {{ number_format($percentageRate * 100, 0) }}% · Confirm against current BIR issuances before filing.</p>
</div>

<table class="bir-table">
    <thead>
        <tr>
            <th style="width:12%">Item</th>
            <th style="width:58%">Particulars</th>
            <th style="width:30%; text-align:right">Amount (₱)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>19</td>
            <td>Gross sales / receipts for the quarter</td>
            <td style="text-align:right; font-weight:700">{{ number_format($grossSales, 2) }}</td>
        </tr>
        <tr>
            <td>20</td>
            <td>Less: Sales returns / allowances (approved refunds)</td>
            <td style="text-align:right; font-weight:700">({{ number_format($salesReturns, 2) }})</td>
        </tr>
        <tr>
            <td>21</td>
            <td>Taxable gross receipts (Item 19 − Item 20)</td>
            <td style="text-align:right; font-weight:800">{{ number_format($percentageTaxBase, 2) }}</td>
        </tr>
        <tr>
            <td>22</td>
            <td>Tax rate</td>
            <td style="text-align:right; font-weight:700">{{ number_format($percentageRate * 100, 0) }}%</td>
        </tr>
        <tr>
            <td>23</td>
            <td>Percentage tax due (Item 21 × Item 22)</td>
            <td style="text-align:right; font-weight:800">{{ number_format($percentageTax, 2) }}</td>
        </tr>
        <tr>
            <td>24</td>
            <td>Less: Tax credits / payments (manual)</td>
            <td style="text-align:right; font-weight:700">0.00</td>
        </tr>
        <tr>
            <td>25</td>
            <td><strong>Amount still due / (overpayment)</strong></td>
            <td style="text-align:right; font-weight:800; font-size:1.05rem">{{ number_format($percentageTax, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-4 grid gap-3 sm:grid-cols-3">
    <div class="bir-box p-3">
        <p class="bir-label">Return period</p>
        <p class="bir-value mt-1">Q{{ $quarter }} · {{ $taxYear }}</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Taxable base</p>
        <p class="bir-value mt-1">₱{{ number_format($percentageTaxBase, 2) }}</p>
    </div>
    <div class="bir-box p-3">
        <p class="bir-label">Tax due</p>
        <p class="bir-value mt-1">₱{{ number_format($percentageTax, 2) }}</p>
    </div>
</div>
@endsection
