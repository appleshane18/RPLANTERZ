@extends('layouts.owner')
@section('title', 'General Ledger')
@section('heading', 'General Ledger')
@section('subheading', 'Account activity with balance forward and running balance.')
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
    <div id="exportableDocument" class="soft-card overflow-hidden p-5 sm:p-6" data-export-name="General-Ledger-{{ $account?->account_code ?? 'Account' }}">
        @include('partials.books-of-accounts-header', [
            'bookTitle' => 'General Ledger',
            'periodLabel' => ($account?->account_code.' — '.$account?->account_name)
                .(($filters['from'] ?? null) || ($filters['to'] ?? null)
                    ? ' · '.trim(($filters['from'] ?? '…').' to '.($filters['to'] ?? '…'))
                    : ''),
        ])

        @if ($account)
            <div class="mb-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide text-slate-400">Account No.</p>
                    <p class="mt-1 font-mono font-bold text-slate-900">{{ $account->account_code }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide text-slate-400">Normal balance</p>
                    <p class="mt-1 font-bold text-slate-900">{{ $account->normal_balance }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide text-slate-400">Ending balance</p>
                    <p class="mt-1 text-lg font-extrabold text-agri-700">₱{{ number_format($endingBalance, 2) }}</p>
                </div>
            </div>
        @endif

        <div class="table-scroll-hint overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-3 py-3">Reference</th>
                        <th class="px-3 py-3">Particulars</th>
                        <th class="px-3 py-3 text-right">Debit (₱)</th>
                        <th class="px-3 py-3 text-right">Credit (₱)</th>
                        <th class="px-3 py-3 text-right">Balance (₱)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($ledgerRows as $row)
                        <tr class="{{ !empty($row['is_opening']) ? 'bg-amber-50/50 font-semibold' : 'hover:bg-slate-50/80' }}">
                            <td class="px-4 py-3">{{ optional($row['date'])->format('M d, Y') }}</td>
                            <td class="px-3 py-3 font-mono text-xs">{{ $row['entry_number'] }}</td>
                            <td class="px-3 py-3 text-slate-700">{{ $row['description'] }}</td>
                            <td class="px-3 py-3 text-right tabular-nums text-teal-700">{{ $row['debit'] ? number_format($row['debit'], 2) : '—' }}</td>
                            <td class="px-3 py-3 text-right tabular-nums text-violet-700">{{ $row['credit'] ? number_format($row['credit'], 2) : '—' }}</td>
                            <td class="px-3 py-3 text-right font-bold tabular-nums text-slate-900">{{ number_format($row['balance'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No ledger activity.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection
