@extends('layouts.owner')
@section('title', 'Inventory')
@section('heading', 'Inventory Levels')
@section('subheading', 'Stock on hand by branch.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <select name="branch_id" class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">All branches</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->branch_id }}" @selected(($filters['branch_id'] ?? '') == $branch->branch_id)>{{ $branch->branch_name }}</option>
            @endforeach
        </select>
        <select name="stock" class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">All levels</option>
            <option value="low" @selected(($filters['stock'] ?? '') === 'low')>Low stock</option>
            <option value="out" @selected(($filters['stock'] ?? '') === 'out')>Out of stock</option>
        </select>
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Product search" class="h-11 rounded-lg border border-slate-300 px-3 text-sm lg:col-span-2" />
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white">Filter</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Product</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Qty</th><th class="px-3 py-3">Reorder</th><th class="px-3 py-3">Value</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($levels as $row)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $row->product?->name }}</td>
                        <td class="px-3 py-3">{{ $row->branch?->branch_name }}</td>
                        <td class="px-3 py-3 font-bold">{{ number_format($row->quantity) }}</td>
                        <td class="px-3 py-3">{{ number_format($row->reorder_level) }}</td>
                        <td class="px-3 py-3">₱{{ number_format($row->quantity * (float) ($row->product?->cost_price ?? 0), 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No inventory rows.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $levels->links() }}</div>
    </section>
</main>
@endsection