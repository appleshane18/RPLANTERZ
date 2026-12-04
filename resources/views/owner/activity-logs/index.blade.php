@extends('layouts.owner')
@section('title', 'Activity Log')
@section('heading', 'Activity Log')
@section('subheading', 'Employee actions filtered by branch.')
@section('content')
<main class="page-shell mx-auto max-w-[1400px] space-y-5 p-4 sm:p-6 lg:p-8">
    <form class="soft-card flex flex-wrap items-end gap-3 p-4">
        <select name="branch_id" class="field min-w-[220px]">
            <option value="">All branches</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->branch_id }}" @selected(request('branch_id') == $branch->branch_id)>{{ $branch->branch_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sky"><i data-lucide="filter" class="h-4 w-4"></i> Filter</button>
    </form>
    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <div id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Owner-Activity-Log">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Audit</p>
            <h3 class="font-extrabold text-slate-900">Recent activity</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-4">When</th><th class="px-3 py-4">User</th><th class="px-3 py-4">Branch</th><th class="px-3 py-4">Module</th><th class="px-3 py-4">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 text-xs text-slate-500">{{ optional($log->timestamp)->format('M d, Y h:i A') }}</td>
                            <td class="px-3 py-4 font-semibold text-slate-800">{{ $log->user?->name }}</td>
                            <td class="px-3 py-4">{{ $log->user?->branch?->branch_name ?? '—' }}</td>
                            <td class="px-3 py-4"><span class="chip chip-sky">{{ $log->module }}</span></td>
                            <td class="px-3 py-4 text-slate-700">{{ $log->action }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No activity logs.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $logs->links() }}</div>
    </div>
</main>
@endsection