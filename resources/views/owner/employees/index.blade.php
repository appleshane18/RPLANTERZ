@extends('layouts.owner')
@section('title', 'Employees')
@section('heading', 'Employees')
@section('subheading', 'Cashier and checker accounts by branch.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="section-kicker">Workforce</p>
            <h2 class="mt-1 text-lg font-extrabold text-slate-900">Branch staff accounts</h2>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
            <a href="{{ route('owner.employees.create') }}" class="btn btn-primary no-print">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                Add employee
            </a>
        </div>
    </div>

    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Employees-List">
        <div class="table-scroll-hint overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50/90 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Name</th>
                        <th class="px-3 py-4">Email</th>
                        <th class="px-3 py-4">Role</th>
                        <th class="px-3 py-4">Branch</th>
                        <th class="px-3 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Toggle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($employees as $employee)
                        @php $isActive = strtolower((string) $employee->status) === 'active'; @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile {{ $employee->role === 'cashier' ? 'tile-amber' : 'tile-sky' }}">
                                        <i data-lucide="{{ $employee->role === 'cashier' ? 'shopping-cart' : 'clipboard-check' }}" class="h-4 w-4"></i>
                                    </span>
                                    <strong class="text-slate-900">{{ $employee->name }}</strong>
                                </div>
                            </td>
                            <td class="px-3 py-4 text-slate-600">{{ $employee->email }}</td>
                            <td class="px-3 py-4">
                                <span class="chip {{ $employee->role === 'cashier' ? 'chip-amber' : 'chip-sky' }}">{{ $employee->role }}</span>
                            </td>
                            <td class="px-3 py-4 text-slate-600">{{ $employee->branch?->branch_name }}</td>
                            <td class="px-3 py-4">
                                <span class="chip {{ $isActive ? 'chip-green' : 'chip-rose' }}">{{ $isActive ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('owner.employees.toggle', $employee) }}" class="flex justify-end">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="toggle-label text-slate-600" title="Toggle employee status">
                                        <span class="{{ $isActive ? 'text-agri-700' : 'text-slate-500' }}">{{ $isActive ? 'On' : 'Off' }}</span>
                                        <span class="toggle {{ $isActive ? 'is-on' : 'is-off' }}" aria-hidden="true"></span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No employees yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
