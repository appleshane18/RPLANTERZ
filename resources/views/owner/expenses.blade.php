@extends('layouts.owner')
@section('title', 'Expenses')
@section('heading', 'Branch Expenses')
@section('subheading', 'Read-only overview of encoded operating expenses.')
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
        <button type="submit" class="btn btn-sky lg:col-span-2"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="space-y-5" data-export-name="Owner-Expenses">
    <article class="soft-card kpi-card flex items-center gap-4 p-5 text-rose-700">
        <span class="icon-tile tile-rose"><i data-lucide="wallet" class="h-5 w-5"></i></span>
        <div>
            <p class="section-kicker">Page total</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">₱{{ number_format($totalShown, 2) }}</p>
        </div>
    </article>
    <section class="soft-card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Operating</p>
            <h3 class="font-extrabold text-slate-900">Expense lines</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-4">Date</th><th class="px-3 py-4">Branch</th><th class="px-3 py-4">Category</th><th class="px-3 py-4">Encoder</th><th class="px-3 py-4">Amount</th><th class="px-3 py-4">Document</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($expenses as $expense)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 text-slate-600">{{ optional($expense->expense_date)->format('M d, Y') }}</td>
                            <td class="px-3 py-4">{{ $expense->branch?->branch_name }}</td>
                            <td class="px-3 py-4"><span class="chip chip-amber">{{ $expense->category }}</span></td>
                            <td class="px-3 py-4 text-slate-600">{{ $expense->encodedBy?->name }}</td>
                            <td class="px-3 py-4 font-bold text-rose-700">₱{{ number_format($expense->amount, 2) }}</td>
                            <td class="px-3 py-4">
                                <a href="{{ route('documents.expenses', $expense) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Voucher</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No expenses.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $expenses->links() }}</div>
    </section>
    </div>
</main>
@endsection