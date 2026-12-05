@extends('layouts.checker')

@section('title', 'Products')
@section('heading', 'Products')
@section('subheading', 'Manage catalog details and branch stock visibility.')

@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="section-kicker">Product Catalog</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Branch inventory products</h2>
            </div>
            <a href="{{ route('checker.products.create') }}" class="btn btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add Product
            </a>
        </div>

        <form method="GET" class="border-b border-slate-100 px-5 py-4">
            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search name, barcode, or category"
                        class="field pl-11" />
                </div>
                <button class="btn btn-outline-agri">Search</button>
            </div>
        </form>

        <div class="no-print flex justify-end border-b border-slate-100 px-5 py-3">
            @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
        </div>

        <div id="exportableDocument" class="table-scroll-hint overflow-x-auto" data-export-name="Checker-Products">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Barcode</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4 text-right">Dealer</th>
                        <th class="px-5 py-4 text-right">Selling</th>
                        <th class="px-5 py-4 text-center">Stock</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        @php
                            $stock = (int) ($stockMap[$product->product_id]->quantity ?? 0);
                            $reorder = (int) ($stockMap[$product->product_id]->reorder_level ?? 0);
                            $status = $stock <= 0 ? 'Out of Stock' : ($reorder > 0 && $stock <= $reorder ? 'Low Stock' : 'In Stock');
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile tile-green">
                                        <i data-lucide="package" class="h-5 w-5"></i>
                                    </span>
                                    <span>
                                        <strong class="block text-slate-800">{{ $product->name }}</strong>
                                        <small class="text-xs text-slate-400">{{ $product->unit_of_measure }} · PRD-{{ str_pad($product->product_id, 5, '0', STR_PAD_LEFT) }}</small>
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $product->barcode }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $product->category }}</td>
                            <td class="px-5 py-4 text-right text-slate-600">₱{{ number_format((float) $product->cost_price, 2) }}</td>
                            <td class="px-5 py-4 text-right font-extrabold text-slate-900">₱{{ number_format((float) $product->selling_price, 2) }}</td>
                            <td class="px-5 py-4 text-center font-extrabold">{{ $stock }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'chip',
                                    'chip-green' => $status === 'In Stock',
                                    'chip-amber' => $status === 'Low Stock',
                                    'chip-rose' => $status === 'Out of Stock',
                                ])>{{ $status }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('checker.products.barcode', $product) }}" class="btn btn-sm btn-ghost" aria-label="Barcode">
                                        <i data-lucide="barcode" class="h-4 w-4"></i>
                                    </a>
                                    <a href="{{ route('checker.products.edit', $product) }}" class="btn btn-sm btn-ghost" aria-label="Edit">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center text-slate-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        <div class="border-t border-slate-100 px-5 py-4">{{ $products->links() }}</div>
        </div>
    </section>
</main>
@endsection
