const DB_NAME = 'rplanterz_pos_db';
const DB_VERSION = 2;
const STORE_PRODUCTS = 'cached_products';
const STORE_PENDING_SALES = 'pending_sales';

function openPosDb() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, DB_VERSION);

        request.onupgradeneeded = (event) => {
            const db = event.target.result;

            if (!db.objectStoreNames.contains(STORE_PRODUCTS)) {
                const prodStore = db.createObjectStore(STORE_PRODUCTS, { keyPath: 'product_id' });
                prodStore.createIndex('barcode', 'barcode', { unique: false });
            }

            if (!db.objectStoreNames.contains(STORE_PENDING_SALES)) {
                const salesStore = db.createObjectStore(STORE_PENDING_SALES, { keyPath: 'client_uuid' });
                salesStore.createIndex('sync_status', 'sync_status', { unique: false });
                salesStore.createIndex('queued_at', 'queued_at', { unique: false });
            }
        };

        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

function makeClientUuid() {
    if (crypto.randomUUID) return crypto.randomUUID();
    return `RPL-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
}

function normalizePendingSale(salePayload) {
    const items = (salePayload.items || []).map((item) => ({
        product_id: Number(item.product_id),
        quantity: Number(item.quantity) || 0,
        name: item.name || item.product_name || ('Product #' + item.product_id),
        barcode: item.barcode || null,
        price: Number(item.price ?? item.unit_price ?? 0),
        line_total: Number(item.line_total ?? ((Number(item.price ?? item.unit_price ?? 0)) * (Number(item.quantity) || 0))),
    }));

    const computedTotal = items.reduce((sum, item) => sum + (Number(item.line_total) || 0), 0);
    const totalAmount = Number(salePayload.total_amount ?? computedTotal);

    return {
        ...salePayload,
        client_uuid: salePayload.client_uuid || makeClientUuid(),
        sync_status: salePayload.sync_status || 'pending_sync',
        queued_at: salePayload.queued_at || new Date().toISOString(),
        payment_method: salePayload.payment_method || 'cash',
        cash_tendered: Number(salePayload.cash_tendered || 0),
        customer_name: salePayload.customer_name || null,
        customer_contact: salePayload.customer_contact || null,
        discount_amount: Number(salePayload.discount_amount || 0),
        items,
        item_count: items.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0),
        total_amount: totalAmount,
        display_receipt: salePayload.display_receipt || ('OFF-' + String(salePayload.client_uuid || makeClientUuid()).slice(0, 8).toUpperCase()),
    };
}

function saleForSync(sale) {
    return {
        client_uuid: sale.client_uuid,
        items: (sale.items || []).map((item) => ({
            product_id: Number(item.product_id),
            quantity: Number(item.quantity) || 0,
        })),
        payment_method: sale.payment_method || 'cash',
        cash_tendered: Number(sale.cash_tendered || 0),
        customer_name: sale.customer_name || null,
        customer_contact: sale.customer_contact || null,
        discount_amount: Number(sale.discount_amount || 0),
    };
}

async function cacheProductsForOffline(products) {
    const db = await openPosDb();
    const tx = db.transaction(STORE_PRODUCTS, 'readwrite');
    const store = tx.objectStore(STORE_PRODUCTS);

    await new Promise((resolve, reject) => {
        const clearReq = store.clear();
        clearReq.onsuccess = () => resolve();
        clearReq.onerror = () => reject(clearReq.error);
    });

    for (const product of products || []) {
        store.put(product);
    }

    return new Promise((resolve, reject) => {
        tx.oncomplete = () => resolve(true);
        tx.onerror = () => reject(tx.error);
    });
}

async function getOfflineProducts() {
    const db = await openPosDb();
    const tx = db.transaction(STORE_PRODUCTS, 'readonly');
    const store = tx.objectStore(STORE_PRODUCTS);

    return new Promise((resolve, reject) => {
        const req = store.getAll();
        req.onsuccess = () => resolve(req.result || []);
        req.onerror = () => reject(req.error);
    });
}

async function queueOfflineSale(salePayload) {
    const db = await openPosDb();
    const tx = db.transaction(STORE_PENDING_SALES, 'readwrite');
    const store = tx.objectStore(STORE_PENDING_SALES);
    const record = normalizePendingSale(salePayload);

    return new Promise((resolve, reject) => {
        const req = store.put(record);
        req.onsuccess = () => resolve(record);
        req.onerror = () => reject(req.error);
    });
}

async function getPendingSales() {
    const db = await openPosDb();
    const tx = db.transaction(STORE_PENDING_SALES, 'readonly');
    const store = tx.objectStore(STORE_PENDING_SALES);

    return new Promise((resolve, reject) => {
        const req = store.getAll();
        req.onsuccess = () => {
            const rows = (req.result || [])
                .map(normalizePendingSale)
                .sort((a, b) => String(b.queued_at || '').localeCompare(String(a.queued_at || '')));
            resolve(rows);
        };
        req.onerror = () => reject(req.error);
    });
}

async function getPendingSale(clientUuid) {
    const db = await openPosDb();
    const tx = db.transaction(STORE_PENDING_SALES, 'readonly');
    const store = tx.objectStore(STORE_PENDING_SALES);

    return new Promise((resolve, reject) => {
        const req = store.get(clientUuid);
        req.onsuccess = () => resolve(req.result ? normalizePendingSale(req.result) : null);
        req.onerror = () => reject(req.error);
    });
}

async function summarizePendingSales() {
    const pending = await getPendingSales();
    const totalAmount = pending.reduce((sum, sale) => sum + (Number(sale.total_amount) || 0), 0);
    const itemCount = pending.reduce((sum, sale) => sum + (Number(sale.item_count) || 0), 0);

    return {
        count: pending.length,
        total_amount: totalAmount,
        item_count: itemCount,
        sales: pending,
    };
}

async function getPendingSalesForSync() {
    const pending = await getPendingSales();
    return pending.map(saleForSync);
}

async function removeSyncedSales(syncedUuids) {
    if (!Array.isArray(syncedUuids) || syncedUuids.length === 0) return;

    const db = await openPosDb();
    const tx = db.transaction(STORE_PENDING_SALES, 'readwrite');
    const store = tx.objectStore(STORE_PENDING_SALES);

    for (const uuid of syncedUuids) {
        store.delete(uuid);
    }

    return new Promise((resolve, reject) => {
        tx.oncomplete = () => resolve(true);
        tx.onerror = () => reject(tx.error);
    });
}

window.RplanterzOffline = {
    cacheProductsForOffline,
    getOfflineProducts,
    queueOfflineSale,
    getPendingSales,
    getPendingSale,
    summarizePendingSales,
    getPendingSalesForSync,
    removeSyncedSales,
    saleForSync,
    normalizePendingSale,
};
