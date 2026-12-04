@extends('layouts.owner')
@section('title', 'Sales History')
@section('heading', 'Sales History')
@section('subheading', 'Filter receipts across branches and date ranges.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <select name="branch_id" class="field">
            <option value="">All branches</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->branch_id }}" @selected(($filters['branch_id'] ?? '') == $branch->branch_id)>{{ $branch->branch_name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="field" />
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="field" />
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Receipt or cashier" class="field lg:col-span-2" />
        <button type="submit" class="btn btn-sky w-full"><i data-lucide="filter" class="h-4 w-4"></i> Apply</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Sales-History">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Transactions</p>
                <h3 class="font-extrabold text-slate-900">Receipt log</h3>
            </div>
            <span class="chip chip-sky">Sales</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Receipt</th><th class="px-3 py-4">Branch</th><th class="px-3 py-4">Cashier</th><th class="px-3 py-4">Payment</th><th class="px-3 py-4">Total</th><th class="px-3 py-4">Date</th><th class="px-3 py-4">Document</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        @php
                            $payChip = match (strtolower((string) $sale->payment_method)) {
                                'cash' => 'chip-green',
                                'credit' => 'chip-violet',
                                default => 'chip-slate',
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $sale->receipt_number }}</td>
                            <td class="px-3 py-4 text-slate-600">{{ $sale->branch?->branch_name }}</td>
                            <td class="px-3 py-4 text-slate-600">{{ $sale->cashier?->name }}</td>
                            <td class="px-3 py-4"><span class="chip {{ $payChip }} capitalize">{{ $sale->payment_method }}</span></td>
                            <td class="px-3 py-4 font-bold text-agri-700">₱{{ number_format($sale->total_amount, 2) }}</td>
                            <td class="px-3 py-4 text-xs text-slate-500">{{ optional($sale->transaction_date)->format('M d, Y h:i A') }}</td>
                            <td class="px-3 py-4">
                                <a href="{{ route('documents.sales', $sale) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">No sales found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $sales->links() }}</div>
    </div>
</main>
@endsection