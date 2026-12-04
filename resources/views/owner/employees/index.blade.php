@extends('layouts.owner')
@section('title', 'Employees')
@section('heading', 'Employees')
@section('subheading', 'Cashier and checker accounts by branch.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex justify-end">
        <a href="{{ route('owner.employees.create') }}" class="inline-flex h-11 items-center rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Add employee</a>
    </div>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">Name</th><th class="px-3 py-3">Email</th><th class="px-3 py-3">Role</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Status</th><th class="px-3 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($employees as $employee)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $employee->name }}</td>
                        <td class="px-3 py-3">{{ $employee->email }}</td>
                        <td class="px-3 py-3 capitalize">{{ $employee->role }}</td>
                        <td class="px-3 py-3">{{ $employee->branch?->branch_name }}</td>
                        <td class="px-3 py-3 capitalize">{{ $employee->status }}</td>
                        <td class="px-3 py-3">
                            <form method="POST" action="{{ route('owner.employees.toggle', $employee) }}">@csrf @method('PATCH')
                                <button class="text-xs font-bold text-agri-700">Toggle status</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</main>
@endsection