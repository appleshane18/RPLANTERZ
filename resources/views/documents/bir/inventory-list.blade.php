@extends('layouts.bir-form')
@section('title', 'Annual Inventory List')
@section('export_name', 'BIR-Annual-Inventory-List-'.$from.'-'.$to)
@section('form_title', 'Annual Inventory List')
@section('form_subtitle', 'RMC No. 57-2015 · Stock on hand valued at unit cost')
@section('content')
<div class="bir-box mb-4 p-3">
    <p class="bir-label">Inventory cut-off</p>
    <p class="bir-value mt-1">As of {{ \Illuminate\Support\Carbon::parse($to)->format('M d, Y') }}</p>
    <p class="mt-1 text-sm text-slate-600">{{ number_format($inventoryList->count()) }} stock line(s) · Total value ₱{{ number_format($inventoryTotal, 2) }}</p>
</div>

<div class="overflow-x-auto">
    <table class="bir-table">
        <thead>
            <tr>
                <th>Item / Description</th>
                <th>Unit</th>
                <th>Branch</th>
                <th style="text-align:right">Qty</th>
                <th style="text-align:right">Unit Cost (₱)</th>
                <th style="text-align:right">Total Cost (₱)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventoryList as $row)
                <tr>
                    <td>
                        <div style="font-weight:700">{{ $row['product'] }}</div>
                        <div style="font-size:0.8rem; color:#64748b">{{ $row['description'] }}@if($row['barcode']) · {{ $row['barcode'] }}@endif</div>
                    </td>
                    <td>{{ $row['unit'] }}</td>
                    <td>{{ $row['branch'] }}</td>
                    <td style="text-align:right">{{ number_format($row['quantity']) }}</td>
                    <td style="text-align:right">{{ number_format($row['unit_cost'], 2) }}</td>
                    <td style="text-align:right; font-weight:700">{{ number_format($row['total_cost'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#64748b">No on-hand inventory for this scope.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="5" style="text-align:right; font-weight:800; text-transform:uppercase; font-size:0.78rem; letter-spacing:0.06em">Total inventory value</td>
                <td style="text-align:right; font-weight:800">{{ number_format($inventoryTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
