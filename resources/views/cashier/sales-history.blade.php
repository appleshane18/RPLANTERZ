@extends('layouts.cashier')

@section('title', 'Sales History')
@section('heading', 'Sales History')
@section('subheading', 'Your completed transactions for this branch.')

@section('content')
<main class="p-4 sm:p-6 lg:p-8">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">Cashier Sales</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Transaction log</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Receipt</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-right">Total</th>
                        <th class="px-5 py-4">Items</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Sync</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-bold text-slate-800">{{ $sale->receipt_number }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ optional($sale->transaction_date)->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-5 py-4 capitalize text-slate-600">{{ $sale->payment_method }}</td>
                            <td class="px-5 py-4 text-right font-extrabold text-slate-900">
                                ₱{{ number_format((float) $sale->total_amount, 2) }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $sale->items->sum('quantity') }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $sale->receivable?->customer_name ?? '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold text-emerald-700">
                                    {{ $sale->sync_status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center text-slate-500">
                                No sales recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-4">
            {{ $sales->links() }}
        </div>
    </section>
</main>
@endsection
