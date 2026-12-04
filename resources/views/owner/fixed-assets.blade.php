@extends('layouts.owner')
@section('title', 'Fixed Assets')
@section('heading', 'Fixed Assets')
@section('subheading', 'Register assets, run depreciation, and dispose items.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-wrap gap-3">
        <form method="POST" action="{{ route('owner.fixed-assets.depreciate') }}">@csrf<button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Run monthly depreciation</button></form>
    </div>
    <form method="POST" action="{{ route('owner.fixed-assets.store') }}" class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">@csrf
        <select name="branch_id" required class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            @foreach ($branches as $branch)<option value="{{ $branch->branch_id }}">{{ $branch->branch_name }}</option>@endforeach
        </select>
        <input name="asset_name" required placeholder="Asset name" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <select name="category" required class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
            @foreach (['land','building','vehicle','equipment'] as $cat)<option value="{{ $cat }}">{{ ucfirst($cat) }}</option>@endforeach
        </select>
        <input type="number" step="0.01" name="acquisition_cost" required placeholder="Cost" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="date" name="acquisition_date" value="{{ now()->toDateString() }}" required class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="number" name="useful_life_years" placeholder="Useful life (years)" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input type="number" step="0.01" name="salvage_value" placeholder="Salvage value" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <button class="h-11 rounded-lg bg-slate-900 text-sm font-bold text-white">Add asset</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Asset</th><th class="px-3 py-3">Cost</th><th class="px-3 py-3">NBV</th><th class="px-3 py-3">Monthly dep</th><th class="px-3 py-3">Status</th><th class="px-3 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($assets as $asset)
                    <tr>
                        <td class="px-4 py-3"><strong>{{ $asset->asset_name }}</strong><br><span class="text-xs text-slate-500">{{ $asset->branch?->branch_name }} · {{ ucfirst($asset->category) }}</span></td>
                        <td class="px-3 py-3">₱{{ number_format($asset->acquisition_cost, 2) }}</td>
                        <td class="px-3 py-3">₱{{ number_format($asset->net_book_value, 2) }}</td>
                        <td class="px-3 py-3">₱{{ number_format($asset->monthly_depreciation, 2) }}</td>
                        <td class="px-3 py-3 capitalize">{{ $asset->status }}</td>
                        <td class="px-3 py-3">
                            @if ($asset->status === 'active')
                                <form method="POST" action="{{ route('owner.fixed-assets.dispose', $asset) }}">@csrf<button class="text-xs font-bold text-red-600">Dispose</button></form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</main>
@endsection