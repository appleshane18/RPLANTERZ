<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>@yield('title', 'Document') | RPLANTERZ</title>
    @include('partials.head-assets')
    @include('partials.ui-kit')
    <style>
        :root {
            --receipt-ink: #12241a;
            --receipt-muted: #5b6b61;
            --receipt-line: #d7e0d8;
            --receipt-green: #176b31;
        }
        body {
            background:
                radial-gradient(900px 360px at 10% -10%, rgba(31, 122, 46, 0.12), transparent 55%),
                #e7ece7;
            color: var(--receipt-ink);
        }
        .doc-shell {
            width: min(100% - 2rem, 44rem);
            margin: 1.25rem auto 2rem;
        }
        .doc-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .doc-sheet {
            background: #fff;
            border: 1px solid #c9d5c9;
            border-radius: 1rem;
            box-shadow: 0 14px 36px rgba(15, 50, 28, 0.1);
            padding: 1.5rem 1.35rem 1.75rem;
        }
        .doc-brand { color: var(--receipt-green); }
        .receipt-kicker {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--receipt-green);
        }
        .receipt-meta {
            color: var(--receipt-muted);
            font-size: 0.92rem;
        }
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
        }
        .receipt-table th {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
            border-bottom: 1.5px solid #94a3b8;
            padding: 0.55rem 0.35rem;
            text-align: left;
        }
        .receipt-table td {
            padding: 0.7rem 0.35rem;
            border-bottom: 1px solid var(--receipt-line);
            vertical-align: top;
            font-size: 0.95rem;
        }
        .receipt-table .num { text-align: right; white-space: nowrap; }
        .receipt-totals {
            margin-left: auto;
            width: min(100%, 18rem);
            margin-top: 1.25rem;
        }
        .receipt-totals .row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.35rem 0;
            font-size: 0.95rem;
        }
        .receipt-totals .grand {
            border-top: 2px solid #12241a;
            margin-top: 0.45rem;
            padding-top: 0.7rem;
            font-size: 1.05rem;
            font-weight: 800;
        }
        .receipt-foot {
            margin-top: 1.5rem;
            border-top: 1px dashed var(--receipt-line);
            padding-top: 0.9rem;
            text-align: center;
            color: var(--receipt-muted);
            font-size: 0.78rem;
        }
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .doc-shell { width: 100%; margin: 0; }
            .doc-sheet {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="font-sans">
    <div class="doc-shell">
        <div class="doc-toolbar no-print">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="btn btn-ghost btn-sm">
                <i data-lucide="arrow-left" class="h-4 w-4"></i> Back
            </a>
            @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
        </div>

        <div id="exportableDocument" class="doc-sheet" data-export-name="@yield('export_name', 'RPLANTERZ-Document')">
            <div class="mb-5 border-b border-slate-200 pb-4 text-center">
                <p class="receipt-kicker">RBS Planterz Agri-Supply</p>
                <h1 class="doc-brand mt-2 text-2xl font-extrabold tracking-tight sm:text-[1.7rem]">@yield('doc_title')</h1>
                <p class="receipt-meta mt-2">@yield('doc_meta')</p>
                @hasSection('doc_badge')
                    <div class="mt-3">@yield('doc_badge')</div>
                @endif
            </div>

            @yield('content')

            <div class="receipt-foot">
                @yield('doc_footer', 'Thank you for shopping at RPLANTERZ · Generated '.now()->format('M d, Y h:i A'))
            </div>
        </div>
    </div>

    <script src="{{ asset('js/document-export.js') }}"></script>
    @include('partials.foot-assets')
    <script>
        @if (request()->boolean('print'))
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 350);
            });
        @endif
    </script>
</body>
</html>
