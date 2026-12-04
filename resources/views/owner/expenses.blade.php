@extends('layouts.owner')
@section('title', 'Expenses')
@section('heading', 'Branch Expenses')
@section('subheading', 'Read-only overview of encoded operating expenses.')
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
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white lg:col-span-2">Filter</button>
    </form>
    <p class="text-sm text-slate-600">Page total: <strong>₱{{ number_format($totalShown, 2) }}</strong></p>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Date</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Category</th><th class="px-3 py-3">Encoder</th><th class="px-3 py-3">Amount</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($expenses as $expense)
                    <tr>
                        <td class="px-4 py-3">{{ optional($expense->expense_date)->format('M d, Y') }}</td>
                        <td class="px-3 py-3">{{ $expense->branch?->branch_name }}</td>
                        <td class="px-3 py-3">{{ $expense->category }}</td>
                        <td class="px-3 py-3">{{ $expense->encodedBy?->name }}</td>
                        <td class="px-3 py-3 font-bold">₱{{ number_format($expense->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No expenses.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $expenses->links() }}</div>
    </section>
</main>
@endsection