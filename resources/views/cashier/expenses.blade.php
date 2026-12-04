@extends('layouts.cashier')

@section('title', 'Expenses')
@section('heading', 'Expenses')
@section('subheading', 'Record branch expenses from the cashier counter.')

@section('content')
<main class="page-shell mx-auto grid max-w-[1200px] gap-5 p-4 sm:p-6 lg:grid-cols-[360px_minmax(0,1fr)] lg:p-8">
    <section class="soft-card p-5">
        <p class="section-kicker">New Expense</p>
        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Encode expense</h2>

        <form method="POST" action="{{ route('cashier.expenses.store') }}" class="mt-5 space-y-4">
            @csrf
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Category</span>
                <select name="category" required class="field">
                    <option value="Utilities">Utilities</option>
                    <option value="Supplies">Supplies</option>
                    <option value="Transportation">Transportation</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Other">Other</option>
                </select>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Amount</span>
                <input type="number" name="amount" min="0.01" step="0.01" required class="field" />
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Date</span>
                <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="field" />
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-700">Description</span>
                <textarea name="description" rows="3" class="field"></textarea>
            </label>

            <button type="submit" class="btn btn-primary w-full">
                <i data-lucide="save" class="h-4 w-4"></i>
                Save Expense
            </button>
        </form>
    </section>

    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Cashier-Expenses">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Recent</p>
                <h2 class="text-lg font-extrabold text-slate-900">Recent expenses</h2>
            </div>
            <div class="no-print">
                @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Description</th>
                        <th class="px-5 py-4 text-right">Amount</th>
                        <th class="px-5 py-4">Voucher</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($expenses as $expense)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4">{{ optional($expense->expense_date)->format('M d, Y') }}</td>
                            <td class="px-5 py-4"><span class="chip chip-amber">{{ $expense->category }}</span></td>
                            <td class="px-5 py-4 text-slate-600">{{ $expense->description ?: '—' }}</td>
                            <td class="px-5 py-4 text-right font-extrabold text-rose-700">
                                ₱{{ number_format((float) $expense->amount, 2) }}
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('documents.expenses', $expense) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Voucher</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center text-slate-500">No expenses yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $expenses->links() }}</div>
    </section>
</main>
@endsection