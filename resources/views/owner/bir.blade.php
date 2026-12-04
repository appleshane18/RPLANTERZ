@extends('layouts.owner')
@section('title', 'BIR Reports')
@section('heading', 'BIR Reference Reports')
@section('subheading', 'Percentage tax, sales book, and inventory listing (Non-VAT reference).')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap gap-3 p-4">
        <input type="date" name="from" value="{{ $from }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="date" name="to" value="{{ $to }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Apply period</button>
    </form>
    <div class="grid gap-4 sm:grid-cols-2">
        <article class="soft-card p-5"><p class="section-kicker">Percentage tax (3%)</p><p class="mt-2 text-2xl font-extrabold">₱{{ number_format($percentageTax, 2) }}</p><p class="mt-1 text-xs text-slate-500">3% of gross sales ₱{{ number_format($grossSales, 2) }}</p></article>
        <article class="soft-card p-5"><p class="section-kicker">Inventory list total</p><p class="mt-2 text-2xl font-extrabold">₱{{ number_format($inventoryTotal, 2) }}</p><p class="mt-1 text-xs text-slate-500">Qty × cost across branches</p></article>
    </div>
    <section class="soft-card overflow-x-auto">
        <div class="border-b border-slate-100 px-4 py-3 font-extrabold">Sales book</div>
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Date</th><th class="px-3 py-3">Receipt</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Gross</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($salesBook as $sale)
                    <tr>
                        <td class="px-4 py-3">{{ optional($sale->transaction_date)->format('M d, Y') }}</td>
                        <td class="px-3 py-3">{{ $sale->receipt_number }}</td>
                        <td class="px-3 py-3">{{ $sale->branch?->branch_name }}</td>
                        <td class="px-3 py-3 font-bold">₱{{ number_format($sale->total_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $salesBook->links() }}</div>
    </section>
    <section class="soft-card overflow-x-auto">
        <div class="border-b border-slate-100 px-4 py-3 font-extrabold">Annual inventory list</div>
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Product</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Qty</th><th class="px-3 py-3">Unit cost</th><th class="px-3 py-3">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($inventoryList as $row)
                    <tr>
                        <td class="px-4 py-3">{{ $row['product'] }}</td>
                        <td class="px-3 py-3">{{ $row['branch'] }}</td>
                        <td class="px-3 py-3">{{ number_format($row['quantity']) }}</td>
                        <td class="px-3 py-3">₱{{ number_format($row['unit_cost'], 2) }}</td>
                        <td class="px-3 py-3 font-bold">₱{{ number_format($row['total_cost'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</main>
@endsection