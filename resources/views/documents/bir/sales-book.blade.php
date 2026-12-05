@extends('layouts.bir-form')
@section('title', 'Sales Book')
@section('export_name', 'BIR-Sales-Book-'.$from.'-'.$to)
@section('form_title', 'Sales Book / Sales Journal')
@section('form_subtitle', 'Books of Accounts · Chronological register of official receipts')
@section('content')
<div class="bir-box mb-4 p-3">
    <p class="bir-label">Summary</p>
    <p class="bir-value mt-1">{{ number_format($salesBook->count()) }} OR/receipt line(s)</p>
    <p class="mt-1 text-sm text-slate-700">
        Gross sales ₱{{ number_format($grossSales, 2) }}
        · Discounts ₱{{ number_format($salesDiscounts, 2) }}
        · Approved returns ₱{{ number_format($salesReturns, 2) }}
        · Net receipts ₱{{ number_format($netReceipts, 2) }}
    </p>
</div>

<div class="overflow-x-auto">
    <table class="bir-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>OR / Receipt No.</th>
                <th>Customer / Payor</th>
                <th>Branch</th>
                <th>Cashier</th>
                <th>Payment</th>
                <th style="text-align:right">Subtotal (₱)</th>
                <th style="text-align:right">Discount (₱)</th>
                <th style="text-align:right">Amount (₱)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($salesBook as $row)
                <tr>
                    <td>{{ $row['date_display'] }}</td>
                    <td style="font-weight:700">{{ $row['receipt_number'] }}</td>
                    <td>{{ $row['customer'] }}</td>
                    <td>{{ $row['branch'] }}</td>
                    <td>{{ $row['cashier'] }}</td>
                    <td>{{ $row['payment_method'] }}</td>
                    <td style="text-align:right">{{ number_format($row['subtotal'], 2) }}</td>
                    <td style="text-align:right">{{ number_format($row['discount'], 2) }}</td>
                    <td style="text-align:right; font-weight:700">{{ number_format($row['gross_sales'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center; color:#64748b">No sales recorded for this period.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="8" style="text-align:right; font-weight:800; text-transform:uppercase; font-size:0.78rem; letter-spacing:0.06em">Total gross sales</td>
                <td style="text-align:right; font-weight:800">{{ number_format($grossSales, 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
