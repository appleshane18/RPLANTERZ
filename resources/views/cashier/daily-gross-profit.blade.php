@extends('layouts.cashier')

@section('title', 'Daily Gross Profit')
@section('heading', 'Daily Gross Profit')
@section('subheading', 'Sales, COGS, and expenses for your shift date.')

@section('content')
<main class="mx-auto max-w-[1200px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-end">
        <label class="block flex-1">
            <span class="mb-2 block text-sm font-bold text-slate-700">Date</span>
            <input type="date" name="date" value="{{ $date }}"
                class="h-12 w-full rounded-lg border border-slate-300 px-4 text-sm" />
        </label>
        <button type="submit" class="h-12 rounded-lg bg-agri-500 px-6 text-sm font-bold text-white hover:bg-agri-600">
            Refresh
        </button>
    </form>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-card">
            <p class="text-sm text-slate-500">Gross Sales</p>
            <strong class="mt-2 block text-2xl text-slate-900">₱{{ number_format($grossSales, 2) }}</strong>
            <small class="mt-2 block text-xs text-slate-400">{{ $salesCount }} transactions</small>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-card">
            <p class="text-sm text-slate-500">COGS (FIFO)</p>
            <strong class="mt-2 block text-2xl text-slate-900">₱{{ number_format($cogs, 2) }}</strong>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-card">
            <p class="text-sm text-slate-500">Gross Profit</p>
            <strong class="mt-2 block text-2xl text-emerald-700">₱{{ number_format($grossProfit, 2) }}</strong>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-card">
            <p class="text-sm text-slate-500">Net after Expenses</p>
            <strong class="mt-2 block text-2xl text-slate-900">₱{{ number_format($netProfit, 2) }}</strong>
            <small class="mt-2 block text-xs text-slate-400">Expenses ₱{{ number_format($expenses, 2) }}</small>
        </article>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-lg font-extrabold text-slate-900">Sales for {{ \Illuminate\Support\Carbon::parse($date)->format('M d, Y') }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Time</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $sale->receipt_number }}</td>
                            <td class="px-5 py-4">{{ optional($sale->transaction_date)->format('h:i A') }}</td>
                            <td class="px-5 py-4 capitalize">{{ $sale->payment_method }}</td>
                            <td class="px-5 py-4 text-right font-extrabold">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-14 text-center text-slate-500">No sales for this date.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
