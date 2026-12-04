@extends('layouts.owner')
@section('title', 'Journal')
@section('heading', 'General Journal')
@section('subheading', 'Posted entries with debit/credit lines.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Description / JE #" class="h-11 rounded-lg border border-slate-300 px-3 text-sm lg:col-span-2" />
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white">Filter</button>
    </form>
    <section class="space-y-4">
        @forelse ($entries as $entry)
            <article class="soft-card overflow-hidden">
                <div class="border-b border-slate-100 bg-slate-50 px-4 py-3 text-sm">
                    <strong>{{ $entry->entry_number }}</strong> · {{ optional($entry->entry_date)->format('M d, Y') }}
                    <span class="text-slate-600"> — {{ $entry->description }}</span>
                </div>
                <table class="min-w-full text-left text-xs sm:text-sm">
                    <thead class="text-[10px] font-extrabold uppercase text-slate-500">
                        <tr><th class="px-4 py-2">Account</th><th class="px-3 py-2 text-right">Debit</th><th class="px-3 py-2 text-right">Credit</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($entry->lines as $line)
                            <tr>
                                <td class="px-4 py-2">{{ $line->account?->account_code }} — {{ $line->account?->account_name }}</td>
                                <td class="px-3 py-2 text-right">{{ $line->debit > 0 ? '₱'.number_format($line->debit, 2) : '—' }}</td>
                                <td class="px-3 py-2 text-right">{{ $line->credit > 0 ? '₱'.number_format($line->credit, 2) : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </article>
        @empty
            <div class="soft-card p-10 text-center text-slate-500">No journal entries.</div>
        @endforelse
        {{ $entries->links() }}
    </section>
</main>
@endsection