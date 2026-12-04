(function () {
    const root = document.getElementById('cashierDialog');
    if (!root) return;

    const titleEl = document.getElementById('cashierDialogTitle');
    const messageEl = document.getElementById('cashierDialogMessage');
    const detailsEl = document.getElementById('cashierDialogDetails');
    const iconEl = document.getElementById('cashierDialogIcon');
    const cancelBtn = document.getElementById('cashierDialogCancel');
    const confirmBtn = document.getElementById('cashierDialogConfirm');

    let resolver = null;
    let previousOverflow = '';

    const tones = {
        agri: {
            iconWrap: 'grid h-11 w-11 flex-none place-items-center rounded-full bg-agri-50 text-agri-700',
            icon: 'circle-help',
            confirmClass: 'btn btn-primary min-w-[7.5rem]',
        },
        sky: {
            iconWrap: 'grid h-11 w-11 flex-none place-items-center rounded-full bg-sky-50 text-sky-700',
            icon: 'info',
            confirmClass: 'btn btn-sky min-w-[7.5rem]',
        },
        amber: {
            iconWrap: 'grid h-11 w-11 flex-none place-items-center rounded-full bg-amber-50 text-amber-700',
            icon: 'triangle-alert',
            confirmClass: 'btn btn-amber min-w-[7.5rem]',
        },
        rose: {
            iconWrap: 'grid h-11 w-11 flex-none place-items-center rounded-full bg-rose-50 text-rose-700',
            icon: 'shield-alert',
            confirmClass: 'btn btn-rose min-w-[7.5rem]',
        },
        success: {
            iconWrap: 'grid h-11 w-11 flex-none place-items-center rounded-full bg-green-50 text-green-700',
            icon: 'circle-check',
            confirmClass: 'btn btn-primary min-w-[7.5rem]',
        },
    };

    function refreshIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    function close(result) {
        root.classList.add('hidden');
        root.classList.remove('flex');
        root.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = previousOverflow;
        const resolve = resolver;
        resolver = null;
        if (resolve) resolve(result);
    }

    function open(options) {
        const opts = options || {};
        const tone = tones[opts.tone] || tones.agri;
        const mode = opts.mode === 'alert' ? 'alert' : 'confirm';

        titleEl.textContent = opts.title || (mode === 'alert' ? 'Notice' : 'Confirm');
        messageEl.textContent = opts.message || '';

        if (opts.details) {
            detailsEl.innerHTML = opts.details;
            detailsEl.classList.remove('hidden');
        } else {
            detailsEl.innerHTML = '';
            detailsEl.classList.add('hidden');
        }

        iconEl.className = tone.iconWrap;
        iconEl.innerHTML = '<i data-lucide="' + tone.icon + '" class="h-5 w-5"></i>';

        confirmBtn.className = tone.confirmClass;
        confirmBtn.textContent = opts.confirmText || (mode === 'alert' ? 'OK' : 'Confirm');

        if (mode === 'alert') {
            cancelBtn.classList.add('hidden');
        } else {
            cancelBtn.classList.remove('hidden');
            cancelBtn.textContent = opts.cancelText || 'Cancel';
        }

        previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        root.classList.remove('hidden');
        root.classList.add('flex');
        root.setAttribute('aria-hidden', 'false');
        refreshIcons();
        confirmBtn.focus();

        return new Promise(function (resolve) {
            resolver = resolve;
        });
    }

    cancelBtn.addEventListener('click', function () {
        close(false);
    });

    confirmBtn.addEventListener('click', function () {
        close(true);
    });

    root.addEventListener('click', function (event) {
        if (event.target === root) {
            close(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        if (root.classList.contains('hidden')) return;
        close(false);
    });

    window.CashierDialog = {
        confirm: function (options) {
            return open(Object.assign({}, options, { mode: 'confirm' }));
        },
        alert: function (options) {
            if (typeof options === 'string') {
                options = { message: options };
            }
            return open(Object.assign({}, options, { mode: 'alert' })).then(function () {
                return true;
            });
        },
    };
})();
