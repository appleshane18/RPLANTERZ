(function () {
    function filenameBase(el) {
        return (el?.dataset?.exportName || 'RPLANTERZ-Document').replace(/[^\w\-]+/g, '_');
    }

    function resolveNode(target) {
        if (!target) return document.querySelector('#exportableDocument');
        if (typeof target !== 'string') return target;
        return document.querySelector(target);
    }

    function cloneDocument(target) {
        const node = resolveNode(target);
        if (!node) throw new Error('Export target not found.');
        const clone = node.cloneNode(true);
        clone.querySelectorAll('.no-print, .export-menu, script, .user-menu').forEach((el) => el.remove());
        return { node, clone, title: filenameBase(node) };
    }

    function downloadBlob(blob, filename) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1500);
    }

    function tableToCsv(root) {
        const rows = [];
        root.querySelectorAll('table').forEach((table) => {
            table.querySelectorAll('tr').forEach((tr) => {
                const cols = [...tr.querySelectorAll('th,td')].map((cell) => {
                    const text = (cell.innerText || '').replace(/\s+/g, ' ').trim().replace(/"/g, '""');
                    return `"${text}"`;
                });
                if (cols.length) rows.push(cols.join(','));
            });
            rows.push('');
        });

        if (!rows.length) {
            const text = (root.innerText || '').trim();
            return `"${text.replace(/"/g, '""')}"`;
        }
        return rows.join('\n');
    }

    function exportExcel(target) {
        const { clone, title } = cloneDocument(target);
        const tables = clone.querySelectorAll('table');
        if (tables.length) {
            const html = `<!DOCTYPE html><html><head><meta charset="utf-8"><title>${title}</title>
                <style>
                    table{border-collapse:collapse;width:100%}
                    th,td{border:1px solid #333;padding:8px;text-align:left;vertical-align:top}
                    th{background:#f1f5f9;font-weight:800}
                </style>
                </head><body><h2>${title.replace(/_/g, ' ')}</h2>${[...tables].map((t) => t.outerHTML).join('<br/>')}</body></html>`;
            const blob = new Blob(['\ufeff' + html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            downloadBlob(blob, `${title}.xls`);
            return;
        }
        const csv = tableToCsv(clone);
        const blob = new Blob(['\ufeff' + csv], { type: 'application/vnd.ms-excel;charset=utf-8;' });
        downloadBlob(blob, `${title}.xls`);
    }

    function exportDoc(target) {
        const { clone, title } = cloneDocument(target);
        const html = `<!DOCTYPE html><html><head><meta charset="utf-8"><title>${title}</title>
            <style>
                body{font-family:Arial,sans-serif;color:#111;font-size:12pt;line-height:1.45;margin:24px}
                table{width:100%;border-collapse:collapse;margin-top:12px}
                th,td{border:1px solid #222;padding:8px;text-align:left}
                h1,h2,h3{margin:0 0 8px}
                .bir-form{border:2px solid #000;padding:16px}
                .bir-box{border:1.5px solid #222;padding:10px;margin-bottom:8px}
                .bir-label{font-size:9pt;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
                .bir-value{font-size:12pt;font-weight:700}
                .bir-table th,.bir-table td{border:1px solid #222;padding:7px 6px}
                .bir-table th{background:#f1f5f9}
                .bir-disclaimer{border:1.5px dashed #b45309;background:#fffbeb;color:#92400e;padding:10px;font-size:10pt;font-weight:600;margin-top:14px}
            </style></head><body>${clone.innerHTML}</body></html>`;
        const blob = new Blob(['\ufeff' + html], { type: 'application/msword' });
        downloadBlob(blob, `${title}.doc`);
    }

    function loadHtml2Pdf() {
        if (window.html2pdf) return Promise.resolve(window.html2pdf);
        if (window.__html2pdfLoading) return window.__html2pdfLoading;

        window.__html2pdfLoading = new Promise(function (resolve, reject) {
            const script = document.createElement('script');
            script.src = '/vendor/html2pdf.bundle.min.js';
            script.async = true;
            script.onload = function () {
                resolve(window.html2pdf);
            };
            script.onerror = function () {
                reject(new Error('Failed to load PDF exporter.'));
            };
            document.head.appendChild(script);
        });

        return window.__html2pdfLoading;
    }

    async function exportPdf(target) {
        const { node, title } = cloneDocument(target);
        try {
            const html2pdf = await loadHtml2Pdf();
            if (html2pdf) {
                await html2pdf().set({
                    margin: 10,
                    filename: `${title}.pdf`,
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2, useCORS: true },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                }).from(node).save();
                return;
            }
        } catch (error) {
            console.warn(error);
        }
        printDocument(target);
    }

    function printDocument(target) {
        const { clone, title } = cloneDocument(target);
        const win = window.open('', '_blank', 'noopener,noreferrer,width=900,height=700');
        if (!win) {
            window.print();
            return;
        }

        win.document.open();
        const isBirForm = !!clone.classList?.contains?.('bir-form') || !!clone.querySelector?.('.bir-form, .bir-table, .bir-box');
        win.document.write(`<!DOCTYPE html><html><head><meta charset="utf-8"><title>${title}</title>
            <style>
                @page { margin: 12mm; }
                body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; font-size: 11pt; line-height: 1.45; margin: 0; }
                h1,h2,h3 { margin: 0 0 8px; color: ${isBirForm ? '#111' : '#0f5a1f'}; }
                table { width: 100%; border-collapse: collapse; margin-top: 12px; }
                th, td { border-bottom: 1px solid #cbd5e1; padding: 8px 6px; text-align: left; vertical-align: top; }
                th { font-size: 10pt; text-transform: uppercase; letter-spacing: .04em; color: #475569; }
                .section-kicker { font-size: 10pt; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: #157a28; }
                .chip, .btn, .no-print { display: none !important; }
                img, svg { max-width: 100%; }
                .bir-form { border: 2px solid #000; padding: 14px; }
                .bir-box { border: 1.5px solid #222; padding: 10px; margin-bottom: 8px; }
                .bir-label { font-size: 9pt; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #334155; }
                .bir-value { font-size: 12pt; font-weight: 700; }
                .bir-table th, .bir-table td { border: 1px solid #222; padding: 7px 6px; }
                .bir-table th { background: #f1f5f9; }
                .bir-disclaimer { border: 1.5px dashed #b45309; background: #fffbeb; color: #92400e; padding: 10px; font-size: 9.5pt; font-weight: 600; margin-top: 14px; }
            </style>
            </head><body>${clone.innerHTML}</body></html>`);
        win.document.close();
        win.focus();
        setTimeout(() => {
            win.print();
        }, 250);
    }

    function closeAllMenus() {
        document.querySelectorAll('.export-menu.is-open').forEach((menu) => menu.classList.remove('is-open'));
    }

    function runAction(type, target) {
        if (type === 'pdf') return exportPdf(target);
        if (type === 'excel') return exportExcel(target);
        if (type === 'doc') return exportDoc(target);
        if (type === 'print') return printDocument(target);
    }

    document.addEventListener('click', function (event) {
        const toggle = event.target.closest('[data-export-toggle]');
        if (toggle) {
            event.preventDefault();
            const menu = toggle.closest('.export-menu');
            const wasOpen = menu.classList.contains('is-open');
            closeAllMenus();
            if (!wasOpen) menu.classList.add('is-open');
            return;
        }

        const direct = event.target.closest('[data-export-target-direct]');
        if (direct) {
            event.preventDefault();
            const type = direct.dataset.exportAction || 'print';
            const target = direct.dataset.exportTargetDirect || '#exportableDocument';
            closeAllMenus();
            runAction(type, target);
            return;
        }

        const action = event.target.closest('[data-export-action]');
        if (action && action.closest('.export-menu')) {
            event.preventDefault();
            const menu = action.closest('.export-menu');
            const target = menu?.dataset?.exportTarget || '#exportableDocument';
            const type = action.dataset.exportAction;
            closeAllMenus();
            runAction(type, target);
            return;
        }

        if (!event.target.closest('.export-menu')) closeAllMenus();
    });

    window.RplanterzExport = { exportPdf, exportExcel, exportDoc, printDocument };
})();
