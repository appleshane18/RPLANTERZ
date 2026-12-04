@extends('layouts.owner')
@section('title', 'Sales History')
@section('heading', 'Sales History')
@section('subheading', 'Filter receipts across branches and date ranges.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <select name="branch_id" class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">All branches</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->branch_id }}" @selected(($filters['branch_id'] ?? '') == $branch->branch_id)>{{ $branch->branch_name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Receipt or cashier" class="h-11 rounded-lg border border-slate-300 px-3 text-sm lg:col-span-2" />
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white">Apply</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Receipt</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Cashier</th><th class="px-3 py-3">Payment</th><th class="px-3 py-3">Total</th><th class="px-3 py-3">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($sales as $sale)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $sale->receipt_number }}</td>
                        <td class="px-3 py-3">{{ $sale->branch?->branch_name }}</td>
                        <td class="px-3 py-3">{{ $sale->cashier?->name }}</td>
                        <td class="px-3 py-3 capitalize">{{ $sale->payment_method }}</td>
                        <td class="px-3 py-3 font-bold">₱{{ number_format($sale->total_amount, 2) }}</td>
                        <td class="px-3 py-3 text-xs text-slate-500">{{ optional($sale->transaction_date)->format('M d, Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No sales found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $sales->links() }}</div>
    </section>
</main>
@endsection