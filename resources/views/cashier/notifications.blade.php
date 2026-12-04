@extends('layouts.cashier')

@section('title', 'Notifications')
@section('heading', 'Notifications')
@section('subheading', 'Low-stock alerts and cashier system messages.')

@section('content')
<main class="page-shell mx-auto max-w-[900px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="no-print flex flex-wrap justify-end gap-2">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Print / Export'])
        <form method="POST" action="{{ route('cashier.notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-ghost">
                <i data-lucide="check-check" class="h-4 w-4"></i>
                Mark all as read
            </button>
        </form>
    </div>

    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Cashier-Notifications">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Inbox</p>
            <h2 class="text-lg font-extrabold text-slate-900">Alerts</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($notifications as $notification)
                <article class="flex items-start justify-between gap-4 px-5 py-4 transition {{ $notification->is_read ? 'hover:bg-slate-50/80' : 'bg-agri-50/40' }}">
                    <div class="flex items-start gap-3">
                        <span @class(['icon-tile', 'tile-green' => ! $notification->is_read, 'bg-slate-100 text-slate-500' => $notification->is_read])>
                            <i data-lucide="bell" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <span class="chip chip-sky">{{ $notification->type }}</span>
                            <p class="mt-2 text-sm text-slate-800">{{ $notification->message }}</p>
                            <small class="mt-2 block text-xs text-slate-400">
                                {{ optional($notification->date_sent)->format('M d, Y h:i A') }}
                            </small>
                        </div>
                    </div>
                    @unless ($notification->is_read)
                        <form method="POST" action="{{ route('cashier.notifications.read', $notification) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-agri">Mark read</button>
                        </form>
                    @endunless
                </article>
            @empty
                <div class="px-5 py-14 text-center text-slate-500">No notifications yet.</div>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $notifications->links() }}</div>
    </section>
</main>
@endsection