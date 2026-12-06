@extends('layouts.owner')
@section('title', 'Products')
@section('heading', 'Products')
@section('subheading', 'Catalog with total stock across branches.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" class="soft-card flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[240px] flex-1">
            <p class="section-kicker mb-2">Catalog</p>
            <input type="search" name="search" value="{{ $search }}" placeholder="Name, category, barcode" class="field" />
        </div>
        <button type="submit" class="btn btn-sky"><i data-lucide="search" class="h-4 w-4"></i> Search</button>
        <a href="{{ route('owner.products.create') }}" class="btn btn-primary">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Add Product
        </a>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Products">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <p class="section-kicker">Inventory</p>
                <h3 class="font-extrabold text-slate-900">All products</h3>
            </div>
            <span class="chip chip-teal">Stock rollup</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-3 py-4">Category</th>
                        <th class="px-3 py-4">Cost</th>
                        <th class="px-3 py-4">Price</th>
                        <th class="px-3 py-4">Total stock</th>
                        <th class="px-3 py-4 no-print">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile tile-green"><i data-lucide="package" class="h-5 w-5"></i></span>
                                    <div>
                                        <span class="font-semibold text-slate-900">{{ $product->name }}</span>
                                        <p class="text-xs text-slate-400 font-mono">{{ $product->barcode }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4"><span class="chip chip-slate">{{ $product->category }}</span></td>
                            <td class="px-3 py-4 text-slate-600">₱{{ number_format($product->cost_price, 2) }}</td>
                            <td class="px-3 py-4 font-semibold text-slate-900">₱{{ number_format($product->selling_price, 2) }}</td>
                            <td class="px-3 py-4"><span class="chip chip-green">{{ number_format((int) ($product->total_stock ?? 0)) }} {{ $product->unit_of_measure }}</span></td>
                            <td class="px-3 py-4 no-print">
                                <a href="{{ route('owner.products.edit', $product) }}" class="btn btn-sm btn-ghost" aria-label="Edit">
                                    <i data-lucide="pencil" class="h-4 w-4"></i>
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $products->links() }}</div>
    </div>
</main>
@endsection