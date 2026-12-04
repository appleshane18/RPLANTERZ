@extends('layouts.owner')
@section('title', 'Financial Statements')
@section('heading', 'Financial Statements')
@section('subheading', 'Summaries derived from ledger balances and transactions.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap items-end gap-3 p-4">
        <input type="date" name="from" value="{{ $from }}" class="field" />
        <input type="date" name="to" value="{{ $to }}" class="field" />
        <button type="submit" class="btn btn-violet"><i data-lucide="refresh-cw" class="h-4 w-4"></i> Update range</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="grid gap-5 lg:grid-cols-2" data-export-name="Owner-Financial-Statements">
        <section class="soft-card p-5">
            <div class="flex items-center gap-3">
                <span class="icon-tile tile-green"><i data-lucide="trending-up" class="h-5 w-5"></i></span>
                <p class="section-kicker">Income statement</p>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Revenue</dt><dd class="font-semibold">₱{{ number_format($income['revenue'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>COGS</dt><dd>₱{{ number_format($income['cogs'], 2) }}</dd></div>
                <div class="flex justify-between font-bold"><dt>Gross profit</dt><dd class="text-teal-700">₱{{ number_format($income['gross_profit'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>Operating expenses</dt><dd>₱{{ number_format($income['operating_expenses'], 2) }}</dd></div>
                <div class="flex justify-between border-t border-slate-100 pt-2 font-extrabold text-agri-700"><dt>Net income</dt><dd>₱{{ number_format($income['net_income'], 2) }}</dd></div>
            </dl>
        </section>
        <section class="soft-card p-5">
            <div class="flex items-center gap-3">
                <span class="icon-tile tile-violet"><i data-lucide="landmark" class="h-5 w-5"></i></span>
                <p class="section-kicker">Balance sheet (as of {{ $to }})</p>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Total assets</dt><dd>₱{{ number_format($balance['assets'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>Total liabilities</dt><dd>₱{{ number_format($balance['liabilities'], 2) }}</dd></div>
                <div class="flex justify-between font-extrabold text-agri-700"><dt>Total equity</dt><dd>₱{{ number_format($balance['equity'], 2) }}</dd></div>
            </dl>
        </section>
        <section class="soft-card p-5">
            <div class="flex items-center gap-3">
                <span class="icon-tile tile-sky"><i data-lucide="users" class="h-5 w-5"></i></span>
                <p class="section-kicker">Statement of equity</p>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Capital</dt><dd>₱{{ number_format($equity['capital'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>Withdrawals</dt><dd>₱{{ number_format($equity['withdrawals'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>Net income (period)</dt><dd>₱{{ number_format($equity['net_income'], 2) }}</dd></div>
                <div class="flex justify-between font-extrabold"><dt>Ending equity</dt><dd>₱{{ number_format($equity['total'], 2) }}</dd></div>
            </dl>
        </section>
        <section class="soft-card p-5">
            <div class="flex items-center gap-3">
                <span class="icon-tile tile-teal"><i data-lucide="banknote" class="h-5 w-5"></i></span>
                <p class="section-kicker">Cash flow (simplified)</p>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Operating</dt><dd>₱{{ number_format($cashFlow['operating'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>Investing</dt><dd>₱{{ number_format($cashFlow['investing'], 2) }}</dd></div>
                <div class="flex justify-between"><dt>Financing</dt><dd>₱{{ number_format($cashFlow['financing'], 2) }}</dd></div>
                <div class="flex justify-between font-extrabold"><dt>Cash balance</dt><dd class="text-teal-700">₱{{ number_format($cashFlow['ending_cash'], 2) }}</dd></div>
            </dl>
        </section>
    </div>
</main>
@endsection