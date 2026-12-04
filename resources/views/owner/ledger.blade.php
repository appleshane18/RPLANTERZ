@extends('layouts.owner')
@section('title', 'Ledger')
@section('heading', 'General Ledger')
@section('subheading', 'Running balance for a selected account.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <select name="account_id" class="field lg:col-span-2">
            @foreach ($accounts as $acct)
                <option value="{{ $acct->account_id }}" @selected(($filters['account_id'] ?? $account?->account_id) == $acct->account_id)>{{ $acct->account_code }} — {{ $acct->account_name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="field" />
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="field" />
        <button type="submit" class="btn btn-violet"><i data-lucide="list-tree" class="h-4 w-4"></i> View</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="space-y-5" data-export-name="Owner-Ledger">
    @if ($account)
        <article class="soft-card flex items-center gap-4 p-5">
            <span class="icon-tile tile-violet"><i data-lucide="scale" class="h-5 w-5"></i></span>
            <div>
            <p class="section-kicker">Ending balance</p>
            <p class="text-xl font-extrabold text-slate-900">₱{{ number_format($endingBalance, 2) }}</p>
            </div>
        </article>
    @endif
    <section class="soft-card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Ledger</p>
            <h3 class="font-extrabold text-slate-900">Account activity</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-4">Date</th><th class="px-3 py-4">JE</th><th class="px-3 py-4">Description</th><th class="px-3 py-4 text-right">Debit</th><th class="px-3 py-4 text-right">Credit</th><th class="px-3 py-4 text-right">Balance</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($ledgerRows as $row)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4">{{ optional($row['date'])->format('M d, Y') }}</td>
                            <td class="px-3 py-4"><span class="chip chip-slate">{{ $row['entry_number'] }}</span></td>
                            <td class="px-3 py-4 text-slate-700">{{ $row['description'] }}</td>
                            <td class="px-3 py-4 text-right text-teal-700">{{ $row['debit'] ? '₱'.number_format($row['debit'], 2) : '—' }}</td>
                            <td class="px-3 py-4 text-right text-violet-700">{{ $row['credit'] ? '₱'.number_format($row['credit'], 2) : '—' }}</td>
                            <td class="px-3 py-4 text-right font-bold text-slate-900">₱{{ number_format($row['balance'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No ledger activity.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    </div>
</main>
@endsection