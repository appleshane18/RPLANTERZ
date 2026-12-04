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
        if (!iso) return new Date().toLocaleString();
        const date = new Date(iso);
        if (Number.isNaN(date.getTime())) return String(iso);
        return date.toLocaleString();
    }

    function normalizeSale(sale, meta) {
        const source = sale || {};
        const items = (source.items || []).map(function (item) {
            const qty = Number(item.quantity) || 0;
            const price = Number(item.price ?? item.unit_price ?? 0);
            const line = Number(item.line_total ?? item.subtotal ?? (price * qty));
            return {
                product_id: item.product_id,
                name: item.name || item.product_name || ('Product #' + (item.product_id || '')),
                barcode: item.barcode || null,
                quantity: qty,
                price: price,
                line_total: line,
            };
        });

        const total = Number(
            source.total_amount != null
                ? source.total_amount
                : items.reduce(function (sum, item) { return sum + (Number(item.line_total) || 0); }, 0)
        );
        const discount = Number(source.discount_amount || 0);
        const subtotal = Number(source.subtotal_amount != null ? source.subtotal_amount : (total + discount));
        const cash = Number(source.cash_tendered || 0);
        const payment = String(source.payment_method || 'cash').toLowerCase();
        const change = payment === 'cash' ? Math.max(0, cash - total) : 0;
        const receiptCode = source.display_receipt
            || ('OFF-' + String(source.client_uuid || Date.now()).slice(0, 8).toUpperCase());

        return {
            client_uuid: source.client_uuid || null,
            display_receipt: receiptCode,
            queued_at: source.queued_at || new Date().toISOString(),
            payment_method: payment,
            cash_tendered: cash,
            change_amount: change,
            customer_name: source.customer_name || null,
            customer_contact: source.customer_contact || null,
            discount_amount: discount,
            subtotal_amount: subtotal,
            total_amount: total,
            items: items,
            branch_name: source.branch_name || meta?.branchName || 'Unassigned Branch',
            branch_location: source.branch_location || meta?.branchLocation || '',
            cashier_name: source.cashier_name || meta?.cashierName || 'Cashier',
        };
    }

    function buildReceiptMarkup(sale) {
        const paymentLabel = String(sale.payment_method || 'cash').toUpperCase();
        const rows = sale.items.map(function (item) {
            return ''
                + '<tr>'
                + '<td>'
                + '<div style="font-weight:700;color:#12241a">' + escapeHtml(item.name) + '</div>'
                + (item.barcode
                    ? '<div style="margin-top:2px;font-family:ui-monospace,Consolas,monospace;font-size:11px;color:#64748b">' + escapeHtml(item.barcode) + '</div>'
                    : '')
                + '</td>'
                + '<td class="num">' + item.quantity + '</td>'
                + '<td class="num">' + peso.format(item.price) + '</td>'
                + '<td class="num" style="font-weight:700">' + peso.format(item.line_total) + '</td>'
                + '</tr>';
        }).join('') || '<tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b">No items on this receipt.</td></tr>';

        const accountBlock = sale.payment_method === 'account' && sale.customer_name
            ? '<div class="account-box">'
                + '<strong>On Account</strong>'
                + ' · ' + escapeHtml(sale.customer_name)
                + (sale.customer_contact ? ' · ' + escapeHtml(sale.customer_contact) : '')
                + '</div>'
            : '';

        const cashRows = sale.payment_method === 'cash'
            ? '<div class="row"><span>Cash tendered</span><strong>' + peso.format(sale.cash_tendered) + '</strong></div>'
                + '<div class="row"><span>Change</span><strong>' + peso.format(sale.change_amount) + '</strong></div>'
            : '';

        return ''
            + '<div class="sheet" id="offlineReceiptPrintRoot" data-export-name="Offline-Sale-Receipt-' + escapeHtml(sale.display_receipt) + '">'
            + '<div class="header">'
            + '<p class="kicker">RBS Planterz Agri-Supply</p>'
            + '<h1>SALES RECEIPT</h1>'
            + '<p class="meta">' + escapeHtml(sale.display_receipt) + ' · ' + escapeHtml(formatWhen(sale.queued_at)) + '</p>'
            + '<span class="badge">Offline · Pending sync</span>'
            + '</div>'
            + '<div class="grid2">'
            + '<div class="info">'
            + '<p class="kicker">Branch</p>'
            + '<p class="strong">' + escapeHtml(sale.branch_name) + '</p>'
            + '<p class="muted">' + escapeHtml(sale.branch_location || '—') + '</p>'
            + '</div>'
            + '<div class="info right">'
            + '<p class="kicker">Cashier</p>'
            + '<p class="strong">' + escapeHtml(sale.cashier_name) + '</p>'
            + '<p class="muted">Payment: ' + escapeHtml(paymentLabel) + '</p>'
            + '</div>'
            + '</div>'
            + accountBlock
            + '<table class="items">'
            + '<thead><tr><th style="width:46%">Item</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Amount</th></tr></thead>'
            + '<tbody>' + rows + '</tbody>'
            + '</table>'
            + '<div class="totals">'
            + '<div class="row"><span>Subtotal</span><strong>' + peso.format(sale.subtotal_amount) + '</strong></div>'
            + '<div class="row"><span>Discount</span><strong>' + peso.format(sale.discount_amount) + '</strong></div>'
            + '<div class="row grand"><span>TOTAL</span><strong class="total">' + peso.format(sale.total_amount) + '</strong></div>'
            + cashRows
            + '</div>'
            + '<p class="foot">Keep this provisional receipt · syncs when online · RPLANTERZ</p>'
            + '</div>';
    }

    function buildDocumentHtml(sale, options) {
        const opts = options || {};
        const autoPrint = !!opts.print;
        const markup = buildReceiptMarkup(sale);

        return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
            + '<meta name="viewport" content="width=device-width, initial-scale=1">'
            + '<title>' + escapeHtml(sale.display_receipt) + ' · Offline Receipt</title>'
            + '<style>'
            + ':root{--ink:#12241a;--muted:#5b6b61;--line:#d7e0d8;--green:#176b31}'
            + '*{box-sizing:border-box}'
            + 'body{margin:0;font-family:Arial,Helvetica,sans-serif;color:var(--ink);background:radial-gradient(900px 360px at 10% -10%,rgba(31,122,46,.12),transparent 55%),#e7ece7}'
            + '.shell{width:min(100% - 2rem,44rem);margin:1.25rem auto 2rem}'
            + '.toolbar{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:flex-end;margin-bottom:1rem}'
            + '.toolbar button{min-height:2.5rem;padding:.55rem 1rem;border-radius:.8rem;border:1px solid #b7c7b7;background:#fff;color:#12241a;font-weight:800;cursor:pointer}'
            + '.toolbar .primary{background:linear-gradient(135deg,#22a03a,#0f5a1f);border-color:transparent;color:#fff}'
            + '.sheet{background:#fff;border:1px solid #c9d5c9;border-radius:1rem;box-shadow:0 14px 36px rgba(15,50,28,.1);padding:1.5rem 1.35rem 1.75rem}'
            + '.header{text-align:center;border-bottom:1px solid #e2e8f0;padding-bottom:1rem;margin-bottom:1.1rem}'
            + '.kicker{margin:0;font-size:.72rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:var(--green)}'
            + 'h1{margin:.45rem 0 0;font-size:1.55rem;font-weight:800;color:var(--green)}'
            + '.meta{margin:.45rem 0 0;color:var(--muted);font-size:.92rem}'
            + '.badge{display:inline-block;margin-top:.7rem;border-radius:999px;background:#fffbeb;color:#b45309;border:1px solid #fde68a;padding:.28rem .75rem;font-size:.7rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}'
            + '.grid2{display:grid;gap:.85rem;grid-template-columns:1fr;margin-bottom:1rem}'
            + '@media(min-width:640px){.grid2{grid-template-columns:1fr 1fr}.info.right{text-align:right}}'
            + '.info{border:1px solid #e2e8f0;background:#f8faf8;border-radius:.85rem;padding:.85rem 1rem}'
            + '.strong{margin:.25rem 0 0;font-size:1rem;font-weight:800}'
            + '.muted{margin:.15rem 0 0;color:#475569;font-size:.9rem}'
            + '.account-box{margin:0 0 1rem;border:1px solid #ddd6fe;background:#f5f3ff;border-radius:.85rem;padding:.75rem 1rem;font-size:.9rem;color:#4c1d95}'
            + 'table.items{width:100%;border-collapse:collapse;margin-top:.35rem}'
            + 'table.items th{font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#64748b;border-bottom:1.5px solid #94a3b8;padding:.55rem .35rem;text-align:left}'
            + 'table.items td{padding:.7rem .35rem;border-bottom:1px solid var(--line);vertical-align:top;font-size:.95rem}'
            + '.num{text-align:right;white-space:nowrap}'
            + '.totals{margin-left:auto;width:min(100%,18rem);margin-top:1.25rem}'
            + '.totals .row{display:flex;justify-content:space-between;gap:1rem;padding:.35rem 0;font-size:.95rem;color:#475569}'
            + '.totals .grand{border-top:2px solid #12241a;margin-top:.45rem;padding-top:.7rem;font-size:1.05rem;font-weight:800;color:var(--ink)}'
            + '.totals .total{color:var(--green)}'
            + '.foot{margin-top:1.5rem;border-top:1px dashed var(--line);padding-top:.9rem;text-align:center;color:var(--muted);font-size:.78rem}'
            + '@media print{@
            + '@page{margin:12mm}'
            + 'body{background:#fff!important}'
            + '.toolbar{display:none!important}'
            + '.shell{width:100%;margin:0}'
            + '.sheet{border:none!important;box-shadow:none!important;border-radius:0!important;padding:0!important}'
            + '}'
            + '</style></head><body>'
            + '<div class="shell">'
            + '<div class="toolbar">'
            + '<button type="button" onclick="window.print()">Print</button>'
            + '<button type="button" class="primary" onclick="window.close()">Close</button>'
            + '</div>'
            + markup
            + '</div>'
            + (autoPrint
                ? '<script>window.addEventListener("load",function(){setTimeout(function(){window.print()},300)});<\/script>'
                : '')
            + '</body></html>';
    }

    function open(saleInput, options) {
        const opts = options || {};
        const sale = normalizeSale(saleInput, opts.meta || window.RplanterzOfflineReceiptMeta || {});
        const win = window.open('', '_blank', 'noopener,noreferrer,width=820,height=980');

        if (!win) {
            if (window.CashierDialog) {
                window.CashierDialog.alert({
                    title: 'Pop-up blocked',
                    message: 'Please allow pop-ups to view or print the offline receipt.',
                    tone: 'amber',
                });
            }
            return null;
        }

        win.document.open();
        win.document.write(buildDocumentHtml(sale, opts));
        win.document.close();
        win.focus();
        return win;
    }

    function view(sale, options) {
        return open(sale, Object.assign({}, options, { print: false }));
    }

    function print(sale, options) {
        return open(sale, Object.assign({}, options, { print: true }));
    }

    window.RplanterzOfflineReceipt = {
        normalizeSale: normalizeSale,
        buildReceiptMarkup: buildReceiptMarkup,
        open: open,
        view: view,
        print: print,
        peso: peso,
    };
})();
