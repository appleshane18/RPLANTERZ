@extends('layouts.owner')
@section('title', 'Fixed Assets')
@section('heading', 'Fixed Assets')
@section('subheading', 'Register assets, run depreciation, and dispose items.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="section-kicker">Asset register</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Company fixed assets</h2>
        </div>
        <form method="POST" action="{{ route('owner.fixed-assets.depreciate') }}">@csrf
            <button class="btn btn-violet">
                <i data-lucide="trending-down" class="h-4 w-4"></i>
                Run monthly depreciation
            </button>
        </form>
    </div>

    <form method="POST" action="{{ route('owner.fixed-assets.store') }}" class="soft-card grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-4">
        @csrf
        <div class="sm:col-span-2 lg:col-span-4">
            <p class="section-kicker">New asset</p>
            <h3 class="mt-1 font-extrabold text-slate-900">Add acquisition</h3>
        </div>
        <select name="branch_id" required class="field">
            @foreach ($branches as $branch)<option value="{{ $branch->branch_id }}">{{ $branch->branch_name }}</option>@endforeach
        </select>
        <input name="asset_name" required placeholder="Asset name" class="field" />
        <select name="category" required class="field">
            @foreach (['land','building','vehicle','equipment'] as $cat)<option value="{{ $cat }}">{{ ucfirst($cat) }}</option>@endforeach
        </select>
        <input type="number" step="0.01" name="acquisition_cost" required placeholder="Cost" class="field" />
        <input type="date" name="acquisition_date" value="{{ now()->toDateString() }}" required class="field" />
        <input type="number" name="useful_life_years" placeholder="Useful life (years)" class="field" />
        <input type="number" step="0.01" name="salvage_value" placeholder="Salvage value" class="field" />
        <button class="btn btn-teal">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Add asset
        </button>
    </form>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Fixed-Assets">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Asset</th>
                        <th class="px-3 py-4">Cost</th>
                        <th class="px-3 py-4">NBV</th>
                        <th class="px-3 py-4">Monthly dep</th>
                        <th class="px-3 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assets as $asset)
                        @php
                            $tile = match ($asset->category) {
                                'land' => 'tile-green',
                                'building' => 'tile-sky',
                                'vehicle' => 'tile-amber',
                                default => 'tile-violet',
                            };
                            $chip = match ($asset->category) {
                                'land' => 'chip-green',
                                'building' => 'chip-sky',
                                'vehicle' => 'chip-amber',
                                default => 'chip-violet',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile {{ $tile }}"><i data-lucide="briefcase" class="h-4 w-4"></i></span>
                                    <div>
                                        <strong class="text-slate-900">{{ $asset->asset_name }}</strong>
                                        <p class="text-xs text-slate-500">{{ $asset->branch?->branch_name }} · <span class="chip {{ $chip }}">{{ ucfirst($asset->category) }}</span></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4">₱{{ number_format($asset->acquisition_cost, 2) }}</td>
                            <td class="px-3 py-4 font-bold text-agri-700">₱{{ number_format($asset->net_book_value, 2) }}</td>
                            <td class="px-3 py-4">₱{{ number_format($asset->monthly_depreciation, 2) }}</td>
                            <td class="px-3 py-4">
                                <span class="chip {{ $asset->status === 'active' ? 'chip-green' : 'chip-rose' }}">{{ ucfirst($asset->status) }}</span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($asset->status === 'active')
                                    <form method="POST" action="{{ route('owner.fixed-assets.dispose', $asset) }}" class="inline">@csrf
                                        <button class="btn btn-sm btn-rose"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i> Dispose</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No fixed assets yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection
