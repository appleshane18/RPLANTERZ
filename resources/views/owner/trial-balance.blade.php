@extends('layouts.owner')
@section('title', 'Trial Balance')
@section('heading', 'Trial Balance')
@section('subheading', 'Debit and credit balances grouped by account type as of a date.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap items-end gap-3 p-4">
        <label class="block">
            <span class="section-kicker mb-2 block">As of</span>
            <input type="date" name="as_of" value="{{ $asOf }}" class="field" />
        </label>
        <button type="submit" class="btn btn-violet"><i data-lucide="calculator" class="h-4 w-4"></i> Generate</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>

    @unless ($isBalanced)
        <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">
            Trial balance is out of balance (Debit ₱{{ number_format($totalDebit, 2) }} vs Credit ₱{{ number_format($totalCredit, 2) }}). Review journal postings.
        </div>
    @endunless

    <div id="exportableDocument" class="soft-card overflow-hidden p-5 sm:p-6" data-export-name="Trial-Balance-{{ $asOf }}">
        @include('partials.books-of-accounts-header', [
            'bookTitle' => 'Trial Balance',
            'periodLabel' => 'As of '.\Illuminate\Support\Carbon::parse($asOf)->format('F j, Y'),
        ])

        <div class="table-scroll-hint overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Account No.</th>
                        <th class="px-3 py-3">Account Title</th>
                        <th class="px-3 py-3">Type</th>
                        <th class="px-3 py-3 text-right">Debit (₱)</th>
                        <th class="px-3 py-3 text-right">Credit (₱)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($groups as $type => $typeRows)
                        <tr class="bg-slate-100/80">
                            <td colspan="5" class="px-4 py-2 text-xs font-extrabold uppercase tracking-wide text-slate-600">{{ $type }}</td>
                        </tr>
                        @foreach ($typeRows as $row)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $row['account']->account_code }}</td>
                                <td class="px-3 py-3 text-slate-800">{{ $row['account']->account_name }}</td>
                                <td class="px-3 py-3 text-slate-500">{{ $row['account']->account_type }}</td>
                                <td class="px-3 py-3 text-right tabular-nums text-teal-700">{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '—' }}</td>
                                <td class="px-3 py-3 text-right tabular-nums text-violet-700">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '—' }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No balances as of this date.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 font-bold">
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-right uppercase tracking-wide text-slate-500">Totals</td>
                        <td class="px-3 py-4 text-right tabular-nums text-teal-800">{{ number_format($totalDebit, 2) }}</td>
                        <td class="px-3 py-4 text-right tabular-nums text-violet-800">{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</main>
@endsection