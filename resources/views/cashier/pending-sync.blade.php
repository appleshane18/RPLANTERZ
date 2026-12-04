@extends('layouts.cashier')

@section('title', 'Pending Sync')
@section('heading', 'Pending Sync')
@section('subheading', 'Offline sales waiting to be uploaded to the server.')

@section('content')
<main class="page-shell mx-auto max-w-[1000px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="icon-tile tile-amber"><i data-lucide="cloud-off" class="h-5 w-5"></i></span>
                <div>
                    <p class="section-kicker">IndexedDB Queue</p>
                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">Local pending sales</h2>
                    <p id="pendingSummary" class="mt-2 text-sm text-slate-500">Checking device storage...</p>
                </div>
            </div>
            <button id="syncNowButton" type="button" class="btn btn-primary disabled:opacity-50">
                <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                Sync Now
            </button>
        </div>
    </section>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Cashier-Pending-Sync">
        <div id="pendingList" class="divide-y divide-slate-100"></div>
    </section>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const syncUrl = @json($syncUrl);
    const summary = document.getElementById('pendingSummary');
    const list = document.getElementById('pendingList');
    const syncButton = document.getElementById('syncNowButton');

    const pesoFormatter = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
    });

    async function renderPending() {
        const pending = typeof getPendingSales === 'function' ? await getPendingSales() : [];
        summary.textContent = pending.length
            ? pending.length + ' sale(s) waiting to sync'
            : 'No pending offline sales.';

        if (!pending.length) {
            list.innerHTML = '<div class="px-5 py-14 text-center text-slate-500">Queue is empty.</div>';
            syncButton.disabled = true;
            return;
        }

        syncButton.disabled = !navigator.onLine;
        list.innerHTML = pending.map(function (sale) {
            const total = sale.total_amount
                || (sale.items || []).reduce(function (sum, item) {
                    return sum + (Number(item.quantity) || 0);
                }, 0);

            return `
                <article class="px-5 py-4 transition hover:bg-slate-50/80">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <strong class="block text-sm text-slate-800">${sale.client_uuid}</strong>
                            <p class="mt-1 text-xs text-slate-500">Queued: ${sale.queued_at || '—'}</p>
                            <p class="mt-2 text-xs text-slate-600">
                                ${sale.payment_method || 'cash'}
                                ${sale.customer_name ? ' · ' + sale.customer_name : ''}
                            </p>
                        </div>
                        <strong class="text-sm text-agri-700">${typeof total === 'number' ? pesoFormatter.format(total) : total}</strong>
                    </div>
                </article>
            `;
        }).join('');

        if (window.refreshCashierPendingCount) window.refreshCashierPendingCount();
    }

    syncButton.addEventListener('click', async function () {
        if (!navigator.onLine) {
            window.alert('You are offline. Connect to the internet to sync.');
            return;
        }

        const pending = await getPendingSales();
        if (!pending.length) return;

        syncButton.disabled = true;
        syncButton.textContent = 'Syncing...';

        try {
            const response = await fetch(syncUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ sales: pending }),
            });

            const data = await response.json();
            const syncedUuids = (data.synced || []).map(function (item) {
                return item.client_uuid;
            });

            if (syncedUuids.length) {
                await removeSyncedSales(syncedUuids);
            }

            if ((data.failed || []).length) {
                window.alert((data.failed || []).map(function (item) {
                    return item.client_uuid + ': ' + item.error;
                }).join('\n'));
            }
        } catch (error) {
            window.alert('Sync failed. Try again.');
        } finally {
            syncButton.textContent = 'Sync Now';
            await renderPending();
        }
    });

    window.addEventListener('online', renderPending);
    window.addEventListener('offline', renderPending);
    renderPending();
})();
</script>
@endpush