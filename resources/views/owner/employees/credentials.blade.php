@extends('layouts.owner')
@section('title', 'Credentials')
@section('heading', 'Employee Credentials')
@section('subheading', 'Share once — employee must change password on first login.')
@section('content')
<main class="page-shell mx-auto max-w-xl space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
    </div>

    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Employee-Credentials-{{ Str::slug($credentials['name'] ?? 'staff') }}">
        <div class="flex items-center gap-3 border-b border-slate-100 bg-agri-50/50 px-5 py-4">
            <span class="icon-tile tile-green"><i data-lucide="key-round" class="h-5 w-5"></i></span>
            <div>
                <p class="section-kicker">One-time share</p>
                <h3 class="font-extrabold text-slate-900">Login details</h3>
            </div>
        </div>
        <div class="space-y-3 p-5 text-sm">
            <p><span class="font-bold text-slate-600">Name:</span> {{ $credentials['name'] }}</p>
            <p><span class="font-bold text-slate-600">Email:</span> {{ $credentials['email'] }}</p>
            <p><span class="chip chip-slate">{{ $credentials['role'] }}</span></p>
            <p><span class="font-bold text-slate-600">Branch:</span> {{ $credentials['branch'] }}</p>
            <p class="rounded-xl border border-agri-200 bg-agri-50 px-4 py-3 font-mono text-agri-800"><strong>Temp password:</strong> {{ $credentials['temp_password'] }}</p>
            <p class="pt-2 text-xs text-slate-500">Employee must change this password on first login.</p>
        </div>
    </section>
    <a href="{{ route('owner.employees.index') }}" class="btn btn-ghost no-print"><i data-lucide="arrow-left" class="h-4 w-4"></i> Back to employee list</a>
</main>
@endsection
