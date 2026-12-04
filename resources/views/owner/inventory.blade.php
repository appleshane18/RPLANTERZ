@extends('layouts.owner')
@section('title', 'Inventory')
@section('heading', 'Inventory Levels')
@section('subheading', 'Stock on hand by branch.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <select name="branch_id" class="field">
            <option value="">All branches</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->branch_id }}" @selected(($filters['branch_id'] ?? '') == $branch->branch_id)>{{ $branch->branch_name }}</option>
            @endforeach
        </select>
        <select name="stock" class="field">
            <option value="">All levels</option>
            <option value="low" @selected(($filters['stock'] ?? '') === 'low')>Low stock</option>
            <option value="out" @selected(($filters['stock'] ?? '') === 'out')>Out of stock</option>
        </select>
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Product search" class="field lg:col-span-2" />
        <button type="submit" class="btn btn-sky"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Inventory">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">On hand</p>
            <h3 class="font-extrabold text-slate-900">Branch inventory</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-4">Product</th><th class="px-3 py-4">Branch</th><th class="px-3 py-4">Qty</th><th class="px-3 py-4">Reorder</th><th class="px-3 py-4">Value</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($levels as $row)
                        @php
                            $qty = (int) $row->quantity;
                            $reorder = (int) $row->reorder_level;
                            $chip = $qty <= 0 ? 'chip-rose' : ($reorder > 0 && $qty <= $reorder ? 'chip-amber' : 'chip-green');
                            $label = $qty <= 0 ? 'Out' : ($reorder > 0 && $qty <= $reorder ? 'Low' : 'OK');
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $row->product?->name }}</td>
                            <td class="px-3 py-4 text-slate-600">{{ $row->branch?->branch_name }}</td>
                            <td class="px-3 py-4"><span class="chip {{ $chip }}">{{ number_format($qty) }} · {{ $label }}</span></td>
                            <td class="px-3 py-4 text-slate-600">{{ number_format($row->reorder_level) }}</td>
                            <td class="px-3 py-4 font-semibold text-teal-700">₱{{ number_format($row->quantity * (float) ($row->product?->cost_price ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No inventory rows.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $levels->links() }}</div>
    </div>
</main>
@endsection