@extends('layouts.owner')
@section('title', 'Add Employee')
@section('heading', 'Add Employee')
@section('subheading', 'System generates a temporary password after creation.')
@section('content')
<main class="page-shell mx-auto max-w-xl space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print Form'])
    </div>
    <form method="POST" action="{{ route('owner.employees.store') }}" class="soft-card space-y-4 p-6" id="exportableDocument" data-export-name="Add-Employee-Form">
        @csrf
        <div>
            <p class="section-kicker">New account</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Create staff login</h2>
        </div>
        <label class="block text-sm font-bold text-slate-700">Full name
            <input name="name" required class="field mt-2" />
        </label>
        <label class="block text-sm font-bold text-slate-700">Email
            <input type="email" name="email" required class="field mt-2" />
        </label>
        <label class="block text-sm font-bold text-slate-700">Role
            <select name="role" required class="field mt-2">
                <option value="cashier">Cashier</option>
                <option value="checker">Checker</option>
            </select>
        </label>
        <label class="block text-sm font-bold text-slate-700">Branch
            <select name="branch_id" required class="field mt-2">
                @foreach ($branches as $branch)
                    <option value="{{ $branch->branch_id }}">{{ $branch->branch_name }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('owner.employees.index') }}" class="btn btn-ghost flex-1">Cancel</a>
            <button class="btn btn-primary flex-1">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                Create account
            </button>
        </div>
    </form>
</main>
@endsection
