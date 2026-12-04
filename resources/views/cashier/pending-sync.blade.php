@extends('layouts.cashier')

@section('title', 'Pending Sync')
@section('heading', 'Pending Sync')
@section('subheading', 'Offline sales waiting to be uploaded to the server.')

@section('content')
<main class="mx-auto max-w-[1000px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-agri-500">IndexedDB Queue</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">Local pending sales</h2>
                <p id="pendingSummary" class="mt-2 text-sm text-slate-500">Checking device storage...</p>
            </div>
            <button id="syncNowButton" type="button"
                class="h-12 rounded-lg bg-agri-500 px-5 text-sm font-bold text-white hover:bg-agri-600 disabled:opacity-50">
                Sync Now
            </button>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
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
                <article class="px-5 py-4">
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
