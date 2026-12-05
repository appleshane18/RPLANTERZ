@extends('layouts.checker')

@section('title', 'Inventory Levels')
@section('heading', 'Inventory Levels')
@section('subheading', 'Branch stock quantities versus reorder points.')

@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-wrap gap-2">
        @foreach (['all' => 'All', 'healthy' => 'Healthy', 'low' => 'Low', 'out' => 'Out'] as $key => $label)
            <a href="{{ route('checker.inventory-levels.index', ['status' => $key]) }}"
                class="btn btn-sm {{ $filter === $key ? 'btn-primary' : 'btn-ghost' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Checker-Inventory-Levels">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Stock Snapshot</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">On-hand by product</h2>
        </div>
        <div class="table-scroll-hint overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4 text-center">On Hand</th>
                        <th class="px-5 py-4 text-center">Reorder</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Updated</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rows as $row)
                        @php
                            $status = $row->quantity <= 0 ? 'Out of Stock' : ($row->quantity <= $row->reorder_level ? 'Low Stock' : 'Healthy');
                            $statusChip = $status === 'Healthy' ? 'chip-green' : ($status === 'Low Stock' ? 'chip-amber' : 'chip-rose');
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile tile-green"><i data-lucide="package" class="h-5 w-5"></i></span>
                                    <strong class="text-slate-800">{{ $row->product?->name }}</strong>
                                </div>
                            </td>
                            <td class="px-5 py-4"><span class="chip chip-slate">{{ $row->product?->category }}</span></td>
                            <td class="px-5 py-4 text-center font-extrabold text-slate-900">{{ $row->quantity }}</td>
                            <td class="px-5 py-4 text-center text-slate-600">{{ $row->reorder_level }}</td>
                            <td class="px-5 py-4"><span class="chip {{ $statusChip }}">{{ $status }}</span></td>
                            <td class="px-5 py-4 text-slate-500">{{ optional($row->last_updated)->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-slate-500">No inventory rows for this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $rows->links() }}</div>
    </div>
</main>
@endsection