@extends('layouts.owner')
@section('title', 'Refunds')
@section('heading', 'Refunds')
@section('subheading', 'Approve cashier returns for journal posting. Restock already applies on cashier create.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-wrap gap-2">
        @foreach ([
            '' => ['All', 'btn-ghost'],
            'pending' => ['Pending', 'btn-amber'],
            'approved' => ['Approved', 'btn-primary'],
            'rejected' => ['Rejected', 'btn-rose'],
        ] as $key => [$label, $btn])
            <a href="{{ route('owner.refunds.index', $key ? ['status' => $key] : []) }}"
                class="btn btn-sm {{ ($status ?? '') === $key ? $btn : 'btn-ghost' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Refunds">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-3 py-4">Receipt</th>
                        <th class="px-3 py-4">Amount</th>
                        <th class="px-3 py-4">Condition</th>
                        <th class="px-3 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($refunds as $refund)
                        @php
                            $state = $refund->is_approved ? 'Approved' : ($refund->approved_by ? 'Rejected' : 'Pending');
                            $chip = $state === 'Approved' ? 'chip-green' : ($state === 'Rejected' ? 'chip-rose' : 'chip-amber');
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold">#{{ $refund->refund_id }}</td>
                            <td class="px-3 py-4">{{ $refund->transaction?->receipt_number }}</td>
                            <td class="px-3 py-4 font-bold text-slate-900">₱{{ number_format($refund->total_refund_amount, 2) }}</td>
                            <td class="px-3 py-4"><span class="chip chip-slate capitalize">{{ $refund->return_condition }}</span></td>
                            <td class="px-3 py-4"><span class="chip {{ $chip }}">{{ $state }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('documents.refunds', $refund) }}" class="btn btn-sm btn-outline-agri" target="_blank" rel="noopener">Receipt</a>
                                    @if (! $refund->is_approved && ! $refund->approved_by)
                                        <form method="POST" action="{{ route('owner.refunds.approve', $refund) }}">@csrf
                                            <button class="btn btn-sm btn-primary"><i data-lucide="check" class="h-3.5 w-3.5"></i> Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('owner.refunds.reject', $refund) }}">@csrf
                                            <button class="btn btn-sm btn-rose"><i data-lucide="x" class="h-3.5 w-3.5"></i> Reject</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No refunds.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $refunds->links() }}</div>
    </div>
</main>
@endsection
