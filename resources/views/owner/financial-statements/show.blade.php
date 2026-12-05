@extends('layouts.owner')
@section('title', $meta['title'])
@section('heading', $meta['title'])
@section('subheading', $meta['description'])
@section('content')
@php
    $exportName = 'RPLANTERZ-'.\Illuminate\Support\Str::slug($meta['title']).'-'.$from.'-to-'.$to;
@endphp
<main class="page-shell mx-auto max-w-[1100px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
        <a href="{{ route('owner.financial-statements.index', ['from' => $from, 'to' => $to]) }}"
            class="btn btn-ghost w-full sm:w-auto">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            All statements
        </a>
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Download / Export'])
    </div>

    <form method="GET" action="{{ route('owner.financial-statements.show', $type) }}"
        class="no-print soft-card flex flex-col gap-3 p-4 sm:flex-row sm:flex-wrap sm:items-end">
        <label class="block min-w-0 flex-1">
            <span class="section-kicker mb-2 block">From</span>
            <input type="date" name="from" value="{{ $from }}" class="field w-full" />
        </label>
        <label class="block min-w-0 flex-1">
            <span class="section-kicker mb-2 block">To / As of</span>
            <input type="date" name="to" value="{{ $to }}" class="field w-full" />
        </label>
        <button type="submit" class="btn btn-violet w-full sm:w-auto">
            <i data-lucide="refresh-cw" class="h-4 w-4"></i>
            Update
        </button>
    </form>

    <nav class="no-print flex gap-2 overflow-x-auto pb-1">
        @foreach ($statements as $key => $item)
            <a href="{{ route('owner.financial-statements.show', ['type' => $key, 'from' => $from, 'to' => $to]) }}"
                class="btn btn-sm shrink-0 {{ $key === $type ? 'btn-primary' : 'btn-ghost' }}">
                {{ $item['short'] }}
            </a>
        @endforeach
    </nav>

    <div id="exportableDocument" class="soft-card overflow-hidden p-5 sm:p-7" data-export-name="{{ $exportName }}">
        @include('partials.books-of-accounts-header', [
            'bookTitle' => $meta['title'],
            'periodLabel' => $type === 'balance-sheet'
                ? 'As of '.\Illuminate\Support\Carbon::parse($to)->format('F j, Y')
                : 'For the period '.\Illuminate\Support\Carbon::parse($from)->format('F j, Y').' to '.\Illuminate\Support\Carbon::parse($to)->format('F j, Y'),
        ])

        @include('owner.financial-statements.partials.'.$type)

        <div class="mt-5 border-t border-slate-100 pt-4 text-xs text-slate-400">
            Prepared from the general ledger · Export as Word, PDF, or Excel
        </div>
    </div>
</main>
@endsection
