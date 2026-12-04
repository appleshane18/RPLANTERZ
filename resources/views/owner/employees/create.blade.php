@extends('layouts.owner')
@section('title', 'Add Employee')
@section('heading', 'Add Employee')
@section('subheading', 'System generates a temporary password after creation.')
@section('content')
<main class="mx-auto max-w-xl space-y-5 p-4 sm:p-6 lg:p-8">
    <form method="POST" action="{{ route('owner.employees.store') }}" class="soft-card space-y-4 p-5">@csrf
        <label class="block text-sm font-bold text-slate-700">Full name<input name="name" required class="mt-2 h-11 w-full rounded-lg border border-slate-300 px-3 text-sm" /></label>
        <label class="block text-sm font-bold text-slate-700">Email<input type="email" name="email" required class="mt-2 h-11 w-full rounded-lg border border-slate-300 px-3 text-sm" /></label>
        <label class="block text-sm font-bold text-slate-700">Role
            <select name="role" required class="mt-2 h-11 w-full rounded-lg border border-slate-300 px-3 text-sm">
                <option value="cashier">Cashier</option>
                <option value="checker">Checker</option>
            </select>
        </label>
        <label class="block text-sm font-bold text-slate-700">Branch
            <select name="branch_id" required class="mt-2 h-11 w-full rounded-lg border border-slate-300 px-3 text-sm">
                @foreach ($branches as $branch)
                    <option value="{{ $branch->branch_id }}">{{ $branch->branch_name }}</option>
                @endforeach
            </select>
        </label>
        <button class="h-11 w-full rounded-lg bg-agri-500 text-sm font-bold text-white">Create account</button>
    </form>
</main>
@endsection