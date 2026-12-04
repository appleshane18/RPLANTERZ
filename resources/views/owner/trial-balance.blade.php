@extends('layouts.owner')
@section('title', 'Trial Balance')
@section('heading', 'Trial Balance')
@section('subheading', 'Debit and credit balances as of a date.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap items-end gap-3 p-4">
        <label class="text-sm font-bold text-slate-700">As of<input type="date" name="as_of" value="{{ $asOf }}" class="mt-2 block h-11 rounded-lg border border-slate-300 px-3" /></label>
        <button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Generate</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Code</th><th class="px-3 py-3">Account</th><th class="px-3 py-3 text-right">Debit</th><th class="px-3 py-3 text-right">Credit</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($rows as $row)
                    <tr>
                        <td class="px-4 py-3">{{ $row['account']->account_code }}</td>
                        <td class="px-3 py-3">{{ $row['account']->account_name }}</td>
                        <td class="px-3 py-3 text-right">{{ $row['debit'] > 0 ? '₱'.number_format($row['debit'], 2) : '—' }}</td>
                        <td class="px-3 py-3 text-right">{{ $row['credit'] > 0 ? '₱'.number_format($row['credit'], 2) : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 font-bold">
                <tr>
                    <td colspan="2" class="px-4 py-3 text-right">Totals</td>
                    <td class="px-3 py-3 text-right">₱{{ number_format($totalDebit, 2) }}</td>
                    <td class="px-3 py-3 text-right">₱{{ number_format($totalCredit, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </section>
</main>
@endsection