(function () {
    const peso = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
    });

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    }

    function formatWhen(iso) {
        if (!iso) return '—';
        const date = new Date(iso);
        if (Number.isNaN(date.getTime())) return String(iso);
        return date.toLocaleString();
    }

    function saleCardHtml(sale, options = {}) {
        const expandable = options.expandable !== false;
        const showActions = options.showActions !== false;
        const items = sale.items || [];
        const total = Number(sale.total_amount) || 0;

        return `
            <article class="offline-sale-card border-b border-slate-100 px-5 py-4" data-client-uuid="${escapeHtml(sale.client_uuid)}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-sm text-slate-900">${escapeHtml(sale.display_receipt || sale.client_uuid)}</strong>
                            <span class="chip chip-amber">pending_sync</span>
                            <span class="chip chip-slate capitalize">${escapeHtml(sale.payment_method || 'cash')}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Queued ${escapeHtml(formatWhen(sale.queued_at))}</p>
                        <p class="mt-1 text-xs text-slate-600">
                            ${Number(sale.item_count) || 0} item(s)
                            ${sale.customer_name ? ' · ' + escapeHtml(sale.customer_name) : ''}
                        </p>
                        ${expandable ? `
                            <details class="mt-3 rounded-lg border border-amber-100 bg-amber-50/50 px-3 py-2">
                                <summary class="cursor-pointer text-xs font-bold text-amber-800">View temporarily stored items</summary>
                                <ul class="mt-2 space-y-1.5 text-xs text-slate-700">
                                    ${items.map((item) => `
                                        <li class="flex justify-between gap-3">
                                            <span>${escapeHtml(item.name)} × ${Number(item.quantity) || 0}</span>
                                            <strong>${peso.format(Number(item.line_total) || 0)}</strong>
                                        </li>
                                    `).join('') || '<li class="text-slate-500">No line items stored.</li>'}
                                </ul>
                            </details>
                        ` : ''}
                    </div>
                    <div class="text-right">
                        <strong class="block text-sm text-agri-700">${peso.format(total)}</strong>
                        ${showActions ? `
                            <div class="mt-2 flex flex-col gap-2">
                                <button type="button" class="btn btn-sm btn-outline-agri view-offline-sale" data-client-uuid="${escapeHtml(sale.client_uuid)}">
                                    View
                                </button>
                                <button type="button" class="btn btn-sm btn-primary print-offline-sale" data-client-uuid="${escapeHtml(sale.client_uuid)}">
                                    Print
                                </button>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </article>
        `;
    }

    function tableRowHtml(sale) {
        return `
            <tr class="bg-amber-50/40 transition hover:bg-amber-50/70" data-offline-row="1">
                <td class="px-5 py-4 font-bold text-slate-800">${escapeHtml(sale.display_receipt || sale.client_uuid)}</td>
                <td class="px-5 py-4 text-slate-600">${escapeHtml(formatWhen(sale.queued_at))}</td>
                <td class="px-5 py-4"><span class="chip chip-slate capitalize">${escapeHtml(sale.payment_method || 'cash')}</span></td>
                <td class="px-5 py-4 text-right font-extrabold text-agri-700">${peso.format(Number(sale.total_amount) || 0)}</td>
                <td class="px-5 py-4 text-slate-600">${Number(sale.item_count) || 0}</td>
                <td class="px-5 py-4 text-slate-600">${escapeHtml(sale.customer_name || '—')}</td>
                <td class="px-5 py-4"><span class="chip chip-amber">pending_sync (local)</span></td>
                <td class="px-5 py-4">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm btn-outline-agri view-offline-sale" data-client-uuid="${escapeHtml(sale.client_uuid)}">View</button>
                        <button type="button" class="btn btn-sm btn-primary print-offline-sale" data-client-uuid="${escapeHtml(sale.client_uuid)}">Print</button>
                    </div>
                </td>
            </tr>
        `;
    }

    async function openPendingSale(clientUuid, shouldPrint) {
        const reader = typeof getPendingSale === 'function'
            ? getPendingSale
            : window.RplanterzOffline?.getPendingSale;
        if (typeof reader !== 'function') return;

        const sale = await reader(clientUuid);
        if (!sale) {
            if (window.CashierDialog) {
                window.CashierDialog.alert({
                    title: 'Sale not found',
                    message: 'Pending sale not found on this device.',
                    tone: 'amber',
                });
            }
            return;
        }

        if (!window.RplanterzOfflineReceipt) {
            if (window.CashierDialog) {
                window.CashierDialog.alert({
                    title: 'Receipt unavailable',
                    message: 'Offline receipt viewer failed to load. Refresh the page and try again.',
                    tone: 'rose',
                });
            }
            return;
        }

        if (shouldPrint) {
            window.RplanterzOfflineReceipt.print(sale);
        } else {
            window.RplanterzOfflineReceipt.view(sale);
        }
    }

    async function printPendingSale(clientUuid) {
        return openPendingSale(clientUuid, true);
    }

    async function viewPendingSale(clientUuid) {
        return openPendingSale(clientUuid, false);
    }

    function bindPrintButtons(root = document) {
        root.querySelectorAll('.print-offline-sale').forEach((button) => {
            if (button.dataset.bound === '1') return;
            button.dataset.bound = '1';
            button.addEventListener('click', function () {
                printPendingSale(button.dataset.clientUuid);
            });
        });

        root.querySelectorAll('.view-offline-sale').forEach((button) => {
            if (button.dataset.bound === '1') return;
            button.dataset.bound = '1';
            button.addEventListener('click', function () {
                viewPendingSale(button.dataset.clientUuid);
            });
        });
    }

    async function renderPendingList(target, options = {}) {
        const el = typeof target === 'string' ? document.querySelector(target) : target;
        if (!el || typeof getPendingSales !== 'function') return [];

        const pending = await getPendingSales();
        if (!pending.length) {
            el.innerHTML = options.emptyHtml
                || '<div class="px-5 py-14 text-center text-slate-500">No temporarily stored offline sales.</div>';
            return [];
        }

        el.innerHTML = pending.map((sale) => saleCardHtml(sale, options)).join('');
        bindPrintButtons(el);
        if (window.lucide) lucide.createIcons();
        return pending;
    }

    async function injectPendingIntoSalesTable(tbodySelector) {
        const tbody = document.querySelector(tbodySelector);
        if (!tbody || typeof getPendingSales !== 'function') return [];

        tbody.querySelectorAll('[data-offline-row="1"]').forEach((row) => row.remove());
        const pending = await getPendingSales();
        if (!pending.length) return [];

        const emptyRow = tbody.querySelector('td[colspan]');
        if (emptyRow) emptyRow.closest('tr')?.remove();

        tbody.insertAdjacentHTML('afterbegin', pending.map(tableRowHtml).join(''));
        bindPrintButtons(tbody);
        if (window.lucide) lucide.createIcons();
        return pending;
    }

    async function renderPendingSummary(target, options = {}) {
        const el = typeof target === 'string' ? document.querySelector(target) : target;
        if (!el || typeof summarizePendingSales !== 'function') return null;

        const summary = await summarizePendingSales();
        if (!summary.count) {
            el.innerHTML = options.emptyHtml
                || '<p class="text-sm text-slate-500">No local offline sales waiting to sync.</p>';
            return summary;
        }

        el.innerHTML = `
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-950">
                <p class="text-xs font-extrabold uppercase tracking-wide text-amber-800">Temporarily stored on this device</p>
                <p class="mt-1 text-sm font-semibold">
                    ${summary.count} sale(s) · ${summary.item_count} item(s) · ${peso.format(summary.total_amount)} not yet on server
                </p>
                ${options.linkHtml || ''}
            </div>
        `;
        return summary;
    }

    window.RplanterzOfflineUi = {
        saleCardHtml,
        tableRowHtml,
        renderPendingList,
        injectPendingIntoSalesTable,
        renderPendingSummary,
        printPendingSale,
        viewPendingSale,
        bindPrintButtons,
        formatWhen,
        peso,
    };
})();
