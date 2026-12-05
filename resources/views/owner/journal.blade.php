@extends('layouts.owner')
@section('title', 'General Journal')
@section('heading', 'General Journal')
@section('subheading', 'Book of original entry — chronological debit and credit postings.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="field" />
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="field" />
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Description / JE #" class="field lg:col-span-2" />
        <button type="submit" class="btn btn-violet"><i data-lucide="book-open" class="h-4 w-4"></i> Filter</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card space-y-5 p-5 sm:p-6" data-export-name="General-Journal">
        @include('partials.books-of-accounts-header', [
            'bookTitle' => 'General Journal',
            'periodLabel' => (($filters['from'] ?? null) || ($filters['to'] ?? null))
                ? trim(($filters['from'] ?? '…').' to '.($filters['to'] ?? '…'))
                : 'All posted entries',
        ])

        @forelse ($entries as $entry)
            @php
                $entryDebit = round((float) $entry->lines->sum('debit'), 2);
                $entryCredit = round((float) $entry->lines->sum('credit'), 2);
            @endphp
            <article class="overflow-hidden rounded-xl border border-slate-200">
                <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 bg-slate-50 px-4 py-3 text-sm sm:px-5">
                    <strong class="font-mono text-slate-900">{{ $entry->entry_number }}</strong>
                    <span class="chip chip-violet">{{ optional($entry->entry_date)->format('M d, Y') }}</span>
                    <span class="min-w-0 flex-1 text-slate-600">{{ $entry->description }}</span>
                </div>
                <div class="table-scroll-hint overflow-x-auto">
                    <table class="min-w-full text-left text-xs sm:text-sm">
                        <thead class="bg-white text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3 sm:px-5">Account No.</th>
                                <th class="px-3 py-3">Account Title</th>
                                <th class="px-3 py-3 text-right">Debit (₱)</th>
                                <th class="px-3 py-3 text-right">Credit (₱)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($entry->lines as $line)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-slate-600 sm:px-5">{{ $line->account?->account_code }}</td>
                                    <td class="px-3 py-3 text-slate-800">{{ $line->account?->account_name }}</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-teal-700">{{ $line->debit > 0 ? number_format($line->debit, 2) : '—' }}</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-violet-700">{{ $line->credit > 0 ? number_format($line->credit, 2) : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold">
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-right text-xs uppercase tracking-wide text-slate-500 sm:px-5">Entry totals</td>
                                <td class="px-3 py-3 text-right tabular-nums text-teal-800">{{ number_format($entryDebit, 2) }}</td>
                                <td class="px-3 py-3 text-right tabular-nums text-violet-800">{{ number_format($entryCredit, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </article>
        @empty
            <div class="p-12 text-center text-slate-500">No journal entries for this filter.</div>
        @endforelse
    </div>
    <div class="no-print">{{ $entries->links() }}</div>
</main>
@endsection
