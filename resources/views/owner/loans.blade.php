@extends('layouts.owner')
@section('title', 'Loans')
@section('heading', 'Loans')
@section('subheading', 'Record loan proceeds and monthly payments.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="POST" action="{{ route('owner.loans.store') }}" class="soft-card grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-4">
        @csrf
        <div class="sm:col-span-2 lg:col-span-4">
            <p class="section-kicker">Borrowings</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Record new loan</h2>
        </div>
        <input name="lender_name" required placeholder="Lender" class="field" />
        <input type="number" step="0.01" name="principal_amount" required placeholder="Principal" class="field" />
        <input type="number" step="0.01" name="interest_rate" placeholder="Interest % p.a." class="field" />
        <input type="number" name="term_months" required placeholder="Term (months)" class="field" />
        <input type="number" step="0.01" name="monthly_amortization" placeholder="Monthly amort (optional)" class="field" />
        <input type="date" name="acquisition_date" value="{{ now()->toDateString() }}" required class="field" />
        <button class="btn btn-violet lg:col-span-2">
            <i data-lucide="landmark" class="h-4 w-4"></i>
            Record loan
        </button>
    </form>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="space-y-4" data-export-name="Owner-Loans">
        @forelse ($loans as $loan)
            @php $isActive = $loan->status === 'active'; @endphp
            <article class="soft-card p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="icon-tile {{ $isActive ? 'tile-violet' : 'tile-green' }}"><i data-lucide="landmark" class="h-4 w-4"></i></span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-slate-900">{{ $loan->lender_name }}</h3>
                                <span class="chip {{ $isActive ? 'chip-violet' : 'chip-green' }}">{{ ucfirst($loan->status) }}</span>
                            </div>
                            <p class="mt-1 text-sm text-slate-700">
                                Balance: <strong class="text-violet-700">₱{{ number_format($loan->balance_remaining, 2) }}</strong>
                                <span class="text-slate-400"> / ₱{{ number_format($loan->principal_amount, 2) }}</span>
                            </p>
                            <p class="mt-1 text-xs text-slate-500">Rate {{ $loan->interest_rate }}% · {{ $loan->term_months }} mo · Amort ₱{{ number_format($loan->monthly_amortization, 2) }}</p>
                        </div>
                    </div>
                    @if ($isActive)
                        <form method="POST" action="{{ route('owner.loans.payments.store', $loan) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="number" step="0.01" name="total_paid" required placeholder="Payment amount" class="field !h-10 !min-h-0 w-36" />
                            <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="field !h-10 !min-h-0 w-40" />
                            <button class="btn btn-sm btn-sky"><i data-lucide="banknote" class="h-3.5 w-3.5"></i> Pay</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="soft-card px-5 py-12 text-center text-slate-500">No loans recorded yet.</div>
        @endforelse
    </div>
</main>
@endsection
