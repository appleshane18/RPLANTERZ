@extends('layouts.checker')

@section('title', 'Barcode Labels')
@section('heading', 'Barcode Labels')
@section('subheading', 'Printable labels from live product barcodes.')

@section('content')
<main class="space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" class="no-print soft-card flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="search" name="q" value="{{ $search }}" placeholder="Search products"
                class="h-11 w-full rounded-lg border border-slate-300 bg-white pl-11 pr-4 text-sm outline-none focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
        </div>
        <button class="h-11 rounded-lg bg-agri-100 px-5 text-sm font-bold text-agri-800 hover:bg-agri-200">Filter</button>
        <button type="button" onclick="window.print()"
            class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-agri-500 px-5 text-sm font-bold text-white hover:bg-agri-600">
            <i data-lucide="printer" class="h-4 w-4"></i>
            Print Labels
        </button>
    </form>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($products as $product)
            <article class="soft-card p-5 text-center transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-center justify-center gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-agri-50 text-agri-700">
                        <i data-lucide="barcode" class="h-4 w-4"></i>
                    </span>
                    <div class="text-left">
                        <strong class="block text-sm text-slate-900">{{ $product->name }}</strong>
                        <p class="text-xs text-slate-500">{{ $product->category }} · Stock {{ $stockMap[$product->product_id] ?? 0 }}</p>
                    </div>
                </div>
                <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-3 py-4">
                    <svg class="mx-auto h-14 w-full" viewBox="0 0 200 60" role="img" aria-label="Barcode {{ $product->barcode }}">
                        @php
                            $bars = '';
                            $x = 10;
                            $code = (string) $product->barcode;
                            for ($i = 0; $i < strlen($code); $i++) {
                                $digit = (int) $code[$i];
                                $width = 1 + ($digit % 3);
                                $bars .= '<rect x="'.$x.'" y="8" width="'.$width.'" height="34" fill="#111" />';
                                $x += $width + 1;
                            }
                        @endphp
                        {!! $bars !!}
                    </svg>
                    <p class="mt-2 font-mono text-sm font-bold tracking-[0.18em] text-slate-800">{{ $product->barcode }}</p>
                </div>
                <p class="mt-3 text-sm font-extrabold text-agri-700">₱{{ number_format((float) $product->selling_price, 2) }}</p>
            </article>
        @empty
            <div class="soft-card sm:col-span-2 xl:col-span-3 border-dashed px-5 py-14 text-center text-slate-500">
                No products found.
            </div>
        @endforelse
    </section>

    <div class="no-print">{{ $products->links() }}</div>
</main>
@endsection
