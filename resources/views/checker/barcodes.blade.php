@extends('layouts.checker')

@section('title', 'Barcode Labels')
@section('heading', 'Barcode Labels')
@section('subheading', 'Printable scannable labels from live product barcodes.')

@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="GET" class="no-print soft-card flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="search" name="q" value="{{ $search }}" placeholder="Search products"
                class="field pl-11" />
        </div>
        <button type="submit" class="btn btn-sky"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
        <button type="button" onclick="window.print()"
            class="btn btn-teal">
            <i data-lucide="printer" class="h-4 w-4"></i>
            Print Labels
        </button>
    </form>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <section id="exportableDocument" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" data-export-name="Checker-Barcodes">
        @forelse ($products as $product)
            <article class="soft-card p-5 text-center transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-center justify-center gap-2">
                    <span class="icon-tile tile-teal">
                        <i data-lucide="barcode" class="h-4 w-4"></i>
                    </span>
                    <div class="text-left">
                        <strong class="block text-sm text-slate-900">{{ $product->name }}</strong>
                        <p class="text-xs text-slate-500">{{ $product->category }} · Stock {{ $stockMap[$product->product_id] ?? 0 }}</p>
                    </div>
                </div>
                <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-white px-3 py-4">
                    <svg class="jsbarcode mx-auto max-w-full" data-barcode="{{ $product->barcode }}"></svg>
                    <p class="mt-2 font-mono text-sm font-bold tracking-[0.18em] text-slate-800">{{ $product->barcode }}</p>
                </div>
                <p class="mt-3 text-sm font-extrabold text-agri-700">₱{{ number_format((float) $product->selling_price, 2) }}</p>
                <div class="no-print mt-3 flex flex-wrap justify-center gap-2">
                    <button type="button"
                        class="btn btn-sm btn-primary download-barcode-btn"
                        data-barcode="{{ $product->barcode }}"
                        data-title="{{ $product->name }}">
                        <i data-lucide="download" class="h-4 w-4"></i>
                        Download
                    </button>
                    <a href="{{ route('checker.products.barcode', $product) }}" class="btn btn-sm btn-outline-agri">
                        View / Print
                    </a>
                </div>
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

@push('scripts')
<script src="{{ asset('vendor/JsBarcode.all.min.js') }}"></script>
<script src="{{ asset('js/barcode-download.js') }}"></script>
<script>
(function () {
    if (typeof JsBarcode === 'undefined') return;

    document.querySelectorAll('svg.jsbarcode[data-barcode]').forEach(function (svg) {
        const code = String(svg.getAttribute('data-barcode') || '').trim();
        if (!code) return;
        try {
            JsBarcode(svg, code, {
                format: 'CODE128',
                displayValue: false,
                margin: 6,
                width: 1.8,
                height: 56,
                background: '#ffffff',
                lineColor: '#111111',
            });
        } catch (error) {
            svg.replaceWith(Object.assign(document.createElement('p'), {
                className: 'font-mono text-xs font-bold',
                textContent: code,
            }));
        }
    });

    document.querySelectorAll('.download-barcode-btn').forEach(function (button) {
        button.addEventListener('click', async function () {
            const card = button.closest('article');
            const svg = card ? card.querySelector('svg.jsbarcode') : null;
            const code = button.dataset.barcode || '';
            const title = button.dataset.title || '';
            if (!svg || !window.RplanterzBarcodeDownload) return;

            button.disabled = true;
            try {
                await window.RplanterzBarcodeDownload.downloadSvgAsPng(svg, {
                    code: code,
                    title: title,
                    label: code,
                    filename: 'Barcode-' + code,
                });
            } catch (error) {
                alert((error && error.message) || 'Could not download barcode.');
            } finally {
                button.disabled = false;
            }
        });
    });
})();
</script>
@endpush
