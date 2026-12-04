@extends('layouts.owner')
@section('title', 'Receivables')
@section('heading', 'Accounts Receivable')
@section('subheading', 'Track credit sales and record collections.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <p class="section-kicker mb-2">Search</p>
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Customer name" class="field" />
        </div>
        <select name="status" class="field min-w-[160px]">
            <option value="">All statuses</option>
            @foreach (['open','partial','paid'] as $st)
                <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sky"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="space-y-4" data-export-name="Owner-Receivables">
        @forelse ($receivables as $ar)
            @php
                $chip = match ($ar->status) {
                    'paid' => 'chip-green',
                    'partial' => 'chip-amber',
                    default => 'chip-violet',
                };
                $latestPayment = $ar->payments->sortByDesc('payment_id')->first();
            @endphp
            <article class="soft-card p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="icon-tile tile-violet"><i data-lucide="hand-coins" class="h-5 w-5"></i></span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-slate-900">{{ $ar->customer_name }}</h3>
                                <span class="chip {{ $chip }} capitalize">{{ $ar->status }}</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">{{ $ar->transaction?->receipt_number }} · {{ $ar->transaction?->branch?->branch_name }}</p>
                            <p class="mt-2 text-sm">Balance: <strong class="text-agri-700">₱{{ number_format($ar->balance_remaining, 2) }}</strong> of ₱{{ number_format($ar->total_amount_due, 2) }}</p>
                            <p class="text-xs text-slate-500">Due {{ optional($ar->due_date)->format('M d, Y') }}</p>
                            @if ($latestPayment)
                                <a href="{{ route('documents.receivables', [$ar, $latestPayment]) }}" class="btn btn-sm btn-outline-agri mt-3" target="_blank" rel="noopener">Latest payment receipt</a>
                            @endif
                        </div>
                    </div>
                    @if ($ar->status !== 'paid')
                        <form method="POST" action="{{ route('owner.receivables.payments.store', $ar) }}" class="grid w-full max-w-sm gap-2 sm:grid-cols-2">
                            @csrf
                            <input type="number" step="0.01" min="0.01" name="amount_paid" placeholder="Amount" required class="field" />
                            <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="field" />
                            <input type="text" name="reference_no" placeholder="Reference (optional)" class="field sm:col-span-2" />
                            <button type="submit" class="btn btn-primary sm:col-span-2"><i data-lucide="circle-dollar-sign" class="h-4 w-4"></i> Post payment</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="soft-card p-12 text-center text-slate-500">No receivable records.</div>
        @endforelse
        {{ $receivables->links() }}
    </div>
</main>
@endsection