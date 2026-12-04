@extends('layouts.owner')
@section('title', 'Receivables')
@section('heading', 'Accounts Receivable')
@section('subheading', 'Track credit sales and record collections.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap gap-3 p-4">
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Customer name" class="h-11 min-w-[200px] flex-1 rounded-lg border border-slate-300 px-3 text-sm" />
        <select name="status" class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">All statuses</option>
            @foreach (['open','partial','paid'] as $st)
                <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Filter</button>
    </form>
    <section class="space-y-4">
        @forelse ($receivables as $ar)
            <article class="soft-card p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="font-extrabold text-slate-900">{{ $ar->customer_name }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $ar->transaction?->receipt_number }} · {{ $ar->transaction?->branch?->branch_name }}</p>
                        <p class="mt-2 text-sm">Balance: <strong class="text-agri-700">₱{{ number_format($ar->balance_remaining, 2) }}</strong> of ₱{{ number_format($ar->total_amount_due, 2) }}</p>
                        <p class="text-xs capitalize text-slate-500">Status: {{ $ar->status }} · Due {{ optional($ar->due_date)->format('M d, Y') }}</p>
                    </div>
                    @if ($ar->status !== 'paid')
                        <form method="POST" action="{{ route('owner.receivables.payments.store', $ar) }}" class="grid gap-2 sm:grid-cols-2">
                            @csrf
                            <input type="number" step="0.01" min="0.01" name="amount_paid" placeholder="Amount" required class="h-10 rounded-lg border border-slate-300 px-3 text-sm" />
                            <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="h-10 rounded-lg border border-slate-300 px-3 text-sm" />
                            <input type="text" name="reference_no" placeholder="Reference (optional)" class="h-10 rounded-lg border border-slate-300 px-3 text-sm sm:col-span-2" />
                            <button class="h-10 rounded-lg bg-agri-500 text-sm font-bold text-white sm:col-span-2">Post payment</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="soft-card p-10 text-center text-slate-500">No receivable records.</div>
        @endforelse
        {{ $receivables->links() }}
    </section>
</main>
@endsection