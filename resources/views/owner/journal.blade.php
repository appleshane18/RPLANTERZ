@extends('layouts.owner')
@section('title', 'Journal')
@section('heading', 'General Journal')
@section('subheading', 'Posted entries with debit/credit lines.')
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
    <div id="exportableDocument" class="space-y-4" data-export-name="Owner-Journal">
        @forelse ($entries as $entry)
            <article class="soft-card overflow-hidden">
                <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 bg-violet-50/40 px-5 py-4 text-sm">
                    <span class="icon-tile tile-violet"><i data-lucide="file-text" class="h-5 w-5"></i></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-slate-900">{{ $entry->entry_number }}</strong>
                            <span class="chip chip-violet">{{ optional($entry->entry_date)->format('M d, Y') }}</span>
                        </div>
                        <span class="text-slate-600"> — {{ $entry->description }}</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3">Account</th><th class="px-3 py-3 text-right">Debit</th><th class="px-3 py-3 text-right">Credit</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($entry->lines as $line)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3">{{ $line->account?->account_code }} — {{ $line->account?->account_name }}</td>
                                    <td class="px-3 py-3 text-right text-teal-700">{{ $line->debit > 0 ? '₱'.number_format($line->debit, 2) : '—' }}</td>
                                    <td class="px-3 py-3 text-right text-violet-700">{{ $line->credit > 0 ? '₱'.number_format($line->credit, 2) : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>
        @empty
            <div class="soft-card p-12 text-center text-slate-500">No journal entries.</div>
        @endforelse
        {{ $entries->links() }}
    </div>
</main>
@endsection