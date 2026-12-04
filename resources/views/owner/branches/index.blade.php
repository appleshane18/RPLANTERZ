@extends('layouts.owner')
@section('title', 'Branches')
@section('heading', 'Branches')
@section('subheading', 'Register and maintain store locations.')
@section('content')
<main class="mx-auto max-w-[1200px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="POST" action="{{ route('owner.branches.store') }}" class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">@csrf
        <input name="branch_name" required placeholder="Branch name" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <input name="location" required placeholder="Location" class="h-11 rounded-lg border border-slate-300 px-3 text-sm lg:col-span-2" />
        <input name="contact_number" placeholder="Contact" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
        <select name="status" class="h-11 rounded-lg border border-slate-300 px-3 text-sm"><option value="active">Active</option><option value="inactive">Inactive</option></select>
        <button class="h-11 rounded-lg bg-agri-500 text-sm font-bold text-white sm:col-span-2 lg:col-span-5">Add branch</button>
    </form>
    <section class="space-y-4">
        @foreach ($branches as $branch)
            <form method="POST" action="{{ route('owner.branches.update', $branch) }}" class="soft-card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6">@csrf @method('PUT')
                <input name="branch_name" value="{{ $branch->branch_name }}" required class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
                <input name="location" value="{{ $branch->location }}" required class="h-11 rounded-lg border border-slate-300 px-3 text-sm lg:col-span-2" />
                <input name="contact_number" value="{{ $branch->contact_number }}" class="h-11 rounded-lg border border-slate-300 px-3 text-sm" />
                <select name="status" class="h-11 rounded-lg border border-slate-300 px-3 text-sm">
                    <option value="active" @selected(strtolower($branch->status) === 'active')>Active</option>
                    <option value="inactive" @selected(strtolower($branch->status) === 'inactive')>Inactive</option>
                </select>
                <button class="h-11 rounded-lg border border-agri-500 text-sm font-bold text-agri-700">Save</button>
            </form>
        @endforeach
    </section>
</main>
@endsection