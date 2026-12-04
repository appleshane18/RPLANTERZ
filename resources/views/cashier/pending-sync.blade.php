@extends('layouts.cashier')

@section('title', 'Pending Sync')
@section('heading', 'Pending Sync')
@section('subheading', 'View and sync offline sales temporarily stored on this device.')

@section('content')
<main class="page-shell mx-auto max-w-[1000px] space-y-5 p-4 sm:p-6 lg:p-8">
    <section id="offlineConnectionBanner" class="soft-card hidden border border-amber-200 bg-amber-50 p-4 text-amber-950">
        <div class="flex items-start gap-3">
            <span class="icon-tile tile-amber"><i data-lucide="wifi-off" class="h-5 w-5"></i></span>
            <div>
                <p class="text-sm font-extrabold">You are offline</p>
                <p class="mt-1 text-sm">Queued sales stay visible here from local storage. Sync becomes available when connection returns.</p>
            </div>
        </div>
    </section>

    <section class="soft-card p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="icon-tile tile-amber"><i data-lucide="cloud-off" class="h-5 w-5"></i></span>
                <div>
                    <p class="section-kicker">IndexedDB Queue</p>
                    <h2 class="mt-1 text-lg font-extrabold text-slate-900">Temporarily stored sales</h2>
                    <p id="pendingSummary" class="mt-2 text-sm text-slate-500">Checking device storage...</p>
                </div>
            </div>
            <button id="syncNowButton" type="button" class="btn btn-primary disabled:opacity-50">
                <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                Sync Now
            </button>
        </div>
        <div id="pendingTotals" class="mt-4"></div>
    </section>

    <div class="no-print flex justify-end">
        @include('partials.export-menu', ['target' => '#exportableDocument', 'label' => 'Export'])
    </div>
    <section id="exportableDocument" class="soft-card overflow-hidden" data-export-name="Cashier-Pending-Sync">
        <div class="border-b border-slate-100 px-5 py-4">
            <p class="section-kicker">Local device</p>
            <h3 class="font-extrabold text-slate-900">Offline sale details</h3>
            <p class="mt-1 text-xs text-slate-500">These records are not on the server yet. Expand each sale to inspect items.</p>
        </div>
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
    const totals = document.getElementById('pendingTotals');
    const syncButton = document.getElementById('syncNowButton');
    const offlineBanner = document.getElementById('offlineConnectionBanner');
    const peso = window.RplanterzOfflineUi?.peso || new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', minimumFractionDigits: 2 });

    function setConnectionUi() {
        const online = navigator.onLine;
        offlineBanner.classList.toggle('hidden', online);
        syncButton.disabled = !online || syncButton.dataset.empty === '1';
    }

    async function renderPending() {
        const pending = typeof getPendingSales === 'function' ? await getPendingSales() : [];
        const count = pending.length;
        const amount = pending.reduce(function (sum, sale) {
            return sum + (Number(sale.total_amount) || 0);
        }, 0);

        summary.textContent = count
            ? count + ' sale(s) waiting to sync · ' + peso.format(amount)
            : 'No pending offline sales on this device.';

        syncButton.dataset.empty = count ? '0' : '1';
        setConnectionUi();

        if (!count) {
            totals.innerHTML = '';
            list.innerHTML = '<div class="px-5 py-14 text-center text-slate-500">Queue is empty. Offline POS sales will appear here.</div>';
            if (window.refreshCashierPendingCount) window.refreshCashierPendingCount();
            return;
        }

        totals.innerHTML = `
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-slate-500">Queued sales</p>
                    <strong class="mt-1 block text-xl text-slate-900">${count}</strong>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-slate-500">Line items</p>
                    <strong class="mt-1 block text-xl text-slate-900">${pending.reduce((s, sale) => s + (Number(sale.item_count) || 0), 0)}</strong>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-amber-700">Not yet on server</p>
                    <strong class="mt-1 block text-xl text-amber-950">${peso.format(amount)}</strong>
                </div>
            </div>
        `;

        if (window.RplanterzOfflineUi) {
            await window.RplanterzOfflineUi.renderPendingList(list, { showActions: true });
        } else {
            list.innerHTML = pending.map(function (sale) {
                return '<div class="px-5 py-4"><strong>' + sale.client_uuid + '</strong></div>';
            }).join('');
        }

        if (window.refreshCashierPendingCount) window.refreshCashierPendingCount();
        lucide.createIcons();
    }

    function dialogAlert(options) {
        if (window.CashierDialog) return window.CashierDialog.alert(options);
        return Promise.resolve(true);
    }

    function dialogConfirm(options) {
        if (window.CashierDialog) return window.CashierDialog.confirm(options);
        return Promise.resolve(true);
    }

    syncButton.addEventListener('click', async function () {
        if (!navigator.onLine) {
            await dialogAlert({
                title: 'You are offline',
                message: 'Connect to the internet to sync queued sales.',
                tone: 'amber',
            });
            return;
        }

        const pending = typeof getPendingSalesForSync === 'function'
            ? await getPendingSalesForSync()
            : await getPendingSales();

        if (!pending.length) {
            await dialogAlert({
                title: 'Nothing to sync',
                message: 'There are no offline sales queued on this device.',
                tone: 'sky',
            });
            return;
        }

        const approved = await dialogConfirm({
            title: 'Sync offline sales?',
            message: 'Upload ' + pending.length + ' queued sale(s) to the server now?',
            confirmText: 'Sync Now',
            cancelText: 'Cancel',
            tone: 'agri',
        });
        if (!approved) return;

        syncButton.disabled = true;
        syncButton.innerHTML = '<i data-lucide="refresh-cw" class="h-4 w-4 animate-spin"></i> Syncing...';
        if (window.lucide) window.lucide.createIcons();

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
                await dialogAlert({
                    title: 'Some sales failed',
                    message: (data.failed || []).map(function (item) {
                        return item.client_uuid + ': ' + item.error;
                    }).join('\n'),
                    tone: 'rose',
                });
            } else if (syncedUuids.length) {
                await dialogAlert({
                    title: 'Sync complete',
                    message: syncedUuids.length + ' sale(s) synced successfully.',
                    tone: 'success',
                });
            }
        } catch (error) {
            await dialogAlert({
                title: 'Sync failed',
                message: 'Sync failed. Try again.',
                tone: 'rose',
            });
        } finally {
            syncButton.innerHTML = '<i data-lucide="refresh-cw" class="h-4 w-4"></i> Sync Now';
            if (window.lucide) window.lucide.createIcons();
            await renderPending();
        }
    });

    window.addEventListener('online', function () {
        setConnectionUi();
        renderPending();
    });
    window.addEventListener('offline', function () {
        setConnectionUi();
        renderPending();
    });

    setConnectionUi();
    renderPending();
})();
</script>
@endpush
