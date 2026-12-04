@extends('layouts.owner')
@section('title', 'Activity Log')
@section('heading', 'Activity Log')
@section('subheading', 'Employee actions filtered by branch.')
@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex gap-3 p-4">
        <select name="branch_id" class="h-11 min-w-[220px] rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">All branches</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->branch_id }}" @selected(request('branch_id') == $branch->branch_id)>{{ $branch->branch_name }}</option>
            @endforeach
        </select>
        <button class="h-11 rounded-lg bg-agri-500 px-4 text-sm font-bold text-white">Filter</button>
    </form>
    <section class="soft-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                <tr><th class="px-4 py-3">When</th><th class="px-3 py-3">User</th><th class="px-3 py-3">Branch</th><th class="px-3 py-3">Module</th><th class="px-3 py-3">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ optional($log->timestamp)->format('M d, Y h:i A') }}</td>
                        <td class="px-3 py-3">{{ $log->user?->name }}</td>
                        <td class="px-3 py-3">{{ $log->user?->branch?->branch_name ?? '—' }}</td>
                        <td class="px-3 py-3">{{ $log->module }}</td>
                        <td class="px-3 py-3">{{ $log->action }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No activity logs.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $logs->links() }}</div>
    </section>
</main>
@endsection