@php
    $company = config('company');
    $bookTitle = $bookTitle ?? 'Books of Accounts';
    $periodLabel = $periodLabel ?? null;
@endphp
<header class="books-header mb-4 border-b-2 border-slate-800 pb-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-500">Republic of the Philippines</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900 sm:text-xl">{{ $company['registered_name'] }}</h2>
            <p class="mt-0.5 text-sm font-semibold text-slate-600">Trade name: {{ $company['trade_name'] }}</p>
            <p class="mt-2 text-xs leading-5 text-slate-600">
                TIN: <strong>{{ $company['tin'] }}</strong>
                · RDO: <strong>{{ $company['rdo_code'] }}</strong>
                · {{ $company['registration_type'] }}
            </p>
            <p class="text-xs leading-5 text-slate-600">
                {{ $company['address'] }}{{ $company['zip'] ? ', '.$company['zip'] : '' }}
            </p>
            <p class="text-xs text-slate-500">Line of business: {{ $company['line_of_business'] }}</p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-agri-700">{{ $bookTitle }}</p>
            @if ($periodLabel)
                <p class="mt-1 text-sm font-bold text-slate-800">{{ $periodLabel }}</p>
            @endif
            <p class="mt-1 text-[11px] text-slate-500">Generated {{ now()->format('M d, Y h:i A') }}</p>
        </div>
    </div>
</header>
