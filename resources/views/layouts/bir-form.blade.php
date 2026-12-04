<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'BIR Form') | RPLANTERZ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    @include('partials.ui-kit')
    <style>
        body { background: #e7ece7; }
        .bir-form {
            background: #fff;
            border: 2px solid #111;
            padding: 1.25rem 1.35rem;
        }
        .bir-form h1, .bir-form h2 { letter-spacing: 0.02em; }
        .bir-box { border: 1.5px solid #222; }
        .bir-label {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #334155;
        }
        .bir-value { font-size: 1rem; font-weight: 700; color: #0f172a; }
        .bir-table { width: 100%; border-collapse: collapse; }
        .bir-table th, .bir-table td {
            border: 1px solid #222;
            padding: 0.55rem 0.45rem;
            font-size: 0.92rem;
            text-align: left;
        }
        .bir-table th {
            background: #f1f5f9;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .bir-disclaimer {
            border: 1.5px dashed #b45309;
            background: #fffbeb;
            color: #92400e;
            padding: 0.85rem 1rem;
            font-size: 0.86rem;
            font-weight: 600;
        }
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .bir-form { border-color: #000; }
        }
    </style>
</head>
<body class="font-sans text-slate-900">
<div class="mx-auto max-w-5xl p-4 sm:p-6 lg:p-8">
    <div class="no-print mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('owner.bir.index', request()->only(['from','to','branch_id'])) }}" class="btn btn-ghost btn-sm">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to BIR Reports
        </a>
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export Form'])
    </div>

    <div id="exportableDocument" class="bir-form" data-export-name="@yield('export_name', 'BIR-Form')">
        <div class="mb-4 border-b-2 border-black pb-3 text-center">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.22em]">Republic of the Philippines</p>
            <p class="mt-1 text-sm font-extrabold uppercase tracking-wide">Bureau of Internal Revenue</p>
            <h1 class="mt-3 text-xl font-extrabold uppercase sm:text-2xl">@yield('form_title')</h1>
            <p class="mt-1 text-sm font-semibold text-slate-600">@yield('form_subtitle')</p>
        </div>

        <div class="mb-4 grid gap-3 sm:grid-cols-2">
            <div class="bir-box p-3">
                <p class="bir-label">Taxpayer / Business</p>
                <p class="bir-value mt-1">RBS Planterz Agri-Supply</p>
                <p class="mt-1 text-sm text-slate-600">Non-VAT registered · Kabacan / M'lang, Cotabato</p>
            </div>
            <div class="bir-box p-3">
                <p class="bir-label">Reporting Period</p>
                <p class="bir-value mt-1">{{ \Illuminate\Support\Carbon::parse($from)->format('M d, Y') }} — {{ \Illuminate\Support\Carbon::parse($to)->format('M d, Y') }}</p>
                <p class="mt-1 text-sm text-slate-600">
                    Scope: {{ $branch?->branch_name ?? 'All Branches' }}
                </p>
            </div>
        </div>

        @yield('content')

        <div class="bir-disclaimer mt-5">
            REFERENCE DOCUMENT ONLY — This is a system-generated BIR compliance reference report for the owner’s use in preparing official BIR forms.
            It is not an officially accredited BIR form and does not constitute electronic filing or submission.
        </div>

        <div class="mt-5 grid gap-6 sm:grid-cols-2">
            <div>
                <p class="bir-label">Prepared by system</p>
                <p class="mt-6 border-t border-slate-400 pt-2 text-sm font-semibold">RPLANTERZ · {{ now()->format('M d, Y h:i A') }}</p>
            </div>
            <div>
                <p class="bir-label">Owner / Bookkeeper acknowledgment</p>
                <p class="mt-6 border-t border-slate-400 pt-2 text-sm text-slate-500">Signature over printed name</p>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/document-export.js') }}"></script>
<script>lucide.createIcons();</script>
</body>
</html>
