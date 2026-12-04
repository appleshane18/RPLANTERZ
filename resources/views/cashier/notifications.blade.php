@extends('layouts.cashier')

@section('title', 'Notifications')
@section('heading', 'Notifications')
@section('subheading', 'Low-stock alerts and cashier system messages.')

@section('content')
<main class="mx-auto max-w-[900px] space-y-5 p-4 sm:p-6 lg:p-8">
    <div class="flex justify-end">
        <form method="POST" action="{{ route('cashier.notifications.read-all') }}">
            @csrf
            <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100">
                Mark all as read
            </button>
        </form>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="divide-y divide-slate-100">
            @forelse ($notifications as $notification)
                <article class="flex items-start justify-between gap-4 px-5 py-4 {{ $notification->is_read ? 'bg-white' : 'bg-agri-50/40' }}">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-agri-600">{{ $notification->type }}</p>
                        <p class="mt-2 text-sm text-slate-800">{{ $notification->message }}</p>
                        <small class="mt-2 block text-xs text-slate-400">
                            {{ optional($notification->date_sent)->format('M d, Y h:i A') }}
                        </small>
                    </div>
                    @unless ($notification->is_read)
                        <form method="POST" action="{{ route('cashier.notifications.read', $notification) }}">
                            @csrf
                            <button type="submit" class="rounded-lg bg-white px-3 py-2 text-xs font-bold text-agri-700 shadow-sm">
                                Mark read
                            </button>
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
