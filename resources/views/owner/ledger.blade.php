@extends('layouts.owner')
@section('title', 'Ledger')
@section('heading', 'General Ledger')
@section('subheading', 'Running balance for a selected account.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <select name="account_id" class="h-11 rounded-lg border border-slate-300 px-3 text-sm lg:col-span-2">
            @foreach ($accounts as $acct)
                <option value="{{ $acct->account_id }}" @selected(($filters['account_id'] ?? $account?->account_id) == $acct->account_id)>{{ $acct->account_code }} — {{ $acct->account_name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white">View</button>
    </form>
    @if ($account)
        <p class="text-sm font-semibold text-slate-700">Ending balance: ₱{{ number_format($endingBalance, 2) }}</p>
    @endif
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Date</th><th class="px-3 py-3">JE</th><th class="px-3 py-3">Description</th><th class="px-3 py-3 text-right">Debit</th><th class="px-3 py-3 text-right">Credit</th><th class="px-3 py-3 text-right">Balance</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($ledgerRows as $row)
                    <tr>
                        <td class="px-4 py-3">{{ optional($row['date'])->format('M d, Y') }}</td>
                        <td class="px-3 py-3 text-xs">{{ $row['entry_number'] }}</td>
                        <td class="px-3 py-3">{{ $row['description'] }}</td>
                        <td class="px-3 py-3 text-right">{{ $row['debit'] ? '₱'.number_format($row['debit'], 2) : '—' }}</td>
                        <td class="px-3 py-3 text-right">{{ $row['credit'] ? '₱'.number_format($row['credit'], 2) : '—' }}</td>
                        <td class="px-3 py-3 text-right font-bold">₱{{ number_format($row['balance'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No ledger activity.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</main>
@endsection