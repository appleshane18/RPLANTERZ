@extends('layouts.owner')
@section('title', 'Transfers')
@section('heading', 'Stock Transfers')
@section('subheading', 'Inter-branch movement history.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap items-end gap-3 p-4">
        <select name="status" class="field min-w-[180px]">
            <option value="">All statuses</option>
            @foreach (['pending','completed'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sky"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Transfers">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Movement</p>
                <h3 class="font-extrabold text-slate-900">Transfer history</h3>
            </div>
            <span class="chip chip-sky">Inter-branch</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-4">Ref</th><th class="px-3 py-4">Product</th><th class="px-3 py-4">Route</th><th class="px-3 py-4">Qty</th><th class="px-3 py-4">Status</th><th class="px-3 py-4">Date</th><th class="px-3 py-4">Document</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transfers as $transfer)
                        @php $stChip = $transfer->status === 'completed' ? 'chip-green' : 'chip-amber'; @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $transfer->referenceCode() }}</td>
                            <td class="px-3 py-4 text-slate-700">{{ $transfer->product?->name }}</td>
                            <td class="px-3 py-4 text-xs text-slate-600">{{ $transfer->sourceBranch?->branch_name }} → {{ $transfer->destinationBranch?->branch_name }}</td>
                            <td class="px-3 py-4">{{ $transfer->quantity_sent }} @if($transfer->quantity_received !== null)<span class="text-slate-500">/ recv {{ $transfer->quantity_received }}</span>@endif</td>
                            <td class="px-3 py-4"><span class="chip {{ $stChip }} capitalize">{{ $transfer->status }}</span></td>
                            <td class="px-3 py-4 text-xs text-slate-500">{{ optional($transfer->transfer_date)->format('M d, Y') }}</td>
                            <td class="px-3 py-4">
                                <a href="{{ route('documents.transfers', $transfer) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Trust Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">No transfers.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $transfers->links() }}</div>
    </div>
</main>
@endsection