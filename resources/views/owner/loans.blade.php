@extends('layouts.owner')
@section('title', 'Loans')
@section('heading', 'Loans')
@section('subheading', 'Record loan proceeds and monthly payments.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="POST" action="{{ route('owner.loans.store') }}" class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">@csrf
        <input name="lender_name" required placeholder="Lender" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="number" step="0.01" name="principal_amount" required placeholder="Principal" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="number" step="0.01" name="interest_rate" placeholder="Interest % p.a." class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="number" name="term_months" required placeholder="Term (months)" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="number" step="0.01" name="monthly_amortization" placeholder="Monthly amort (optional)" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="date" name="acquisition_date" value="{{ now()->toDateString() }}" required class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white lg:col-span-2">Record loan</button>
    </form>
    <section class="space-y-4">
        @foreach ($loans as $loan)
            <article class="soft-card p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="font-extrabold text-slate-900">{{ $loan->lender_name }}</h3>
                        <p class="mt-1 text-sm">Balance: <strong>₱{{ number_format($loan->balance_remaining, 2) }}</strong> / ₱{{ number_format($loan->principal_amount, 2) }}</p>
                        <p class="text-xs text-slate-500">Rate {{ $loan->interest_rate }}% · {{ $loan->term_months }} mo · Amort ₱{{ number_format($loan->monthly_amortization, 2) }} · {{ ucfirst($loan->status) }}</p>
                    </div>
                    @if ($loan->status === 'active')
                        <form method="POST" action="{{ route('owner.loans.payments.store', $loan) }}" class="flex flex-wrap gap-2">
                            @csrf
                            <input type="number" step="0.01" name="total_paid" required placeholder="Payment amount" class="h-10 rounded-lg border border-slate-300 px-3 text-sm" />
                            <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required class="h-10 rounded-lg border border-slate-300 px-3 text-sm" />
                            <button class="h-10 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Pay</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </section>
</main>
@endsection