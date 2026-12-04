@extends('layouts.checker')

@section('title', 'Products')
@section('heading', 'Products')
@section('subheading', 'Manage catalog details and branch stock visibility.')

@section('content')
<main class="space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="section-kicker">Product Catalog</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Branch inventory products</h2>
            </div>
            <a href="{{ route('checker.products.create') }}"
                class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-agri-500 px-5 text-sm font-bold text-white hover:bg-agri-600">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add Product
            </a>
        </div>

        <form method="GET" class="border-b border-slate-100 px-5 py-4">
            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search name, barcode, or category"
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white pl-11 pr-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                </div>
                <button class="h-11 rounded-lg bg-agri-100 px-5 text-sm font-bold text-agri-800 hover:bg-agri-200">Search</button>
            </div>
        </form>

        <div class="overflow-x-auto">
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
                                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-agri-50 text-agri-700">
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
                                    'rounded-full px-3 py-1.5 text-[10px] font-bold',
                                    'bg-green-50 text-green-700' => $status === 'In Stock',
                                    'bg-amber-50 text-amber-700' => $status === 'Low Stock',
                                    'bg-red-50 text-red-600' => $status === 'Out of Stock',
                                ])>{{ $status }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('checker.products.edit', $product) }}"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100">
                                    <i data-lucide="pencil" class="h-4 w-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center text-slate-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $products->links() }}</div>
    </section>
</main>
@endsection
