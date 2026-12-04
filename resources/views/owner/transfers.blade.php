@extends('layouts.owner')
@section('title', 'Transfers')
@section('heading', 'Stock Transfers')
@section('subheading', 'Inter-branch movement history.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex gap-3 p-4">
        <select name="status" class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">All statuses</option>
            @foreach (['pending','completed'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Filter</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Ref</th><th class="px-3 py-3">Product</th><th class="px-3 py-3">Route</th><th class="px-3 py-3">Qty</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Date</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($transfers as $transfer)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $transfer->referenceCode() }}</td>
                        <td class="px-3 py-3">{{ $transfer->product?->name }}</td>
                        <td class="px-3 py-3 text-xs">{{ $transfer->sourceBranch?->branch_name }} → {{ $transfer->destinationBranch?->branch_name }}</td>
                        <td class="px-3 py-3">{{ $transfer->quantity_sent }} @if($transfer->quantity_received !== null)/ recv {{ $transfer->quantity_received }}@endif</td>
                        <td class="px-3 py-3 capitalize">{{ $transfer->status }}</td>
                        <td class="px-3 py-3 text-xs text-slate-500">{{ optional($transfer->transfer_date)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No transfers.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $transfers->links() }}</div>
    </section>
</main>
@endsection