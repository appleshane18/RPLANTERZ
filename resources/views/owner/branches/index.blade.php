@extends('layouts.owner')
@section('title', 'Branches')
@section('heading', 'Branches')
@section('subheading', 'Register and maintain store locations.')
@section('content')
<main class="page-shell mx-auto max-w-[1200px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>
    <form method="POST" action="{{ route('owner.branches.store') }}" class="soft-card no-print grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-5">
        @csrf
        <div class="lg:col-span-5">
            <p class="section-kicker">New branch</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Add store location</h2>
        </div>
        <input name="branch_name" required placeholder="Branch name" class="field" />
        <input name="location" required placeholder="Location" class="field lg:col-span-2" />
        <input name="contact_number" placeholder="Contact" class="field" />
        <select name="status" class="field">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
        <button class="btn btn-sky sm:col-span-2 lg:col-span-5">
            <i data-lucide="building-2" class="h-4 w-4"></i>
            Add branch
        </button>
    </form>

    <section id="exportableDocument" class="space-y-4" data-export-name="Branches-List">
        @foreach ($branches as $branch)
            @php $isActive = strtolower((string) $branch->status) === 'active'; @endphp
            <article class="soft-card p-5">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="icon-tile {{ $isActive ? 'tile-green' : 'tile-rose' }}"><i data-lucide="map-pin" class="h-4 w-4"></i></span>
                    <div class="min-w-0 flex-1">
                        <p class="section-kicker">{{ $isActive ? 'Active branch' : 'Inactive branch' }}</p>
                        <h3 class="font-extrabold text-slate-900">{{ $branch->branch_name }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $branch->location }}</p>
                        <p class="text-sm text-slate-500">{{ $branch->contact_number ?: 'No contact' }}</p>
                    </div>
                    <span class="chip {{ $isActive ? 'chip-green' : 'chip-rose' }}">{{ $isActive ? 'Active' : 'Inactive' }}</span>
                </div>
                <form method="POST" action="{{ route('owner.branches.update', $branch) }}" class="no-print mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    @csrf
                    @method('PUT')
                    <input name="branch_name" value="{{ $branch->branch_name }}" required class="field" />
                    <input name="location" value="{{ $branch->location }}" required class="field lg:col-span-2" />
                    <input name="contact_number" value="{{ $branch->contact_number }}" class="field" />
                    <select name="status" class="field">
                        <option value="active" @selected($isActive)>Active</option>
                        <option value="inactive" @selected(! $isActive)>Inactive</option>
                    </select>
                    <button class="btn btn-primary lg:col-span-5">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Save
                    </button>
                </form>
            </article>
        @endforeach
    </section>
</main>
@endsection
