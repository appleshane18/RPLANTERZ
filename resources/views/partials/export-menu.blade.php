@php
    $target = $target ?? '#exportableDocument';
    $label = $label ?? 'Print / Export';
    $showPrintButton = $showPrintButton ?? true;
@endphp
<div class="no-print flex flex-wrap items-center gap-2">
    <div class="export-menu" data-export-target="{{ $target }}">
        <button type="button" class="btn btn-sky btn-sm" data-export-toggle>
            <i data-lucide="share-2" class="h-4 w-4"></i>
            {{ $label }}
            <i data-lucide="chevron-down" class="h-4 w-4"></i>
        </button>
        <div class="export-menu__list">
            <button type="button" data-export-action="print"><i data-lucide="printer" class="h-4 w-4 text-slate-700"></i> Print</button>
            <button type="button" data-export-action="pdf"><i data-lucide="file-text" class="h-4 w-4 text-rose-600"></i> PDF</button>
            <button type="button" data-export-action="excel"><i data-lucide="sheet" class="h-4 w-4 text-emerald-600"></i> Excel</button>
            <button type="button" data-export-action="doc"><i data-lucide="file-type" class="h-4 w-4 text-sky-700"></i> Word</button>
        </div>
    </div>
    @if ($showPrintButton)
        <button type="button" class="btn btn-primary btn-sm" data-export-action="print" data-export-target-direct="{{ $target }}">
            <i data-lucide="printer" class="h-4 w-4"></i>
            Print
        </button>
    @endif
</div>
