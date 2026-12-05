@extends('layouts.owner')
@section('title', 'Financial Statements')
@section('heading', 'Financial Statements')
@section('subheading', 'Choose a statement category to view and download as Word, PDF, or Excel.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" action="{{ route('owner.financial-statements.index') }}" class="soft-card flex flex-col gap-3 p-4 sm:flex-row sm:flex-wrap sm:items-end">
        <label class="block min-w-0 flex-1">
            <span class="section-kicker mb-2 block">From</span>
            <input type="date" name="from" value="{{ $from }}" class="field w-full" />
        </label>
        <label class="block min-w-0 flex-1">
            <span class="section-kicker mb-2 block">To</span>
            <input type="date" name="to" value="{{ $to }}" class="field w-full" />
        </label>
        <button type="submit" class="btn btn-violet w-full sm:w-auto">
            <i data-lucide="refresh-cw" class="h-4 w-4"></i>
            Update range
        </button>
    </form>

    <div class="soft-card p-4 sm:p-5">
        <p class="section-kicker">Reporting period</p>
        <p class="mt-1 text-sm text-slate-600">
            {{ \Illuminate\Support\Carbon::parse($from)->format('M j, Y') }}
            –
            {{ \Illuminate\Support\Carbon::parse($to)->format('M j, Y') }}
        </p>
        <p class="mt-2 text-xs text-slate-500">Open a category below to view the full statement and export it.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($statements as $type => $meta)
            @php
                $cardPreview = match ($type) {
                    'income-statement' => ['Net income', $income['net_income']],
                    'balance-sheet' => ['Total assets', $balance['total_assets']],
                    'statement-of-equity' => ['Ending equity', $equity['ending']],
                    'cash-flow' => ['Ending cash', $cashFlow['ending_cash']],
                    default => ['Total', 0],
                };
            @endphp
            <article class="soft-card flex h-full flex-col p-5">
                <div class="flex items-start gap-3">
                    <span class="icon-tile {{ $meta['tile'] }}">
                        <i data-lucide="{{ $meta['icon'] }}" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="section-kicker">{{ $meta['short'] }}</p>
                        <h2 class="mt-1 text-lg font-extrabold text-slate-900">{{ $meta['title'] }}</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">{{ $meta['description'] }}</p>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-slate-400">{{ $cardPreview[0] }}</p>
                    <p class="mt-1 text-xl font-extrabold text-agri-700">₱{{ number_format((float) $cardPreview[1], 2) }}</p>
                </div>

                <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:items-center">
                    <a href="{{ route('owner.financial-statements.show', ['type' => $type, 'from' => $from, 'to' => $to]) }}"
                        class="btn btn-primary w-full sm:flex-1">
                        <i data-lucide="eye" class="h-4 w-4"></i>
                        View statement
                    </a>
                    <span class="text-center text-[11px] font-semibold text-slate-400 sm:text-left">
                        Word · PDF · Excel
                    </span>
                </div>
            </article>
        @endforeach
    </div>
</main>
@endsection
