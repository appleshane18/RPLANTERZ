@extends('layouts.owner')
@section('title', 'Refunds')
@section('heading', 'Refunds')
@section('subheading', 'Approve cashier returns for journal posting. Restock already applies on cashier create.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-wrap gap-2">
        @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('owner.refunds.index', $key ? ['status' => $key] : []) }}"
                class="rounded-lg border px-4 py-2 text-xs font-bold {{ ($status ?? '') === $key ? 'border-agri-500 bg-agri-50 text-agri-700' : 'border-slate-200 bg-white text-slate-600' }}">{{ $label }}</a>
        @endforeach
    </div>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">ID</th><th class="px-3 py-3">Receipt</th><th class="px-3 py-3">Amount</th><th class="px-3 py-3">Condition</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($refunds as $refund)
                    @php
                        $state = $refund->is_approved ? 'Approved' : ($refund->approved_by ? 'Rejected' : 'Pending');
                    @endphp
                    <tr>
                        <td class="px-4 py-3">#{{ $refund->refund_id }}</td>
                        <td class="px-3 py-3">{{ $refund->transaction?->receipt_number }}</td>
                        <td class="px-3 py-3 font-bold">₱{{ number_format($refund->total_refund_amount, 2) }}</td>
                        <td class="px-3 py-3 capitalize">{{ $refund->return_condition }}</td>
                        <td class="px-3 py-3">{{ $state }}</td>
                        <td class="px-3 py-3">
                            @if (! $refund->is_approved && ! $refund->approved_by)
                                <form method="POST" action="{{ route('owner.refunds.approve', $refund) }}" class="inline">@csrf<button class="text-xs font-bold text-agri-700">Approve</button></form>
                                <form method="POST" action="{{ route('owner.refunds.reject', $refund) }}" class="ml-2 inline">@csrf<button class="text-xs font-bold text-red-600">Reject</button></form>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No refunds.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $refunds->links() }}</div>
    </section>
</main>
@endsection