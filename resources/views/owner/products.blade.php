@extends('layouts.owner')
@section('title', 'Products')
@section('heading', 'Products')
@section('subheading', 'Catalog with total stock across branches.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex gap-3 p-4">
        <input type="search" name="search" value="{{ $search }}" placeholder="Name, category, barcode" class="h-11 flex-1 rounded-lg border border-slate-300 px-3 text-sm" />
        <button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Search</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Product</th><th class="px-3 py-3">Category</th><th class="px-3 py-3">Cost</th><th class="px-3 py-3">Price</th><th class="px-3 py-3">Total stock</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $product->name }}</td>
                        <td class="px-3 py-3">{{ $product->category }}</td>
                        <td class="px-3 py-3">₱{{ number_format($product->cost_price, 2) }}</td>
                        <td class="px-3 py-3">₱{{ number_format($product->selling_price, 2) }}</td>
                        <td class="px-3 py-3 font-bold">{{ number_format((int) ($product->total_stock ?? 0)) }} {{ $product->unit_of_measure }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No products.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $products->links() }}</div>
    </section>
</main>
@endsection