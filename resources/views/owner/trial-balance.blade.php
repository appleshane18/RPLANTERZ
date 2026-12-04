@extends('layouts.owner')
@section('title', 'Trial Balance')
@section('heading', 'Trial Balance')
@section('subheading', 'Debit and credit balances as of a date.')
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
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Trial-Balance">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Balances</p>
                <h3 class="font-extrabold text-slate-900">Trial balance</h3>
            </div>
            <span class="chip chip-violet">{{ $asOf }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-4">Code</th><th class="px-3 py-4">Account</th><th class="px-3 py-4 text-right">Debit</th><th class="px-3 py-4 text-right">Credit</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rows as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $row['account']->account_code }}</td>
                            <td class="px-3 py-4 text-slate-800">{{ $row['account']->account_name }}</td>
                            <td class="px-3 py-4 text-right text-teal-700">{{ $row['debit'] > 0 ? '₱'.number_format($row['debit'], 2) : '—' }}</td>
                            <td class="px-3 py-4 text-right text-violet-700">{{ $row['credit'] > 0 ? '₱'.number_format($row['credit'], 2) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 font-bold">
                    <tr>
                        <td colspan="2" class="px-5 py-4 text-right">Totals</td>
                        <td class="px-3 py-4 text-right text-teal-800">₱{{ number_format($totalDebit, 2) }}</td>
                        <td class="px-3 py-4 text-right text-violet-800">₱{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</main>
@endsection