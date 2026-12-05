@extends('layouts.checker')

@section('title', 'Product Barcode')
@section('heading', 'Product Barcode')
@section('subheading', 'Saved product barcode — download or print this label so cashiers can scan it.')

@section('content')
<main class="page-shell mx-auto max-w-[720px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Saved successfully</p>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">{{ $product->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $product->category }} · ₱{{ number_format((float) $product->selling_price, 2) }}</p>
        </div>

        <div id="exportableDocument" class="space-y-5 p-6 text-center" data-export-name="Barcode-{{ $product->barcode }}">
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white px-4 py-8">
                <svg id="productBarcodeSvg" class="mx-auto max-w-full"></svg>
                <p class="mt-4 font-mono text-lg font-extrabold tracking-[0.18em] text-slate-900">{{ $product->barcode }}</p>
                <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Scannable CODE128 label</p>
            </div>

            <div class="grid gap-3 text-left sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-slate-500">Product ID</p>
                    <p class="mt-1 font-bold text-slate-800">PRD-{{ str_pad($product->product_id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-slate-500">Branch stock</p>
                    <p class="mt-1 font-bold text-slate-800">{{ (int) ($stock ?? 0) }} {{ $product->unit_of_measure }}</p>
                </div>
            </div>
        </div>

        <div class="no-print flex flex-wrap gap-3 border-t border-slate-100 px-5 py-4">
            <button type="button" id="downloadBarcodeButton" class="btn btn-primary">
                <i data-lucide="download" class="h-4 w-4"></i>
                Download PNG
            </button>
            <button type="button" onclick="window.print()" class="btn btn-outline-agri">
                <i data-lucide="printer" class="h-4 w-4"></i>
                Print barcode
            </button>
            <a href="{{ route('checker.barcodes.index', ['q' => $product->barcode]) }}" class="btn btn-ghost">
                <i data-lucide="barcode" class="h-4 w-4"></i>
                All labels
            </a>
            <a href="{{ route('checker.products.edit', $product) }}" class="btn btn-ghost">Edit product</a>
            <a href="{{ route('checker.products.index') }}" class="btn btn-ghost">Back to products</a>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('vendor/JsBarcode.all.min.js') }}"></script>
<script src="{{ asset('js/barcode-download.js') }}"></script>
<script>
(function () {
    const code = @json($product->barcode);
    const productName = @json($product->name);
    const svg = document.getElementById('productBarcodeSvg');
    const downloadBtn = document.getElementById('downloadBarcodeButton');
    if (!svg || typeof JsBarcode === 'undefined' || !code) return;

    try {
        JsBarcode(svg, String(code), {
            format: 'CODE128',
            displayValue: false,
            margin: 8,
            width: 2.2,
            height: 84,
            background: '#ffffff',
            lineColor: '#111111',
        });
    } catch (error) {
        svg.outerHTML = '<p class="font-mono text-sm font-bold">' + String(code) + '</p>';
        return;
    }

    downloadBtn?.addEventListener('click', async function () {
        downloadBtn.disabled = true;
        try {
            await window.RplanterzBarcodeDownload.downloadSvgAsPng(svg, {
                code: code,
                title: productName,
                label: code,
                filename: 'Barcode-' + code,
            });
        } catch (error) {
            if (window.CashierDialog) {
                window.CashierDialog.alert({
                    title: 'Download failed',
                    message: (error && error.message) || 'Could not download barcode.',
                    tone: 'rose',
                });
            } else {
                alert((error && error.message) || 'Could not download barcode.');
            }
        } finally {
            downloadBtn.disabled = false;
        }
    });
})();
</script>
@endpush
